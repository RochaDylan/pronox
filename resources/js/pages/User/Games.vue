<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import FilterTabs from '@/components/FilterTabs.vue';
import Pagination from '@/components/Pagination.vue';
import PredictionCard from '@/components/PredictionCard.vue';
import UserStatsCard from '@/components/UserStatsCard.vue';
import { getInitials } from '@/composables/useInitials';
import UserLayout from '@/layouts/UserLayout.vue';
import type { Competition, Game, Paginated, User, UserStats } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import { PhBell } from '@phosphor-icons/vue';
import { computed } from 'vue';

const props = defineProps<{
    games: Paginated<Game>;
    competitions: Competition[];
    competition: string | null;
    stats: UserStats;
    status: string;
}>();

const user = usePage<{ auth: { user: User } }>().props.auth.user;

const tabs = computed(() => [{ key: '', label: 'Tous' }, ...props.competitions.map((c) => ({ key: String(c.id), label: c.name }))]);

const statusTabs = [
    {
        key: 'upcoming',
        label: 'À venir',
    },
    {
        key: 'finished',
        label: 'Terminés',
    },
];
</script>

<template>
    <UserLayout>
        <div class="flex min-h-screen flex-col gap-4 bg-[#0A0A0A] px-4 pb-4 pt-10 text-[#F2F2F2]">
            <header class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <AppLogoIcon class="size-9" />
                    <span class="font-['Doto'] text-[26px] font-black uppercase tracking-[1px] text-[#C8F25C]">Pronox</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <button type="button" class="flex size-10 items-center justify-center rounded-full bg-[#131313]" aria-label="Notifications">
                        <PhBell :size="19" weight="bold" />
                    </button>
                    <Link
                        :href="route('user.profile')"
                        class="flex size-10 items-center justify-center rounded-full bg-[#131313] font-['Barlow_Condensed'] text-[13px] font-bold"
                    >
                        {{ getInitials(user.name) }}
                    </Link>
                </div>
            </header>

            <UserStatsCard :stats="stats" />

            <h1 class="font-['Barlow_Condensed'] text-[20px] font-bold uppercase tracking-[0.4px]">Pronostics disponibles</h1>

            <FilterTabs :tabs="tabs" :active="competition ?? ''" route-name="user.games" param-name="competition" :params="{ status }" />
            <FilterTabs :tabs="statusTabs" :active="status" route-name="user.games" :params="{ competition }" />

            <div class="flex flex-col gap-3">
                <PredictionCard v-for="game in games.data" :key="game.id" :game="game" />
            </div>

            <p v-if="games.data.length === 0" class="py-8 text-center font-['Barlow_Condensed'] text-[15px] font-medium text-[#8C8C8C]">
                Aucun match à pronostiquer
            </p>

            <Pagination :pagination="games" />
        </div>
    </UserLayout>
</template>
