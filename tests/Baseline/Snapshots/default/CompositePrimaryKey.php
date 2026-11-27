<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class CompositePrimaryKey
 * 
 * @property int $tenant_id
 * @property string $code
 * @property string $name
 *
 * @package Baseline\Models
 */
class CompositePrimaryKey extends Model
{
	protected $table = 'composite_primary_keys';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'tenant_id' => 'int'
	];

	protected $fillable = [
		'name'
	];
}
