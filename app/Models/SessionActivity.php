<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionActivity extends Model
{
	protected $fillable = [
		'session_id',
		'user_id',
		'method',
		'url',
		'route_name',
		'action',
		'status',
		'ip',
		'user_agent',
		'params',
	];

	protected $casts = [
		'params' => 'array',
	];

	public function user(): BelongsTo
	{
		return $this->belongsTo(User::class);
	}
}


