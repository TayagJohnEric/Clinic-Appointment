<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    
  protected $fillable = [
        'patient_name',
        'patient_email',
        'doctor_id',
        'appointment_date',
        'appointment_time',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }
}
