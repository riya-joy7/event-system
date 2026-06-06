<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\EventRegistration;

class Event extends Model
{
    protected $fillable = [
    'title',
    'description',
    'date_time',
    'location',
    'max_participants'
];

public function eventRegistrations(){
    return $this->hasMany(EventRegistration::class);
}

}
