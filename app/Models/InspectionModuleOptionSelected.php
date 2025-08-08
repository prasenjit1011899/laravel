<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectionModuleOptionSelected extends Model
{
    
    protected $table = 'new_osdms_mbs_school_inspection_module_option_selected';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'option_id', 'inspection_id'
    ];
}
