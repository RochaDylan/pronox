<script setup lang="ts">
import { getInitials } from '@/composables/useInitials';
import type { User } from '@/types';
import { PhCrown } from '@phosphor-icons/vue';

defineProps<{
    users: User[];
    totalPoints: number;
}>();
</script>

<template>
    <section class="flex flex-col rounded-[19px] border border-[#262626] bg-[#131313] px-4 pb-1 pt-3.5 text-[#F2F2F2]">
        <div class="flex justify-between pb-2 font-['Doto'] text-[11.5px] font-bold tracking-[0.46px] text-[#8C8C8C]">
            <span class="uppercase">Membres · {{ users.length }}</span>
            <span>{{ totalPoints }} Pts</span>
        </div>

        <div
            v-for="(user, index) in users"
            :key="user.id"
            class="flex items-center gap-3 border-t border-[#1F1F1F] py-2.5"
            :class="{ '-mx-2 rounded-xl border-t-transparent bg-[#C8F25C]/[0.06] px-2': index === 0 }"
        >
            <PhCrown v-if="index === 0" :size="16" weight="fill" class="w-4 shrink-0 text-[#C8F25C]" />
            <span v-else class="w-4 shrink-0 font-['Barlow_Condensed'] text-[15px] font-semibold text-[#8C8C8C]">{{ index + 1 }}</span>
            <div class="flex size-[34px] shrink-0 items-center justify-center rounded-full bg-[#1F1F1F] font-['Barlow_Condensed'] text-xs font-bold">
                {{ getInitials(user.name) }}
            </div>
            <div class="flex min-w-0 flex-1 items-center gap-2">
                <span class="truncate font-['Barlow_Condensed'] text-base font-semibold">{{ user.name }}</span>
                <span
                    v-if="user.pivot?.role === 'admin'"
                    class="shrink-0 rounded-[4px] bg-[#C8F25C] px-2 py-[2px] font-['Barlow_Condensed'] text-[11px] font-bold uppercase tracking-[0.5px] text-[#0A0A0A]"
                >
                    Admin
                </span>
            </div>
            <span class="font-['Barlow_Condensed'] text-[17px] font-bold" :class="{ 'text-[#C8F25C]': index === 0 }">{{
                user.pivot?.points ?? 0
            }}</span>
        </div>
    </section>
</template>
