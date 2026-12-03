<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreLandingFaqRequest;
use App\Http\Requests\Admin\UpdateLandingFaqRequest;
use App\Models\LandingFaq;
use Illuminate\Http\RedirectResponse;

class LandingFaqController extends Controller
{
    public function store(StoreLandingFaqRequest $request): RedirectResponse
    {
        LandingFaq::query()->create([
            ...$request->validated(),
            'updated_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.pengaturan-landing.index')
            ->with('status', 'Pertanyaan seputar servis berhasil ditambahkan.');
    }

    public function update(UpdateLandingFaqRequest $request, LandingFaq $landingFaq): RedirectResponse
    {
        $landingFaq->update([
            ...$request->validated(),
            'updated_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.pengaturan-landing.index')
            ->with('status', 'Pertanyaan seputar servis berhasil diperbarui.');
    }

    public function destroy(LandingFaq $landingFaq): RedirectResponse
    {
        $landingFaq->delete();

        return redirect()
            ->route('admin.pengaturan-landing.index')
            ->with('status', 'Pertanyaan seputar servis berhasil dihapus.');
    }
}
