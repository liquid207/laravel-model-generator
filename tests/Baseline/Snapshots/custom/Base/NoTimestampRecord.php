<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Illuminate\Database\Eloquent\Model;

/**
 * Class NoTimestampRecord
 * 
 * @property int $id
 * @property string $name
 *
 * @package Baseline\Models\Base
 */
class NoTimestampRecord extends Model
{
    const ID = 'id';
    const NAME = 'name';
    protected $table = 'no_timestamp_records';
    public $timestamps = false;

    protected $columns = [
        'id',
        'name'
    ];

    protected $casts = [
        self::ID => 'int'
    ];

    protected $fillable = [
        self::NAME
    ];
}
