<script setup lang="ts">
import PointsBadge from '@/components/PointsBadge.vue';
import { getInitials } from '@/composables/useInitials';
import type { Prediction } from '@/types';

const props = defineProps<{
    predictions: Prediction[];
}>();
</script>

<template>
    <section class="flex flex-col rounded-[19px] border border-[#262626] bg-[#131313] px-4 pb-1 pt-3.5 text-[#F2F2F2]">
        <div class="flex justify-between pb-2 font-['Doto'] text-[11.5px] font-bold tracking-[0.46px] text-[#8C8C8C]">
            <span class="uppercase">Pronostics des joueurs</span>
            <span>Pts</span>
        </div>

        <div v-for="prediction in predictions" :key="prediction.id" class="flex items-center gap-3 border-t border-[#1F1F1F] py-2.5">
            <div class="flex size-[34px] shrink-0 items-center justify-center rounded-full bg-[#1F1F1F] font-['Barlow_Condensed'] text-xs font-bold">
                {{ getInitials(prediction.user.name) }}
            </div>
            <span class="min-w-0 flex-1 font-['Barlow_Condensed'] text-base font-semibold">{{ prediction.user.name }}</span>
            <span class="font-['Doto'] text-[15px] font-bold">{{ prediction.home_score }} - {{ prediction.away_score }}</span>
            <PointsBadge :points="prediction.points" />
        </div>
    </section>
</template>
