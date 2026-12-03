<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTipeHpRequest;
use App\Http\Requests\Admin\UpdateTipeHpRequest;
use App\Models\TipeHp;
use Illuminate\Http\RedirectResponse;

class TipeHpController extends Controller
{
    public function store(StoreTipeHpRequest $request): RedirectResponse
    {
        $tipeHp = TipeHp::create($request->validated());
        $merk = $tipeHp->merk;

        return redirect()
            ->route('admin.kategori-hp.index', ['platform_id' => $merk->platform_id, 'merk_id' => $merk->id])
            ->with('status', 'Tipe HP berhasil ditambahkan.');
    }

    public function update(UpdateTipeHpRequest $request, TipeHp $tipeHp): RedirectResponse
    {
        $tipeHp->update($request->validated());
        $merk = $tipeHp->merk;

        return redirect()
            ->route('admin.kategori-hp.index', ['platform_id' => $merk->platform_id, 'merk_id' => $merk->id])
            ->with('status', 'Tipe HP berhasil diperbarui.');
    }

    public function destroy(TipeHp $tipeHp): RedirectResponse
    {
        $merk = $tipeHp->merk;

        if ($tipeHp->servis()->withTrashed()->exists()) {
            return redirect()
                ->route('admin.kategori-hp.index', ['platform_id' => $merk->platform_id, 'merk_id' => $merk->id])
                ->withErrors(['tipe_hp' => 'Tipe HP tidak dapat dihapus karena sudah digunakan pada data servis.']);
        }

        $tipeHp->delete();

        return redirect()
            ->route('admin.kategori-hp.index', ['platform_id' => $merk->platform_id, 'merk_id' => $merk->id])
            ->with('status', 'Tipe HP berhasil dihapus.');
    }
}
