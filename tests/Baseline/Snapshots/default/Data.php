<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Data
 * 
 * @property int $id
 * @property string|null $value
 *
 * @package Baseline\Models
 */
class Data extends Model
{
	protected $table = 'data';
	public $timestamps = false;

	protected $fillable = [
		'value'
	];
}
