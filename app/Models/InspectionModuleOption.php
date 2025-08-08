<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectionModuleOption extends Model
{
    protected $connection = 'pgsql_paridarshan';
    protected $table = 'new_osdms_mbs_school_inspection_module_option';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'module_id', 'multiple', 'open_txt_field', 'orderby', 'details', 'deleted'
    ];


    // Relationships
    public function module()
    {
        return $this->belongsTo(InspectionModule::class, 'module_id', 'id');
    }

    // Optional: Cast multiple as boolean
    protected $casts = [
        'multiple' => 'boolean',
    ];
}
