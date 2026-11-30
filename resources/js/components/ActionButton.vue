<script setup lang="ts">
type Variant = 'default' | 'muted' | 'primary' | 'success' | 'dangerCancel';

withDefaults(
    defineProps<{
        variant?: Variant;
        disabled?: boolean;
    }>(),
    {
        variant: 'default',
        disabled: false,
    },
);

const variants: Record<Variant, string> = {
    default: 'border-[#2E2E2E] bg-[#0A0A0A] text-[#F2F2F2]',
    muted: 'border-[#2E2E2E] bg-[#0A0A0A] text-[#C4C4C4]',
    primary: 'border-[#C8F25C] bg-[#C8F25C] text-[#0A0A0A]',
    success: 'border-[#C8F25C] bg-[#0A0A0A] text-[#C8F25C]',
    dangerCancel: 'border-[#FF8A3D] bg-[#0A0A0A] text-[#FF8A3D]',
};
</script>

<template>
    <button
        type="button"
        :disabled="disabled"
        class="flex flex-1 items-center justify-center gap-2 rounded-[6px] border px-3 py-3 font-['Barlow_Condensed'] text-[13px] font-bold uppercase tracking-[0.29px] transition-colors disabled:opacity-50"
        :class="variants[variant]"
    >
        <slot />
    </button>
</template>
