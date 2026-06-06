<h2>Edit Event</h2>

<form method="POST" action="/events/{{ $event->id }}/update">
    @csrf

    <input type="text" name="title" value="{{ $event->title }}"<br><br>
    <textarea name="description">{{ $event->description }}</textarea><br>
    <input type="datetime-local" name="date_time" value="{{ $event->date_time }}"<br><br>
    <input type="text" name="location" value="{{ $event->location }}" <br><br>
     <input type="number" name="max_participants" value="{{ $event->max_participants }}"<br><br>

     <button type="submit">Update</button>

</form>