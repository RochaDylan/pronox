<script setup lang="ts">
import ActionButton from '@/components/ActionButton.vue';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';

defineProps<{
    open: boolean;
    title: string;
    description: string;
}>();

const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
    (e: 'confirm'): void;
}>();

const confirm = () => {
    emit('confirm');
    emit('update:open', false);
};
</script>

<template>
    <Dialog :open="open" @update:open="emit('update:open', $event)">
        <DialogContent class="max-w-[360px] rounded-[19px] border border-[#262626] bg-[#131313] p-5 text-[#F2F2F2]">
            <DialogHeader class="gap-1.5 text-left">
                <DialogTitle class="font-['Barlow_Condensed'] text-[22px] font-bold uppercase tracking-[0.44px]">{{ title }}</DialogTitle>
                <DialogDescription class="font-['Barlow_Condensed'] text-[14.5px] text-[#C4C4C4]">{{ description }}</DialogDescription>
            </DialogHeader>

            <DialogFooter class="flex-row gap-2.5 pt-2 sm:space-x-0">
                <ActionButton variant="muted" @click="emit('update:open', false)">Annuler</ActionButton>
                <ActionButton variant="dangerCancel" @click="confirm">Supprimer</ActionButton>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
