<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileSharingManufacturingCrew extends Model
{
    protected $table = 'b0197_crew';

    protected $fillable = ['role_title', 'hourly_rate', 'phone_no', 'hired_on', 'hours_week', 'emergency_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date'];
}
