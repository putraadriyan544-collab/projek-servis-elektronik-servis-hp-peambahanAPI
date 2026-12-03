<?php

namespace App\Http\Controllers;

use App\Models\PengaturanQris;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class QrisImageController extends Controller
{
    public function __invoke(): StreamedResponse
    {
        $qris = PengaturanQris::query()->first();

        if (! $qris?->qris_path || ! Storage::disk('local')->exists($qris->qris_path)) {
            abort(404);
        }

        return Storage::disk('local')->response($qris->qris_path);
    }
}
