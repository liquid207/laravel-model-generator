<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class TinyIncrementRecord
 * 
 * @property int $id
 * @property string $name
 *
 * @package Baseline\Models
 */
class TinyIncrementRecord extends Model
{
	protected $table = 'tiny_increment_records';
	public $timestamps = false;

	protected $fillable = [
		'name'
	];
}
