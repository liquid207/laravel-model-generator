<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class MediumIncrementRecord
 * 
 * @property int $id
 * @property string $name
 *
 * @package Baseline\Models
 */
class MediumIncrementRecord extends Model
{
	protected $table = 'medium_increment_records';
	public $timestamps = false;

	protected $fillable = [
		'name'
	];
}
