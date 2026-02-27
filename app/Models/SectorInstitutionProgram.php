<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SectorInstitutionProgram extends Model
{
    use HasFactory;
        protected $guarded = false;
    protected $table = 'sector_institution_programs';



    public function sector()
    {
        return $this->belongsTo(Sector::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function ministry()
    {
        return $this->belongsTo(Ministry::class);
    }

    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }
}
