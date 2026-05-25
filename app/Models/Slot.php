<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slot extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'provider_id',
        'service_id',
        'department_id',
        'date_time',
        'slot_status',
    ];

    protected $casts = [
        'date_time' => 'datetime',
    ];

    public function provider()
    {
        return $this->belongsTo(Provider::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}