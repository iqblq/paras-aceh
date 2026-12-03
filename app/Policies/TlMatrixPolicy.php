<?php

namespace App\Policies;

use App\Models\TlMatrix;
use App\Models\User;

class TlMatrixPolicy
{


    /**
     * Melihat daftar MTL
     */
    public function viewAny(User $user): bool
    {

        return true;

    }

    /**
 * Melihat detail MTL
 */
public function view(
    User $user,
    TlMatrix $tlMatrix
): bool
{


    /*
    |--------------------------------------------------------------------------
    | User dengan hak lihat semua MTL
    |--------------------------------------------------------------------------
    */

    if($user->canViewAllMtl()){

        return true;

    }



    /*
    |--------------------------------------------------------------------------
    | Pembuat MTL boleh melihat MTL yang dibuatnya
    |--------------------------------------------------------------------------
    */

    if(
        $tlMatrix->created_by === $user->id
    ){

        return true;

    }



    /*
    |--------------------------------------------------------------------------
    | User yang mendapat assignment boleh melihat
    |--------------------------------------------------------------------------
    */

    $jabatanIds = collect([

        $user->jabatan_id

    ]);



    $jabatanTambahan = $user
        ->jabatanTambahan()
        ->pluck('jabatan_id');



    $jabatanIds = $jabatanIds
        ->merge($jabatanTambahan);



    return $tlMatrix
        ->assignments()
        ->whereIn(
            'target_jabatan_id',
            $jabatanIds
        )
        ->exists();


}

    /**
     * Membuat MTL
     */
    public function create(User $user): bool
{

    return $user->canCreateMtl();

}




    /**
     * Update MTL
     */
    public function update(
    User $user,
    TlMatrix $tlMatrix
): bool
{

    return $user->canManageMtl();

}




    /**
     * Delete MTL
     */
    public function delete(
    User $user,
    TlMatrix $tlMatrix
): bool
{

    return $user->canManageMtl();

}





    public function restore(
    User $user,
    TlMatrix $tlMatrix
): bool
{

    return $user->canManageMtl();

}




   public function forceDelete(
    User $user,
    TlMatrix $tlMatrix
): bool
{

    return $user->canManageMtl();

}

}