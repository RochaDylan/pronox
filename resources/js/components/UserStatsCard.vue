<script setup lang="ts">
import type { UserStats } from '@/types';
import { computed } from 'vue';

const props = defineProps<{ stats: UserStats }>();

const tiles = computed(() => [
    { label: 'Points', value: props.stats.points ?? 0 },
    { label: 'Rang mondial', value: props.stats.rank ?? 0 },
    { label: 'Scores exacts', value: props.stats.exactScore ?? 0 },
]);
</script>

<template>
    <section class="flex flex-col gap-3 rounded-[19px] border border-[#262626] bg-[#131313] p-4">
        <div class="flex items-center justify-between font-['Doto'] text-[11px] font-bold uppercase tracking-[0.46px]">
            <span class="text-[#8C8C8C]">Mes statistiques</span>
            <div class="text-[#C8F25C]">Classements</div>
        </div>
        <div class="flex justify-between">
            <div v-for="tile in tiles" :key="tile.label" class="flex flex-col gap-1.5">
                <div class="flex gap-1">
                    <span
                        v-for="(digit, index) in String(tile.value)"
                        :key="index"
                        class="flex h-8 w-6 items-center justify-center rounded-[4px] bg-[#1F1F1F] font-['Doto'] text-[18px] font-black"
                    >
                        {{ digit }}
                    </span>
                </div>
                <span class="font-['Barlow_Condensed'] text-[12px] font-semibold uppercase text-[#8C8C8C]">{{ tile.label }}</span>
            </div>
        </div>
    </section>
</template>
