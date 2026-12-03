<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpsertAlamatLandingRequest;
use App\Http\Requests\Admin\UpsertKontakLandingRequest;
use App\Http\Requests\Admin\UpsertOperasionalLandingRequest;
use App\Models\LandingFaq;
use App\Models\PengaturanLandingPage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengaturanLandingPageController extends Controller
{
    private const HARI_OPTIONS = [
        'Senin',
        'Selasa',
        'Rabu',
        'Kamis',
        'Jumat',
        'Sabtu',
        'Minggu',
    ];

    public function index(): View
    {
        return view('admin.pengaturan-landing.index', [
            'faqs' => LandingFaq::query()->orderBy('id')->get(),
            'landing' => PengaturanLandingPage::query()->first(),
            'hariOptions' => self::HARI_OPTIONS,
        ]);
    }

    public function upsertKontak(UpsertKontakLandingRequest $request): RedirectResponse
    {
        return $this->upsertSection(
            $request->validated(),
            $request->user()->id,
            'Pengaturan kontak berhasil disimpan.',
        );
    }

    public function destroyKontak(Request $request): RedirectResponse
    {
        return $this->upsertSection(
            [
                'instagram_url' => null,
                'tiktok_url' => null,
                'whatsapp_url' => null,
                'nomor_telepon' => null,
            ],
            $request->user()->id,
            'Pengaturan kontak berhasil dihapus.',
        );
    }

    public function upsertAlamat(UpsertAlamatLandingRequest $request): RedirectResponse
    {
        return $this->upsertSection(
            $request->validated(),
            $request->user()->id,
            'Alamat workshop berhasil disimpan.',
        );
    }

    public function destroyAlamat(Request $request): RedirectResponse
    {
        return $this->upsertSection(
            ['alamat_workshop' => null],
            $request->user()->id,
            'Alamat workshop berhasil dihapus.',
        );
    }

    public function upsertOperasional(UpsertOperasionalLandingRequest $request): RedirectResponse
    {
        return $this->upsertSection(
            $request->validated(),
            $request->user()->id,
            'Waktu operasional berhasil disimpan.',
        );
    }

    public function destroyOperasional(Request $request): RedirectResponse
    {
        return $this->upsertSection(
            [
                'hari_buka' => null,
                'jam_buka' => null,
                'hari_tutup' => null,
                'jam_tutup' => null,
            ],
            $request->user()->id,
            'Waktu operasional berhasil dihapus.',
        );
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function upsertSection(array $attributes, int $userId, string $message): RedirectResponse
    {
        $landing = PengaturanLandingPage::query()->firstOrNew([]);
        $landing->fill([
            ...$attributes,
            'updated_by' => $userId,
        ]);
        $landing->save();

        return redirect()
            ->route('admin.pengaturan-landing.index')
            ->with('status', $message);
    }
}
