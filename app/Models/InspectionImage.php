<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectionImage extends Model
{
    
    protected $table = 'new_osdms_mbs_school_inspection_image';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'img01', 'img02', 'created_at'
    ];
}
