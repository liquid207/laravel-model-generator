<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class TzTimestampedRecord
 * 
 * @property int $id
 * @property string $name
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 *
 * @package Baseline\Models
 */
class TzTimestampedRecord extends Model
{
	use SoftDeletes;
	protected $table = 'tz_timestamped_records';

	protected $fillable = [
		'name'
	];
}
