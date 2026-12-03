<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Superadmin melewati semua pengecekan policy.
     */
    public function before(User $auth, string $ability): ?bool
    {
        if ($auth->isSuperadmin()) {
            return true;
        }

        return null;
    }

    /** Bisa lihat daftar user → admin manapun */
    public function viewAny(User $auth): bool
    {
        return $auth->isAdmin();
    }

    /** Bisa lihat detail user → admin yang punya scope ke user tersebut */
    public function view(User $auth, User $target): bool
    {
        return $auth->canManageUser($target);
    }

    /** Bisa tambah user → admin manapun */
    public function create(User $auth): bool
    {
        return $auth->isAdmin();
    }

    /** Bisa edit user → admin yang punya scope ke user tersebut */
    public function update(User $auth, User $target): bool
    {
        // Admin tidak bisa edit sesama admin lain (kecuali Superadmin via before())
        if ($target->isAdmin() && ! $auth->isSuperadmin()) {
            return false;
        }

        return $auth->canManageUser($target);
    }

    /** Bisa hapus user → admin yang punya scope, tidak bisa hapus diri sendiri */
    public function delete(User $auth, User $target): bool
    {
        if ($auth->id === $target->id) {
            return false;
        }

        // Admin biasa tidak bisa hapus admin lain
        if ($target->isAdmin()) {
            return false;
        }

        return $auth->canManageUser($target);
    }

    /**
     * Bisa assign role admin ke user.
     *
     * Aturan:
     * - Superadmin → bisa assign role apapun ke siapapun (via before())
     * - Admin Kanwil → hanya bisa assign admin_kppn ke ASN di KPPN lingkupnya
     * - Admin KPPN → tidak bisa assign role apapun
     */
    public function assignAdminRole(User $auth, User $target, string $role): bool
    {
        // Sekretaris tidak boleh punya role admin
        if ($target->isSekretaris()) {
            return false;
        }

        // Target yang sudah punya role admin tidak bisa ditambah lagi
        if ($target->isAdmin()) {
            return false;
        }

        if ($auth->isAdminKanwil()) {
            // Admin Kanwil hanya bisa assign admin_kppn
            if ($role !== 'admin_kppn') {
                return false;
            }
            // Target harus ASN dari KPPN di lingkup kanwil ini (bukan ASN kanwil itu sendiri)
            if (! $target->kppn_id) {
                return false;
            }
            return $target->kppn?->kanwil_id === $auth->kanwil_id;
        }

        return false;
    }

    /**
     * Bisa cabut role admin dari user.
     *
     * - Superadmin → bisa cabut role siapapun (via before())
     * - Admin Kanwil → bisa cabut admin_kppn di lingkupnya
     * - Admin KPPN → tidak bisa
     */
    public function revokeAdminRole(User $auth, User $target): bool
    {
        if (! $target->isAdmin()) {
            return false;
        }

        if ($auth->isAdminKanwil()) {
            if (! $target->isAdminKppn()) {
                return false;
            }
            return $target->kppn?->kanwil_id === $auth->kanwil_id;
        }

        return false;
    }
}
