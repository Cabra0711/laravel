<?php

namespace App\Models;

use App\DeviceStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    use HasFactory;

    public function casts() : array
    {
        return [
            "status" => DeviceStatus::class,
        ];
    }
}
