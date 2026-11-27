<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class UlidPrimaryKey
 * 
 * @property string $id
 * @property string $name
 *
 * @package Baseline\Models
 */
class UlidPrimaryKey extends Model
{
	protected $table = 'ulid_primary_keys';
	public $incrementing = false;
	public $timestamps = false;

	protected $fillable = [
		'name'
	];
}
