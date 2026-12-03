<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePengaturanPersentaseRequest;
use App\Models\PengaturanPersentase;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PengaturanPersentaseController extends Controller
{
    public function index(): View
    {
        $pengaturan = PengaturanPersentase::query()->firstOrCreate([], [
            'persentase_jasa' => 35,
            'komisi_teknisi' => 75,
            'komisi_layanan' => 25,
            'kr_teknisi' => 20,
            'kr_layanan' => 80,
            'kb_teknisi' => 50,
            'kb_layanan' => 50,
            'kk_teknisi' => 0,
            'kk_layanan' => 100,
        ]);

        return view('admin.pengaturan.index', [
            'pengaturan' => $pengaturan,
        ]);
    }

    public function update(UpdatePengaturanPersentaseRequest $request): RedirectResponse
    {
        $pengaturan = PengaturanPersentase::query()->firstOrCreate([]);

        $pengaturan->update([
            ...$request->validated(),
            'updated_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.pengaturan.index')
            ->with('status', 'Pengaturan persentase berhasil disimpan. Berlaku untuk servis baru.');
    }
}
