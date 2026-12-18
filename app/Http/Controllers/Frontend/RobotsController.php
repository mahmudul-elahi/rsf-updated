<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

/**
 * Tells crawlers what they may read. The live site welcomes search engines and AI assistants;
 * any other copy, such as a local or staging one, asks every crawler to stay away.
 */
class RobotsController extends Controller
{
    /**
     * AI crawlers named so it is clear they may read and cite the site. A crawler that finds its
     * own name follows only that group, so the group repeats the private paths.
     */
    public const AI_CRAWLERS = [
        'GPTBot', 'OAI-SearchBot', 'ChatGPT-User',
        'ClaudeBot', 'Claude-SearchBot', 'Claude-User',
        'PerplexityBot', 'Perplexity-User',
        'Google-Extended', 'Applebot-Extended', 'Bingbot', 'CCBot', 'meta-externalagent',
    ];

    public const PRIVATE_PATHS = ['/admin/', '/login', '/forgot-password', '/reset-password/', '/up'];

    public function __invoke(): Response
    {
        $lines = app()->isProduction() ? $this->liveRules() : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    /**
     * @return array<int, string>
     */
    private function liveRules(): array
    {
        $rules = ['Allow: /', ...array_map(fn (string $path): string => "Disallow: {$path}", self::PRIVATE_PATHS)];

        return [
            'User-agent: *',
            ...$rules,
            '',
            '# Search engines and AI assistants are welcome to read, summarise and cite the public pages',
            ...array_map(fn (string $crawler): string => "User-agent: {$crawler}", self::AI_CRAWLERS),
            ...$rules,
            '',
            'Sitemap: '.route('sitemap'),
            '# A plain summary of the company and its pages for AI assistants: '.route('llms'),
        ];
    }
}
