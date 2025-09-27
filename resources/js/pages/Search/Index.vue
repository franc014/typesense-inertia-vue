<template>
    <div class="container mx-auto h-screen space-y-2 bg-emerald-50 px-10 py-20">
        <h1 class="text-2xl text-black">Search</h1>
        <input
            type="search"
            v-model="query"
            class="h-12 w-full border border-zinc-600 p-2 text-zinc-600"
        />

        <div v-if="results.length">
            <ul>
                <li v-for="result in results" v-html="result"></li>
            </ul>
        </div>
    </div>
</template>

<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

let query = ref('');

const props = defineProps({
    results: Array,
    default: () => [],
});

let timeout = null;

watch(query, (newQuery) => {
    clearTimeout(timeout);
    timeout = setTimeout(() => {
        router.reload({
            data: {
                q: newQuery,
            },
        });
    }, 500);
});
</script>

<style scoped>
@reference '../../../css/app.css';
ul {
    @apply bg-pink-100 p-2;
}

ul li > * {
    @apply bg-indigo-200;
}
</style>
