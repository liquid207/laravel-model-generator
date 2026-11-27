<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Illuminate\Database\Eloquent\Model;

/**
 * Class StringPrimaryKey
 * 
 * @property string $code
 * @property string $name
 *
 * @package Baseline\Models\Base
 */
class StringPrimaryKey extends Model
{
    const CODE = 'code';
    const NAME = 'name';
    protected $table = 'string_primary_keys';
    protected $primaryKey = 'code';
    public $incrementing = false;
    public $timestamps = false;

    protected $columns = [
        'code',
        'name'
    ];

    protected $fillable = [
        self::NAME
    ];
}
