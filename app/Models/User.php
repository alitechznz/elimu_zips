<?php

namespace App\Models;

use App\Models\DepartmentUser;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, Loggable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_image',
        'password_expires_at',
        'status',
        'type',
        'type_id',
        'phone_number',
        'institution_id',
        'user_active_session',
        'login_attempts',
        'login_blocked_until',
        'payroll',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password_expires_at' => 'datetime',
        'login_blocked_until' => 'datetime',
    ];

    /**
     * Check if temporary password has expired
     */
    public function isPasswordExpired()
    {
        if (!$this->password_expires_at) {
            return false;
        }
        return now()->isAfter($this->password_expires_at);
    }
    /**
     * Check if user account is currently locked from login
     */
    public function isLoginBlocked()
    {
        return $this->login_blocked_until && now()->isBefore($this->login_blocked_until);
    }

    /**
     * Get remaining block time in minutes
     */
    public function getRemainingBlockTime()
    {
        if (!$this->isLoginBlocked()) {
            return 0;
        }
        return ceil($this->login_blocked_until->diffInSeconds(now()) / 60);
    }

    /**
     * Increment login attempts
     */
    public function incrementLoginAttempts()
    {
        $this->increment('login_attempts');
    }

    /**
     * Reset login attempts to 0
     */
    public function resetLoginAttempts()
    {
        $this->update([
            'login_attempts' => 0,
            'login_blocked_until' => null,
        ]);
    }

    /**
     * Block user login for specified minutes
     */
    public function blockLogin($minutes = 30)
    {
        $this->update([
            'login_blocked_until' => now()->addMinutes($minutes),
        ]);
    }

    /**
     * Unblock user login
     */
    public function unblockLogin()
    {
        $this->update([
            'login_attempts' => 0,
            'login_blocked_until' => null,
        ]);
    }
    /**
     * Check if password is temporary (not yet confirmed by user)
     */
    public function hasTemporaryPassword()
    {
        return $this->password_expires_at && !$this->isPasswordExpired();
    }

    public function institution()
    {
        return $this->belongsTo(Institution::class, 'institution_id');
    }

    public function departmentUser()
    {
        return $this->hasOne(DepartmentUser::class);
    }
    public function unitUser()
    {
        return $this->hasOne(UnitUser::class);
    }
    public function municipalUser()
    {
        return $this->hasOne(MunicipalUser::class);
    }
    public function rdcUser()
    {
        return $this->hasOne(RDCUser::class);
    }

    public function userFeedbacks()
    {
        return $this->hasMany(DecisionFlow::class, 'user_id');
    }
    public function projectQuestion()
    {
        return $this->hasOne(ProjectQuestion::class);
    }



    // public function roles()
    // {
    //     return $this->belongsToMany(Role::class);
    // }

    public function handoversAssigned()
    {
        return $this->hasMany(Handover::class, 'from_user_id');
    }

    public function handoversReceived()
    {
        return $this->hasMany(Handover::class, 'to_user_id');
    }

    public function getInstitutionNameAttribute()
    {
        switch ($this->type) {
            case 'Ministry':
                return optional(\App\Models\MinistryUser::find($this->type_id))->ministry->name ?? 'Unknown Ministry';
            case 'Institution':
                return optional(\App\Models\InstitutionUser::find($this->type_id))->institution->name ?? 'Unknown Institution';
            case 'Department':
                return optional(\App\Models\DepartmentUser::find($this->type_id))->department->name ?? 'Unknown Department';
            case 'Municipal':
                return optional(\App\Models\MunicipalUser::find($this->type_id))->municipal->name ?? 'Unknown Municipal';
            case 'RDC':
                return optional(\App\Models\RDCUser::find($this->type_id))->region->name ?? 'Unknown Region';
            default:
                return 'Unknown Type';
        }
    }

    public function getFullNameAttribute()
    {
        switch ($this->type) {
            case 'Ministry':
                return optional(\App\Models\MinistryUser::find($this->type_id))->full_name ?? 'Unknown User';
            case 'Institution':
                return optional(\App\Models\InstitutionUser::find($this->type_id))->full_name ?? 'Unknown User';
            case 'Department':
                return optional(\App\Models\DepartmentUser::find($this->type_id))->full_name ?? 'Unknown User';
            case 'Municipal':
                return optional(\App\Models\MunicipalUser::find($this->type_id))->full_name ?? 'Unknown User';
            case 'RDC':
                return optional(\App\Models\RDCUser::find($this->type_id))->full_name ?? 'Unknown User';
            default:
                return 'Unknown User';
        }
    }
}
