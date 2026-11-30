
export const gameStatus = {
    scheduled: {
        border: 'border-[#262626]',
        badge: 'border border-[#8C8C8C] text-[#8C8C8C]',
        label: 'À venir',
    },
    live: {
        border: 'border-[#C8F25C]',
        badge: 'text-[#C8F25C]',
        label: '● En direct',
    },
    finished: {
        border: 'border-[#262626]',
        badge: 'border border-[#C8F25C] text-[#C8F25C]',
        label: 'Terminé',
    },
    postponed: {
        border: 'border-[#FF8A3D]',
        badge: 'border border-[#FF8A3D] text-[#FF8A3D]',
        label: 'Reporté',
    },
    cancelled: {
        border: 'border-[#262626]',
        badge: 'border border-[#8C8C8C] text-[#8C8C8C]',
        label: 'Annulé',
    }
};
