<?php

namespace App\Http\Controllers\Frontend;

use App\Actions\Backend\NotifySearchEngines;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

/**
 * Serves the IndexNow key file, which proves to the search engines that the site owns the key.
 */
class IndexNowKeyController extends Controller
{
    public function __invoke(string $indexNowKey): Response
    {
        abort_unless(NotifySearchEngines::isEnabled() && hash_equals((string) config('services.indexnow.key'), $indexNowKey), 404);

        return response($indexNowKey, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
