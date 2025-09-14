<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Room</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, Helvetica Neue, Arial, "Apple Color Emoji", "Segoe UI Emoji"; margin: 2rem; color: #111827; }
        a { color: #2563eb; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .btn { display: inline-block; padding: 0.5rem 0.75rem; border-radius: 0.375rem; background: #2563eb; color: #fff; }
        .field { margin-bottom: 1rem; }
        label { display: block; margin-bottom: .25rem; font-weight: 600; }
        input { width: 100%; max-width: 28rem; padding: .5rem; border: 1px solid #e5e7eb; border-radius: .375rem; }
        .error { color: #b91c1c; font-size: .9rem; margin-top: .25rem; }
    </style>
    @vite([])
</head>
<body>
    <h1>New Room</h1>
    <p><a href="{{ route('rooms.index') }}">Back to list</a></p>
    <form method="POST" action="{{ route('rooms.store') }}">
        @csrf
        <div class="field">
            <label for="name">Name</label>
            <input id="name" name="name" value="{{ old('name') }}" />
            @error('name')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="capacity">Capacity</label>
            <input id="capacity" name="capacity" type="number" min="1" value="{{ old('capacity', 1) }}" />
            @error('capacity')<div class="error">{{ $message }}</div>@enderror
        </div>
        <button class="btn" type="submit">Create</button>
    </form>
</body>
</html>

