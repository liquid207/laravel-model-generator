<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class IndexedColumn
 * 
 * @property int $id
 * @property string $email
 * @property string $slug
 * @property int $tenant_id
 * @property string $status
 * @property string $searchable
 * @property point $coordinates
 *
 * @package Baseline\Models
 */
class IndexedColumn extends Model
{
	protected $table = 'indexed_columns';
	public $timestamps = false;

	protected $casts = [
		'tenant_id' => 'int',
		'coordinates' => 'point'
	];

	protected $fillable = [
		'email',
		'slug',
		'tenant_id',
		'status',
		'searchable',
		'coordinates'
	];
}
