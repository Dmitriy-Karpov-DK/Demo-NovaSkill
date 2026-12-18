export function mount(id) {
    const nodeList = document.querySelectorAll(`[data-medusa-app-id="${id}"]`);

    let stateModule = null;

    const state = (module) => {
        if (typeof module === 'function') {
            stateModule = module;
        }

        return api;
    };

    const each = (callback) => {
        if (typeof callback !== 'function') {
            return api;
        }

        nodeList.forEach((node) => {
            if (node.dataset.medusaMounted === 'true') {
                return;
            }

            const props = stateModule && node.dataset.medusaStateId
                ? stateModule(node.dataset.medusaStateId).json()
                : {};

            callback(node, props);

            node.dataset.medusaMounted = 'true';
        });

        return api;
    };

    const api = {
        state,
        each,
    };

    return api;
}
