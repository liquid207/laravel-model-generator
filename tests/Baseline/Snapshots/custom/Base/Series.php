<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Series
 * 
 * @property int $id
 * @property string $name
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package Baseline\Models\Base
 */
class Series extends Model
{
    const ID = 'id';
    const NAME = 'name';
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    protected $table = 'reliese_baseline.series';

    protected $columns = [
        'id',
        'name',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        self::ID => 'int',
        self::CREATED_AT => 'datetime',
        self::UPDATED_AT => 'datetime'
    ];

    protected $fillable = [
        self::NAME
    ];
}
