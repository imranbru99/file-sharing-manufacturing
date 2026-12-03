<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileSharingManufacturingParty extends Model
{
    protected $table = 'b0197_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'owner_name', 'window_start', 'window_end'];

    protected $casts = ['window_start' => 'datetime', 'window_end' => 'datetime'];
}
