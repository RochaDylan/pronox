<script setup lang="ts">
import { DropdownMenu, DropdownMenuContent, DropdownMenuTrigger } from '@/components/ui/dropdown-menu';
import { PhDotsThreeVertical } from '@phosphor-icons/vue';
</script>

<template>
    <DropdownMenu>
        <DropdownMenuTrigger
            class="flex size-9 shrink-0 items-center justify-center rounded-full text-[#8C8C8C] outline-none transition-colors hover:bg-[#1F1F1F] hover:text-[#F2F2F2]"
            aria-label="Actions"
        >
            <PhDotsThreeVertical :size="20" weight="bold" />
        </DropdownMenuTrigger>

        <DropdownMenuContent class="min-w-[190px] rounded-[10px] border border-[#2E2E2E] bg-[#131313] p-1 text-[#F2F2F2]">
            <slot />
        </DropdownMenuContent>
    </DropdownMenu>
</template>
