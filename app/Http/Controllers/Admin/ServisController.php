<?php

namespace App\Http\Controllers\Admin;

use App\Enums\KategoriServis;
use App\Enums\TahapServis;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreServisRequest;
use App\Models\Platform;
use App\Models\Servis;
use App\Models\User;
use App\Services\PenerimaanServisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServisController extends Controller
{
    public function __construct(
        private readonly PenerimaanServisService $penerimaanService,
    ) {}

    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $tahap = $request->string('tahap')->trim()->toString();

        $servisList = Servis::query()
            ->with(['pelanggan', 'teknisi', 'tipeHp.merk.platform'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('kode_service', 'like', "%{$search}%")
                        ->orWhereHas('pelanggan', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('tipeHp', fn ($q) => $q->where('nama', 'like', "%{$search}%"));
                });
            })
            ->when($tahap !== '' && TahapServis::tryFrom($tahap) !== null, function ($query) use ($tahap): void {
                $query->where('tahap', $tahap);
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $countsByTahap = Servis::query()
            ->selectRaw('tahap, COUNT(*) as total')
            ->groupBy('tahap')
            ->pluck('total', 'tahap');

        $totalSemua = (int) $countsByTahap->sum();

        return view('admin.servis.index', [
            'servisList' => $servisList,
            'search' => $search,
            'tahapFilter' => $tahap,
            'tahaps' => TahapServis::cases(),
            'countsByTahap' => $countsByTahap,
            'totalSemua' => $totalSemua,
        ]);
    }

    public function create(): View
    {
        $platforms = Platform::query()
            ->with([
                'merks' => fn ($q) => $q->where('is_active', true)->orderBy('nama'),
                'merks.tipeHps' => fn ($q) => $q->withCount('spareparts')->orderBy('nama'),
            ])
            ->orderBy('nama')
            ->get();

        $pelanggans = User::role('pelanggan')->active()->orderBy('name')->get(['id', 'name', 'email', 'whatsapp']);
        $teknisis = User::role('teknisi')->active()->orderBy('name')->get(['id', 'name', 'jabatan']);

        return view('admin.servis.create', [
            'platforms' => $platforms,
            'pelanggans' => $pelanggans,
            'teknisis' => $teknisis,
            'kategoris' => KategoriServis::cases(),
        ]);
    }

    public function store(StoreServisRequest $request): RedirectResponse
    {
        $result = $this->penerimaanService->create(
            $request->validated(),
            $request->user(),
            $request->file('foto_awal'),
        );

        $redirect = redirect()
            ->route('admin.servis.struk-awal', $result['servis'])
            ->with('status', 'Penerimaan servis berhasil disimpan.');

        if ($result['temporary_password'] !== null) {
            $redirect->with('temporary_password_once', $result['temporary_password']);
        }

        return $redirect;
    }
}
