<?php

namespace App\Actions\Backend;

use Illuminate\Support\Facades\Http;
use Throwable;

use function Illuminate\Support\defer;

/**
 * Tells Bing and the other IndexNow search engines straight away that pages changed, instead of waiting for their next crawl.
 * Bing's index also feeds ChatGPT search and Copilot, so new articles reach AI answers sooner.
 *
 * Addresses collected during a request are sent together once the response has gone out. Works only on the live site with INDEXNOW_KEY set.
 */
class NotifySearchEngines
{
    public const ENDPOINT = 'https://api.indexnow.org/indexnow';

    /**
     * @var array<string, true>
     */
    private array $urls = [];

    public static function isEnabled(): bool
    {
        return app()->isProduction() && filled(config('services.indexnow.key'));
    }

    public function queue(string ...$urls): void
    {
        if (! self::isEnabled()) {
            return;
        }

        foreach ($urls as $url) {
            $this->urls[$url] = true;
        }

        defer(fn () => $this->send(), 'indexnow');
    }

    public function send(): void
    {
        if ($this->urls === []) {
            return;
        }

        $urls = array_keys($this->urls);
        $this->urls = [];
        $key = (string) config('services.indexnow.key');

        try {
            Http::timeout(5)->post(self::ENDPOINT, [
                'host' => parse_url((string) config('app.url'), PHP_URL_HOST),
                'key' => $key,
                'keyLocation' => route('indexnow.key', ['indexNowKey' => $key]),
                'urlList' => $urls,
            ])->throw();
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
