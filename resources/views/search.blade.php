<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="p-8">
    <form action="/search" method="GET">
        <input type="search" name="q" class="border border-gray-300 py-2 px-4 rounded w-full mb-2"
            value="{{ request('q') }}" />
    </form>

    <ul class="border border-gray-300 py-2 px-4 rounded">
        @forelse ($results as $result)
            <li>{!! $result !!}</li>
        @empty
            <li>No matching results</li>
        @endforelse
    </ul>
</body>

</html>
