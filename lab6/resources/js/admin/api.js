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

export class ApiError extends Error {
    constructor(message, status, errors = null) {
        super(message);
        this.name = 'ApiError';
        this.status = status;
        this.errors = errors;
    }
}

export async function sendJson(method, url, body) {
    const response = await fetch(url, {
        method,
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
        },
        body: body === undefined ? undefined : JSON.stringify(body),
    });

    // 204 No Content не має тіла, тому response.json() тут викликати не можна.
    if (response.status === 204) {
        return null;
    }

    let payload = null;
    try {
        payload = await response.json();
    } catch {
        payload = null;
    }

    if (!response.ok) {
        throw new ApiError(
            payload?.message ?? `Сервер повернув статус ${response.status}.`,
            response.status,
            payload?.errors ?? null,
        );
    }

    return payload;
}
