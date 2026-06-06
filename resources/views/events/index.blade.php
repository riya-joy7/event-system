<h2>All Events</h2>
@if(session('success'))
<p style="color:green">{{ session('success') }}</p>
@endif

@if(session('error'))
<p style="color:red">{{ session('error') }}</p>
@endif

@if($events->isEmpty())
<p>No Events available</p>
@endif

@foreach($events as $event)
<div style="border:1px solid black;margin:10px;padding:10px;">
<h3>{{ $event->title }}</h3>
<p>{{ $event->description }}</p>
<p>{{ $event->date_time }}</p>
<p>{{ $event->location }}</p>

@php
$registeredCount = $event->eventRegistrations()->count();
@endphp
<p>Registered : {{ $registeredCount }} / {{ $event->max_participants }}</p>

@if($registeredCount >= $event->max_participants)
    <button disabled>Event Full</button>
@else
    <form method="POST" action="/register/{{ $event->id }}">
    @csrf
    <button type="submit">Register</button>
    </form>
@endif

@if(auth()->user()->role === 'admin')
<a href="/events/{{ $event->id }}/registrations">View Registrations</a>

<a href="/events/{{  $event->id }}/edit">Edit</a>

<a href="/events/ {{ $event->id }}/delete" onclick="return confirm('Delete?')">Delete</a>
@endif
</div>
@endforeach