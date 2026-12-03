<?php

namespace App\Services;

use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Support\Collection;

class MenuService
{
    /**
     * Resolusi akses menu untuk user.
     *
     * Untuk user biasa: cari entri (jabatan_id=user.jabatan_id, unit_id=0)
     * Untuk Pelaksana (punya unit_id): cari entri (jabatan_id=user.jabatan_id, unit_id=user.unit_id)
     *   TIDAK otomatis mewarisi dari Kepala Seksinya — harus dikonfigurasi terpisah.
     */
    public function canAccess(User $user, MenuItem $menu): bool
{

    // Menu nonaktif tidak tampil di sidebar
    if (!$menu->is_active) {
        return false;
    }


    // Menu dalam status Progress tidak bisa diakses siapapun
    if ($menu->status === 'progress') {
        return false;
    }

        if (! $this->passesRoleCheck($user, $menu)) {
            return false;
        }

        // User override
        $override = $menu->userAccess->firstWhere('user_id', $user->id);
        if ($override !== null) {
            return $override->can_access;
        }

        if ($menu->is_public) {
            return true;
        }

        // ==========================================
// KHUSUS MODUL MTL
// akses berdasarkan permission jabatan
// ==========================================

if (
    in_array($menu->key, [
        'mtl.manage',
        'mtl.my-task',
        'mtl.monitoring'
    ])
) {


    $permission = $user->mtlPermission();


    if (!$permission) {
        return false;
    }



    return match ($menu->key) {


        'mtl.manage'
            =>
            $permission->can_create
            ||
            $permission->can_assign,



        'mtl.my-task'
            =>
            true,



        'mtl.monitoring'
        =>
        $permission->can_view_all,


        default
            =>
            false,

    };


}


// aturan menu normal tetap jalan
if ($menu->jabatanAccess->isEmpty()) {

    return $menu->required_role !== null;

}

        return $this->findJabatanEntry($menu, $user) !== null;
    }

    public function getAccessLevel(User $user, MenuItem $menu): ?string
    {
        if (! $menu->has_access_level) {
            return null;
        }

        $override = $menu->userAccess->firstWhere('user_id', $user->id);
        if ($override && $override->can_access) {
            return $override->access_level;
        }

        return $this->findJabatanEntry($menu, $user)?->access_level;
    }

    /** Cari entri jabatan yang cocok dengan user (mempertimbangkan unit_id untuk Pelaksana) */
    private function findJabatanEntry(MenuItem $menu, User $user)
    {
        $isPelaksana = $user->jabatan && str_contains($user->jabatan->nama, 'Pelaksana');

        if ($isPelaksana && $user->unit_id) {
            // Pelaksana: cari entri khusus (jabatan_id=Pelaksana, unit_id=unit_user)
            return $menu->jabatanAccess->first(
                fn ($a) => $a->jabatan_id == $user->jabatan_id && $a->unit_id == $user->unit_id
            );
        }

        // Jabatan non-Pelaksana: cari entri dengan unit_id=0
        return $menu->jabatanAccess->first(
            fn ($a) => $a->jabatan_id == $user->jabatan_id && $a->unit_id == 0
        );
    }

    public function accessibleMenus(User $user): Collection
{
    $roots = MenuItem::with([
            'children.jabatanAccess',
            'children.userAccess',
            'jabatanAccess',
            'userAccess'
        ])
        ->whereNull('parent_id')
        ->where('is_active', true)
        ->orderBy('urutan')
        ->get();


    return $roots->filter(function (MenuItem $menu) use ($user) {

        if ($menu->route_name === null) {

            return $menu->children
                ->contains(fn ($c) => $this->canAccess($user, $c));

        }


        return $this->canAccess($user, $menu);

    })->values();
}

    private function passesRoleCheck(User $user, MenuItem $menu): bool
    {
        return match ($menu->required_role) {
            'superadmin' => $user->isSuperadmin(),
            'any_admin'  => $user->isAdmin(),
            default      => true,
        };
    }
}
