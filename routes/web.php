<?php

use App\Models\Course;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Typesense\Client;
use Typesense\Documents;

Route::get('/semantic-search', function () {
    return Course::search(request('q', '*'))
        ->options([
            'query_by' => 'name,embedding',
            'exclude_fields' => 'embedding',
        ])
        ->take(10)
        ->raw();
});

Route::get('/search-scout', function () {
    // return Course::search(request('q', '*'))
    //     ->options(['query_by' => 'name,category', 'filter_by' => 'category:=Languages'])
    //     // ->where('category', 'Languages')
    //     ->get();
    // ->raw();


    return Course::search(request('q', '*'), function (Documents $typesense, string $query, array $options) {
        dd($typesense, $query, $options);
    })
        ->take(20)
        ->raw();
});

Route::get('/playground', function (Client $client) {
    // target a query for "twilight" exactly
    // bump the document with the relevant id to the top (8354)

    $override = [
        'rule' => [
            'query' => 'twilight',
            'match' => 'exact'
        ],
        'includes' => [
            ['id' => '8354', 'position' => 1]
        ],
    ];

    $client->collections['books']->overrides->upsert('promote_twilight_sponsorship', $override);

    return 'Override created!';
});

Route::get('search-instantjs', function () {
    return Inertia::render('Search/InstantJs');
});

Route::get('search-vue', function (Client $client) {
    $query = request('q', '*');

    $searchParams = [
        'q' => $query,
        'query_by' => 'title',
    ];

    $results = $client->collections['books']->documents->search($searchParams);

    $results = collect($results['hits'])->pluck('highlights')->flatten(1)->pluck('snippet');

    return Inertia::render('Search/Index', ['results' => $results]);
});

Route::get('search-scratch', function (Client $client) {
    $query = request('q', '*');

    $searchParams = [
        'q' => $query,
        'query_by' => 'title',
        'per_page' => 50,
        'facet_by' => 'authors',
    ];

    if (request()->filled('filters.authors')) {
        /** @var array */
        $authors = request('filters.authors');
        $authors = implode(',', $authors);
        $searchParams['filter_by'] = "authors:=[$authors]";
    }

    $results = $client->collections['books']->documents->search($searchParams);

    $facets = collect($results['facet_counts'])
        ->map(function (array $facet) {
            return [
                'name' => $facet['field_name'],
                'filters' => collect($facet['counts'])->map(function ($filter) {
                    return [
                        'id' => strtolower(str_replace([' ', "'"], ['-', ''], $filter['value'])),
                        'count' => $filter['count'],
                        'name' => $filter['value'],
                    ];
                }),
            ];
        });

    $results = collect($results['hits'])->pluck('highlights')->flatten(1)->pluck('snippet');

    return view('search', ['results' => $results, 'facets' => $facets]);
});

Route::get('/create-collection', function (Client $client) {
    // id is always a string, and should be type cast to that
    $bookSchema = [
        'name' => 'books',
        'fields' => [
            // title, authors, publication_year, ratings_count, average_rating
            ['name' => 'title', 'type' => 'string'],
            ['name' => 'authors', 'type' => 'string[]', 'facet' => true],
            ['name' => 'publication_year', 'type' => 'int32', 'facet' => true],
            ['name' => 'ratings_count', 'type' => 'int32'],
            ['name' => 'average_rating', 'type' => 'float'],
        ],
        'default_sorting_field' => 'ratings_count',
    ];

    $client->collections['books']->delete();

    $client->collections->create($bookSchema);

    return 'Collection created!';
});

Route::get('/import-collection', function (Client $client) {
    $books = file_get_contents(base_path('books.jsonl'));
    $client->collections['books']->documents->import($books);

    return 'Books Imported!';
});

Route::get('/search-collection', function (Client $client) {
    $results = $client->collections['books']->documents->search([
        'q' => request('q'),
        'query_by' => 'title',
        'sort_by' => '_text_match:desc,publication_year:desc,ratings_count:desc',
        // 'per_page' => 50,
    ]);

    $titles = collect($results['hits'])->map(fn($hit) => $hit['document']['title']);

    return $titles;
});

Route::get('/filter-search', function (Client $client) {
    $results = $client->collections['books']->documents->search([
        'q' => request('q'),
        'query_by' => 'title',
        'sort_by' => '_text_match:desc,publication_year:desc,ratings_count:desc',
        // 'filter_by' => 'authors:=Kresley Cole && publication_year:=2010',
        // 'filter_by' => 'publication_year:[1990..2000]',
        // 'filter_by' => 'publication_year:[1990..2000] || publication_year:[2010..2025]',
        // 'filter_by' => 'publication_year:[1990..2000, 2010..2025]',
        'filter_by' => 'publication_year:<1950',
    ]);

    return $results;

    $titles = collect($results['hits'])->map(fn($hit) => $hit['document']['title']);

    return $titles;
});

Route::get('/faceting', function (Client $client) {
    $results = $client->collections['books']->documents->search([
        'q' => request('q'),
        'query_by' => 'title',
        'sort_by' => '_text_match:desc,publication_year:desc,ratings_count:desc',
        'per_page' => 50,
        'facet_by' => 'authors,publication_year',
    ]);

    return $results;
});
