<?php

namespace App\Models;

use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Institution;

class Sector extends Model
{
    use HasFactory;
    use Loggable;

    protected $fillable = [
        'name',
        'ministry_id',
        'status',
    ];

    public function ministry()
    {
        return $this->belongsTo(Ministry::class, 'ministry_id');
    }

    public function responsibleUser()
    {
        return $this->belongsTo(Ministry::class, 'ministry_id');
    }

    public function institutions()
    {
        return $this->belongsToMany(Institution::class, 'institution_sector')
            ->withTimestamps();
    }


}
