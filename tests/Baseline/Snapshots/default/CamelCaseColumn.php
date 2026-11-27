<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CamelCaseColumn
 * 
 * @property int $id
 * @property string $firstName
 * @property string $lastName
 * @property string|null $emailAddress
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package Baseline\Models
 */
class CamelCaseColumn extends Model
{
	protected $table = 'camel_case_columns';

	protected $fillable = [
		'firstName',
		'lastName',
		'emailAddress'
	];
}
