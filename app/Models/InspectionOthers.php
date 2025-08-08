<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectionOthers extends Model
{
    
    protected $table = 'new_osdms_mbs_school_inspection_others';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'inspection_id', 'msg_type', 'msg'
    ];
}
