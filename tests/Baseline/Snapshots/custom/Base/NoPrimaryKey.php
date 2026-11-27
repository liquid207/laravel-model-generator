<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Illuminate\Database\Eloquent\Model;

/**
 * Class NoPrimaryKey
 * 
 * @property string $name
 * @property int|null $value
 *
 * @package Baseline\Models\Base
 */
class NoPrimaryKey extends Model
{
    const NAME = 'name';
    const VALUE = 'value';
    protected $table = 'no_primary_keys';
    public $incrementing = false;
    public $timestamps = false;

    protected $columns = [
        'name',
        'value'
    ];

    protected $casts = [
        self::VALUE => 'int'
    ];

    protected $fillable = [
        self::NAME,
        self::VALUE
    ];
}
