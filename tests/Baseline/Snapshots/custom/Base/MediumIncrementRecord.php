<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Illuminate\Database\Eloquent\Model;

/**
 * Class MediumIncrementRecord
 * 
 * @property int $id
 * @property string $name
 *
 * @package Baseline\Models\Base
 */
class MediumIncrementRecord extends Model
{
    const ID = 'id';
    const NAME = 'name';
    protected $table = 'medium_increment_records';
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
