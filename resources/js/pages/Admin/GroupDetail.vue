<script setup lang="ts">
import GroupInfoRows from '@/components/GroupInfoRows.vue';
import GroupRank from '@/components/GroupRank.vue';
import PageHeader from '@/components/PageHeader.vue';
import { getInitials } from '@/composables/useInitials';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { formatFullDate } from '@/lib/date';
import type { Group } from '@/types';

defineProps<{
    group: Group;
    totalPoints: number;
}>();
</script>

<template>
    <AdminLayout>
        <div class="flex flex-col gap-[14px] px-[15px] pb-4 pt-12 text-[#F2F2F2]">
            <PageHeader title="Détail du groupe" :subtitle="`Créé le ${formatFullDate(group.created_at)}`" :back-href="route('admin.groups')" />

            <section class="flex flex-col gap-3 rounded-[19px] border border-[#262626] bg-[#131313] p-4">
                <div class="flex items-center gap-4">
                    <div
                        class="flex size-[58px] shrink-0 items-center justify-center rounded-[10px] bg-[#1F1F1F] font-['Barlow_Condensed'] text-[17px] font-bold"
                    >
                        {{ getInitials(group.name) }}
                    </div>
                    <div class="flex min-w-0 flex-col gap-1.5">
                        <span class="truncate font-['Barlow_Condensed'] text-[22px] font-bold">{{ group.name }}</span>
                        <div class="flex flex-wrap gap-1.5">
                            <span
                                class="rounded-[4px] border border-[#5A5A5A] px-1.5 py-[2px] font-['Barlow_Condensed'] text-[11px] font-bold uppercase tracking-[0.5px] text-[#C4C4C4]"
                            >
                                {{ group.visibility === 'public' ? 'Public' : 'Privé' }}
                            </span>
                            <span
                                class="rounded-[4px] border border-[#5A5A5A] px-1.5 py-[2px] font-['Barlow_Condensed'] text-[11px] font-bold uppercase tracking-[0.5px] text-[#C4C4C4]"
                            >
                                {{ group.competition?.name }}
                            </span>
                        </div>
                    </div>
                </div>
                <p class="font-['Barlow_Condensed'] text-[13.5px] text-[#C4C4C4]">{{ group.description }}</p>
            </section>

            <GroupInfoRows :group="group" />

            <GroupRank :users="group.users ?? []" :total-points="totalPoints" />
        </div>
    </AdminLayout>
</template>
