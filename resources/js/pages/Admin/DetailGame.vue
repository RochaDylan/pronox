<script setup lang="ts">
import GameScoreCard from '@/components/GameScoreCard.vue';
import PageHeader from '@/components/PageHeader.vue';
import PlayerPredictions from '@/components/PlayerPredictions.vue';
import PredictionStats from '@/components/PredictionStats.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { Game, GameStats, Prediction } from '@/types';

defineProps<{
    game: Game;
    stats: GameStats;
    predictions: Prediction[];
}>();
</script>

<template>
    <AdminLayout>
        <div class="flex flex-col gap-[14px] px-[15px] pb-4 pt-12">
            <PageHeader title="Détail du match" :subtitle="game.competition?.name" :back-href="route('admin.games')" />

            <GameScoreCard :game="game" />

            <PredictionStats :game="game" :stats="stats" />

            <PlayerPredictions :predictions="predictions" />
        </div>
    </AdminLayout>
</template>
