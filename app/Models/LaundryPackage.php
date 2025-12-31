<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class LaundryPackage extends Model
{
    /** @use HasFactory<\Database\Factories\LaundryPackageFactory> */
	use HasFactory, HasUuids;

    protected $fillable = [
        'name',
        'price',
        'description',
        'image',
        'is_active',
        'slug',
        'type',
        'duration_value',
        'duration_type',
        'point_value',
    ];
}
