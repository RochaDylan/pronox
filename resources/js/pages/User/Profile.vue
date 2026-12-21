<script setup lang="ts">
import { getInitials } from '@/composables/useInitials';
import UserLayout from '@/layouts/UserLayout.vue';
import type { Competition, User, UserStats } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import { PhCaretRight, PhPencilSimple, PhSignOut, PhUser } from '@phosphor-icons/vue';

defineProps<{
    groupsCount: number;
    stats: UserStats;
    competitions: Competition[];
}>();

const user = usePage<{ auth: { user: User } }>().props.auth.user;
</script>

<template>
    <UserLayout>
        <div class="flex min-h-screen flex-col gap-[18px] bg-[#0A0A0A] px-4 pb-28 pt-10 text-[#F2F2F2]">
            <h1 class="font-['Barlow_Condensed'] text-[26px] font-bold uppercase tracking-[0.52px]">Profil</h1>
            <div class="flex items-center gap-4">
                <div class="relative flex size-[76px] shrink-0 items-center justify-center rounded-full border-2 border-[#C8F25C] bg-[#1F1F1F]">
                    <span class="font-['Barlow_Condensed'] text-2xl font-bold">{{ getInitials(user.name) }}</span>
                    <span
                        class="absolute left-[52px] top-[52px] flex size-6 items-center justify-center rounded-full border-[3px] border-[#0A0A0A] bg-[#C8F25C] text-[#0A0A0A]"
                    >
                        <PhPencilSimple :size="12" weight="bold" />
                    </span>
                </div>
                <div class="flex min-w-0 flex-1 flex-col gap-1">
                    <p class="truncate font-['Barlow_Condensed'] text-[26px] font-bold uppercase tracking-[0.52px]">{{ user.name }}</p>
                    <p class="font-['Barlow_Condensed'] text-sm font-medium text-[#8C8C8C]">{{ stats.rank }}e mondial · {{ groupsCount }} groupes</p>
                </div>
            </div>

            <section class="flex flex-col gap-3 rounded-[10px] border border-[#262626] bg-[#131313] p-[14px]">
                <p class="font-['Doto'] text-[11px] font-bold uppercase tracking-[0.44px] text-[#8C8C8C]">Points totaux</p>

                <div class="flex items-end gap-2.5">
                    <div class="relative flex h-[62px] min-w-[46px] items-center justify-center overflow-hidden rounded-[4px] bg-[#1F1F1F] px-3">
                        <span class="font-['Barlow_Condensed'] text-[46px] font-bold tracking-[4px] text-[#C8F25C]">{{ user.points }}</span>
                    </div>
                    <span class="font-['Barlow_Condensed'] text-xl font-bold tracking-[0.8px] text-[#8C8C8C]">PTS</span>
                </div>

                <p class="font-['Barlow_Condensed'] text-sm font-medium text-[#8C8C8C]">Toutes compétitions confondues</p>

                <div class="h-px bg-[#262626]"></div>

                <div v-for="competition in competitions" :key="competition.id" class="flex flex-col gap-1.5">
                    <div class="flex items-start justify-between font-['Barlow_Condensed'] text-[15px]">
                        <span class="font-semibold">{{ competition.name }}</span>
                        <span class="font-bold">{{ competition.points ?? 0 }} pts</span>
                    </div>
                    <div class="h-1 overflow-hidden rounded-sm bg-[#1F1F1F]">
                        <div class="h-1 rounded-sm bg-[#C8F25C]" :style="{ width: ((competition.points ?? 0) / stats.points) * 100 + '%' }"></div>
                    </div>
                </div>
            </section>

            <p class="font-['Barlow_Condensed'] text-sm font-semibold uppercase tracking-[0.56px] text-[#8C8C8C]">Paramètres</p>
            <div class="overflow-hidden rounded-[10px] border border-[#262626] bg-[#131313]">
                <Link
                    :href="route('user.profile.edit')"
                    as="button"
                    class="flex w-full items-center gap-3 border-b border-[#262626] px-[14px] py-3 text-left"
                >
                    <span class="flex size-[34px] shrink-0 items-center justify-center rounded-[6px] bg-[#1F1F1F]">
                        <PhUser :size="18" weight="bold" />
                    </span>
                    <span class="flex flex-1 flex-col gap-px">
                        <span class="font-['Barlow_Condensed'] text-base font-semibold">Modifier le profil</span>
                        <span class="font-['Barlow_Condensed'] text-[13px] font-medium text-[#8C8C8C]">Nom d'utilisateur et photo</span>
                    </span>
                    <PhCaretRight :size="18" weight="bold" class="text-[#8C8C8C]" />
                </Link>

                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="flex w-full items-center gap-3 px-[14px] py-3 text-left transition-colors hover:bg-[#1F1F1F] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#C8F25C]"
                >
                    <span class="flex size-[34px] shrink-0 items-center justify-center rounded-[6px] bg-[#1F1F1F] text-[#FF8A3D]">
                        <PhSignOut :size="18" weight="bold" />
                    </span>
                    <span class="flex-1 font-['Barlow_Condensed'] text-base font-semibold text-[#FF8A3D]">Se déconnecter</span>
                </Link>
            </div>
        </div>
    </UserLayout>
</template>
