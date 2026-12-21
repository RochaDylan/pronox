<script setup lang="ts">
import ActionButton from '@/components/ActionButton.vue';
import PointsBadge from '@/components/PointsBadge.vue';
import { getInitials } from '@/composables/useInitials';
import { formatDate } from '@/lib/date';
import type { Game } from '@/types';
import { useForm } from '@inertiajs/vue3';
import { PhMinus, PhPlus } from '@phosphor-icons/vue';
import { computed, ref } from 'vue';

const props = defineProps<{
    game: Game;
}>();

type Field = 'home_score' | 'away_score';

const prediction = computed(() => props.game.predictions?.[0]);

const isFinished = computed(() => props.game.status === 'finished');

const editing = ref(false);

const form = useForm({
    home_score: prediction.value?.home_score ?? 0,
    away_score: prediction.value?.away_score ?? 0,
});

const increment = (field: Field) => {
    form[field]++;
};

const decrement = (field: Field) => {
    form[field] = Math.max(0, form[field] - 1);
};

const cancel = () => {
    form.reset();
    editing.value = false;
};

const submit = () => {
    form.post(route('user.games.prediction', { game: props.game.id }), {
        preserveScroll: true,
        onSuccess: () => {
            editing.value = false;
            form.defaults();
        },
    });
};
</script>

<template>
    <div
        class="flex flex-col gap-2 rounded-[19px] border bg-[#131313] px-4 py-3 text-[#F2F2F2]"
        :class="prediction ? 'border-[#C8F25C]' : 'border-[#262626]'"
    >
        <div class="flex items-center justify-between gap-2 font-['Doto'] text-[11px] font-bold uppercase tracking-[0.46px]">
            <span class="truncate text-[#8C8C8C]">{{ game.competition?.name }}</span>
            <span v-if="isFinished" class="shrink-0 text-[#8C8C8C]">Terminé · {{ formatDate(game.kickoff_at) }}</span>
            <span v-else class="shrink-0 text-[#8C8C8C]">
                Coup d'envoi <span class="text-[#C8F25C]">{{ formatDate(game.kickoff_at) }}</span>
            </span>
        </div>

        <div class="flex items-center gap-2">
            <div class="flex min-w-0 flex-1 flex-col items-center gap-1.5 text-center">
                <div class="flex size-9 items-center justify-center font-['Barlow_Condensed'] text-[13px] font-bold">
                    <img v-if="game.home_team_logo" :src="game.home_team_logo" :alt="game.home_team" class="size-7 object-contain" />
                    <template v-else>{{ getInitials(game.home_team) }}</template>
                </div>
                <span class="w-full truncate font-['Barlow_Condensed'] text-[13px] font-bold uppercase">{{ game.home_team }}</span>
            </div>

            <div v-if="isFinished" class="flex flex-col items-center gap-1.5">
                <span class="font-['Doto'] text-[10px] font-bold uppercase tracking-[0.46px] text-[#8C8C8C]">Score final</span>
                <div class="flex items-center gap-2 font-['Doto'] text-[24px] font-black">
                    <span>{{ game.home_score }}</span>
                    <span class="font-['Barlow_Condensed'] text-xl text-[#8C8C8C]">:</span>
                    <span>{{ game.away_score }}</span>
                </div>
                <div class="flex items-center gap-2 font-['Barlow_Condensed'] text-[13px] font-semibold text-[#8C8C8C]">
                    <span>
                        Ton prono <span class="text-[#F2F2F2]">{{ prediction?.home_score }} : {{ prediction?.away_score }}</span>
                    </span>
                    <PointsBadge :points="prediction?.points ?? 0" />
                </div>
            </div>

            <div v-else class="flex flex-col items-center gap-1">
                <span class="font-['Doto'] text-[10px] font-bold uppercase tracking-[0.46px] text-[#8C8C8C]">Ton prono</span>

                <div v-if="editing" class="flex items-start gap-2">
                    <div class="flex flex-col items-center gap-1.5">
                        <div
                            class="flex h-10 w-[58px] items-center justify-center rounded-[6px] border border-[#C8F25C] bg-[#0A0A0A] font-['Doto'] text-[20px] font-black text-[#C8F25C]"
                        >
                            {{ form.home_score }}
                        </div>
                        <div class="flex gap-1">
                            <button
                                type="button"
                                class="flex size-[27px] items-center justify-center rounded-[6px] border border-[#2E2E2E] bg-[#1F1F1F] text-[#F2F2F2] disabled:opacity-40"
                                :disabled="form.home_score === 0"
                                aria-label="Retirer un but à domicile"
                                @click="decrement('home_score')"
                            >
                                <PhMinus :size="13" weight="bold" />
                            </button>
                            <button
                                type="button"
                                class="flex size-[27px] items-center justify-center rounded-[6px] border border-[#2E2E2E] bg-[#1F1F1F] text-[#F2F2F2]"
                                aria-label="Ajouter un but à domicile"
                                @click="increment('home_score')"
                            >
                                <PhPlus :size="13" weight="bold" />
                            </button>
                        </div>
                    </div>

                    <span class="flex h-10 items-center font-['Barlow_Condensed'] text-xl font-bold text-[#8C8C8C]">:</span>

                    <div class="flex flex-col items-center gap-1.5">
                        <div
                            class="flex h-10 w-[58px] items-center justify-center rounded-[6px] border border-[#C8F25C] bg-[#0A0A0A] font-['Doto'] text-[20px] font-black text-[#C8F25C]"
                        >
                            {{ form.away_score }}
                        </div>
                        <div class="flex gap-1">
                            <button
                                type="button"
                                class="flex size-[27px] items-center justify-center rounded-[6px] border border-[#2E2E2E] bg-[#1F1F1F] text-[#F2F2F2] disabled:opacity-40"
                                :disabled="form.away_score === 0"
                                aria-label="Retirer un but à l'extérieur"
                                @click="decrement('away_score')"
                            >
                                <PhMinus :size="13" weight="bold" />
                            </button>
                            <button
                                type="button"
                                class="flex size-[27px] items-center justify-center rounded-[6px] border border-[#2E2E2E] bg-[#1F1F1F] text-[#F2F2F2]"
                                aria-label="Ajouter un but à l'extérieur"
                                @click="increment('away_score')"
                            >
                                <PhPlus :size="13" weight="bold" />
                            </button>
                        </div>
                    </div>
                </div>

                <div v-else-if="prediction" class="flex items-center gap-2">
                    <div
                        class="flex h-10 w-9 items-center justify-center rounded-[6px] bg-[#0A0A0A] font-['Doto'] text-[20px] font-black text-[#C8F25C]"
                    >
                        {{ prediction.home_score }}
                    </div>
                    <span class="font-['Barlow_Condensed'] text-xl font-bold text-[#8C8C8C]">:</span>
                    <div
                        class="flex h-10 w-9 items-center justify-center rounded-[6px] bg-[#0A0A0A] font-['Doto'] text-[20px] font-black text-[#C8F25C]"
                    >
                        {{ prediction.away_score }}
                    </div>
                </div>

                <span v-else class="font-['Doto'] text-[20px] font-black text-[#5A5A5A]">- : -</span>
            </div>

            <div class="flex min-w-0 flex-1 flex-col items-center gap-1.5 text-center">
                <div class="flex size-9 items-center justify-center font-['Barlow_Condensed'] text-[13px] font-bold">
                    <img v-if="game.away_team_logo" :src="game.away_team_logo" :alt="game.away_team" class="size-7 object-contain" />
                    <template v-else>{{ getInitials(game.away_team) }}</template>
                </div>
                <span class="w-full truncate font-['Barlow_Condensed'] text-[13px] font-bold uppercase">{{ game.away_team }}</span>
            </div>
        </div>

        <template v-if="!isFinished">
            <div v-if="editing" class="flex gap-2">
                <ActionButton variant="muted" @click="cancel">Annuler</ActionButton>
                <ActionButton variant="primary" :disabled="form.processing" @click="submit">Valider mon prono</ActionButton>
            </div>

            <div v-else class="mx-auto flex w-1/2">
                <ActionButton v-if="prediction" variant="muted" @click="editing = true">Modifier</ActionButton>
                <ActionButton v-else variant="primary" @click="editing = true">Pronostiquer</ActionButton>
            </div>
        </template>
    </div>
</template>
