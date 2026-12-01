export const formatDate = (dateString: string) => {
    const date = new Date(dateString);

    const day = date.toLocaleDateString('fr-CH', {
        day: '2-digit',
        month: '2-digit',
        timeZone: 'Europe/Zurich',
    });

    return `${day} · ${formatTime(dateString)}`;
};
     

export const formatTime = (dateString: string) => {
    return new Date(dateString).toLocaleTimeString('fr-CH', {
        hour: '2-digit',
        minute: '2-digit',
        timeZone: 'Europe/Zurich',
    });
};

export const formatFullDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('fr-CH', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        timeZone: 'Europe/Zurich',
    });
};
