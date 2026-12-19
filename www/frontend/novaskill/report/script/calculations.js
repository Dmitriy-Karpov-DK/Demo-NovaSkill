export function formatDecimal(value, digits = 1) {
    const number = Number(value);

    if (!Number.isFinite(number)) {
        return '0';
    }

    const fixed = number.toFixed(digits);
    const trimmed = digits > 0 ? fixed.replace(/\.?0+$/, '') : fixed;

    return trimmed.replace('.', ',');
}

export function findPeriod(periods, key) {
    const list = Array.isArray(periods) ? periods : [];

    return list.find((period) => period.key === key) || list[0] || {key: '', labelKey: '', warm: 0, hot: 0};
}

export function periodRatio(period) {
    const hot = Number(period?.hot) || 0;
    const warm = Number(period?.warm) || 0;

    return hot > 0 ? warm / hot : 0;
}

export function periodWorkloadHours(period, calc) {
    const warm = Number(period?.warm) || 0;
    const hoursPerDay = Number(calc?.hoursPerDay) || 0;
    const referenceWarm = Number(calc?.referenceWarm) || 0;

    return referenceWarm > 0 ? (warm * hoursPerDay) / referenceWarm : 0;
}

export function funnelValues(funnel, mode) {
    const values = funnel && Array.isArray(funnel[mode]) ? funnel[mode] : [];

    return values.map((value) => Number(value) || 0);
}

export function hoursPerManager(calc, managers) {
    const hoursPerDay = Number(calc?.hoursPerDay) || 0;
    const count = Number(managers) || 0;

    return count > 0 ? hoursPerDay / count : 0;
}

export function statusA(managers) {
    if (managers < 7) {
        return 'DEFICIT';
    }

    if (managers === 7) {
        return 'BALANCE';
    }

    return 'RESERVE';
}

export function statusB(hours) {
    if (hours > 7) {
        return 'DEFICIT';
    }

    if (hours < 6.5) {
        return 'RESERVE';
    }

    return 'BALANCE';
}

export function riskKey(managers) {
    if (managers <= 5) {
        return 'CALC_RISK_CRITICAL';
    }

    if (managers === 6) {
        return 'CALC_RISK_DEFICIT';
    }

    if (managers === 7) {
        return 'CALC_RISK_BALANCE';
    }

    if (managers === 8) {
        return 'CALC_RISK_EVENING';
    }

    return 'CALC_RISK_RESERVE';
}

export function eveningCovered(managers) {
    return managers >= 8;
}

export function buildCalculatorRows(calc) {
    const min = Number(calc?.sliderMin) || 4;
    const max = Number(calc?.sliderMax) || 12;
    const rows = [];

    for (let managers = min; managers <= max; managers += 1) {
        const hours = hoursPerManager(calc, managers);

        rows.push({
            managers,
            hours,
            hoursLabel: formatDecimal(hours),
            statusA: statusA(managers),
            statusB: statusB(hours),
            risk: riskKey(managers),
        });
    }

    return rows;
}

export function eveningHours(calc) {
    const hoursPerDay = Number(calc?.hoursPerDay) || 0;
    const share = Number(calc?.eveningShare) || 0;

    return hoursPerDay * share;
}

export function eveningManagers(calc) {
    const windowHours = Number(calc?.eveningWindowHours) || 0;
    const hours = eveningHours(calc);

    return windowHours > 0 ? Math.ceil(hours / windowHours) : 0;
}
