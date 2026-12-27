<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\Frontend\RobotsTxtService;
use Illuminate\Http\Response;

class RobotsController extends Controller
{
    public function __invoke(RobotsTxtService $robotsTxtService): Response
    {
        return response($robotsTxtService->render(), 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
