<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileSharingManufacturingDiary extends Model
{
    protected $table = 'b0197_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'attachment_ref', 'cost_impact', 'public_flag', 'happened_on'];

    protected $casts = ['follow_up_on' => 'date', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean', 'happened_on' => 'date'];
}
