<?php

namespace App\Http\Controllers\Admin;

use App\Enums\JabatanTeknisi;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAkunRequest;
use App\Http\Requests\Admin\UpdateAkunRequest;
use App\Models\User;
use App\Services\AkunService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AkunController extends Controller
{
    public function __construct(
        private readonly AkunService $akunService,
    ) {}

    public function index(Request $request): View
    {
        $roleFilter = $request->string('role')->toString();

        $akuns = User::query()
            ->with('roles')
            ->whereHas('roles', fn ($q) => $q->whereIn('name', ['teknisi', 'pelanggan']))
            ->when(in_array($roleFilter, ['teknisi', 'pelanggan'], true), function ($query) use ($roleFilter): void {
                $query->whereHas('roles', fn ($q) => $q->where('name', $roleFilter));
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.akun.index', [
            'akuns' => $akuns,
            'roleFilter' => $roleFilter,
            'jabatans' => JabatanTeknisi::cases(),
        ]);
    }

    public function store(StoreAkunRequest $request): RedirectResponse
    {
        $this->akunService->createAccount($request->validated());

        return redirect()
            ->route('admin.akun.index')
            ->with('status', 'Akun berhasil dibuat dengan password sementara.');
    }

    public function update(UpdateAkunRequest $request, User $akun): RedirectResponse
    {
        abort_unless($akun->hasAnyRole(['teknisi', 'pelanggan']), 403);

        $this->akunService->updateAccount($akun, $request->validated());

        return redirect()
            ->route('admin.akun.index')
            ->with('status', 'Data akun berhasil diperbarui.');
    }
}
