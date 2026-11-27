<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ActiveUser
 * 
 * @property int $id
 * @property string $name
 * @property string $email
 *
 * @package Baseline\Models
 */
class ActiveUser extends Model
{
	protected $table = 'active_users';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int'
	];

	protected $fillable = [
		'id',
		'name',
		'email'
	];
}
