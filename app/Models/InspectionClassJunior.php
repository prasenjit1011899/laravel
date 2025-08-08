<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectionClassJunior extends Model
{
    
    protected $table = 'new_osdms_mbs_school_inspection_classjunior';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'inspection_id', 
        'tlm_materials', 
        'classroom_atmosphere', 
        'teacher_going_children'
    ];
}
