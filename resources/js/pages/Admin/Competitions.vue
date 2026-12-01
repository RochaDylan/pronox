<script setup lang="ts">
import CompetitionCard from '@/components/CompetitionCard.vue';
import PageHeader from '@/components/PageHeader.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import type { Competition } from '@/types';

defineProps<{
    competitions: Competition[];
}>();
</script>

<template>
    <AdminLayout>
        <div class="flex flex-col gap-[14px] px-[15px] pb-4 pt-12 text-[#F2F2F2]">
            <PageHeader title="Compétitions" :subtitle="`${competitions.length} compétitions`" :back-href="route('admin.dashboard')" />

            <div class="flex flex-col gap-[14px]">
                <CompetitionCard v-for="competition in competitions" :key="competition.id" :competition="competition" />
            </div>

            <p v-if="competitions.length === 0" class="py-8 text-center font-['Barlow_Condensed'] text-[15px] font-medium text-[#8C8C8C]">
                Aucune compétition
            </p>
        </div>
    </AdminLayout>
</template>
