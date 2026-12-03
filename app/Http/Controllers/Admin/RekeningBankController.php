<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRekeningBankRequest;
use App\Http\Requests\Admin\UpdateRekeningBankRequest;
use App\Models\RekeningBank;
use Illuminate\Http\RedirectResponse;

class RekeningBankController extends Controller
{
    public function store(StoreRekeningBankRequest $request): RedirectResponse
    {
        RekeningBank::query()->create([
            ...$request->validated(),
            'updated_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.pengaturan-pembayaran.index')
            ->with('status', 'Rekening bank berhasil ditambahkan.');
    }

    public function update(UpdateRekeningBankRequest $request, RekeningBank $rekeningBank): RedirectResponse
    {
        $rekeningBank->update([
            ...$request->validated(),
            'updated_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.pengaturan-pembayaran.index')
            ->with('status', 'Rekening bank berhasil diperbarui.');
    }

    public function destroy(RekeningBank $rekeningBank): RedirectResponse
    {
        $rekeningBank->delete();

        return redirect()
            ->route('admin.pengaturan-pembayaran.index')
            ->with('status', 'Rekening bank berhasil dihapus.');
    }
}
