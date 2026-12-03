<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileSharingManufacturingCash extends Model
{
    protected $table = 'b0197_cash';

    protected $fillable = ['payer_name', 'issued_on', 'method_name', 'money_state', 'reference_code', 'currency_code'];

    protected $casts = ['issued_on' => 'date'];
}
