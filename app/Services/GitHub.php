<?php

namespace App\Services;

use Carbon\CarbonInterface;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Reads a public GitHub profile and its showcase repositories.
 *
 * The result is cached and refreshed every few hours after the response has
 * been sent, so visitors rarely wait for GitHub. When GitHub can't be reached
 * or the rate limit is used up, the last good result keeps showing (or the
 * page renders without it) and GitHub is left alone for a while.
 */
class GitHub
{
    /**
     * How long a fetched profile counts as fresh.
     */
    private const FRESH_FOR_HOURS = 6;

    /**
     * How long an old profile may still be shown while GitHub is unavailable.
     */
    private const KEEP_FOR_DAYS = 7;

    /**
     * Get a user's public profile and the repositories worth showing.
     *
     * @return array{
     *     login: string,
     *     name: ?string,
     *     url: string,
     *     public_repos: int,
     *     repositories: list<array{name: string, description: string, language: ?string, stars: int, url: string}>
     * }|null
     */
    public function profile(string $username): ?array
    {
        $cached = Cache::get($this->profileKey($username));

        if ($cached === null) {
            return $this->refresh($username);
        }

        $isStale = $cached['fetched_at'] < now()->subHours(self::FRESH_FOR_HOURS)->getTimestamp();

        if ($isStale && ! Cache::has($this->pausedKey($username))) {
            defer(fn () => $this->refresh($username), "github.{$username}.refresh");
        }

        return $cached['profile'];
    }

    /**
     * Fetch the profile from GitHub and cache it, or pause requests when GitHub fails.
     *
     * @return array{login: string, name: ?string, url: string, public_repos: int, repositories: list<array{name: string, description: string, language: ?string, stars: int, url: string}>}|null
     */
    private function refresh(string $username): ?array
    {
        if (Cache::has($this->pausedKey($username))) {
            return null;
        }

        try {
            $profile = $this->fetchProfile($username);
        } catch (ConnectionException|RequestException $exception) {
            report($exception);

            Cache::put($this->pausedKey($username), true, $this->retryAfter($exception));

            return null;
        }

        Cache::put(
            $this->profileKey($username),
            ['fetched_at' => now()->getTimestamp(), 'profile' => $profile],
            now()->addDays(self::KEEP_FOR_DAYS),
        );

        return $profile;
    }

    /**
     * @return array{login: string, name: ?string, url: string, public_repos: int, repositories: list<array{name: string, description: string, language: ?string, stars: int, url: string}>}
     */
    private function fetchProfile(string $username): array
    {
        $user = $this->request()->get("users/{$username}")->throw()->json();

        $repositories = $this->request()
            ->get("users/{$username}/repos", ['type' => 'owner', 'sort' => 'pushed', 'per_page' => 100])
            ->throw()
            ->collect()
            ->filter(fn (array $repository): bool => ! $repository['fork']
                && ! $repository['archived']
                && filled($repository['description']))
            ->sortByDesc(fn (array $repository): array => [$repository['stargazers_count'], $repository['pushed_at']])
            ->take(6)
            ->map(fn (array $repository): array => [
                'name' => $repository['name'],
                'description' => $repository['description'],
                'language' => $repository['language'],
                'stars' => $repository['stargazers_count'],
                'url' => $repository['html_url'],
            ])
            ->values()
            ->all();

        return [
            'login' => $user['login'],
            'name' => $user['name'],
            'url' => $user['html_url'],
            'public_repos' => $user['public_repos'],
            'repositories' => $repositories,
        ];
    }

    private function request(): PendingRequest
    {
        return Http::baseUrl('https://api.github.com')
            ->acceptJson()
            ->withHeaders(['X-GitHub-Api-Version' => '2022-11-28'])
            ->connectTimeout(2)
            ->timeout(4)
            ->when(config('services.github.token'), fn (PendingRequest $request, string $token) => $request->withToken($token));
    }

    /**
     * Wait as long as GitHub asks when it is rate limiting, and a few minutes after any other failure.
     */
    private function retryAfter(ConnectionException|RequestException $exception): CarbonInterface
    {
        $response = $exception instanceof RequestException ? $exception->response : null;
        $retryAfter = $response?->header('Retry-After');
        $resetsAt = $response?->header('X-RateLimit-Reset');

        $resumeAt = match (true) {
            is_numeric($retryAfter) => now()->addSeconds((int) $retryAfter),
            $response?->header('X-RateLimit-Remaining') === '0' && is_numeric($resetsAt) => now()->setTimestamp((int) $resetsAt),
            default => now()->addMinutes(10),
        };

        return $resumeAt->min(now()->addHour())->max(now()->addMinute());
    }

    private function profileKey(string $username): string
    {
        return "github.{$username}.snapshot";
    }

    private function pausedKey(string $username): string
    {
        return "github.{$username}.paused";
    }
}
