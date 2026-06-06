<h2>Registered Users for{{  $event->title }}</h2>

@if($event->eventRegistrations->isEmpty())
<p>No users registered</p>
@endif


@foreach($event->eventRegistrations as $registration)
    <div style="border:1px solid black;margin:10px;padding:10px;">
<p>Name : {{ $registration->user->name }}</p>
<p>Email : {{ $registration->user->email }}</p></div>
@endforeach