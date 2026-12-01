<script setup lang="ts">
import FilterTabs from '@/components/FilterTabs.vue';
import PageHeader from '@/components/PageHeader.vue';
import UserCard from '@/components/UserCard.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { User } from '@/types';
import { router } from '@inertiajs/vue3';
import { PhMagnifyingGlass } from '@phosphor-icons/vue';
import { watchDebounced } from '@vueuse/core';
import { ref } from 'vue';

const props = defineProps<{
    users: User[];
    search: string | null;
    status: string;
}>();

const searchQuery = ref(props.search ?? '');

const submitSearch = () => {
    router.get(
        route('admin.users'),
        { search: searchQuery.value, status: props.status },
        { preserveState: true, preserveScroll: true, replace: true },
    );
};
watchDebounced(searchQuery, submitSearch, {});

const filters = [
    {
        key: 'all',
        label: 'Tous',
    },
    {
        key: 'admins',
        label: 'Admins',
    },
    {
        key: 'players',
        label: 'Utilisateurs',
    },
];
</script>

<template>
    <AdminLayout>
        <div class="flex flex-col gap-4 p-5">
            <PageHeader title="Utilisateurs" :subtitle="`${users.length} inscrits`" />

            <div class="flex items-center gap-2.5 rounded-[6px] border border-[#262626] bg-[#131313] px-3.5 py-[13px]">
                <PhMagnifyingGlass :size="18" class="shrink-0 text-[#8C8C8C]" />
                <input
                    type="text"
                    placeholder="Rechercher un nom ou un email"
                    class="w-full bg-transparent font-['Barlow_Condensed'] text-[15px] font-medium text-[#F2F2F2] outline-none placeholder:text-[#8C8C8C]"
                    v-model="searchQuery"
                />
            </div>

            <FilterTabs :tabs="filters" :active="status" route-name="admin.users" :params="{ search }" />

            <div class="flex flex-col gap-[14px]">
                <UserCard v-for="user in users" :key="user.id" :user="user" />
            </div>
            <div v-if="users.length === 0" class="flex flex-1 items-center justify-center">
                <p class="py-8 text-center font-['Barlow_Condensed'] text-[15px] font-medium text-[#8C8C8C]">Aucun utilisateur trouvé</p>
            </div>
        </div>
    </AdminLayout>
</template>
