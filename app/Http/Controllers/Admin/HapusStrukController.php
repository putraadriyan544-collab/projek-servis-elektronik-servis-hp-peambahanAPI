<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HapusStrukRequest;
use App\Models\Servis;
use App\Services\DiagnosaServisService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class HapusStrukController extends Controller
{
    public function __construct(
        private readonly DiagnosaServisService $diagnosaService,
    ) {}

    public function destroy(HapusStrukRequest $request, Servis $servis): RedirectResponse
    {
        Gate::authorize('softDeleteStruk', $servis);

        try {
            $this->diagnosaService->hapusStruk(
                $servis,
                $request->user(),
                $request->validated('alasan_hapus'),
            );
        } catch (DomainException $e) {
            return redirect()
                ->route('admin.servis.index')
                ->withErrors(['servis' => $e->getMessage()]);
        }

        return redirect()
            ->route('admin.servis.index')
            ->with('status', 'Struk servis berhasil dihapus.');
    }
}
