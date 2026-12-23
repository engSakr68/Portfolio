<?php

namespace Tests\Feature;

use App\Models\PortfolioProfile;
use Aws\CommandInterface;
use Aws\Result;
use GuzzleHttp\Promise\Create;
use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminPhotoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->signInAsAdmin();
    }

    public function test_new_photo_is_resized_and_shown_in_the_header(): void
    {
        $this->post('/admin/photo', ['photo' => UploadedFile::fake()->image('me.jpg', 2400, 1800)])
            ->assertRedirect('/admin/profile');

        $profile = PortfolioProfile::query()->first();

        $this->assertSame([1200, 900, IMAGETYPE_WEBP], $this->storedImage($profile->photo));
        $this->assertSame([256, 256, IMAGETYPE_WEBP], $this->storedImage($profile->avatar));
        $this->get('/')->assertOk()->assertSee($this->url($profile->avatar), false)->assertSee(basename($profile->photo), false);
    }

    public function test_sideways_phone_photo_is_turned_upright_and_loses_its_hidden_data(): void
    {
        $this->post('/admin/photo', ['photo' => $this->sidewaysPhotoWithSecret('SECRET-PLACE')])->assertSessionHasNoErrors();

        $photo = PortfolioProfile::query()->first()->photo;
        $bytes = Storage::disk('public')->get(substr($photo, strlen('storage/')));
        $image = imagecreatefromstring($bytes);

        $this->assertSame([100, 200], [imagesx($image), imagesy($image)]);
        $this->assertGreaterThan(200, imagecolorsforindex($image, imagecolorat($image, 50, 20))['red']);
        $this->assertGreaterThan(200, imagecolorsforindex($image, imagecolorat($image, 50, 180))['blue']);
        $this->assertStringNotContainsString('SECRET-PLACE', $bytes);
    }

    public function test_previous_photo_can_be_restored(): void
    {
        $original = PortfolioProfile::query()->first()->only('photo', 'avatar');

        $this->post('/admin/photo', ['photo' => UploadedFile::fake()->image('me.jpg', 600, 600)]);
        $this->get('/admin/profile')->assertOk()->assertSee('Use this one again');
        $this->post('/admin/photo/restore')->assertRedirect('/admin/profile');

        $this->assertSame($original, PortfolioProfile::query()->first()->only('photo', 'avatar'));
        $this->assertCount(2, Storage::disk('public')->allFiles('portfolio'));
    }

    public function test_only_the_current_and_previous_photos_are_kept(): void
    {
        foreach (['one.jpg', 'two.png', 'three.webp'] as $name) {
            $this->post('/admin/photo', ['photo' => UploadedFile::fake()->image($name, 300, 300)])->assertSessionHasNoErrors();
        }

        $profile = PortfolioProfile::query()->first();
        $kept = collect($profile->only('photo', 'avatar', 'previous_photo', 'previous_avatar'))
            ->map(fn (string $path): string => substr($path, strlen('storage/')))->sort()->values()->all();

        $this->assertSame($kept, collect(Storage::disk('public')->allFiles('portfolio'))->sort()->values()->all());
    }

    /**
     * Laravel Cloud's storage sets who can see a file for the whole bucket and refuses files that ask for it themselves.
     */
    public function test_photo_can_be_saved_to_cloud_storage(): void
    {
        $permissions = [];
        config(['filesystems.disks.public' => [
            'driver' => 's3',
            'key' => 'test',
            'secret' => 'test',
            'region' => 'auto',
            'bucket' => 'images',
            'endpoint' => 'https://storage.example.com',
            'url' => 'https://files.example.com',
            'handler' => function (CommandInterface $command) use (&$permissions): PromiseInterface {
                $permissions[] = $command['ACL'];

                return Create::promiseFor(new Result);
            },
        ]]);
        Storage::forgetDisk('public');

        $this->post('/admin/photo', ['photo' => UploadedFile::fake()->image('me.jpg', 300, 300)])->assertSessionHasNoErrors();

        $this->assertCount(2, $permissions);
        $this->assertNotContains('public-read', $permissions);
        $this->get('/')->assertSee('https://files.example.com/portfolio/', false);
    }

    #[DataProvider('unacceptableImages')]
    public function test_unsuitable_files_are_refused(\Closure $file): void
    {
        $this->post('/admin/photo', ['photo' => $file()])->assertSessionHasErrors('photo');

        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    /**
     * @return array<string, array{0: \Closure(): UploadedFile}>
     */
    public static function unacceptableImages(): array
    {
        return [
            'svg, which can hold scripts' => [fn () => UploadedFile::fake()->createWithContent('me.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>')],
            'gif' => [fn () => UploadedFile::fake()->image('me.gif', 100, 100)],
            'script renamed to jpg' => [fn () => UploadedFile::fake()->createWithContent('me.jpg', '<?php echo 1;')],
            'damaged png' => [fn () => UploadedFile::fake()->createWithContent('me.png', substr(UploadedFile::fake()->image('me.png', 200, 200)->getContent(), 0, 40))],
            'too many pixels to open safely' => [fn () => UploadedFile::fake()->image('me.png', 4600, 10)],
        ];
    }

    /**
     * @return array{0: int, 1: int, 2: int}
     */
    private function storedImage(string $path): array
    {
        return array_slice(getimagesizefromstring(Storage::disk('public')->get(substr($path, strlen('storage/')))), 0, 3);
    }

    private function url(string $path): string
    {
        return Storage::disk('public')->url(substr($path, strlen('storage/')));
    }

    /**
     * A 200×100 JPEG, red on the left and blue on the right, whose EXIF data says
     * "turn me 90° clockwise" and carries a description.
     */
    private function sidewaysPhotoWithSecret(string $secret): UploadedFile
    {
        $image = imagecreatetruecolor(200, 100);
        imagefilledrectangle($image, 0, 0, 99, 99, imagecolorallocate($image, 255, 0, 0));
        imagefilledrectangle($image, 100, 0, 199, 99, imagecolorallocate($image, 0, 0, 255));
        ob_start();
        imagejpeg($image, null, 95);
        $jpeg = ob_get_clean();

        $text = $secret."\0";
        $exif = "Exif\0\0II*\0".pack('V', 8).pack('v', 2)
            .pack('vvVV', 0x010E, 2, strlen($text), 38)
            .pack('vvVvv', 0x0112, 3, 1, 6, 0)
            .pack('V', 0).$text;

        return UploadedFile::fake()->createWithContent(
            'phone.jpg', substr($jpeg, 0, 2)."\xFF\xE1".pack('n', strlen($exif) + 2).$exif.substr($jpeg, 2),
        );
    }
}
