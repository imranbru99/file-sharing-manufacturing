<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileSharingManufacturingRecord extends Model
{
    protected $table = 'b0197_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'reference_code', 'tax_amount', 'source_name'];

    protected $casts = ['tax_amount' => 'decimal:2'];
}
