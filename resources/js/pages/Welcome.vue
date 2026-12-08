<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';

const page = usePage<{
    auth: {
        user: unknown;
    };
}>();
</script>

<template>
    <Head title="Bienvenue" />

    <div class="relative min-h-screen overflow-hidden bg-[#0A0A0A] text-[#F2F2F2]">
        <img
            src="/images/welcome-halo.svg"
            alt=""
            class="pointer-events-none absolute left-1/2 top-[-170px] size-[540px] max-w-none -translate-x-1/2"
        />

        <div class="relative mx-auto flex min-h-screen max-w-md flex-col justify-between gap-10 px-7 pb-11 pt-[84px]">
            <div class="flex flex-col items-center gap-3.5">
                <AppLogoIcon class="size-[84px]" />
                <span class="font-['Doto'] text-[34px] font-black tracking-[2.04px]">PRONOX</span>
            </div>

            <div class="flex flex-col items-start gap-4">
                <span
                    class="rounded-[4px] border border-[#C8F25C] px-2 py-1 font-['Doto'] text-[10px] font-bold uppercase tracking-[0.4px] text-[#C8F25C]"
                >
                    100 % ludique · 0 CHF en jeu
                </span>

                <h1 class="font-['Barlow_Condensed'] text-[42px] font-bold uppercase leading-[0.96]">
                    Pronostique.<br />
                    Marque des points.<br />
                    <span class="text-[#C8F25C]">Défie tes potes.</span>
                </h1>

                <p class="font-['Barlow_Condensed'] text-base font-medium leading-[1.3] text-[#8C8C8C]">
                    Devine le score des vrais matchs avant le coup d'envoi et grimpe au classement. Sans argent, juste pour le jeu.
                </p>
            </div>

            <div class="flex flex-col gap-3">
                <Link
                    :href="page.props.auth.user ? route('dashboard') : route('register')"
                    class="flex h-[54px] items-center justify-center rounded-[10px] bg-[#C8F25C] font-['Barlow_Condensed'] text-lg font-semibold uppercase tracking-[0.54px] text-[#0A0A0A] transition hover:brightness-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#C8F25C] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0A0A0A]"
                >
                    Commencer
                </Link>

                <Link
                    v-if="!page.props.auth.user"
                    :href="route('login')"
                    class="flex h-[54px] items-center justify-center rounded-[10px] border border-[#2E2E2E] bg-[#0A0A0A] font-['Barlow_Condensed'] text-lg font-semibold uppercase tracking-[0.54px] text-[#F2F2F2] transition hover:bg-[#131313] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#C8F25C]"
                >
                    J'ai déjà un compte
                </Link>
            </div>
        </div>
    </div>
</template>
