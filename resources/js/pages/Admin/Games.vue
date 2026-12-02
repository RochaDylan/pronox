<script setup lang="ts">
import FilterTabs from '@/components/FilterTabs.vue';
import GameCard from '@/components/GameCard.vue';
import PageHeader from '@/components/PageHeader.vue';
import Pagination from '@/components/Pagination.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { Game, Paginated } from '@/types';
import { router } from '@inertiajs/vue3';
import { PhMagnifyingGlass } from '@phosphor-icons/vue';
import { watchDebounced } from '@vueuse/core';
import { ref } from 'vue';

const props = defineProps<{
    games: Paginated<Game>;
    upcomingGames: number;
    status: string;
    search: string | null;
}>();

const searchQuery = ref(props.search ?? '');

const filters = [
    {
        key: 'upcoming',
        label: 'À venir',
    },
    {
        key: 'today',
        label: "Aujourd'hui",
    },
    {
        key: 'finished',
        label: 'Terminés',
    },
    {
        key: 'postponed',
        label: 'Reportés',
    },
];

const submitSearch = () => {
    router.get(
        route('admin.games'),
        { search: searchQuery.value, status: props.status },
        { preserveState: true, preserveScroll: true, replace: true },
    );
};

watchDebounced(searchQuery, submitSearch, {});
</script>

<template>
    <AdminLayout>
        <div class="flex flex-col gap-4 p-5">
            <PageHeader title="Matchs" :subtitle="`${upcomingGames} à venir`" />

            <div class="flex items-center gap-2.5 rounded-[6px] border border-[#262626] bg-[#131313] px-3.5 py-[13px]">
                <PhMagnifyingGlass :size="18" class="shrink-0 text-[#8C8C8C]" />
                <input
                    type="text"
                    placeholder="Rechercher une équipe ou une compétition"
                    class="w-full bg-transparent font-['Barlow_Condensed'] text-[15px] font-medium text-[#F2F2F2] outline-none placeholder:text-[#8C8C8C]"
                    v-model="searchQuery"
                />
            </div>

            <FilterTabs :active="status" route-name="admin.games" :params="{ search }" :tabs="filters" />

            <div class="flex flex-col gap-[14px]">
                <GameCard v-for="game in games.data" :key="game.id" :game="game" :show-details="true"> </GameCard>
            </div>

            <Pagination :pagination="games" />
        </div>
    </AdminLayout>
</template>
