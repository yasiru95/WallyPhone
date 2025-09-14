<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bookings</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, Helvetica Neue, Arial, "Apple Color Emoji", "Segoe UI Emoji"; margin: 2rem; color: #111827; }
        a { color: #2563eb; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .btn { display: inline-block; padding: 0.5rem 0.75rem; border-radius: 0.375rem; background: #2563eb; color: #fff; }
        .btn-secondary { background: #374151; }
        .flash { background: #ecfccb; color: #3f6212; padding: .75rem; border-radius: .375rem; margin-bottom: 1rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { padding: .75rem; border-bottom: 1px solid #e5e7eb; text-align: left; }
        th { background: #f9fafb; font-weight: 600; }
        form { display: inline; }
    </style>
    @vite([])
</head>
<body>
    <h1>Bookings</h1>
    <p>
        <a href="{{ route('bookings.create') }}" class="btn">New Booking</a>
        <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Rooms</a>
    </p>
    @if (session('status'))
        <div class="flash">{{ session('status') }}</div>
    @endif
    <table>
        <thead>
            <tr>
                <th>Room</th>
                <th>Guest</th>
                <th>Start</th>
                <th>End</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $booking)
                <tr>
                    <td>{{ $booking->room->name }}</td>
                    <td>{{ $booking->guest_name }}</td>
                    <td>{{ $booking->start_at->format('Y-m-d H:i') }}</td>
                    <td>{{ $booking->end_at->format('Y-m-d H:i') }}</td>
                    <td>
                        <form method="POST" action="{{ route('bookings.destroy', $booking) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-secondary">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No bookings yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div style="margin-top:1rem;">{{ $bookings->links() }}</div>
</body>
</html>

