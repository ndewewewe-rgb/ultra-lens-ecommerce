<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_number', 'request_type', 'camera_count', 'details',
        'name', 'phone', 'email', 'city', 'address', 'status',
    ];
}