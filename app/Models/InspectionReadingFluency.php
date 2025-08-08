<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectionReadingFluency extends Model
{
    
    protected $table = 'new_osdms_mbs_school_inspection_readingfluency';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'inspection_id', 'type', 'boys_marks', 'girls_marks', 'transgender_marks', 'cwsn_marks'
    ];
}
