<?php

/**
 * Created by Reliese Model.
 */

namespace Baseline\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class LegacyInvoice
 * 
 * @property int $id
 * @property string $number
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package Baseline\Models
 */
class LegacyInvoice extends Model
{
	protected $table = 'legacy_invoices';

	protected $fillable = [
		'number'
	];
}
