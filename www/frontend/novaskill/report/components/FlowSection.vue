<script setup>
import {computed, onBeforeUnmount, onMounted, ref, watch} from 'vue';
import SelectButton from 'primevue/selectbutton';
import {flowProps} from '../props';
import {createFlowChart, updateFlowChart} from '../script/chart';
import {findPeriod, formatDecimal, periodRatio, periodWorkloadHours} from '../script/calculations';

const props = defineProps(flowProps);
const emit = defineEmits(['update:selected']);

const canvas = ref(null);
let chart = null;

const selected = computed({
    get: () => props.selected,
    set: (value) => {
        if (value) {
            emit('update:selected', value);
        }
    },
});

const periodOptions = computed(() => (props.periods || []).map((period) => ({
    value: period.key,
    label: props.labels[period.labelKey] || period.key,
})));

const activePeriod = computed(() => findPeriod(props.periods, props.selected));

const flowKpis = computed(() => [
    {
        key: 'WARM',
        label: props.labels.FLOW_WARM_PER_DAY || '',
        value: activePeriod.value.warm,
    },
    {
        key: 'HOT',
        label: props.labels.FLOW_HOT_PER_DAY || '',
        value: activePeriod.value.hot,
    },
    {
        key: 'RATIO',
        label: props.labels.FLOW_RATIO || '',
        value: formatDecimal(periodRatio(activePeriod.value)),
    },
    {
        key: 'WORKLOAD',
        label: props.labels.FLOW_WORKLOAD || '',
        value: `${formatDecimal(periodWorkloadHours(activePeriod.value, props.calc))} ${props.labels.FLOW_WORKLOAD_UNIT || ''}`.trim(),
    },
]);

const peakItems = computed(() => [
    {key: 'AVG', label: props.labels.PEAK_AVG || '', value: props.peak?.avgContacts ?? 0},
    {key: 'MAX', label: props.labels.PEAK_MAX || '', value: props.peak?.maxContacts ?? 0},
    {key: 'HOT', label: props.labels.PEAK_HOT || '', value: props.peak?.maxHot ?? 0},
    {
        key: 'DAYS',
        label: props.labels.PEAK_DAYS || '',
        value: `${props.peak?.days ?? 0} ${props.labels.PEAK_DAYS_UNIT || ''}`.trim(),
    },
]);

const eveningWindow = computed(() => `${props.evening?.from ?? ''}–${props.evening?.to ?? ''}`);

function mountChart() {
    if (!canvas.value) {
        return;
    }

    chart = createFlowChart(canvas.value, props.labels, props.periods, props.selected);
}

onMounted(() => {
    mountChart();
});

watch(
    () => [props.selected, props.periods, props.labels],
    () => {
        updateFlowChart(chart, props.labels, props.periods, props.selected);
    },
    {deep: true},
);

onBeforeUnmount(() => {
    if (chart) {
        chart.destroy();
        chart = null;
    }
});
</script>

<template>
  <section class="ns-section">
    <div class="ns-section__head">
      <h2 class="ns-section__title">{{ props.labels.BLOCK_FLOW_TITLE }}</h2>
      <p class="ns-section__subtitle">{{ props.labels.BLOCK_FLOW_SUBTITLE }}</p>
    </div>

    <div class="ns-controls">
      <SelectButton
        v-model="selected"
        :options="periodOptions"
        option-label="label"
        option-value="value"
        :allow-empty="false"
        class="ns-selectbutton"
      />
    </div>

    <div class="ns-kpi-grid ns-kpi-grid--compact">
      <article v-for="item in flowKpis" :key="item.key" class="ns-stat">
        <span class="ns-stat__label">{{ item.label }}</span>
        <span class="ns-stat__value">{{ item.value }}</span>
      </article>
    </div>

    <article class="ns-card ns-chart-card">
      <h3 class="ns-card__title">{{ props.labels.FLOW_CHART_TITLE }}</h3>
      <div class="ns-chart-wrap">
        <canvas ref="canvas"></canvas>
      </div>
    </article>

    <div class="ns-two-col">
      <article class="ns-card">
        <h3 class="ns-card__title">{{ props.labels.PEAK_TITLE }}</h3>
        <div class="ns-mini-grid">
          <div v-for="item in peakItems" :key="item.key" class="ns-mini">
            <span class="ns-mini__value">{{ item.value }}</span>
            <span class="ns-mini__label">{{ item.label }}</span>
          </div>
        </div>
      </article>

      <article class="ns-card ns-evening">
        <h3 class="ns-card__title">{{ props.labels.EVENING_TITLE }}</h3>
        <div class="ns-evening__row">
          <span class="ns-evening__share">{{ props.evening?.share ?? 0 }}%</span>
          <div class="ns-evening__meta">
            <span class="ns-evening__label">{{ props.labels.EVENING_SHARE }}</span>
            <span class="ns-evening__window">{{ eveningWindow }}</span>
          </div>
        </div>
        <p class="ns-card__note">{{ props.labels.EVENING_NOTE }}</p>
      </article>
    </div>
  </section>
</template>
