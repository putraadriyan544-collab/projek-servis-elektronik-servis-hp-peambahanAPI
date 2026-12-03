<?php

namespace App\Http\Controllers;

use App\Models\LandingFaq;
use App\Models\Merk;
use App\Models\PengaturanLandingPage;
use App\Models\Servis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function __invoke(Request $request): View
    {
        $kodeService = strtoupper($request->string('kode_service')->trim()->toString());
        $searched = $request->has('kode_service');
        $hasil = null;

        if ($searched && $kodeService !== '') {
            $throttleKey = 'tracking-search:'.$request->ip();

            if (RateLimiter::tooManyAttempts($throttleKey, 30)) {
                abort(429, 'Terlalu banyak percobaan pencarian. Silakan coba beberapa saat lagi.');
            }

            RateLimiter::hit($throttleKey, 60);

            $servis = Servis::query()
                ->select(['kode_service', 'tahap'])
                ->where('kode_service', $kodeService)
                ->first();

            if ($servis !== null) {
                $hasil = [
                    'kode_service' => $servis->kode_service,
                    'tahap' => $servis->tahap,
                ];
            }
        }

        return view('tracking.index', [
            'kodeService' => $kodeService,
            'searched' => $searched,
            'hasil' => $hasil,
            'merks' => Merk::query()
                ->where('is_active', true)
                ->whereHas('platform', fn ($q) => $q->whereIn('nama', ['Android', 'iOS']))
                ->orderBy('nama')
                ->get(),
            'faqs' => LandingFaq::query()->orderBy('id')->get(),
            'landing' => PengaturanLandingPage::query()->first(),
        ]);
    }
}
