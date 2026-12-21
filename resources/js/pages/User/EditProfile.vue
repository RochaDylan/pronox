<script setup lang="ts">
import { getInitials } from '@/composables/useInitials';
import type { User, UserStats } from '@/types';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { PhX } from '@phosphor-icons/vue';

defineProps<{
    stats: UserStats;
}>();

const user = usePage<{ auth: { user: User } }>().props.auth.user;

const form = useForm({
    name: user.name,
});
</script>

<template>
    <div class="flex min-h-screen flex-col gap-[22px] bg-[#0A0A0A] px-4 pb-32 pt-10 text-[#F2F2F2]">
        <header class="flex items-center gap-3">
            <Link
                :href="route('user.profile')"
                aria-label="Fermer"
                class="flex size-9 items-center justify-center rounded-full border border-[#262626] bg-[#131313] transition-colors hover:bg-[#1F1F1F]"
            >
                <PhX :size="18" weight="bold" />
            </Link>
            <h1 class="text-[23px] font-['Barlow_Condensed'] font-bold uppercase tracking-[0.46px]">Modifier le profil</h1>
        </header>

        <div class="flex justify-center pt-1.5">
            <div class="flex size-[116px] items-center justify-center rounded-full border-2 border-[#C8F25C] bg-[#1F1F1F]">
                <span class="text-[37px] font-['Barlow_Condensed'] font-bold"> {{ getInitials(form.name) }}</span>
            </div>
        </div>

        <form @submit.prevent="form.patch(route('user.profile.update'))" id="edit-profile" class="flex flex-col gap-[22px]">
            <div class="flex flex-col gap-2">
                <label for="name" class="text-[15px] font-['Barlow_Condensed'] font-semibold">Nom d'utilisateur</label>
                <div
                    class="flex h-[50px] items-center gap-0.5 rounded-[6px] border-[1.5px] border-[#262626] bg-[#131313] pl-4 pr-3.5 focus-within:border-[#C8F25C]"
                >
                    <span class="text-[17px] font-['Barlow_Condensed'] font-medium text-[#8C8C8C]">@</span>
                    <input
                        v-model="form.name"
                        id="name"
                        type="text"
                        autocomplete="username"
                        class="min-w-0 flex-1 bg-transparent text-[17px] font-['Barlow_Condensed'] font-medium text-[#F2F2F2] caret-[#C8F25C] outline-none"
                    />
                </div>
                <p class="text-[13px] font-['Barlow_Condensed'] font-medium text-[#8C8C8C]">3 à 20 caractères : lettres, chiffres et _</p>

                <p v-if="form.errors.name" class="text-[13px] font-['Barlow_Condensed'] font-medium text-[#FF8A3D]">{{ form.errors.name }}</p>
            </div>

            <div class="flex flex-col gap-2">
                <p class="font-['Doto'] text-[10px] font-bold uppercase tracking-[0.4px] text-[#8C8C8C]">Aperçu dans les classements</p>
                <div class="flex items-center gap-3 rounded-[10px] border border-[#262626] bg-[#131313] px-[14px] py-3">
                    <span class="text-[17px] font-['Barlow_Condensed'] font-semibold text-[#8C8C8C]">{{ stats.rank }}</span>
                    <span
                        class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#0A0A0A] text-[13px] font-['Barlow_Condensed'] font-bold"
                    >
                        {{ getInitials(form.name) }}
                    </span>
                    <span class="min-w-0 flex-1 truncate text-[17px] font-['Barlow_Condensed'] font-semibold">{{ form.name }}</span>
                    <span class="text-lg font-['Barlow_Condensed'] font-bold">{{ stats.points }} pts</span>
                </div>
            </div>
        </form>

        <div class="fixed inset-x-0 bottom-0 bg-[#0A0A0A] px-4 pb-8 pt-3.5">
            <button
                type="submit"
                :disabled="form.processing"
                form="edit-profile"
                class="flex h-12 w-full items-center justify-center rounded-[6px] bg-[#C8F25C] text-[17px] font-['Barlow_Condensed'] font-bold uppercase tracking-[0.68px] text-[#0A0A0A] transition-opacity disabled:opacity-50"
            >
                Enregistrer
            </button>
        </div>
    </div>
</template>
