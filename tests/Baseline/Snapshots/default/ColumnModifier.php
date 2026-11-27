<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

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
 * @package Baseline\Models
 */
class ColumnModifier extends Model
{
	protected $table = 'column_modifiers';
	public $timestamps = false;

	protected $casts = [
		'priority' => 'int',
		'is_featured' => 'bool',
		'price' => 'float',
		'quantity' => 'int',
		'publish_at' => 'datetime',
		'refreshed_at' => 'datetime',
		'changed_at' => 'datetime',
		'line_total' => 'float',
		'double_quantity' => 'int'
	];

	protected $fillable = [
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

	protected $hints = [
		'note' => 'Internal note exposed as a hint'
	];
}
