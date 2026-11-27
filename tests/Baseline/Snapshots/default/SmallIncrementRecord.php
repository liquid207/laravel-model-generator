<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SmallIncrementRecord
 * 
 * @property int $id
 * @property string $name
 *
 * @package Baseline\Models
 */
class SmallIncrementRecord extends Model
{
	protected $table = 'small_increment_records';
	public $timestamps = false;

	protected $fillable = [
		'name'
	];
}
