<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class IncrementRecord
 * 
 * @property int $id
 * @property string $name
 *
 * @package Baseline\Models
 */
class IncrementRecord extends Model
{
	protected $table = 'increment_records';
	public $timestamps = false;

	protected $fillable = [
		'name'
	];
}
