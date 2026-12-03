<?php

namespace App\Policies;

use App\Models\User;
use App\Models\TlAssignment;

class TlAssignmentPolicy
{

    /**
     * User boleh update progress assignment
     */
    public function updateProgress(
        User $user,
        TlAssignment $assignment
    ): bool
    {

        /*
        |--------------------------------------------------------------------------
        | User hanya boleh update assignment
        | yang ditujukan kepada jabatannya
        |--------------------------------------------------------------------------
        */


        $jabatanIds = $user->semuaJabatanIds();


        return $jabatanIds->contains(
            $assignment->target_jabatan_id
        );

    }

}