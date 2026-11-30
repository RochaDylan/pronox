<script setup lang="ts">
import type { Game, GameStats } from '@/types';
import { computed } from 'vue';

const props = defineProps<{
    game: Game;
    stats: GameStats;
}>();

const percent = (count: number) => {
    if (props.stats.total === 0) return 0;
    return Math.round((count / props.stats.total) * 100);
};

const bars = computed(() => {
    const { home_score: home, away_score: away } = props.game;
    const hasScore = home !== null && away !== null;

    return [
        {
            label: `Victoire ${props.game.home_team}`,
            percent: percent(props.stats.home),
            isResult: hasScore && home > away,
        },
        {
            label: `Match nul`,
            percent: percent(props.stats.draw),
            isResult: hasScore && home === away,
        },
        {
            label: `Victoire ${props.game.away_team}`,
            percent: percent(props.stats.away),
            isResult: hasScore && home < away,
        },
    ];
});
</script>

<template>
    <section class="flex flex-col gap-3 rounded-[19px] border border-[#262626] bg-[#131313] p-4 text-[#F2F2F2]">
        <div class="flex items-center justify-between">
            <span class="font-['Doto'] text-[11.5px] font-bold uppercase tracking-[0.46px] text-[#8C8C8C]">Pronostics</span>
            <span class="font-['Barlow_Condensed'] text-base font-bold">{{ stats.total }}</span>
        </div>

        <div v-for="bar in bars" :key="bar.label" class="flex flex-col gap-1.5">
            <div class="flex justify-between font-['Barlow_Condensed'] text-sm">
                <span class="font-medium">{{ bar.label }}</span>
                <span class="font-bold" :class="bar.isResult ? 'text-[#C8F25C]' : ''">{{ bar.percent }}%</span>
            </div>
            <div class="h-1.5 w-full overflow-hidden rounded-[3px] bg-[#1F1F1F]">
                <div
                    class="h-full rounded-[3px] transition-[width] duration-500"
                    :class="bar.isResult ? 'bg-[#C8F25C]' : 'bg-[#5A5A5A]'"
                    :style="{ width: bar.percent + '%' }"
                ></div>
            </div>
        </div>

        <div class="flex gap-2.5">
            <div class="flex flex-1 flex-col gap-0.5 rounded-[6px] bg-[#1F1F1F] px-3 py-2.5">
                <span class="font-['Doto'] text-[22px] font-black">{{ stats.exact }}</span>
                <span class="font-['Barlow_Condensed'] text-[13px] font-medium text-[#8C8C8C]">Scores exacts</span>
            </div>
            <div class="flex flex-1 flex-col gap-0.5 rounded-[6px] bg-[#1F1F1F] px-3 py-2.5">
                <span class="font-['Doto'] text-[22px] font-black">{{ stats.points }}</span>
                <span class="font-['Barlow_Condensed'] text-[13px] font-medium text-[#8C8C8C]">Points distribués</span>
            </div>
        </div>
    </section>
</template>
