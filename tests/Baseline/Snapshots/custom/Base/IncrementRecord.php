<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Illuminate\Database\Eloquent\Model;

/**
 * Class IncrementRecord
 * 
 * @property int $id
 * @property string $name
 *
 * @package Baseline\Models\Base
 */
class IncrementRecord extends Model
{
    const ID = 'id';
    const NAME = 'name';
    protected $table = 'increment_records';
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
