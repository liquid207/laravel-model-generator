<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Illuminate\Database\Eloquent\Model;

/**
 * Class UlidPrimaryKey
 * 
 * @property string $id
 * @property string $name
 *
 * @package Baseline\Models\Base
 */
class UlidPrimaryKey extends Model
{
    const ID = 'id';
    const NAME = 'name';
    protected $table = 'ulid_primary_keys';
    public $incrementing = false;
    public $timestamps = false;

    protected $columns = [
        'id',
        'name'
    ];

    protected $fillable = [
        self::NAME
    ];
}
