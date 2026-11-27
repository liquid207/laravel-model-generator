<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AllColumnType
 * 
 * @property int $id
 * @property string|null $char_column
 * @property string|null $string_column
 * @property string|null $string_with_length_column
 * @property string|null $tiny_text_column
 * @property string|null $text_column
 * @property string|null $medium_text_column
 * @property string|null $long_text_column
 * @property int|null $integer_column
 * @property int|null $tiny_integer_column
 * @property int|null $small_integer_column
 * @property int|null $medium_integer_column
 * @property int|null $big_integer_column
 * @property int|null $unsigned_integer_column
 * @property int|null $unsigned_tiny_integer_column
 * @property int|null $unsigned_small_integer_column
 * @property int|null $unsigned_medium_integer_column
 * @property int|null $unsigned_big_integer_column
 * @property float|null $float_column
 * @property float|null $double_column
 * @property float|null $decimal_column
 * @property bool|null $boolean_column
 * @property string|null $enum_column
 * @property string|null $set_column
 * @property Carbon|null $date_column
 * @property Carbon|null $date_time_column
 * @property Carbon|null $date_time_tz_column
 * @property Carbon|null $time_column
 * @property Carbon|null $time_tz_column
 * @property Carbon|null $timestamp_column
 * @property Carbon|null $timestamp_tz_column
 * @property Carbon|null $year_column
 * @property string|null $binary_column
 * @property array|null $json_column
 * @property string|null $uuid_column
 * @property string|null $ulid_column
 * @property string|null $ip_address_column
 * @property string|null $mac_address_column
 * @property geometry|null $geometry_column
 * @property point|null $geography_column
 * @property string|null $remember_token
 *
 * @package Baseline\Models
 */
class AllColumnType extends Model
{
	protected $table = 'all_column_types';
	public $timestamps = false;

	protected $casts = [
		'integer_column' => 'int',
		'tiny_integer_column' => 'int',
		'small_integer_column' => 'int',
		'medium_integer_column' => 'int',
		'big_integer_column' => 'int',
		'unsigned_integer_column' => 'int',
		'unsigned_tiny_integer_column' => 'int',
		'unsigned_small_integer_column' => 'int',
		'unsigned_medium_integer_column' => 'int',
		'unsigned_big_integer_column' => 'int',
		'float_column' => 'float',
		'double_column' => 'float',
		'decimal_column' => 'float',
		'boolean_column' => 'bool',
		'date_column' => 'datetime',
		'date_time_column' => 'datetime',
		'date_time_tz_column' => 'datetime',
		'time_column' => 'datetime',
		'time_tz_column' => 'datetime',
		'timestamp_column' => 'datetime',
		'timestamp_tz_column' => 'datetime',
		'year_column' => 'datetime',
		'json_column' => 'json',
		'geometry_column' => 'geometry',
		'geography_column' => 'point'
	];

	protected $hidden = [
		'remember_token'
	];

	protected $fillable = [
		'char_column',
		'string_column',
		'string_with_length_column',
		'tiny_text_column',
		'text_column',
		'medium_text_column',
		'long_text_column',
		'integer_column',
		'tiny_integer_column',
		'small_integer_column',
		'medium_integer_column',
		'big_integer_column',
		'unsigned_integer_column',
		'unsigned_tiny_integer_column',
		'unsigned_small_integer_column',
		'unsigned_medium_integer_column',
		'unsigned_big_integer_column',
		'float_column',
		'double_column',
		'decimal_column',
		'boolean_column',
		'enum_column',
		'set_column',
		'date_column',
		'date_time_column',
		'date_time_tz_column',
		'time_column',
		'time_tz_column',
		'timestamp_column',
		'timestamp_tz_column',
		'year_column',
		'binary_column',
		'json_column',
		'uuid_column',
		'ulid_column',
		'ip_address_column',
		'mac_address_column',
		'geometry_column',
		'geography_column',
		'remember_token'
	];
}
