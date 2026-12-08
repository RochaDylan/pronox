<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';
import UserLayout from '@/layouts/UserLayout.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <UserLayout>
        <div class="flex min-h-screen flex-col gap-4 bg-[#0A0A0A] p-5">
            <PageHeader title="Profil" subtitle="Bientôt disponible" />
            <Link
                :href="route('logout')"
                method="post"
                as="button"
                aria-label="Se déconnecter"
                class="flex size-[49px] shrink-0 items-center justify-center rounded-full bg-[#131313] text-[#f2f2f2] transition-colors hover:bg-[#1f1f1f] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#c8f25c]"
            >
                <PhSignOut :size="24" />
            </Link>
        </div>
    </UserLayout>
</template>
