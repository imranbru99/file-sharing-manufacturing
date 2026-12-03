<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileSharingManufacturingSupply extends Model
{
    protected $table = 'b0197_supply';

    protected $fillable = ['item_name', 'pack_qty', 'last_cost', 'min_order', 'quality_ok', 'currency_code'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}
