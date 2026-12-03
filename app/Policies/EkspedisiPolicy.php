<?php

namespace App\Policies;

use App\Models\Ekspedisi;
use App\Models\User;

class EkspedisiPolicy
{
    // Boleh menambah ekspedisi? (tidak butuh data tertentu)
    public function create(User $user): bool
    {
        return $user->hasRole('admin', 'staf');
    }

    // Boleh mengubah data INI?
    // Admin: selalu boleh. Staf: hanya kalau statusnya Aktif.
    public function update(User $user, Ekspedisi $ekspedisi): bool
    {
        return $user->hasRole('admin')
            || ($user->hasRole('staf') && $ekspedisi->status === 'Aktif');
    }

    // Boleh menghapus data INI?
    // Hanya admin, dan hanya kalau statusnya sudah Nonaktif.
    public function delete(User $user, Ekspedisi $ekspedisi): bool
    {
        return $user->hasRole('admin') && $ekspedisi->status === 'Nonaktif';
    }

    // Boleh mengubah Kode dan Biaya Kirim data INI?
    public function ubahTarif(User $user, Ekspedisi $ekspedisi): bool
    {
        return $user->hasRole('admin');
    }
}