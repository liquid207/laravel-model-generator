<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Attachment
 * 
 * @property int $id
 * @property string $name
 * @property string $attachable_type
 * @property int $attachable_id
 * @property string|null $owner_type
 * @property int|null $owner_id
 * @property string $uuid_attachable_type
 * @property string $uuid_attachable_id
 * @property string $ulid_attachable_type
 * @property string $ulid_attachable_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package Baseline\Models
 */
class Attachment extends Model
{
	protected $table = 'attachments';

	protected $casts = [
		'attachable_id' => 'int',
		'owner_id' => 'int'
	];

	protected $fillable = [
		'name',
		'attachable_type',
		'attachable_id',
		'owner_type',
		'owner_id',
		'uuid_attachable_type',
		'uuid_attachable_id',
		'ulid_attachable_type',
		'ulid_attachable_id'
	];
}
