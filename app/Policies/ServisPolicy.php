<?php

namespace App\Policies;

use App\Enums\StatusPembayaran;
use App\Enums\TahapServis;
use App\Models\Servis;
use App\Models\User;

class ServisPolicy
{
    public function view(User $user, Servis $servis): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('teknisi')) {
            return $servis->teknisi_id === $user->id;
        }

        if ($user->hasRole('pelanggan')) {
            return $servis->pelanggan_id === $user->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function softDeleteStruk(User $user, Servis $servis): bool
    {
        if (! $user->hasRole('admin') || $servis->tahap !== TahapServis::Diagnosa || $servis->sedang_part_tambahan) {
            return false;
        }

        if ($servis->pengajuanPartTambahans()->exists()) {
            return false;
        }

        return ! $servis->tahapLogs()->where('ke_tahap', TahapServis::Persetujuan->value)->exists();
    }

    public function diagnosa(User $user, Servis $servis): bool
    {
        return $user->hasRole('teknisi')
            && $servis->teknisi_id === $user->id
            && $servis->tahap === TahapServis::Diagnosa;
    }

    public function keputusanPelanggan(User $user, Servis $servis): bool
    {
        return $user->hasRole('pelanggan')
            && $servis->pelanggan_id === $user->id
            && $servis->tahap === TahapServis::Persetujuan;
    }

    public function batalPelanggan(User $user, Servis $servis): bool
    {
        return $this->keputusanPelanggan($user, $servis)
            && $servis->status_pembayaran !== StatusPembayaran::Dp;
    }

    public function perbaikan(User $user, Servis $servis): bool
    {
        return $user->hasRole('teknisi')
            && $servis->teknisi_id === $user->id
            && $servis->tahap === TahapServis::Perbaikan;
    }

    public function qc(User $user, Servis $servis): bool
    {
        return $user->hasRole('teknisi')
            && $servis->teknisi_id === $user->id
            && $servis->tahap === TahapServis::Qc;
    }

    public function kelolaAdmin(User $user, Servis $servis): bool
    {
        return $user->hasRole('admin');
    }
}
