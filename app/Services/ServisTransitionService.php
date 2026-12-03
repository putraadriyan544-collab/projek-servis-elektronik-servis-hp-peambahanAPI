<?php

namespace App\Services;

use App\Enums\TahapServis;
use App\Models\Servis;
use App\Models\ServisTahapLog;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class ServisTransitionService
{
    /**
     * Satu tempat aturan perpindahan tahap servis yang sah.
     *
     * @var array<string, array<int, string>>
     */
    private const ALLOWED_TRANSITIONS = [
        TahapServis::Diagnosa->value => [
            TahapServis::Persetujuan->value,
            TahapServis::Batal->value,
        ],
        TahapServis::Persetujuan->value => [
            TahapServis::Perbaikan->value,
            TahapServis::Batal->value,
        ],
        TahapServis::Perbaikan->value => [
            TahapServis::Diagnosa->value,
            TahapServis::Qc->value,
            TahapServis::Batal->value,
        ],
        TahapServis::Qc->value => [
            TahapServis::Perbaikan->value,
            TahapServis::Penyerahan->value,
        ],
        TahapServis::Penyerahan->value => [
            TahapServis::Selesai->value,
        ],
        TahapServis::Selesai->value => [],
        TahapServis::Batal->value => [],
    ];

    public function canTransition(TahapServis $dari, TahapServis $ke): bool
    {
        return in_array($ke->value, self::ALLOWED_TRANSITIONS[$dari->value] ?? [], true);
    }

    public function transition(
        Servis $servis,
        TahapServis $keTahap,
        User $actor,
        ?string $catatan = null,
        ?callable $beforeSave = null,
    ): Servis {
        return DB::transaction(function () use ($servis, $keTahap, $actor, $catatan, $beforeSave): Servis {
            /** @var Servis $locked */
            $locked = Servis::query()->whereKey($servis->id)->lockForUpdate()->firstOrFail();
            $dariTahap = $locked->tahap;

            if (! $this->canTransition($dariTahap, $keTahap)) {
                throw new DomainException("Perpindahan tahap dari {$dariTahap->label()} ke {$keTahap->label()} tidak diperbolehkan.");
            }

            if ($beforeSave !== null) {
                $beforeSave($locked);
            }

            $locked->tahap = $keTahap;
            $locked->save();

            ServisTahapLog::create([
                'servis_id' => $locked->id,
                'dari_tahap' => $dariTahap,
                'ke_tahap' => $keTahap,
                'user_id' => $actor->id,
                'catatan' => $catatan,
                'created_at' => now(),
            ]);

            return $locked->fresh();
        });
    }
}
