<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class UPPERCASETABLE
 * 
 * @property int $id
 * @property string $name
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package Baseline\Models
 */
class UPPERCASETABLE extends Model
{
	protected $table = 'UPPERCASE_TABLES';

	protected $fillable = [
		'name'
	];
}
