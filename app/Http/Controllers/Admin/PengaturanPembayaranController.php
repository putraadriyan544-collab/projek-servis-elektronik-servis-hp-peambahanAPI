<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpsertQrisRequest;
use App\Models\PengaturanQris;
use App\Models\RekeningBank;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PengaturanPembayaranController extends Controller
{
    public function index(): View
    {
        return view('admin.pengaturan-pembayaran.index', [
            'qris' => PengaturanQris::query()->first(),
            'rekenings' => RekeningBank::query()->orderBy('id')->get(),
        ]);
    }

    public function upsertQris(UpsertQrisRequest $request): RedirectResponse
    {
        $qris = PengaturanQris::query()->firstOrNew([]);

        if ($request->hasFile('qris_image')) {
            if ($qris->qris_path && Storage::disk('local')->exists($qris->qris_path)) {
                Storage::disk('local')->delete($qris->qris_path);
            }

            $qris->qris_path = $request->file('qris_image')->store('metode-pembayaran/qris', 'local');
        }

        $qris->nama_pemilik = $request->validated('nama_pemilik');
        $qris->updated_by = $request->user()->id;
        $qris->save();

        return redirect()
            ->route('admin.pengaturan-pembayaran.index')
            ->with('status', 'Pengaturan QRIS berhasil disimpan.');
    }

    public function destroyQris(): RedirectResponse
    {
        $qris = PengaturanQris::query()->first();

        if ($qris) {
            if ($qris->qris_path && Storage::disk('local')->exists($qris->qris_path)) {
                Storage::disk('local')->delete($qris->qris_path);
            }

            $qris->delete();
        }

        return redirect()
            ->route('admin.pengaturan-pembayaran.index')
            ->with('status', 'Foto QRIS berhasil dihapus.');
    }
}
