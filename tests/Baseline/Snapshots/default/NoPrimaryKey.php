<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class NoPrimaryKey
 * 
 * @property string $name
 * @property int|null $value
 *
 * @package Baseline\Models
 */
class NoPrimaryKey extends Model
{
	protected $table = 'no_primary_keys';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'value' => 'int'
	];

	protected $fillable = [
		'name',
		'value'
	];
}
