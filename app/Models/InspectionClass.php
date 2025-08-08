<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectionClass extends Model
{
    
    protected $table = 'new_osdms_mbs_school_inspection_class';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'inspection_id', 
        'medium_id', 
        'class_id', 
        'section_id', 
        'language_id', 
        'subject_id', 
        'teacher_teaching', 
        'create_lesson_plan', 
        'tlm_appropriately', 
        'time_table', 
        'classroom_labels', 
        'multiple_class', 
        'learning_outcomes', 
        'teaching_work_done', 
        'language_subject_id'
    ];
}
