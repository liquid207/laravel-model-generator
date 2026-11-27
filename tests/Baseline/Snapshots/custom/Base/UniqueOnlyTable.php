<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Illuminate\Database\Eloquent\Model;

/**
 * Class UniqueOnlyTable
 * 
 * @property int $external_id
 * @property string $name
 *
 * @package Baseline\Models\Base
 */
class UniqueOnlyTable extends Model
{
    const EXTERNAL_ID = 'external_id';
    const NAME = 'name';
    protected $table = 'unique_only_tables';
    protected $primaryKey = 'external_id';
    public $incrementing = false;
    public $timestamps = false;

    protected $columns = [
        'external_id',
        'name'
    ];

    protected $casts = [
        self::EXTERNAL_ID => 'int'
    ];

    protected $fillable = [
        self::NAME
    ];
}
