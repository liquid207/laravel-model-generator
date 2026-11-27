<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models\Base;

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
 * @package Baseline\Models\Base
 */
class AllColumnType extends Model
{
    const ID = 'id';
    const CHAR_COLUMN = 'char_column';
    const STRING_COLUMN = 'string_column';
    const STRING_WITH_LENGTH_COLUMN = 'string_with_length_column';
    const TINY_TEXT_COLUMN = 'tiny_text_column';
    const TEXT_COLUMN = 'text_column';
    const MEDIUM_TEXT_COLUMN = 'medium_text_column';
    const LONG_TEXT_COLUMN = 'long_text_column';
    const INTEGER_COLUMN = 'integer_column';
    const TINY_INTEGER_COLUMN = 'tiny_integer_column';
    const SMALL_INTEGER_COLUMN = 'small_integer_column';
    const MEDIUM_INTEGER_COLUMN = 'medium_integer_column';
    const BIG_INTEGER_COLUMN = 'big_integer_column';
    const UNSIGNED_INTEGER_COLUMN = 'unsigned_integer_column';
    const UNSIGNED_TINY_INTEGER_COLUMN = 'unsigned_tiny_integer_column';
    const UNSIGNED_SMALL_INTEGER_COLUMN = 'unsigned_small_integer_column';
    const UNSIGNED_MEDIUM_INTEGER_COLUMN = 'unsigned_medium_integer_column';
    const UNSIGNED_BIG_INTEGER_COLUMN = 'unsigned_big_integer_column';
    const FLOAT_COLUMN = 'float_column';
    const DOUBLE_COLUMN = 'double_column';
    const DECIMAL_COLUMN = 'decimal_column';
    const BOOLEAN_COLUMN = 'boolean_column';
    const ENUM_COLUMN = 'enum_column';
    const SET_COLUMN = 'set_column';
    const DATE_COLUMN = 'date_column';
    const DATE_TIME_COLUMN = 'date_time_column';
    const DATE_TIME_TZ_COLUMN = 'date_time_tz_column';
    const TIME_COLUMN = 'time_column';
    const TIME_TZ_COLUMN = 'time_tz_column';
    const TIMESTAMP_COLUMN = 'timestamp_column';
    const TIMESTAMP_TZ_COLUMN = 'timestamp_tz_column';
    const YEAR_COLUMN = 'year_column';
    const BINARY_COLUMN = 'binary_column';
    const JSON_COLUMN = 'json_column';
    const UUID_COLUMN = 'uuid_column';
    const ULID_COLUMN = 'ulid_column';
    const IP_ADDRESS_COLUMN = 'ip_address_column';
    const MAC_ADDRESS_COLUMN = 'mac_address_column';
    const GEOMETRY_COLUMN = 'geometry_column';
    const GEOGRAPHY_COLUMN = 'geography_column';
    const REMEMBER_TOKEN = 'remember_token';
    protected $table = 'all_column_types';
    public $timestamps = false;

    protected $columns = [
        'id',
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

    protected $casts = [
        self::ID => 'int',
        self::INTEGER_COLUMN => 'int',
        self::TINY_INTEGER_COLUMN => 'int',
        self::SMALL_INTEGER_COLUMN => 'int',
        self::MEDIUM_INTEGER_COLUMN => 'int',
        self::BIG_INTEGER_COLUMN => 'int',
        self::UNSIGNED_INTEGER_COLUMN => 'int',
        self::UNSIGNED_TINY_INTEGER_COLUMN => 'int',
        self::UNSIGNED_SMALL_INTEGER_COLUMN => 'int',
        self::UNSIGNED_MEDIUM_INTEGER_COLUMN => 'int',
        self::UNSIGNED_BIG_INTEGER_COLUMN => 'int',
        self::FLOAT_COLUMN => 'float',
        self::DOUBLE_COLUMN => 'float',
        self::DECIMAL_COLUMN => 'float',
        self::BOOLEAN_COLUMN => 'bool',
        self::DATE_COLUMN => 'datetime',
        self::DATE_TIME_COLUMN => 'datetime',
        self::DATE_TIME_TZ_COLUMN => 'datetime',
        self::TIME_COLUMN => 'datetime',
        self::TIME_TZ_COLUMN => 'datetime',
        self::TIMESTAMP_COLUMN => 'datetime',
        self::TIMESTAMP_TZ_COLUMN => 'datetime',
        self::YEAR_COLUMN => 'datetime',
        self::JSON_COLUMN => 'json',
        self::GEOMETRY_COLUMN => 'geometry',
        self::GEOGRAPHY_COLUMN => 'point'
    ];

    protected $hidden = [
        self::REMEMBER_TOKEN
    ];

    protected $fillable = [
        self::CHAR_COLUMN,
        self::STRING_COLUMN,
        self::STRING_WITH_LENGTH_COLUMN,
        self::TINY_TEXT_COLUMN,
        self::TEXT_COLUMN,
        self::MEDIUM_TEXT_COLUMN,
        self::LONG_TEXT_COLUMN,
        self::INTEGER_COLUMN,
        self::TINY_INTEGER_COLUMN,
        self::SMALL_INTEGER_COLUMN,
        self::MEDIUM_INTEGER_COLUMN,
        self::BIG_INTEGER_COLUMN,
        self::UNSIGNED_INTEGER_COLUMN,
        self::UNSIGNED_TINY_INTEGER_COLUMN,
        self::UNSIGNED_SMALL_INTEGER_COLUMN,
        self::UNSIGNED_MEDIUM_INTEGER_COLUMN,
        self::UNSIGNED_BIG_INTEGER_COLUMN,
        self::FLOAT_COLUMN,
        self::DOUBLE_COLUMN,
        self::DECIMAL_COLUMN,
        self::BOOLEAN_COLUMN,
        self::ENUM_COLUMN,
        self::SET_COLUMN,
        self::DATE_COLUMN,
        self::DATE_TIME_COLUMN,
        self::DATE_TIME_TZ_COLUMN,
        self::TIME_COLUMN,
        self::TIME_TZ_COLUMN,
        self::TIMESTAMP_COLUMN,
        self::TIMESTAMP_TZ_COLUMN,
        self::YEAR_COLUMN,
        self::BINARY_COLUMN,
        self::JSON_COLUMN,
        self::UUID_COLUMN,
        self::ULID_COLUMN,
        self::IP_ADDRESS_COLUMN,
        self::MAC_ADDRESS_COLUMN,
        self::GEOMETRY_COLUMN,
        self::GEOGRAPHY_COLUMN,
        self::REMEMBER_TOKEN
    ];
}
