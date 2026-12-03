<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Servis;
use App\Services\PenerimaanServisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class ResetPasswordPelangganController extends Controller
{
    public function __construct(
        private readonly PenerimaanServisService $penerimaanService,
    ) {}

    public function __invoke(Servis $servis): RedirectResponse
    {
        Gate::authorize('kelolaAdmin', $servis);

        $temporaryPassword = $this->penerimaanService->resetPelangganTemporaryPassword($servis);

        return redirect()
            ->route('admin.servis.struk-awal', $servis)
            ->with('status', 'Password sementara baru berhasil dibuat untuk pelanggan.')
            ->with('temporary_password_once', $temporaryPassword);
    }
}
