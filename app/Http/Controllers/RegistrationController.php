<?php

namespace App\Http\Controllers;

use App\Models\EventRegistration;
use Illuminate\Http\Request;
use App\Models\Event;

class RegistrationController extends Controller
{
    public function register($id){
        $event = Event::findOrFail($id);
//checking already existed or not
        $exists = EventRegistration::where('user_id',auth()->id())->where('event_id',$id)->exists();

        if($exists){
            return back()->with('error','Already registered');
        }
    
    //check limit
    if($event->eventRegistrations()->count() >= $event->max_participants){
        return back()->with('error','Event full');
    }

    EventRegistration::create([
        'user_id'=>auth()->id(),
        'event_id'=> $id
    ]);
    return back()->with('success','Registered successfully');
    }
}
