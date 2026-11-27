<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CompositePrimaryKey
 * 
 * @property int $tenant_id
 * @property string $code
 * @property string $name
 *
 * @package Baseline\Models\Base
 */
class CompositePrimaryKey extends Model
{
    const TENANT_ID = 'tenant_id';
    const CODE = 'code';
    const NAME = 'name';
    protected $table = 'composite_primary_keys';
    public $incrementing = false;
    public $timestamps = false;

    protected $columns = [
        'tenant_id',
        'code',
        'name'
    ];

    protected $casts = [
        self::TENANT_ID => 'int'
    ];

    protected $fillable = [
        self::NAME
    ];
}
