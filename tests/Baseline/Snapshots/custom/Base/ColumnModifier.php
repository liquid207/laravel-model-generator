<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ColumnModifier
 * 
 * @property int $id
 * @property string $status
 * @property int $priority
 * @property bool $is_featured
 * @property float $price
 * @property int $quantity
 * @property string|null $note
 * @property string|null $charset_scoped
 * @property Carbon|null $publish_at
 * @property Carbon $refreshed_at
 * @property Carbon|null $changed_at
 * @property float|null $line_total
 * @property int|null $double_quantity
 * @property string|null $invisible_column
 *
 * @package Baseline\Models\Base
 */
class ColumnModifier extends Model
{
    const ID = 'id';
    const STATUS = 'status';
    const PRIORITY = 'priority';
    const IS_FEATURED = 'is_featured';
    const PRICE = 'price';
    const QUANTITY = 'quantity';
    const NOTE = 'note';
    const CHARSET_SCOPED = 'charset_scoped';
    const PUBLISH_AT = 'publish_at';
    const REFRESHED_AT = 'refreshed_at';
    const CHANGED_AT = 'changed_at';
    const LINE_TOTAL = 'line_total';
    const DOUBLE_QUANTITY = 'double_quantity';
    const INVISIBLE_COLUMN = 'invisible_column';
    protected $connection = 'mysql';
    protected $table = 'column_modifiers';
    protected $perPage = 50;
    public $timestamps = false;
    protected $dateFormat = 'U';

    protected $columns = [
        'id',
        'status',
        'priority',
        'is_featured',
        'price',
        'quantity',
        'note',
        'charset_scoped',
        'publish_at',
        'refreshed_at',
        'changed_at',
        'line_total',
        'double_quantity',
        'invisible_column'
    ];

    protected $casts = [
        self::ID => 'int',
        self::PRIORITY => 'int',
        self::IS_FEATURED => 'bool',
        self::PRICE => 'float',
        self::QUANTITY => 'int',
        self::PUBLISH_AT => 'datetime',
        self::REFRESHED_AT => 'datetime',
        self::CHANGED_AT => 'datetime',
        self::LINE_TOTAL => 'float',
        self::DOUBLE_QUANTITY => 'int'
    ];

    protected $fillable = [
        self::STATUS,
        self::PRIORITY,
        self::IS_FEATURED,
        self::PRICE,
        self::QUANTITY,
        self::NOTE,
        self::CHARSET_SCOPED,
        self::PUBLISH_AT,
        self::REFRESHED_AT,
        self::CHANGED_AT,
        self::LINE_TOTAL,
        self::DOUBLE_QUANTITY,
        self::INVISIBLE_COLUMN
    ];

    protected $hints = [
        'note' => 'Internal note exposed as a hint'
    ];
}
