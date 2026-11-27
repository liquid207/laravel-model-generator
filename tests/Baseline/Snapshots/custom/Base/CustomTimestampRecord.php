<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class CustomTimestampRecord
 * 
 * @property int $id
 * @property string $name
 * @property Carbon|null $created_on
 * @property Carbon|null $updated_on
 * @property string|null $removed_on
 *
 * @package Baseline\Models\Base
 */
class CustomTimestampRecord extends Model
{
    use SoftDeletes;
    const CREATED_AT = 'created_on';
    const UPDATED_AT = 'updated_on';
    const DELETED_AT = 'removed_on';
    const ID = 'id';
    const NAME = 'name';
    protected $table = 'custom_timestamp_records';

    protected $columns = [
        'id',
        'name',
        'created_on',
        'updated_on',
        'removed_on'
    ];

    protected $casts = [
        self::ID => 'int',
        self::CREATED_ON => 'datetime',
        self::UPDATED_ON => 'datetime'
    ];

    protected $fillable = [
        self::NAME
    ];
}
