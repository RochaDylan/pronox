<script setup lang="ts">
import { getInitials } from '@/composables/useInitials';
import UserLayout from '@/layouts/UserLayout.vue';
import type { Group, User } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import { PhCaretLeft, PhTarget } from '@phosphor-icons/vue';

const props = defineProps<{
    group: Group;
    members: User[];
    rank: number;
}>();

const user = usePage<{ auth: { user: User } }>().props.auth.user;

const me = props.members.find((member) => member.id === user.id);
</script>

<template>
    <UserLayout>
        <div class="flex min-h-screen flex-col gap-4 bg-[#0A0A0A] px-4 pb-24 pt-10 text-[#F2F2F2]">
            <header class="flex items-center gap-4">
                <Link
                    :href="route('user.ranking', { tab: 'tab' })"
                    class="flex size-[46px] shrink-0 items-center justify-center rounded-full bg-[#131313] text-[#F2F2F2]"
                    aria-label="Retour"
                >
                    <PhCaretLeft :size="18" weight="bold" />
                </Link>
                <div class="flex min-w-0 flex-col">
                    <h1 class="truncate font-['Barlow_Condensed'] text-[23px] font-bold uppercase tracking-[0.46px]">{{ group.name }}</h1>
                    <span class="truncate font-['Barlow_Condensed'] text-[13.5px] font-medium text-[#8C8C8C]"
                        >{{ group.competition?.name ?? 'Toutes compétitions' }} · {{ members.length }} membres</span
                    >
                </div>
            </header>

            <div class="flex justify-end">
                <span class="font-['Barlow_Condensed'] text-[15px] font-medium text-[#8C8C8C]">{{ members.length }} membres</span>
            </div>

            <div class="grid grid-cols-3 items-end gap-2">
                <div v-if="members[1]" class="flex flex-col items-center">
                    <div
                        class="flex size-[61px] items-center justify-center rounded-full bg-[#1F1F1F] font-['Barlow_Condensed'] text-[17px] font-bold"
                    >
                        {{ getInitials(members[1].name) }}
                    </div>
                    <span class="mt-1.5 w-full truncate text-center font-['Barlow_Condensed'] text-base font-semibold">{{ members[1].name }}</span>
                    <span class="font-['Barlow_Condensed'] text-[13.5px] font-medium text-[#8C8C8C]">{{ members[1].pivot?.points }} pts</span>
                    <div
                        class="mt-2 flex h-[78px] w-full justify-center rounded-b-[6px] rounded-t-[14px] border border-[#262626] bg-[#131313] pt-2 font-['Doto'] text-[29px] font-black"
                    >
                        2
                    </div>
                </div>

                <div v-if="members[0]" class="flex flex-col items-center">
                    <div
                        class="flex size-[70px] items-center justify-center rounded-full border-[3px] border-[#C8F25C] bg-[#1F1F1F] font-['Barlow_Condensed'] text-[17px] font-bold"
                    >
                        {{ getInitials(members[0].name) }}
                    </div>
                    <span class="mt-1.5 w-full truncate text-center font-['Barlow_Condensed'] text-base font-semibold">{{ members[0].name }}</span>
                    <span class="font-['Barlow_Condensed'] text-[13.5px] font-medium text-[#8C8C8C]">{{ members[0].pivot?.points }} pts</span>
                    <div
                        class="mt-2 flex h-[104px] w-full justify-center rounded-b-[6px] rounded-t-[14px] bg-[#C8F25C] pt-2 font-['Doto'] text-[29px] font-black text-[#0A0A0A]"
                    >
                        1
                    </div>
                </div>

                <div v-if="members[2]" class="flex flex-col items-center">
                    <div
                        class="flex size-[61px] items-center justify-center rounded-full bg-[#1F1F1F] font-['Barlow_Condensed'] text-[17px] font-bold"
                    >
                        {{ getInitials(members[2].name) }}
                    </div>
                    <span class="mt-1.5 w-full truncate text-center font-['Barlow_Condensed'] text-base font-semibold">{{ members[2].name }}</span>
                    <span class="font-['Barlow_Condensed'] text-[13.5px] font-medium text-[#8C8C8C]">{{ members[2].pivot?.points }} pts</span>
                    <div
                        class="mt-2 flex h-[60px] w-full justify-center rounded-b-[6px] rounded-t-[14px] border border-[#262626] bg-[#131313] pt-2 font-['Doto'] text-[29px] font-black"
                    >
                        3
                    </div>
                </div>
            </div>

            <section class="rounded-t-[14px] border border-[#262626] bg-[#131313]">
                <div class="flex items-center px-4 py-3 font-['Doto'] text-[11.5px] font-bold uppercase tracking-[0.46px] text-[#8C8C8C]">
                    <span class="w-8">#</span>
                    <span class="flex-1 pl-3">Joueur</span>
                    <span class="w-16">Exacts</span>
                    <span class="w-10 text-right">Pts</span>
                </div>

                <div v-for="(member, index) in members.slice(3)" :key="member.id" class="flex items-center border-t border-[#1F1F1F] px-4 py-2.5">
                    <span class="w-8 font-['Barlow_Condensed'] text-base font-semibold text-[#8C8C8C]">{{ index + 4 }}</span>
                    <div class="flex min-w-0 flex-1 items-center gap-2.5 pl-3">
                        <div
                            class="flex size-[38px] shrink-0 items-center justify-center rounded-full bg-[#1F1F1F] font-['Barlow_Condensed'] text-[13.5px] font-bold"
                        >
                            {{ getInitials(member.name) }}
                        </div>
                        <span class="truncate font-['Barlow_Condensed'] text-base font-semibold">{{ member.name }}</span>
                    </div>
                    <span class="flex w-16 items-center gap-1 font-['Barlow_Condensed'] text-[15px] font-medium text-[#8C8C8C]">
                        <PhTarget :size="15" weight="bold" />
                        {{ member.exactScore }}
                    </span>
                    <span class="w-10 text-right font-['Barlow_Condensed'] text-[19px] font-bold">{{ member.pivot?.points }}</span>
                </div>

                <p
                    v-if="members.length < 4"
                    class="border-t border-[#1F1F1F] px-4 py-3 font-['Barlow_Condensed'] text-[13.5px] font-medium text-[#8C8C8C]"
                >
                    Aucun autre membre pour le moment.
                </p>
            </section>
        </div>

        <div class="fixed bottom-[72px] left-4 right-4 z-40 flex h-[59px] items-center gap-3 rounded-[10px] bg-[#C8F25C] px-4 text-[#0A0A0A]">
            <span class="w-16 font-['Barlow_Condensed'] text-[19px] font-bold uppercase tracking-[0.38px]">{{ rank }}</span>
            <div
                class="flex size-[38px] shrink-0 items-center justify-center rounded-full bg-[#0A0A0A] font-['Barlow_Condensed'] text-[13.5px] font-bold text-[#F2F2F2]"
            >
                {{ getInitials(me?.name) }}
            </div>
            <span class="flex-1 font-['Barlow_Condensed'] text-base font-bold">Toi</span>
            <span class="flex items-center gap-1 font-['Barlow_Condensed'] text-base font-medium">
                <PhTarget :size="15" weight="bold" />
                {{ me?.exactScore }}
            </span>
            <span class="font-['Barlow_Condensed'] text-[19px] font-bold uppercase tracking-[0.38px]">{{ me?.pivot?.points }} pts</span>
        </div>
    </UserLayout>
</template>
