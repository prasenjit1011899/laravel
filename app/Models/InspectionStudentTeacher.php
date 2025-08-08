<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectionStudentTeacher extends Model
{
    
    protected $table = 'new_osdms_mbs_school_inspection_studentteacher';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'inspection_id', 'type', 'male_cnt', 'female_cnt', 'transgender_cnt'
    ];
}
