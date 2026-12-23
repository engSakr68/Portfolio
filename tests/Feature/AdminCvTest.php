<?php

namespace Tests\Feature;

use App\Models\PortfolioCv;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminCvTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Storage::fake('public');
        $this->signInAsAdmin();
    }

    public function test_uploaded_cv_is_kept_private_and_downloads_under_a_clear_name(): void
    {
        $this->post('/admin/cv', ['cv' => $this->pdf('draft (3).pdf', 'first')])->assertRedirect('/admin/cv');

        $this->assertCount(1, Storage::disk('local')->allFiles('cv'));
        $this->assertSame([], Storage::disk('public')->allFiles());

        $this->get('/')->assertOk()->assertSee('Download My CV');
        $response = $this->get('/cv')->assertDownload('Mohamed_Saber_CV.pdf');
        $this->assertStringContainsString('first', $response->streamedContent());
    }

    public function test_cv_goes_to_the_servers_private_storage(): void
    {
        Storage::fake('cloud-private');
        config(['filesystems.default' => 'cloud-private']);

        $this->post('/admin/cv', ['cv' => $this->pdf('cv.pdf', 'first')]);

        $this->assertCount(1, Storage::disk('cloud-private')->allFiles('cv'));
        $this->get('/cv')->assertDownload('Mohamed_Saber_CV.pdf');
    }

    public function test_replacing_the_cv_deletes_the_old_file(): void
    {
        $this->post('/admin/cv', ['cv' => $this->pdf('one.pdf', 'first')]);
        $this->post('/admin/cv', ['cv' => $this->pdf('two.pdf', 'second')]);

        $this->assertCount(1, Storage::disk('local')->allFiles('cv'));
        $this->assertSame(1, PortfolioCv::query()->count());
        $this->assertStringContainsString('second', $this->get('/cv')->streamedContent());
    }

    public function test_cv_can_be_previewed_in_the_admin(): void
    {
        $this->get('/admin/cv/preview')->assertNotFound();

        $this->post('/admin/cv', ['cv' => $this->pdf('cv.pdf', 'first')]);

        $this->get('/admin/cv')->assertOk()->assertSee('cv.pdf')->assertSee('Mohamed_Saber_CV.pdf')->assertSee('1 KB');
        $response = $this->get('/admin/cv/preview')->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('inline', $response->headers->get('Content-Disposition'));
    }

    public function test_deleting_the_cv_removes_the_file_and_hides_the_buttons(): void
    {
        $this->post('/admin/cv', ['cv' => $this->pdf('cv.pdf', 'first')]);
        $this->delete('/admin/cv')->assertRedirect('/admin/cv');

        $this->assertSame([], Storage::disk('local')->allFiles('cv'));
        $this->get('/')->assertOk()->assertDontSee('Download My CV');
        $this->get('/cv')->assertNotFound();
    }

    #[DataProvider('unacceptableFiles')]
    public function test_only_reasonably_sized_pdfs_are_accepted(string $name, string $contents): void
    {
        // A real file, because fake uploads report the type their name suggests.
        $path = tempnam(sys_get_temp_dir(), 'cv');
        file_put_contents($path, $contents);

        $this->post('/admin/cv', ['cv' => new UploadedFile($path, $name, 'application/pdf', test: true)])
            ->assertSessionHasErrors('cv');

        unlink($path);

        $this->assertSame([], Storage::disk('local')->allFiles('cv'));
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function unacceptableFiles(): array
    {
        return [
            'a script renamed to pdf' => ['cv.pdf', '<?php echo "hello";'],
            'a pdf with another extension' => ['cv.php', "%PDF-1.4\n"],
            'a pdf over 5 MB' => ['cv.pdf', "%PDF-1.4\n".str_repeat('x', 5 * 1024 * 1024 + 1)],
        ];
    }

    private function pdf(string $name, string $text): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, "%PDF-1.4\n% {$text}\n%%EOF");
    }
}
