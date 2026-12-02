<script setup lang="ts">
import type { Paginated } from '@/types';
import { Link } from '@inertiajs/vue3';
import { PhCaretLeft, PhCaretRight } from '@phosphor-icons/vue';

defineProps<{
    pagination: Paginated<unknown>;
}>();
</script>

<template>
    <div v-if="pagination.last_page > 1" class="flex items-center justify-between gap-3 font-['Barlow_Condensed'] text-[13px] font-bold uppercase text-[#F2F2F2]">
        <Link
            v-if="pagination.prev_page_url"
            :href="pagination.prev_page_url"
            preserve-state
            class="flex items-center gap-1 rounded-[6px] border border-[#2E2E2E] bg-[#0A0A0A] px-3 py-2.5"
        >
            <PhCaretLeft :size="15" weight="bold" />
            Précédent
        </Link>
        <span v-else class="w-[105px]" />

        <span class="font-['Doto'] text-[12px] tracking-[0.46px] text-[#8C8C8C]">{{ pagination.current_page }} / {{ pagination.last_page }}</span>

        <Link
            v-if="pagination.next_page_url"
            :href="pagination.next_page_url"
            preserve-state
            class="flex items-center gap-1 rounded-[6px] border border-[#2E2E2E] bg-[#0A0A0A] px-3 py-2.5"
        >
            Suivant
            <PhCaretRight :size="15" weight="bold" />
        </Link>
        <span v-else class="w-[105px]" />
    </div>
</template>
