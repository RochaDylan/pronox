<script setup lang="ts">
import ActionMenu from '@/components/ActionMenu.vue';
import ActionMenuItem from '@/components/ActionMenuItem.vue';
import ConfirmDialog from '@/components/ConfirmDialog.vue';
import { getInitials } from '@/composables/useInitials';
import type { Group } from '@/types';
import { router } from '@inertiajs/vue3';
import { PhInfo, PhTrash } from '@phosphor-icons/vue';
import { ref } from 'vue';

const props = defineProps<{
    group: Group;
}>();

const confirmOpen = ref(false);

const deleteGroup = () => {
    router.delete(route('admin.groups.destroy', { group: props.group.id }), {
        preserveScroll: true,
    });
};
</script>

<template>
    <div class="flex items-center gap-3 rounded-[19px] border border-[#262626] bg-[#131313] p-4 text-[#F2F2F2]">
        <div class="flex size-11 shrink-0 items-center justify-center rounded-[6px] bg-[#1F1F1F] font-['Barlow_Condensed'] text-[13px] font-bold">
            {{ getInitials(group.name) }}
        </div>

        <div class="flex min-w-0 flex-1 flex-col">
            <span class="truncate font-['Barlow_Condensed'] text-[17px] font-semibold">{{ group.name }}</span>
            <span class="truncate font-['Barlow_Condensed'] text-[13.5px] text-[#8C8C8C]">
                {{ group.visibility === 'public' ? 'Public' : 'Privé' }} · {{ group.users_count ?? 0 }} membres ·
                {{ group.competition?.name ?? 'Toutes compétitions' }}
            </span>
            <span class="truncate font-['Barlow_Condensed'] text-[13.5px] text-[#8C8C8C]">Créé par @{{ group.creator?.name }}</span>
        </div>

        <ActionMenu>
            <ActionMenuItem :href="route('admin.groups.show', { group: group.id })">
                <PhInfo :size="17" weight="bold" />
                Détails du groupe
            </ActionMenuItem>
            <ActionMenuItem danger @select="confirmOpen = true">
                <PhTrash :size="17" weight="bold" />
                Supprimer le groupe
            </ActionMenuItem>
        </ActionMenu>

        <ConfirmDialog
            v-model:open="confirmOpen"
            title="Supprimer ce groupe ?"
            :description="`Le groupe ${group.name} et son classement seront supprimés définitivement.`"
            @confirm="deleteGroup"
        />
    </div>
</template>
