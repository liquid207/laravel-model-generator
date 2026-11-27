<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class NoTimestampRecord
 * 
 * @property int $id
 * @property string $name
 *
 * @package Baseline\Models
 */
class NoTimestampRecord extends Model
{
	protected $table = 'no_timestamp_records';
	public $timestamps = false;

	protected $fillable = [
		'name'
	];
}
