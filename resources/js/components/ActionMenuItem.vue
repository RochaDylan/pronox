<script setup lang="ts">
import { DropdownMenuItem } from '@/components/ui/dropdown-menu';
import { Link } from '@inertiajs/vue3';

defineProps<{
    danger?: boolean;
    href?: string;
}>();
</script>

<template>
    <DropdownMenuItem
        :as-child="!!href"
        class="cursor-pointer gap-2.5 rounded-[6px] px-3 py-2.5 font-['Barlow_Condensed'] text-[14px] font-semibold focus:bg-[#1F1F1F]"
        :class="danger ? 'text-[#FF8A3D] focus:text-[#FF8A3D]' : 'focus:text-[#F2F2F2]'"
    >
        <Link v-if="href" :href="href" class="flex w-full items-center">
            <slot />
        </Link>
        <slot v-else />
    </DropdownMenuItem>
</template>
