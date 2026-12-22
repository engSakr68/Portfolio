<?php

namespace Tests\Feature\Services;

use App\Services\GitHub;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GitHubTest extends TestCase
{
    public function test_profile_lists_original_repositories_that_have_a_description(): void
    {
        $this->fakeGitHub([
            $this->repository('showcase', stars: 3),
            $this->repository('forked-library', stars: 50, fork: true),
            $this->repository('old-project', stars: 40, archived: true),
            $this->repository('scratch', stars: 30, description: null),
        ]);

        $profile = app(GitHub::class)->profile('octo');

        $this->assertSame('octo', $profile['login']);
        $this->assertSame(['showcase'], array_column($profile['repositories'], 'name'));
        $this->assertSame([
            'name' => 'showcase',
            'description' => 'About showcase',
            'language' => 'Dart',
            'stars' => 3,
            'url' => 'https://github.com/octo/showcase',
        ], $profile['repositories'][0]);
    }

    public function test_profile_shows_the_six_most_starred_repositories(): void
    {
        $this->fakeGitHub(array_map(
            fn (int $stars): array => $this->repository("repo-{$stars}", stars: $stars),
            range(1, 8),
        ));

        $profile = app(GitHub::class)->profile('octo');

        $this->assertSame(
            ['repo-8', 'repo-7', 'repo-6', 'repo-5', 'repo-4', 'repo-3'],
            array_column($profile['repositories'], 'name'),
        );
    }

    public function test_profile_is_fetched_from_github_once_while_it_is_fresh(): void
    {
        $this->fakeGitHub([$this->repository('showcase')]);
        $github = app(GitHub::class);

        $github->profile('octo');
        $this->travel(5)->hours();
        $github->profile('octo');

        Http::assertSentCount(2);
    }

    public function test_stale_profile_is_shown_while_a_fresh_copy_is_fetched(): void
    {
        $this->withoutDefer();
        Http::fake([
            'api.github.com/users/octo/repos*' => Http::sequence()
                ->push([$this->repository('first')])
                ->push([$this->repository('second')]),
            'api.github.com/users/octo' => Http::response($this->user()),
        ]);
        $github = app(GitHub::class);
        $github->profile('octo');

        $this->travel(7)->hours();

        $this->assertSame('first', $github->profile('octo')['repositories'][0]['name']);
        $this->assertSame('second', $github->profile('octo')['repositories'][0]['name']);
    }

    public function test_profile_is_missing_when_github_fails_and_nothing_is_cached(): void
    {
        Exceptions::fake();
        Http::fake(['api.github.com/users/octo' => Http::response(status: 500)]);

        $this->assertNull(app(GitHub::class)->profile('octo'));

        Exceptions::assertReported(RequestException::class);
    }

    public function test_github_is_left_alone_until_the_rate_limit_resets(): void
    {
        Exceptions::fake();
        $this->freezeTime();
        Http::fake(['api.github.com/users/octo' => Http::response(status: 403, headers: [
            'X-RateLimit-Remaining' => '0',
            'X-RateLimit-Reset' => (string) now()->addMinutes(30)->getTimestamp(),
        ])]);
        $github = app(GitHub::class);

        $github->profile('octo');
        $this->travel(29)->minutes();
        $github->profile('octo');
        Http::assertSentCount(1);

        $this->travel(2)->minutes();
        $github->profile('octo');
        Http::assertSentCount(2);
    }

    public function test_last_good_profile_keeps_showing_while_github_is_failing(): void
    {
        Exceptions::fake();
        $this->withoutDefer();
        Http::fake([
            'api.github.com/users/octo/repos*' => Http::response([$this->repository('showcase')]),
            'api.github.com/users/octo' => Http::sequence()->push($this->user())->pushStatus(503),
        ]);
        $github = app(GitHub::class);
        $github->profile('octo');

        $this->travel(7)->hours();

        $this->assertSame('showcase', $github->profile('octo')['repositories'][0]['name']);
        $this->assertSame('showcase', $github->profile('octo')['repositories'][0]['name']);
        Http::assertSentCount(3);
    }

    public function test_requests_use_the_configured_token(): void
    {
        config(['services.github.token' => 'test-token']);
        $this->fakeGitHub([]);

        app(GitHub::class)->profile('octo');

        Http::assertSent(fn (Request $request): bool => $request->hasHeader('Authorization', 'Bearer test-token'));
    }

    public function test_requests_are_anonymous_without_a_token(): void
    {
        config(['services.github.token' => null]);
        $this->fakeGitHub([]);

        app(GitHub::class)->profile('octo');

        Http::assertNotSent(fn (Request $request): bool => $request->hasHeader('Authorization'));
    }

    /**
     * @param  list<array<string, mixed>>  $repositories
     */
    private function fakeGitHub(array $repositories): void
    {
        Http::fake([
            'api.github.com/users/octo/repos*' => Http::response($repositories),
            'api.github.com/users/octo' => Http::response($this->user()),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function user(): array
    {
        return [
            'login' => 'octo',
            'name' => 'Octo Cat',
            'html_url' => 'https://github.com/octo',
            'public_repos' => 1,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function repository(string $name, int $stars = 0, bool $fork = false, bool $archived = false, ?string $description = 'default'): array
    {
        return [
            'name' => $name,
            'description' => $description === 'default' ? "About {$name}" : $description,
            'language' => 'Dart',
            'stargazers_count' => $stars,
            'html_url' => "https://github.com/octo/{$name}",
            'fork' => $fork,
            'archived' => $archived,
            'pushed_at' => '2026-01-01T00:00:00Z',
        ];
    }
}
