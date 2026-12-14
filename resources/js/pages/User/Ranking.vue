<script setup lang="ts">
import { getInitials } from '@/composables/useInitials';
import UserLayout from '@/layouts/UserLayout.vue';
import type { User, UserStats } from '@/types';
import { usePage } from '@inertiajs/vue3';
import { PhInfo, PhTarget } from '@phosphor-icons/vue';

const props = defineProps<{
    users: User[];
    stats: UserStats;
}>();

const user = usePage<{ auth: { user: User } }>().props.auth.user;
</script>

<template>
    <UserLayout>
        <div class="flex min-h-screen flex-col gap-4 bg-[#0A0A0A] px-4 pb-24 pt-10 text-[#F2F2F2]">
            <header class="flex items-center justify-between">
                <h1 class="text-[27.5px] font-[Barlow_Condensed] font-bold uppercase tracking-[0.55px]">Classements</h1>
                <button
                    type="button"
                    class="flex size-12 items-center justify-center rounded-full bg-[#131313]"
                    aria-label="Informations sur le classement"
                >
                    <PhInfo :size="21" weight="bold" />
                </button>
            </header>

            <div class="flex rounded-[6px] border border-[#262626] bg-[#131313] p-[3px]">
                <span class="flex h-11 flex-1 items-center justify-center rounded-[6px] bg-[#1F1F1F] text-base font-[Barlow_Condensed] font-bold"
                    >Monde</span
                >
                <span class="flex h-11 flex-1 items-center justify-center text-base font-[Barlow_Condensed] font-bold text-[#8C8C8C]"
                    >Mes groupes</span
                >
            </div>

            <div class="flex justify-end">
                <span class="text-[15px] font-[Barlow_Condensed] font-medium text-[#8C8C8C]">{{ users.length }} joueurs</span>
            </div>

            <div class="grid grid-cols-3 items-end gap-2">
                <div v-if="users[1]" class="flex flex-col items-center">
                    <div class="flex size-[61px] items-center justify-center rounded-full bg-[#1F1F1F] text-[17px] font-[Barlow_Condensed] font-bold">
                        {{ getInitials(users[1].name) }}
                    </div>
                    <span class="mt-1.5 w-full truncate text-center text-base font-[Barlow_Condensed] font-semibold">{{ users[1].name }}</span>
                    <span class="text-[13.5px] font-[Barlow_Condensed] font-medium text-[#8C8C8C]">{{ users[1].points }} pts</span>
                    <div
                        class="mt-2 flex h-[78px] w-full justify-center rounded-b-[6px] rounded-t-[14px] border border-[#262626] bg-[#131313] pt-2 font-[Doto] text-[29px] font-black"
                    >
                        2
                    </div>
                </div>

                <div v-if="users[0]" class="flex flex-col items-center">
                    <div
                        class="flex size-[70px] items-center justify-center rounded-full border-[3px] border-[#C8F25C] bg-[#1F1F1F] text-[17px] font-[Barlow_Condensed] font-bold"
                    >
                        {{ getInitials(users[0].name) }}
                    </div>
                    <span class="mt-1.5 w-full truncate text-center text-base font-[Barlow_Condensed] font-semibold">{{ users[0].name }}</span>
                    <span class="text-[13.5px] font-[Barlow_Condensed] font-medium text-[#8C8C8C]">{{ users[0].points }} pts</span>
                    <div
                        class="mt-2 flex h-[104px] w-full justify-center rounded-b-[6px] rounded-t-[14px] bg-[#C8F25C] pt-2 font-[Doto] text-[29px] font-black text-[#0A0A0A]"
                    >
                        1
                    </div>
                </div>

                <div v-if="users[2]" class="flex flex-col items-center">
                    <div class="flex size-[61px] items-center justify-center rounded-full bg-[#1F1F1F] text-[17px] font-[Barlow_Condensed] font-bold">
                        {{ getInitials(users[2].name) }}
                    </div>
                    <span class="mt-1.5 w-full truncate text-center text-base font-[Barlow_Condensed] font-semibold">{{ users[2].name }}</span>
                    <span class="text-[13.5px] font-[Barlow_Condensed] font-medium text-[#8C8C8C]">{{ users[2].points }} pts</span>
                    <div
                        class="mt-2 flex h-[60px] w-full justify-center rounded-b-[6px] rounded-t-[14px] border border-[#262626] bg-[#131313] pt-2 font-[Doto] text-[29px] font-black"
                    >
                        3
                    </div>
                </div>
            </div>

            <section class="rounded-t-[14px] border border-[#262626] bg-[#131313]">
                <div class="flex items-center px-4 py-3 font-[Doto] text-[11.5px] font-bold uppercase tracking-[0.46px] text-[#8C8C8C]">
                    <span class="w-8">#</span>
                    <span class="flex-1 pl-3">Joueur</span>
                    <span class="w-16">Exacts</span>
                    <span class="w-10 text-right">Pts</span>
                </div>

                <div v-for="(player, index) in users.slice(3)" :key="player.id" class="flex items-center border-t border-[#1F1F1F] px-4 py-2.5">
                    <span class="w-8 text-base font-[Barlow_Condensed] font-semibold text-[#8C8C8C]">{{ index + 4 }}</span>
                    <div class="flex min-w-0 flex-1 items-center gap-2.5 pl-3">
                        <div
                            class="flex size-[38px] shrink-0 items-center justify-center rounded-full bg-[#1F1F1F] text-[13.5px] font-[Barlow_Condensed] font-bold"
                        >
                            {{ getInitials(player.name) }}
                        </div>
                        <span class="truncate text-base font-[Barlow_Condensed] font-semibold">{{ player.name }}</span>
                    </div>
                    <span class="flex w-16 items-center gap-1 text-[15px] font-[Barlow_Condensed] font-medium text-[#8C8C8C]">
                        <PhTarget :size="15" weight="bold" />
                        {{ player.exactScore }}
                    </span>
                    <span class="w-10 text-right text-[19px] font-[Barlow_Condensed] font-bold">{{ player.points }}</span>
                </div>

                <p
                    v-if="users.length < 4"
                    class="border-t border-[#1F1F1F] px-4 py-3 text-[13.5px] font-[Barlow_Condensed] font-medium text-[#8C8C8C]"
                >
                    Aucun autre joueur pour le moment.
                </p>
            </section>
        </div>

        <div class="fixed bottom-[72px] left-4 right-4 z-40 flex h-[59px] items-center gap-3 rounded-[10px] bg-[#C8F25C] px-4 text-[#0A0A0A]">
            <span class="w-16 text-[19px] font-[Barlow_Condensed] font-bold uppercase tracking-[0.38px]">{{ stats.rank }}</span>
            <div
                class="flex size-[38px] shrink-0 items-center justify-center rounded-full bg-[#0A0A0A] text-[13.5px] font-[Barlow_Condensed] font-bold text-[#F2F2F2]"
            >
                {{ getInitials(user.name) }}
            </div>
            <span class="flex-1 text-base font-[Barlow_Condensed] font-bold">Moi</span>
            <span class="flex items-center gap-1 text-base font-[Barlow_Condensed] font-medium">
                <PhTarget :size="15" weight="bold" />
                {{ stats.exactScore }}
            </span>
            <span class="text-[19px] font-[Barlow_Condensed] font-bold uppercase tracking-[0.38px]">{{ stats.points }} pts</span>
        </div>
    </UserLayout>
</template>
