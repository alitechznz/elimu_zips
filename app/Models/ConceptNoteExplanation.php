<?php

namespace App\Models;

use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConceptNoteExplanation extends Model
{
    use HasFactory;
    use Loggable;

    protected $table = 'concept_note_explanations';
    protected $guarded = false;
}
