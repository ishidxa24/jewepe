<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model {
    protected $table = 'tb_setting';
    public $timestamps = false;
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'int';
    protected $casts = [
        'contact_json'  => 'array',
        'policy_json'   => 'array',
        'feature_flags' => 'array',
    ];
}
