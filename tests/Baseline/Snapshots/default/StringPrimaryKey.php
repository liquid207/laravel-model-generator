<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class StringPrimaryKey
 * 
 * @property string $code
 * @property string $name
 *
 * @package Baseline\Models
 */
class StringPrimaryKey extends Model
{
	protected $table = 'string_primary_keys';
	protected $primaryKey = 'code';
	public $incrementing = false;
	public $timestamps = false;

	protected $fillable = [
		'name'
	];
}
