<?php

namespace App\Http\Middleware;

use App\Services\MaxAutoPoster;
use App\Services\ScheduledPostPublisher;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PublishScheduledPosts
{
    public function __construct(
        private readonly ScheduledPostPublisher $scheduledPostPublisher,
        private readonly MaxAutoPoster $maxAutoPoster
    ) {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (
            $request->isMethodCacheable()
            && ! $request->is('notaadmin*')
            && ! $request->is('api/*')
        ) {
            $this->runPublicJob(fn () => $this->scheduledPostPublisher->publishDuePosts());
            $this->runPublicJob(fn () => $this->maxAutoPoster->postLatestIfDue());
        }

        return $next($request);
    }

    private function runPublicJob(callable $job): void
    {
        try {
            $job();
        } catch (\Throwable $e) {
            // Gorod staging can render the public journal before the WordPress database is imported.
            if (\App\Support\SiteContext::isGorod() || \App\Support\SiteContext::isStagingHost()) {
                report($e);

                return;
            }

            throw $e;
        }
    }
}
