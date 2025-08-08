<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectionModule extends Model
{
    protected $connection = 'pgsql_paridarshan';
    protected $table = 'new_osdms_mbs_school_inspection_module';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'title', 'details', 'description', 'deleted'
    ];

        // Relationships
    public function options()
    {
        return $this->hasMany(InspectionModuleOption::class, 'module_id', 'id');

    }
}
