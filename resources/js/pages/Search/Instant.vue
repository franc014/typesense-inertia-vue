<template>
    <div class="container mx-auto h-screen space-y-2 bg-emerald-50 px-10 py-20">
        <h1 class="text-2xl text-black">Search</h1>
        <ais-instant-search :search-client="searchClient" index-name="books">
            <ais-search-box />
            <ais-stats />
            <ais-hits>
                <template #item="{ item }">
                    <ais-highlight attribute="title" :hit="item" />
                </template>
            </ais-hits>
        </ais-instant-search>
    </div>
</template>

<script setup lang="ts">
import TypesenseInstantSearchAdapter from 'typesense-instantsearch-adapter';

const typesenseInstantsearchAdapter = new TypesenseInstantSearchAdapter({
    server: {
        apiKey: 'xyz', // Be sure to use the search-only-api-key
        nodes: [
            {
                host: 'localhost',
                port: 8108,
                protocol: 'http',
            },
        ],
    },

    additionalSearchParameters: {
        query_by: 'title',
    },
});
const searchClient = typesenseInstantsearchAdapter.searchClient;

/* const search = instantsearch({
    searchClient,
    indexName: 'books',
}); */
</script>

<style scoped>
@reference '../../../css/app.css';

.ais-SearchBox-input {
    @apply h-12 w-full border border-zinc-600 bg-amber-400 p-2 text-zinc-600;
}

ul {
    @apply bg-pink-100 p-2;
}

ul li > * {
    @apply bg-indigo-200;
}
</style>
