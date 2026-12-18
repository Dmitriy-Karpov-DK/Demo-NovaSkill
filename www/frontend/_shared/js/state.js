export function state(id) {
    const node = id ? document.getElementById(id) : null;

    const raw = () => node?.textContent || null;

    const json = () => {
        try {
            return JSON.parse(raw() || '{}');
        } catch (error) {
            console.error(`Invalid json state: ${id}`, error);

            return {};
        }
    };

    return {
        raw,
        json,
    };
}
