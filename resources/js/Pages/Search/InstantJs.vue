<script setup>
import TypesenseInstantSearchAdapter from "typesense-instantsearch-adapter";
import "instantsearch.css/themes/algolia-min.css";
import { ref } from "vue";

const adapter = new TypesenseInstantSearchAdapter({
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
        sort_by: "_text_match:desc,ratings_count:desc,publication_year:desc",
    },
});
const searchClient = adapter.searchClient;

let searchQuery = ref("Twilight");
</script>

<template>
    <ais-instant-search
        :search-client="searchClient"
        index-name="books"
        class="space-y-2"
    >
        <div class="grid grid-cols-12 gap-8">
            <aside class="col-span-12 xl:col-span-3 space-y-4">
                <ais-panel>
                    <template #header> Authors </template>
                    <ais-refinement-list attribute="authors" />
                </ais-panel>

                <ais-panel>
                    <template #header> Publication Year </template>
                    <ais-numeric-menu
                        attribute="publication_year"
                        :items="[
                            { label: 'All' },
                            { label: '2000 - Now', start: 2000 },
                            { label: '1980 - 1999', start: 1980, end: 1999 },
                            { label: '1900 - 1979', start: 1900, end: 1979 },
                            { label: 'Ancient', end: 1899 },
                        ]"
                    />
                </ais-panel>
            </aside>

            <div class="col-span-12 xl:col-span-9">
                <ais-search-box v-model="searchQuery" />

                <ais-stats />

                <ais-hits>
                    <template #item="{ item }">
                        <h3 class="font-bold">
                            <ais-highlight attribute="title" :hit="item" />
                        </h3>

                        <div>
                            Author(s):<ais-highlight
                                attribute="authors"
                                :hit="item"
                            />
                        </div>
                        <div>Publish Date(s):{{ item.publication_year }}</div>
                    </template>
                </ais-hits>
            </div>
        </div>
    </ais-instant-search>
</template>

<style>
.ais-RefinementList-label {
    display: flex;
    gap: 0.5rem;
    padding: 0.1rem 0rem;
}

.ais-NumericMenu-label {
    display: flex;
    gap: 0.5rem;
    padding: 0.1rem 0rem;
}
</style>
