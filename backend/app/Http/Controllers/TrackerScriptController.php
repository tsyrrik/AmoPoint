<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class TrackerScriptController extends Controller
{
    public function __invoke(): Response
    {
        $path = '/var/www/tracker/tracker.js';

        if (! is_file($path)) {
            throw new NotFoundHttpException('tracker.js not found');
        }

        return response((string) file_get_contents($path), 200, [
            'Content-Type'  => 'application/javascript; charset=utf-8',
            'Cache-Control' => 'public, max-age=300',
        ]);
    }
}
