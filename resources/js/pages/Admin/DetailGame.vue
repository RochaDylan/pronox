<script setup lang="ts">
import GameScoreCard from '@/components/GameScoreCard.vue';
import PlayerPredictions from '@/components/PlayerPredictions.vue';
import PredictionStats from '@/components/PredictionStats.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { Game, GameStats, Prediction } from '@/types';
import { Link } from '@inertiajs/vue3';
import { PhCaretLeft } from '@phosphor-icons/vue';

const props = defineProps<{
    game: Game;
    stats: GameStats;
    predictions: Prediction[];
}>();
</script>

<template>
    <AdminLayout>
        <div class="flex flex-col gap-[14px] px-[15px] pb-4 pt-12">
            <div class="flex items-center gap-3 text-[#F2F2F2]">
                <Link
                    :href="route('admin.games')"
                    class="flex size-[49px] shrink-0 items-center justify-center rounded-full bg-[#131313]"
                    aria-label="Retour"
                >
                    <PhCaretLeft :size="21" weight="bold" />
                </Link>
                <div class="flex min-w-0 flex-col gap-0.5">
                    <h1 class="font-['Barlow_Condensed'] text-[27.5px] font-bold uppercase tracking-[0.55px]">Détail du match</h1>
                    <p class="font-['Doto'] text-[11.5px] font-bold tracking-[0.46px] text-[#8C8C8C]">{{ game.competition?.name }}</p>
                </div>
            </div>

            <GameScoreCard :game="game" />

            <PredictionStats :game="game" :stats="stats" />

            <PlayerPredictions :predictions="predictions" />
        </div>
    </AdminLayout>
</template>
