<script setup>
import {computed, ref} from 'vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Slider from 'primevue/slider';
import {calculatorProps} from '../props';
import {
    buildCalculatorRows,
    eveningCovered,
    eveningHours,
    eveningManagers,
    formatDecimal,
    hoursPerManager,
    riskKey,
    statusA,
    statusB,
} from '../script/calculations';

const props = defineProps(calculatorProps);

const BASE_MANAGERS = 7;
const PEAK_AVG_MANAGERS = 17;
const PEAK_MAX_MANAGERS = 27;
const PEAK_EXTRA_AVG = 10;
const PEAK_EXTRA_MAX = 20;

const managers = ref(Number(props.calc?.sliderDefault) || 7);

const sliderMin = computed(() => Number(props.calc?.sliderMin) || 4);
const sliderMax = computed(() => Number(props.calc?.sliderMax) || 12);
const hoursShort = computed(() => props.labels.CALC_HOURS_SHORT || '');

const load = computed(() => hoursPerManager(props.calc, managers.value));
const loadLabel = computed(() => formatDecimal(load.value));

const statusAKey = computed(() => statusA(managers.value));
const statusBKey = computed(() => statusB(load.value));
const statusALabel = computed(() => props.labels[`CALC_A_${statusAKey.value}`] || '');
const statusBLabel = computed(() => props.labels[`CALC_B_${statusBKey.value}`] || '');
const statusAState = computed(() => props.labels[`CALC_STATUS_${statusAKey.value}`] || '');
const statusBState = computed(() => props.labels[`CALC_STATUS_${statusBKey.value}`] || '');
const riskLabel = computed(() => props.labels[riskKey(managers.value)] || '');
const eveningCoverageLabel = computed(() => {
    if (eveningCovered(managers.value)) {
        return props.labels.CALC_RISK_EVENING || '';
    }

    return props.labels.CALC_RISK_BALANCE || '';
});

const rows = computed(() => buildCalculatorRows(props.calc));
const rowClass = (row) => (row.managers === managers.value ? 'ns-row-current' : '');
const rowStatusALabel = (row) => props.labels[`CALC_A_${row.statusA}`] || '';
const rowStatusBLabel = (row) => props.labels[`CALC_B_${row.statusB}`] || '';
const rowRiskLabel = (row) => props.labels[row.risk] || '';

const needItems = computed(() => [
    {key: 'shift', value: BASE_MANAGERS, label: props.labels.CALC_NEED_SHIFT || ''},
    {key: 'six', value: 9, label: props.labels.CALC_NEED_6 || ''},
    {key: 'five', value: 10, label: props.labels.CALC_NEED_5 || ''},
    {key: 'reserve-six', value: 11, label: props.labels.CALC_NEED_RESERVE_6 || ''},
    {key: 'reserve-five', value: 12, label: props.labels.CALC_NEED_RESERVE_5 || ''},
]);

const eveningHoursValue = computed(() => formatDecimal(eveningHours(props.calc), 2));
const eveningManagersValue = computed(() => eveningManagers(props.calc));

const peakItems = computed(() => [
    {
        key: 'avg',
        label: props.labels.CALC_PEAK_AVG || '',
        value: PEAK_AVG_MANAGERS,
        managersLabel: props.labels.CALC_PEAK_AVG_MANAGERS || '',
    },
    {
        key: 'max',
        label: props.labels.CALC_PEAK_MAX || '',
        value: PEAK_MAX_MANAGERS,
        managersLabel: props.labels.CALC_PEAK_MAX_MANAGERS || '',
    },
]);

const peakExtra = computed(() => `+${PEAK_EXTRA_AVG} / +${PEAK_EXTRA_MAX}`);
</script>

<template>
  <section class="ns-section">
    <div class="ns-section__head">
      <h2 class="ns-section__title">{{ props.labels.BLOCK_CALC_TITLE }}</h2>
      <p class="ns-section__subtitle">{{ props.labels.BLOCK_CALC_SUBTITLE }}</p>
    </div>

    <article class="ns-card ns-calc">
      <div class="ns-calc__slider-head">
        <div>
          <h3 class="ns-card__title">{{ props.labels.CALC_SLIDER_LABEL }}</h3>
          <p class="ns-card__note">{{ props.labels.CALC_SLIDER_HINT }}</p>
        </div>
        <span class="ns-calc__value-badge">{{ managers }}</span>
      </div>

      <Slider
        v-model="managers"
        :min="sliderMin"
        :max="sliderMax"
        :step="1"
        class="ns-slider"
        :aria-label="props.labels.CALC_SLIDER_LABEL"
      />

      <div class="ns-calc__summary">
        <div class="ns-calc__summary-item">
          <span class="ns-summary__label">{{ props.labels.CALC_LOAD_PER_MANAGER }}</span>
          <span class="ns-summary__value">{{ loadLabel }} {{ hoursShort }}</span>
        </div>
        <div class="ns-calc__summary-item">
          <span class="ns-summary__label">{{ props.labels.CALC_STATUS_A }}</span>
          <span class="ns-summary__value" :class="`ns-status ns-status--${statusAKey.toLowerCase()}`">{{ statusAState }}</span>
          <span class="ns-summary__note">{{ statusALabel }}</span>
        </div>
        <div class="ns-calc__summary-item">
          <span class="ns-summary__label">{{ props.labels.CALC_STATUS_B }}</span>
          <span class="ns-summary__value" :class="`ns-status ns-status--${statusBKey.toLowerCase()}`">{{ statusBState }}</span>
          <span class="ns-summary__note">{{ statusBLabel }}</span>
        </div>
        <div class="ns-calc__summary-item">
          <span class="ns-summary__label">{{ props.labels.CALC_COL_RISK }}</span>
          <span class="ns-summary__note">{{ riskLabel }}</span>
          <span class="ns-summary__note">{{ eveningCoverageLabel }}</span>
        </div>
      </div>
    </article>

    <article class="ns-card">
      <h3 class="ns-card__title">{{ props.labels.CALC_TABLE_TITLE }}</h3>
      <div class="ns-table-scroll">
        <DataTable :value="rows" :row-class="rowClass" class="ns-table" size="small">
          <Column :header="props.labels.CALC_COL_MANAGERS">
            <template #body="{data}">{{ data.managers }}</template>
          </Column>
          <Column :header="props.labels.CALC_COL_HOURS">
            <template #body="{data}">{{ data.hoursLabel }} {{ hoursShort }}</template>
          </Column>
          <Column :header="props.labels.CALC_COL_STATUS_A">
            <template #body="{data}">{{ rowStatusALabel(data) }}</template>
          </Column>
          <Column :header="props.labels.CALC_COL_STATUS_B">
            <template #body="{data}">{{ rowStatusBLabel(data) }}</template>
          </Column>
          <Column :header="props.labels.CALC_COL_RISK">
            <template #body="{data}">{{ rowRiskLabel(data) }}</template>
          </Column>
        </DataTable>
      </div>
    </article>

    <div class="ns-two-col">
      <article class="ns-card">
        <h3 class="ns-card__title">{{ props.labels.CALC_NEED_TITLE }}</h3>
        <ul class="ns-need-list">
          <li v-for="item in needItems" :key="item.key" class="ns-need-item">
            <span class="ns-need-item__value">{{ item.value }}</span>
            <span class="ns-need-item__label">{{ item.label }}</span>
          </li>
        </ul>
      </article>

      <article class="ns-card">
        <h3 class="ns-card__title">{{ props.labels.CALC_EVENING_TITLE }}</h3>
        <div class="ns-need-inline">
          <div class="ns-need-item">
            <span class="ns-need-item__value">{{ eveningHoursValue }} {{ hoursShort }}</span>
            <span class="ns-need-item__label">{{ props.labels.CALC_EVENING_HOURS }}</span>
          </div>
          <div class="ns-need-item">
            <span class="ns-need-item__value">{{ eveningManagersValue }}</span>
            <span class="ns-need-item__label">{{ props.labels.CALC_EVENING_NEED }}</span>
          </div>
        </div>
        <p class="ns-card__note">{{ props.labels.CALC_EVENING_NOTE }}</p>
      </article>
    </div>

    <article class="ns-card">
      <h3 class="ns-card__title">{{ props.labels.CALC_PEAK_TITLE }}</h3>
      <div class="ns-peak-grid">
        <div v-for="item in peakItems" :key="item.key" class="ns-peak-item">
          <span class="ns-peak-item__label">{{ item.label }}</span>
          <span class="ns-peak-item__value">{{ item.value }}</span>
          <span class="ns-peak-item__note">{{ item.managersLabel }}</span>
        </div>
      </div>
      <div class="ns-peak-extra">
        <span class="ns-peak-extra__value">{{ peakExtra }}</span>
        <span class="ns-peak-extra__label">{{ props.labels.CALC_PEAK_EXTRA }}</span>
      </div>
      <p class="ns-card__note">{{ props.labels.CALC_PEAK_RISK }}</p>
    </article>
  </section>
</template>
