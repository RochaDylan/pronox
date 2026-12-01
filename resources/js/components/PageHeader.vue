<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { PhCaretLeft } from '@phosphor-icons/vue';

defineProps<{
    title: string;
    subtitle?: string;
    backHref?: string;
}>();
</script>

<template>
    <div class="flex items-center gap-3 text-[#F2F2F2]">
        <Link v-if="backHref" :href="backHref" class="flex size-[49px] shrink-0 items-center justify-center rounded-full bg-[#131313]" aria-label="Retour">
            <PhCaretLeft :size="21" weight="bold" />
        </Link>
        <div class="flex min-w-0 flex-col gap-0.5">
            <h1 class="font-['Barlow_Condensed'] text-[27.5px] font-bold uppercase tracking-[0.55px]">{{ title }}</h1>
            <p v-if="subtitle" class="font-['Doto'] text-[11.5px] font-bold tracking-[0.46px] text-[#8C8C8C]">{{ subtitle }}</p>
        </div>
    </div>
</template>
