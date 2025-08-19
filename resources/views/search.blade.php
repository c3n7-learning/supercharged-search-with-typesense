<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="p-8">
    <div class="grid grid-cols-12 gap-10">

        <aside class="col-span-3 border border-gray-300 rounded py-2 px-4">
            @foreach ($facets as $facet)
                <h3 class="font-bold text-sm">{{ ucwords($facet['name']) }}</h3>

                <ul>
                    @foreach ($facet['filters'] as $filter)
                        <li>
                            <a class="text-blue-400 underline"
                                href="{{ url()->query('/search', array_merge(request()->query(), ['author' => $filter['value']])) }}">
                                {{ $filter['value'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endforeach
        </aside>

        <div class="col-span-9">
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
        </div>
    </div>
</body>

</html>
