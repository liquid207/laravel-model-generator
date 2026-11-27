<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class UuidPrimaryKey
 * 
 * @property string $id
 * @property string $name
 *
 * @package Baseline\Models
 */
class UuidPrimaryKey extends Model
{
	protected $table = 'uuid_primary_keys';
	public $incrementing = false;
	public $timestamps = false;

	protected $fillable = [
		'name'
	];
}
