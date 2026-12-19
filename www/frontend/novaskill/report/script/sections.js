const SCENARIO_DEFS = [
    {key: 'OUTSOURCE', headerKey: 'SCEN_OUTSOURCE', valuePrefix: 'SCEN_OUTSOURCE'},
    {key: 'FIXED', headerKey: 'SCEN_OWN_FIXED', valuePrefix: 'SCEN_FIXED'},
    {key: 'HYBRID', headerKey: 'SCEN_OWN_HYBRID', valuePrefix: 'SCEN_HYBRID'},
];

const SCENARIO_ROW_DEFS = [
    {rowKey: 'SCEN_ROW_STAFF', suffix: 'STAFF'},
    {rowKey: 'SCEN_ROW_SHIFT', suffix: 'SHIFT'},
    {rowKey: 'SCEN_ROW_EVENING', suffix: 'EVENING'},
    {rowKey: 'SCEN_ROW_SPEED', suffix: 'SPEED'},
    {rowKey: 'SCEN_ROW_RISK', suffix: 'RISK'},
    {rowKey: 'SCEN_ROW_WHEN', suffix: 'WHEN'},
];

export function scenarioColumns(labels) {
    return SCENARIO_DEFS.map((def) => ({
        key: def.key,
        header: labels[def.headerKey] || '',
    }));
}

export function scenarioRows(labels) {
    return SCENARIO_ROW_DEFS.map((row) => {
        const cells = {};

        SCENARIO_DEFS.forEach((scenario) => {
            cells[scenario.key] = labels[`${scenario.valuePrefix}_${row.suffix}`] || '';
        });

        return {
            rowLabel: labels[row.rowKey] || '',
            cells,
        };
    });
}

export function labelList(labels, prefix, count) {
    const list = [];

    for (let index = 1; index <= count; index += 1) {
        list.push(labels[`${prefix}_${index}`] || '');
    }

    return list;
}

export function speedMetrics(labels, speed) {
    return [
        {key: 'MEDIAN', label: labels.SPEED_MEDIAN || '', value: speed?.median ?? '', note: ''},
        {key: 'FAST', label: labels.SPEED_FAST || '', value: speed?.fast15 ?? '', note: ''},
        {key: 'WORK3', label: labels.SPEED_WORK3 || '', value: speed?.workHours3 ?? '', note: ''},
        {
            key: 'AUTO',
            label: labels.SPEED_AUTO || '',
            value: `${speed?.autoShare ?? 0}%`,
            note: labels.SPEED_AUTO_NOTE || '',
        },
    ];
}

export function teamMetrics(labels, team) {
    return [
        {key: 'MANAGERS', label: labels.TEAM_MANAGERS || '', value: team?.managers ?? ''},
        {key: 'SHIFT', label: labels.TEAM_SHIFT || '', value: team?.avgShift ?? ''},
        {key: 'CALLS', label: labels.TEAM_CALLS || '', value: team?.calls ?? ''},
        {key: 'MESSAGES', label: labels.TEAM_MESSAGES || '', value: team?.messages ?? ''},
        {key: 'PHONE', label: labels.TEAM_PHONE || '', value: team?.phoneMinutes ?? ''},
        {key: 'ACTIVE', label: labels.TEAM_ACTIVE || '', value: team?.activeHours ?? ''},
    ];
}
