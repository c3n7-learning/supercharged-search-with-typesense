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
            <form action="/search-scratch" method="GET">
                <input type="hidden" name="q" value="{{ request('q') }}" />

                @foreach ($facets as $facet)
                    <h3 class="font-bold text-sm">{{ ucwords($facet['name']) }}</h3>

                    <ul>
                        @foreach ($facet['filters'] as $filter)
                            <li>
                                <label for="{{ $facet['name'] }}-{{ $filter['id'] }}" class="flex items-center gap-x-2">
                                    <input id="{{ $facet['name'] }}-{{ $filter['id'] }}"
                                        name="filters[{{ $facet['name'] }}][]" type="checkbox"
                                        value="{{ $filter['name'] }}" @checked(in_array($filter['name'], request('filters.' . $facet['name'], [])))
                                        onchange="this.form.submit()" />
                                    {{ $filter['name'] }}
                                </label>
                                {{-- <a class="text-blue-400 underline"
                                href="{{ url()->query('/search', array_merge(request()->query(), ['author' => $filter['name']])) }}">
                                {{ $filter['name'] }}
                            </a>
                                --}}
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            </form>
        </aside>

        <div class="col-span-9">
            <form action="/search-scratch" method="GET">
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
