<script setup lang="ts">
import BottomNav from '@/components/BottomNav.vue';
import { type NavItem } from '@/types';
import { PhRanking, PhSoccerBall, PhUser, PhUsersThree } from '@phosphor-icons/vue';

const items: NavItem[] = [
    {
        title: 'Matchs',
        href: route('user.games'),
        icon: PhSoccerBall,
    },

    {
        title: 'Classements',
        href: route('user.ranking'),
        icon: PhRanking,
    },
    {
        title: 'Groupes',
        href: route('user.groups'),
        icon: PhUsersThree,
    },
    {
        title: 'Profil',
        href: route('user.profile'),
        icon: PhUser,
    },
];
</script>

<template>
    <div class="min-h-screen pb-20">
        <slot />
    </div>

    <BottomNav class="fixed bottom-0 left-0 right-0 z-50 flex justify-between border-t bg-background/90 p-3 py-2 backdrop-blur-md" :items="items" />
</template>
