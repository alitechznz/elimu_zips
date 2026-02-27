<?php

namespace App\Models;

use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConceptNoteFinanceArrangement extends Model
{
    use HasFactory;
    use Loggable;

    protected $table = 'concept_note_finance_arrangement';
    // protected $guarded = false;
    protected $fillable = [
        'concept_note_id',
        'financing_modality',
        'gfs_code',
        'total_project_cost',
        'tentative_financing_arrangement',
        'currency_type',
    ];

    public function project()
    {
        return $this->belongsTo(ConceptNote::class, 'concept_note_id');
    }

}
