<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;

    protected $casts = [
        'expected_start_date' => 'datetime',
        'expected_end_date' => 'datetime',
    ];
    protected $guarded = false;

    public function sectorInstitutionPrograms()
    {
        return $this->hasMany(SectorInstitutionProgram::class);
    }

    // helper relations
    public function sectors()
    {
        return $this->hasManyThrough(
            Sector::class,
            SectorInstitutionProgram::class,
            'program_id',
            'id',
            'id',
            'sector_id'
        );
    }

    public function institutions()
    {
        return $this->hasManyThrough(
            Institution::class,
            SectorInstitutionProgram::class,
            'program_id',
            'id',
            'id',
            'institution_id'
        );
    }


    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }


    protected static function boot()
    {
        parent::boot();

        if (auth()->check()) {
            static::creating(function ($model) {
                $model->created_by = auth()->user()->id;
            });
        }
    }
}
