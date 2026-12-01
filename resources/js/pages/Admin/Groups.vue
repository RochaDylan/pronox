<script setup lang="ts">
import FilterTabs from '@/components/FilterTabs.vue';
import GroupCard from '@/components/GroupCard.vue';
import PageHeader from '@/components/PageHeader.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { Group } from '@/types';
import { router } from '@inertiajs/vue3';
import { PhMagnifyingGlass } from '@phosphor-icons/vue';
import { watchDebounced } from '@vueuse/core';
import { ref } from 'vue';

const props = defineProps<{
    groups: Group[];
    status: string;
    search: string | null;
}>();

const filters = [
    {
        key: 'all',
        label: 'Tous',
    },
    {
        key: 'public',
        label: 'Publics',
    },
    {
        key: 'private',
        label: 'Privés',
    },
];

const searchQuery = ref(props.search ?? '');

const submitSearch = () => {
    router.get(
        route('admin.groups'),
        { search: searchQuery.value, status: props.status },
        { preserveState: true, preserveScroll: true, replace: true },
    );
};

watchDebounced(searchQuery, submitSearch, {});
</script>

<template>
    <AdminLayout>
        <div class="flex flex-col gap-4 p-5 text-[#F2F2F2]">
            <PageHeader title="Groupes" :subtitle="`${groups.length} groupes`" />

            <div class="flex items-center gap-2.5 rounded-[6px] border border-[#262626] bg-[#131313] px-3.5 py-[13px]">
                <PhMagnifyingGlass :size="18" class="shrink-0 text-[#8C8C8C]" />
                <input
                    type="text"
                    placeholder="Rechercher un groupe"
                    class="w-full bg-transparent font-['Barlow_Condensed'] text-[15px] font-medium text-[#F2F2F2] outline-none placeholder:text-[#8C8C8C]"
                    v-model="searchQuery"
                />
            </div>

            <FilterTabs :tabs="filters" :active="status" route-name="admin.groups" :params="{ search }" />

            <div class="flex flex-col gap-[14px]">
                <GroupCard v-for="group in groups" :key="group.id" :group="group" />
            </div>

            <p v-if="groups.length === 0" class="py-8 text-center font-['Barlow_Condensed'] text-[15px] font-medium text-[#8C8C8C]">Aucun groupe</p>
        </div>
    </AdminLayout>
</template>
