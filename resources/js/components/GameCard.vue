<script setup lang="ts">
import ActionButton from '@/components/ActionButton.vue';
import { getInitials } from '@/composables/useInitials';
import { formatDate, formatTime } from '@/lib/date';
import { gameStatus } from '@/lib/gameStatus';
import type { Game } from '@/types';
import { Link, router } from '@inertiajs/vue3';
import { PhCaretRight, PhProhibit } from '@phosphor-icons/vue';
import { computed } from 'vue';

const props = defineProps<{
    game: Game;
}>();

const style = computed(() => gameStatus[props.game.status]);

const hasScore = computed(() => props.game.home_score !== null && props.game.away_score !== null);

const cancelGame = () => {
    router.patch(
        route('admin.games.cancel', { game: props.game.id }),
        {},
        {
            preserveScroll: true,
        },
    );
};
</script>

<template>
    <div class="flex flex-col gap-[14px] rounded-[19px] border bg-[#131313] p-4 text-[#F2F2F2]" :class="style.border">
        <div class="flex items-center justify-between">
            <span class="font-['Doto'] text-[11.5px] font-bold uppercase tracking-[0.46px] text-[#8C8C8C]">{{ game.competition?.name }}</span>
            <span
                class="rounded-[4px] px-2 py-[3px] font-['Barlow_Condensed'] text-[12.5px] font-bold uppercase tracking-[0.75px]"
                :class="style.badge"
            >
                {{ game.status === 'scheduled' ? formatDate(game.kickoff_at) : style.label }}
            </span>
        </div>

        <div class="flex items-center gap-2">
            <div class="flex min-w-0 flex-1 flex-col items-center gap-1.5 text-center">
                <div class="flex size-[52px] items-center justify-center rounded-full bg-[#1F1F1F] font-['Barlow_Condensed'] text-[15px] font-bold">
                    <img v-if="game.home_team_logo" :src="game.home_team_logo" :alt="game.home_team" class="size-3/5 object-contain" />
                    <template v-else>{{ getInitials(game.home_team) }}</template>
                </div>
                <span class="font-['Barlow_Condensed'] text-base font-semibold">{{ game.home_team }}</span>
            </div>
            <div v-if="hasScore" class="flex items-center gap-2">
                <div class="flex h-14 w-12 items-center justify-center rounded-[6px] bg-[#0A0A0A] font-['Doto'] text-[26px] font-black">
                    {{ game.home_score }}
                </div>
                <span class="font-['Barlow_Condensed'] text-xl font-bold text-[#8C8C8C]">–</span>
                <div class="flex h-14 w-12 items-center justify-center rounded-[6px] bg-[#0A0A0A] font-['Doto'] text-[26px] font-black">
                    {{ game.away_score }}
                </div>
            </div>

            <div v-else class="flex flex-col items-center gap-0.5">
                <span class="font-['Doto'] text-[22px] font-black text-[#8C8C8C]">VS</span>
                <span class="font-['Barlow_Condensed'] text-[15px] font-bold">{{ formatTime(game.kickoff_at) }}</span>
            </div>

            <div class="flex min-w-0 flex-1 flex-col items-center gap-1.5 text-center">
                <div class="flex size-[52px] items-center justify-center rounded-full bg-[#1F1F1F] font-['Barlow_Condensed'] text-[15px] font-bold">
                    <img v-if="game.away_team_logo" :src="game.away_team_logo" :alt="game.away_team" class="size-3/5 object-contain" />
                    <template v-else>{{ getInitials(game.away_team) }}</template>
                </div>
                <span class="font-['Barlow_Condensed'] text-base font-semibold">{{ game.away_team }}</span>
            </div>
        </div>

        <ActionButton v-if="game.status === 'postponed'" variant="dangerCancel" @click="cancelGame">
            <PhProhibit :size="15" weight="bold" />
            Annuler le match
        </ActionButton>

        <div class="flex items-center justify-between font-['Barlow_Condensed'] text-[13.5px]">
            <span class="font-medium text-[#8C8C8C]">{{ game.predictions_count ?? 0 }} pronostics</span>

            <Link :href="route('admin.games.show', { game: game.id })" class="flex items-center gap-0.5 font-semibold text-[#C8F25C]">
                Détails
                <PhCaretRight :size="16" weight="bold" />
            </Link>
        </div>
    </div>
</template>
