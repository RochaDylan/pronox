<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

type Tab = {
    key: string;
    label: string;
};

const props = defineProps<{
    tabs: Tab[];
    active: string;
    routeName: string;
    params?: Record<string, string | null>;
    paramName?: string;
}>();

const styles = {
    active: 'bg-[#C8F25C] text-[#0A0A0A] border-[#C8F25C]',
    inactive: 'bg-transparent text-[#F2F2F2] border-[#262626]',
};

const href = (key: string) => route(props.routeName, { ...props.params, [props.paramName ?? 'status']: key });
</script>

<template>
    <div class="flex gap-2.5 overflow-x-auto">
        <Link
            v-for="tab in tabs"
            :key="tab.key"
            :href="href(tab.key)"
            preserve-scroll
            class="flex h-[30px] shrink-0 items-center whitespace-nowrap rounded-[5px] border px-4 font-['Barlow_Condensed'] text-[13px] font-bold uppercase tracking-[0.44px]"
            :class="styles[tab.key === active ? 'active' : 'inactive']"
        >
            {{ tab.label }}
        </Link>
    </div>
</template>
