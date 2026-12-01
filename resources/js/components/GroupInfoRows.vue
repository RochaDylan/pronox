<script setup lang="ts">
import type { Group } from '@/types';

const props = defineProps<{
    group: Group;
}>();

const rows = [
    { label: "Code d'invitation", value: props.group.invitation_code, code: true },
    { label: 'Créé par', value: `@${props.group.creator?.name}` },
    { label: 'Compétition', value: props.group.competition?.name ?? 'Toutes compétitions' },
    { label: 'Membres', value: props.group.users?.length ?? 0 },
];
</script>

<template>
    <section class="flex flex-col rounded-[19px] border border-[#262626] bg-[#131313] px-4 text-[#F2F2F2]">
        <div
            v-for="row in rows"
            :key="row.label"
            class="flex items-center justify-between border-t border-[#1F1F1F] py-3 font-['Barlow_Condensed'] text-[14px] first:border-t-0"
        >
            <span class="text-[#8C8C8C]">{{ row.label }}</span>
            <span :class="row.code ? `font-['Doto'] text-[15px] font-bold tracking-[1px] text-[#C4C4C4]` : 'font-semibold'">{{ row.value }}</span>
        </div>
    </section>
</template>
