<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CustomTimestampRecord
 * 
 * @property int $id
 * @property string $name
 * @property Carbon|null $created_on
 * @property Carbon|null $updated_on
 * @property Carbon|null $removed_on
 *
 * @package Baseline\Models
 */
class CustomTimestampRecord extends Model
{
	protected $table = 'custom_timestamp_records';
	public $timestamps = false;

	protected $casts = [
		'created_on' => 'datetime',
		'updated_on' => 'datetime',
		'removed_on' => 'datetime'
	];

	protected $fillable = [
		'name',
		'created_on',
		'updated_on',
		'removed_on'
	];
}
