<?php

namespace App\Http\Controllers;

use App\Models\LaporanKerusakan;
use App\Models\Servis;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ServisFotoKerusakanController extends Controller
{
    public function __invoke(Servis $servis, LaporanKerusakan $laporan): StreamedResponse
    {
        Gate::authorize('view', $servis);

        if ($laporan->servis_id !== $servis->id) {
            abort(404);
        }

        $user = Auth::user();
        if ($user->hasRole('pelanggan') && ! $user->hasRole('admin')) {
            abort(403);
        }

        if ($user->hasRole('teknisi') && ! $user->hasRole('admin') && $laporan->teknisi_id !== $user->id) {
            abort(403);
        }

        if (! $laporan->foto_path || ! Storage::disk('local')->exists($laporan->foto_path)) {
            abort(404);
        }

        return Storage::disk('local')->response($laporan->foto_path);
    }
}
