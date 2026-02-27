<?php

namespace App\Helpers;

use App\Models\User;

class MinistryHelper
{
    public static function getMinistryId(User $user): ?int {
        if ($user->type === 'Ministry') {
            return $user->type_id;
        }

        if ($user->type === 'Institution') {
            return $user->institutionUser->ministry_id;
        }

        if ($user->type === 'Department') {
            return $user->departmentUser->institution->ministry_id;
        }
        return null;
    }
}
