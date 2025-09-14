<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Booking</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, Helvetica Neue, Arial, "Apple Color Emoji", "Segoe UI Emoji"; margin: 2rem; color: #111827; }
        a { color: #2563eb; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .btn { display: inline-block; padding: 0.5rem 0.75rem; border-radius: 0.375rem; background: #2563eb; color: #fff; }
        .btn-secondary { background: #374151; }
        .field { margin-bottom: 1rem; }
        label { display: block; margin-bottom: .25rem; font-weight: 600; }
        input, select { width: 100%; max-width: 28rem; padding: .5rem; border: 1px solid #e5e7eb; border-radius: .375rem; }
        .error { color: #b91c1c; font-size: .9rem; margin-top: .25rem; }
    </style>
    @vite([])
    @php($now = now()->format('Y-m-d\TH:i'))
</head>
<body>
    <h1>New Booking</h1>
    <p><a href="{{ route('bookings.index') }}">Back to list</a></p>
    <form method="POST" action="{{ route('bookings.store') }}">
        @csrf
        <div class="field">
            <label for="room_id">Room</label>
            <select id="room_id" name="room_id">
                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}" @selected(old('room_id')==$room->id)>{{ $room->name }} (cap {{ $room->capacity }})</option>
                @endforeach
            </select>
            @error('room_id')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="guest_name">Guest name</label>
            <input id="guest_name" name="guest_name" value="{{ old('guest_name') }}" />
            @error('guest_name')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="start_at">Start</label>
            <input type="datetime-local" id="start_at" name="start_at" value="{{ old('start_at', $now) }}" />
            @error('start_at')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="end_at">End</label>
            <input type="datetime-local" id="end_at" name="end_at" value="{{ old('end_at', now()->addHour()->format('Y-m-d\TH:i')) }}" />
            @error('end_at')<div class="error">{{ $message }}</div>@enderror
        </div>
        <button class="btn" type="submit">Create</button>
    </form>
</body>
</html>

