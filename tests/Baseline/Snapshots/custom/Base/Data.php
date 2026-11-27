<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Data
 * 
 * @property int $id
 * @property string|null $value
 *
 * @package Baseline\Models\Base
 */
class Data extends Model
{
    const ID = 'id';
    const VALUE = 'value';
    protected $table = 'data';
    public $timestamps = false;

    protected $columns = [
        'id',
        'value'
    ];

    protected $casts = [
        self::ID => 'int'
    ];

    protected $fillable = [
        self::VALUE
    ];
}
