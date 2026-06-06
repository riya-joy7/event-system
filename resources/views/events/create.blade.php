<h2>Create Event</h2>

<form method="POST" action="/events">
    @csrf 
    <input type="text" name="title" placeholder="Title"><br>
    <textarea name="description" placeholder="description"></textarea><br>
    <input type="datetime-local" name="date_time"><br>
    <input type="text" name="location" placeholder="location"><br>
    <input type="number" name="max_participants" placeholder="maximun no of participants"><br>


    <button type="submit">Create</button>
</form>