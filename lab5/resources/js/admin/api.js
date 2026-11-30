export async function requestJson(url, signal) {
    await new Promise(resolve => setTimeout(resolve, 2000));
    const response = await fetch(url, {
        headers: { Accept: 'application/json' },
        signal,
    });

    if (!response.ok) {
        throw new Error(`Сервер повернув статус ${response.status}.`);
    }

    return response.json();
}
