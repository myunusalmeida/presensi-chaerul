<?php

namespace App\Http\Controllers;

use App\Services\QrTokenService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class QrDisplayController extends Controller
{
    public function __construct(private QrTokenService $qrToken) {}

    public function display(): View
    {
        return view('pages.qr-display');
    }

    public function token(): JsonResponse
    {
        return response()->json([
            'token'             => $this->qrToken->currentToken(),
            'seconds_remaining' => $this->qrToken->secondsRemaining(),
        ]);
    }
}
