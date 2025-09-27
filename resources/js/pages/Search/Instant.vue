<template>
    <div class="container mx-auto h-screen space-y-2 bg-emerald-50 px-10 py-20">
        <ais-instant-search
            :search-client="searchClient"
            index-name="books"
            class="space-y-2"
        >
            <div class="grid grid-cols-12 gap-8">
                <aside class="col-span-3 space-y-10">
                    <ais-panel>
                        <template #header> Authors </template>
                        <ais-refinement-list attribute="authors" />
                    </ais-panel>

                    <ais-panel>
                        <template #header> Publicastion Year </template>
                        <ais-numeric-menu
                            attribute="publication_year"
                            :items="[
                                { label: 'All' },
                                { label: '2000-Now', start: 2000 },
                                { label: '1980-2000', start: 1980, end: 2000 },
                                { label: 'Ancient', end: 1980 },
                            ]"
                        />
                    </ais-panel>
                </aside>
                <div class="col-span-9">
                    <ais-search-box v-model="query" />
                    <ais-stats />
                    <ais-hits>
                        <template #item="{ item }">
                            <h3 class="font-bold">
                                <ais-highlight attribute="title" :hit="item" />
                            </h3>
                            <div>
                                Authors:
                                <ais-highlight
                                    attribute="authors"
                                    :hit="item"
                                />
                            </div>
                            <div>
                                Publish Date:
                                {{ item.publication_year }}
                            </div>
                        </template>
                    </ais-hits>
                </div>
            </div>
        </ais-instant-search>
    </div>
</template>

<script setup lang="ts">
import 'instantsearch.css/themes/algolia-min.css';
import TypesenseInstantSearchAdapter from 'typesense-instantsearch-adapter';
import { ref } from 'vue';

const adapter = new TypesenseInstantSearchAdapter({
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
        query_by: 'title, authors',
        //sort_by: '_text_match:desc',
        //sort_by: '_text_match:desc,publication_year:asc', //if there's a tie breaker, sort by publication year
        sort_by: '_text_match:desc,ratings_count:asc,publication_year:asc', //maybe a 3rd tie breaker though ratings should be enough
    },
});
const searchClient = adapter.searchClient;

/* const search = instantsearch({
    searchClient,
    indexName: 'books',
}); */

const query = ref('twilight');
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
