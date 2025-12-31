<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class MemberPointHistory extends Model
{
    /** @use HasFactory<\Database\Factories\MemberPointHistoryFactory> */
	use HasFactory, HasUuids;

    protected $fillable = [
        'member_point_id',
        'points',
        'type',
        'description',
    ];

    public function memberPoint()
    {
        return $this->belongsTo(MemberPoint::class);
    }
}
