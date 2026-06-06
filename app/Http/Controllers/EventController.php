<?php

namespace App\Http\Controllers;

use App\Models\EventRegistration;
use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    public function index(){
        $events= Event::all();
        return view('events.index',compact('events'));
    }

    public function create(){
        return view('events.create');
    }

    public function store(Request $request){
        Event::create([
            'title' => $request->title,
            'description' => $request->description,
            'date_time' => $request->date_time,
            'location' => $request->location,
            'max_participants' => $request->max_participants
        ]);
        return redirect('/events')->with('success','Event created successfully');
    }

    public function edit($id){
        $event = Event::findOrFail($id);
        return view('events.edit',compact('event'));
    }

    public function update(Request $request, $id){
        $event = Event::findOrFail($id);
        
            $event->update([
                'title' => $request->title,
                 'description' => $request->description,
                'date_time' => $request->date_time,
                'location' => $request->location,
                'max_participants' => $request->max_participants
            ]);
            return redirect('/events')->with('success','Event Updated');
        }

        public function destroy($id){
            $event = Event::findOrFail($id);
            $event->eventRegistrations()->delete();
            $event->delete();

            return redirect('/events')->with('success','Event deleted');
        }

    public function registrations($id){
        $event = Event::with('eventRegistrations.user')->findOrFail($id);
        
        return view('events.registrations',compact('event'));
        }
}
