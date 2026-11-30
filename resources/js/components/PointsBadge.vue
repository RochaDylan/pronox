<script setup lang="ts">
const props = defineProps<{
    points: number | null;
}>();

const badges: Record<number, string> = {
    10: 'border-[#C8F25C] bg-[#C8F25C] text-[#0A0A0A]',
    2: 'border-[#C8F25C] text-[#C8F25C]',
    0: 'border-[#8C8C8C] text-[#8C8C8C]',
};
</script>

<template>
    <span class="rounded-[4px] border px-2 py-[3px] font-['Barlow_Condensed'] text-[12.5px] font-bold" :class="badges[props.points ?? 0]">
        +{{ props.points ?? 0 }}
    </span>
</template>
