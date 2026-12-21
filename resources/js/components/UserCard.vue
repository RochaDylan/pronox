<script setup lang="ts">
import ActionMenu from '@/components/ActionMenu.vue';
import ActionMenuItem from '@/components/ActionMenuItem.vue';
import ConfirmDialog from '@/components/ConfirmDialog.vue';
import { getInitials } from '@/composables/useInitials';
import type { User } from '@/types';
import { router, usePage } from '@inertiajs/vue3';
import { PhInfo, PhTrash, PhUserMinus, PhUserPlus } from '@phosphor-icons/vue';
import { ref } from 'vue';

const props = defineProps<{
    user: User;
}>();

const confirmOpen = ref(false);

const authUser = usePage<{ auth: { user: User } }>().props.auth.user;

const deleteUser = () => {
    router.delete(route('admin.users.destroy', { user: props.user.id }), {
        preserveScroll: true,
    });
};

const roles = { admin: 'user', user: 'admin' };
const toggleRole = () => {
    router.patch(route('admin.users.update', { user: props.user.id }), { role: roles[props.user.role] }, { preserveScroll: true });
};
</script>

<template>
    <div class="flex items-center gap-2 rounded-[19px] border border-[#262626] bg-[#131313] p-4 text-[#F2F2F2]">
        <div class="flex size-11 shrink-0 items-center justify-center rounded-full bg-[#1F1F1F] font-['Barlow_Condensed'] text-[13px] font-bold">
            {{ getInitials(user.name) }}
        </div>

        <div class="flex min-w-0 flex-1 flex-col">
            <span class="truncate font-['Barlow_Condensed'] text-base font-semibold">{{ user.name }}</span>
            <span class="truncate font-['Barlow_Condensed'] text-[13.5px] text-[#8C8C8C]">{{ user.email }}</span>
        </div>

        <span
            v-if="user.role === 'admin'"
            class="shrink-0 rounded-[4px] bg-[#C8F25C] px-2 py-[3px] font-['Barlow_Condensed'] text-[11px] font-bold uppercase tracking-[0.5px] text-[#0A0A0A]"
        >
            Admin
        </span>

        <ActionMenu v-if="user.id !== authUser.id">
            <ActionMenuItem :href="route('admin.users.show', { user: user.id })">
                <PhInfo :size="17" weight="bold" />
                Détails du joueur
            </ActionMenuItem>
            <div v-if="user.role === 'admin'">
                <ActionMenuItem @select="toggleRole">
                    <PhUserMinus :size="17" weight="bold" />
                    Démote admin
                </ActionMenuItem>
            </div>

            <div v-else>
                <ActionMenuItem @select="toggleRole">
                    <PhUserPlus :size="17" weight="bold" />
                    Rendre admin
                </ActionMenuItem>
            </div>

            <ActionMenuItem danger @select="confirmOpen = true">
                <PhTrash :size="17" weight="bold" />
                Supprimer
            </ActionMenuItem>
        </ActionMenu>

        <ConfirmDialog
            v-model:open="confirmOpen"
            title="Supprimer ce joueur ?"
            :description="`${user.name} et tous ses pronostics seront supprimés définitivement.`"
            @confirm="deleteUser"
        />
    </div>
</template>
