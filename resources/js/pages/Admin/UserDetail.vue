<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import PointsBadge from '@/components/PointsBadge.vue';
import { getInitials } from '@/composables/useInitials';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { formatFullDate } from '@/lib/date';
import type { Group, User, UserPredictions } from '@/types';
import { Link } from '@inertiajs/vue3';
import { PhCaretRight } from '@phosphor-icons/vue';

const props = defineProps<{
    user: User;
    exactScore: number;
    totalPredictions: number;
    rank: number;
    lastPredictions: UserPredictions[];
    groups: Group[];
}>();

const tiles = [
    { label: 'Points', value: props.user.points },
    { label: 'Rang mondial', value: `${props.rank}e` },
    { label: 'Scores exacts', value: props.exactScore },
    { label: 'Pronostics', value: props.totalPredictions },
];

const roles = {
    admin: 'Admin',
    member: 'Membre',
};
</script>

<template>
    <AdminLayout>
        <div class="flex flex-col gap-[14px] px-[15px] pb-4 pt-12 text-[#F2F2F2]">
            <PageHeader
                title="Détail du joueur"
                :subtitle="`Inscrit depuis le ${formatFullDate(user.created_at)}`"
                :back-href="route('admin.users')"
            />

            <section class="flex items-center gap-4 rounded-[19px] border border-[#262626] bg-[#131313] p-4">
                <div
                    class="flex size-[62px] shrink-0 items-center justify-center rounded-full border-2 border-[#C8F25C] font-['Barlow_Condensed'] text-[17px] font-bold"
                >
                    {{ getInitials(user.name) }}
                </div>
                <div class="flex min-w-0 flex-col gap-1">
                    <span class="truncate font-['Barlow_Condensed'] text-[22px] font-bold">{{ user.name }}</span>
                    <span class="truncate font-['Barlow_Condensed'] text-[13.5px] text-[#C4C4C4]">{{ user.email }}</span>
                    <div class="flex gap-1.5 pt-0.5">
                        <span
                            class="rounded-[4px] border border-[#5A5A5A] px-1.5 py-[2px] font-['Barlow_Condensed'] text-[11px] font-bold uppercase tracking-[0.5px] text-[#C4C4C4]"
                        >
                            {{ user.role === 'admin' ? 'Admin' : 'Joueur' }}
                        </span>
                    </div>
                </div>
            </section>

            <div class="grid grid-cols-2 gap-[10px]">
                <div v-for="tile in tiles" :key="tile.label" class="flex flex-col gap-1 rounded-[19px] border border-[#262626] bg-[#131313] p-4">
                    <span class="font-['Doto'] text-[26px] font-black leading-none">{{ tile.value }}</span>
                    <span class="font-['Barlow_Condensed'] text-[13.5px] font-medium text-[#8C8C8C]">{{ tile.label }}</span>
                </div>
            </div>

            <section class="flex flex-col rounded-[19px] border border-[#262626] bg-[#131313] px-4 pb-1 pt-3.5">
                <span class="pb-2 font-['Doto'] text-[11.5px] font-bold uppercase tracking-[0.46px] text-[#8C8C8C]"
                    >Groupes · {{ groups.length }}</span
                >

                <div v-for="group in groups" :key="group.id" class="flex items-center gap-3 border-t border-[#1F1F1F] py-3">
                    <div
                        class="flex size-[34px] shrink-0 items-center justify-center rounded-[6px] bg-[#1F1F1F] font-['Barlow_Condensed'] text-xs font-bold"
                    >
                        {{ getInitials(group.name) }}
                    </div>
                    <div class="flex min-w-0 flex-1 flex-col">
                        <span class="truncate font-['Barlow_Condensed'] text-base font-semibold">{{ group.name }}</span>
                        <span class="font-['Barlow_Condensed'] text-[13px] text-[#8C8C8C]">
                            {{ roles[group.pivot?.role ?? 'member'] }} · {{ group.pivot?.points ?? 0 }} pts dans le groupe
                        </span>
                    </div>
                    <Link
                        :href="route('admin.groups.show', { group: group.id })"
                        class="flex shrink-0 items-center justify-center rounded-full text-[#8C8C8C] outline-none transition-colors hover:bg-[#1F1F1F] hover:text-[#F2F2F2]"
                        aria-label="Voir le groupe"
                    >
                        <PhCaretRight :size="16" weight="bold" class="text-[#8C8C8C]" />
                    </Link>
                </div>

                <p v-if="groups.length === 0" class="border-t border-[#1F1F1F] py-4 text-center font-['Barlow_Condensed'] text-[14px] text-[#8C8C8C]">
                    Aucun groupe
                </p>
            </section>

            <section class="flex flex-col rounded-[19px] border border-[#262626] bg-[#131313] px-4 pb-1 pt-3.5">
                <span class="pb-2 font-['Doto'] text-[11.5px] font-bold uppercase tracking-[0.46px] text-[#8C8C8C]">Derniers pronostics</span>

                <div v-for="prediction in lastPredictions" :key="prediction.id" class="flex items-center gap-3 border-t border-[#1F1F1F] py-3">
                    <div class="flex min-w-0 flex-1 flex-col">
                        <span class="truncate font-['Barlow_Condensed'] text-base font-semibold">
                            {{ prediction.game.home_team }} - {{ prediction.game.away_team }}
                        </span>
                        <span class="font-['Barlow_Condensed'] text-[13px] text-[#8C8C8C]">
                            Prono {{ prediction.home_score }} - {{ prediction.away_score }}
                            <template v-if="prediction.game.home_score !== null">
                                · Résultat {{ prediction.game.home_score }} - {{ prediction.game.away_score }}
                            </template>
                        </span>
                    </div>
                    <PointsBadge :points="prediction.points" />
                </div>

                <p
                    v-if="lastPredictions.length === 0"
                    class="border-t border-[#1F1F1F] py-4 text-center font-['Barlow_Condensed'] text-[14px] text-[#8C8C8C]"
                >
                    Aucun pronostic
                </p>
            </section>
        </div>
    </AdminLayout>
</template>
