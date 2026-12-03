<?php

namespace App\Auth;

use App\Models\User;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;

class NipUsernameUserProvider extends EloquentUserProvider
{
    /**
     * NIP = 18 digit angka → cari ASN
     * Selain itu → cari Sekretaris by username
     */
    public function retrieveByCredentials(array $credentials): ?Authenticatable
    {
        $identifier = $credentials['identifier'] ?? '';

        $query = User::query()->where('status', 'active');

        if (preg_match('/^\d{18}$/', $identifier)) {
            $query->where('tipe', 'asn')->where('nip', $identifier);
        } else {
            $query->where('tipe', 'sekretaris')->where('username', $identifier);
        }

        return $query->first();
    }

    public function validateCredentials(Authenticatable $user, array $credentials): bool
    {
        return $this->hasher->check($credentials['password'], $user->getAuthPassword());
    }
}
