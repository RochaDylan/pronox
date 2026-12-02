<script setup lang="ts">
import ActionButton from '@/components/ActionButton.vue';
import { getInitials } from '@/composables/useInitials';
import { formatDate } from '@/lib/date';
import { gameStatus } from '@/lib/gameStatus';
import type { Game } from '@/types';
import { router, useForm } from '@inertiajs/vue3';
import { PhArrowClockwise, PhCheck, PhPencilSimple, PhX } from '@phosphor-icons/vue';
import { computed, ref } from 'vue';

const props = defineProps<{
    game: Game;
}>();

const editScore = ref(false);
const style = computed(() => gameStatus[props.game.status]);

const isRecalculating = ref(false);
const isRecalculated = ref(false);

const recalculatePoints = () => {
    router.post(
        route('admin.games.recalculate', { game: props.game.id }),
        {},
        {
            preserveScroll: true,
            onStart: () => {
                isRecalculating.value = true;
            },
            onFinish: () => {
                isRecalculating.value = false;
            },
            onSuccess: () => {
                isRecalculated.value = true;
                setTimeout(() => {
                    isRecalculated.value = false;
                }, 2000);
            },
        },
    );
};

const form = useForm({
    home_score: props.game.home_score,
    away_score: props.game.away_score,
});

const cancelEdit = () => {
    form.reset();
    editScore.value = false;
};

const submitScore = () => {
    form.patch(route('admin.games.score', { game: props.game.id }), {
        preserveScroll: true,
        onSuccess: () => {
            editScore.value = false;
            form.defaults();
        },
    });
};
</script>

<template>
    <section class="flex flex-col gap-[14px] rounded-[19px] border border-[#262626] bg-[#131313] p-4 text-[#F2F2F2]">
        <div class="flex items-center justify-between">
            <span class="font-['Doto'] text-[11.5px] font-bold tracking-[0.46px] text-[#8C8C8C]"
                >{{ style.label }} {{ formatDate(game.kickoff_at) }}</span
            >
            <span
                class="rounded-[4px] px-2 py-[3px] font-['Barlow_Condensed'] text-[12.5px] font-bold uppercase tracking-[0.75px]"
                :class="style.badge"
            >
                {{ style.label }}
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

            <div class="flex flex-col items-center gap-1.5">
                <div class="flex items-center gap-2">
                    <template v-if="editScore">
                        <input
                            v-model.number="form.home_score"
                            type="number"
                            min="0"
                            class="h-16 w-[54px] rounded-[6px] border border-[#C8F25C] bg-[#0A0A0A] text-center font-['Doto'] text-[30px] font-black text-[#F2F2F2] outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none"
                        />

                        <span class="font-['Barlow_Condensed'] text-xl font-bold text-[#8C8C8C]">-</span>
                        <input
                            v-model.number="form.away_score"
                            type="number"
                            min="0"
                            class="h-16 w-[54px] rounded-[6px] border border-[#C8F25C] bg-[#0A0A0A] text-center font-['Doto'] text-[30px] font-black text-[#F2F2F2] outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none"
                        />
                    </template>

                    <template v-else>
                        <div class="flex h-16 w-[54px] items-center justify-center rounded-[6px] bg-[#0A0A0A] font-['Doto'] text-[30px] font-black">
                            {{ game.home_score }}
                        </div>
                        <span class="font-['Barlow_Condensed'] text-xl font-bold text-[#8C8C8C]">-</span>
                        <div class="flex h-16 w-[54px] items-center justify-center rounded-[6px] bg-[#0A0A0A] font-['Doto'] text-[30px] font-black">
                            {{ game.away_score }}
                        </div>
                    </template>
                </div>
                <span class="font-['Doto'] text-[10.5px] font-bold tracking-[0.42px] text-[#8C8C8C]">Score à 90 min</span>
            </div>

            <div class="flex min-w-0 flex-1 flex-col items-center gap-1.5 text-center">
                <div class="flex size-[52px] items-center justify-center rounded-full bg-[#1F1F1F] font-['Barlow_Condensed'] text-[15px] font-bold">
                    <img v-if="game.away_team_logo" :src="game.away_team_logo" :alt="game.away_team" class="size-3/5 object-contain" />
                    <template v-else>{{ getInitials(game.away_team) }}</template>
                </div>
                <span class="font-['Barlow_Condensed'] text-base font-semibold">{{ game.away_team }}</span>
            </div>
        </div>

        <div class="flex gap-3">
            <template v-if="!editScore">
                <ActionButton @click="editScore = true">
                    <PhPencilSimple :size="15" weight="bold" />
                    Corriger le score
                </ActionButton>
                <ActionButton :variant="isRecalculated ? 'success' : 'default'" :disabled="isRecalculating" @click="recalculatePoints">
                    <template v-if="isRecalculated">
                        <PhCheck :size="15" weight="bold" />
                        Points recalculés
                    </template>
                    <template v-else>
                        <PhArrowClockwise :size="15" weight="bold" :class="{ 'animate-spin': isRecalculating }" />
                        Relancer le calcul
                    </template>
                </ActionButton>
            </template>

            <template v-else>
                <ActionButton variant="muted" @click="cancelEdit">
                    <PhX :size="15" weight="bold" />
                    Annuler
                </ActionButton>
                <ActionButton variant="primary" :disabled="form.processing" @click="submitScore">
                    <PhCheck :size="15" weight="bold" />
                    Valider
                </ActionButton>
            </template>
        </div>
    </section>
</template>
