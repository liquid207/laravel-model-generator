<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class UniqueOnlyTable
 * 
 * @property int $external_id
 * @property string $name
 *
 * @package Baseline\Models
 */
class UniqueOnlyTable extends Model
{
	protected $table = 'unique_only_tables';
	protected $primaryKey = 'external_id';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'external_id' => 'int'
	];

	protected $fillable = [
		'name'
	];
}
