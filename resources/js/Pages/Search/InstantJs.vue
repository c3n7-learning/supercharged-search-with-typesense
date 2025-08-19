<script setup>
import TypesenseInstantSearchAdapter from "typesense-instantsearch-adapter";

const typesenseInstantsearchAdapter = new TypesenseInstantSearchAdapter({
    server: {
        apiKey: "xyz", // Be sure to use the search-only-api-key
        nodes: [
            {
                host: "127.0.0.1",
                port: 8108,
                protocol: "http",
            },
        ],
    },
    // The following parameters are directly passed to Typesense's search API endpoint.
    //  So you can pass any parameters supported by the search endpoint below.
    //  query_by is required.
    additionalSearchParameters: {
        query_by: "title",
    },
});
const searchClient = typesenseInstantsearchAdapter.searchClient;

// const search = instantsearch({
//   searchClient,
//   indexName: "books"
// });
</script>

<template>
    <h1>Search</h1>

    <ais-instant-search :search-client="searchClient" index-name="books">
        <ais-search-box />
        <ais-stats />

        <ais-hits>
            <template #item="{ item }">
                <ais-highlight attribute="title" :hit="item" />
            </template>
        </ais-hits>
    </ais-instant-search>
</template>

<style scoped></style>
