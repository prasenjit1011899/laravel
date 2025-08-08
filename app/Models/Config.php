<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Config extends Model
{
    use SoftDeletes;

    protected $table = 'new_osdms_mbs_config';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'project',
        'module',
        'order_by',
        'data',
    ];

    protected $casts = [
        'order_by' => 'integer',
    ];
}
?>