<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inspection extends Model
{
    
    protected $table = 'new_osdms_mbs_school_inspection_';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'school_code_fk', 
        'frm_step', 
        'ptm', 
        'smc', 
        'shishu_sansad', 
        'student_library', 
        'feedback', 
        'meeting_ht', 
        'meeting_duration', 
        'followup_action'
    ];
}
