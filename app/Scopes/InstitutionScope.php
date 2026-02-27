<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use App\Models\Institution;

class InstitutionScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        $user = auth()->user();

        if (!$user) return;

        $institution = Institution::find($user->institution_id);

        // Super institution / ministry – load all
        if ($user->institution_id == 1 || optional($institution)->ministry_id == 1) {
            return;
        }

         // Full access roles or permissions
        if ($user->hasAnyRole(['ES', 'Chairman ZPC', 'M&E Commissioner']) || $user->hasPermissionTo('all concept note')) {
            return; // aone zote
        }

        // Default – only user's institution
        $builder->whereHas('user', function ($q) use ($user) {
            $q->where('institution_id', $user->institution_id);
        });

        if ($model instanceof \App\Models\ConceptNote) {
            $userInstitution = Institution::find($user->institution_id);
            if (!$userInstitution) return;

            if ($user->hasAnyRole(['DPPR', 'PS', 'Minister'])){
                $institutionIds = Institution::where('ministry_id', $userInstitution->ministry_id)->pluck('id');

                if (!$institutionIds->contains($userInstitution->id)) {
                    $institutionIds->push($userInstitution->id);
                }

                $builder->whereIn('organization_name', $institutionIds);
                return;
            }

            $builder->where('organization_name', $user->institution_id);
            return;
        }
    }
}
