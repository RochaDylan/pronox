<script setup lang="ts">
import { getInitials } from '@/composables/useInitials';
import type { Competition } from '@/types';

defineProps<{
    competition: Competition;
}>();
</script>

<template>
    <div class="flex items-center gap-3 rounded-[19px] border border-[#262626] bg-[#131313] p-4 text-[#F2F2F2]">
        <div class="flex size-11 shrink-0 items-center justify-center rounded-[6px] bg-[#1F1F1F] font-['Barlow_Condensed'] text-[13px] font-bold">
            {{ getInitials(competition.name) }}
        </div>

        <div class="flex min-w-0 flex-1 flex-col">
            <span class="truncate font-['Barlow_Condensed'] text-base font-semibold">{{ competition.name }}</span>
            <span class="truncate font-['Barlow_Condensed'] text-[13.5px] text-[#8C8C8C]">{{ competition.country }}</span>
        </div>

        <div class="flex shrink-0 flex-col items-end">
            <span class="font-['Doto'] text-[20px] font-black leading-none">{{ competition.games_count ?? 0 }}</span>
            <span class="font-['Barlow_Condensed'] text-[12.5px] font-medium text-[#8C8C8C]">matchs</span>
        </div>
    </div>
</template>
