<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\View\LlmsTxt;
use Illuminate\Http\Response;

class LlmsTxtController extends Controller
{
    public function __invoke(): Response
    {
        return response(LlmsTxt::render(), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
