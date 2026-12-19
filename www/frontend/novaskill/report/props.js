const labels = {type: Object, required: true};
const object = {type: Object, default: () => ({})};
const array = {type: Array, default: () => []};

export const reportProps = {
    labels,
    periods: array,
    peak: object,
    evening: object,
    funnel: object,
    team: object,
    speed: object,
    calc: object,
    defaults: object,
};

export const heroProps = {
    labels,
    period: object,
    evening: object,
    speed: object,
};

export const flowProps = {
    labels,
    periods: array,
    selected: {type: String, default: ''},
    peak: object,
    evening: object,
    calc: object,
};

export const funnelProps = {
    labels,
    funnel: object,
    selected: {type: String, default: 'warm'},
};

export const speedProps = {
    labels,
    speed: object,
    team: object,
};

export const calculatorProps = {
    labels,
    calc: object,
};

export const scenariosProps = {
    labels,
};

export const recommendationProps = {
    labels,
    visible: {type: Boolean, default: false},
};
