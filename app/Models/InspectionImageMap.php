<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectionImageMap extends Model
{
    
    protected $table = 'new_osdms_mbs_school_inspection_imagemap';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'inspection_id', 'image_id'
    ];
}
