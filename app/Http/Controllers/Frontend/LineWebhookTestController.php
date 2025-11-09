<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LineWebhookTestController extends Controller
{
    /**
     * Simple webhook endpoint that always returns 200 OK
     * Use this for initial LINE webhook verification
     */
    public function webhook(Request $request)
    {
        Log::info('LINE Webhook Test - Request received:', [
            'method' => $request->method(),
            'headers' => $request->headers->all(),
            'body' => $request->getContent(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        // Always return 200 OK for LINE Platform
        return response('OK', 200);
    }
}
