<?php

namespace App\Http\Controllers;

use App\Models\Servis;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ServisFotoDiagnosaController extends Controller
{
    public function __invoke(Servis $servis, int $index): StreamedResponse
    {
        Gate::authorize('view', $servis);

        $paths = $servis->foto_diagnosa_paths ?? [];
        $path = $paths[$index] ?? null;

        if (! is_string($path) || ! Storage::disk('local')->exists($path)) {
            abort(404);
        }

        return Storage::disk('local')->response($path);
    }
}
