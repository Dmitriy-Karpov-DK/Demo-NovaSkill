<script setup>
import {computed} from 'vue';
import Button from 'primevue/button';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import {scenariosProps} from '../props';
import {scenarioColumns, scenarioRows} from '../script/sections';

const props = defineProps(scenariosProps);
const emit = defineEmits(['open-recommendation']);

const columns = computed(() => scenarioColumns(props.labels));
const rows = computed(() => scenarioRows(props.labels));
const columnByKey = (key) => columns.value.find((column) => column.key === key) || {header: ''};

function openRecommendation() {
    emit('open-recommendation');
}
</script>

<template>
  <section class="ns-section">
    <div class="ns-section__head">
      <h2 class="ns-section__title">{{ props.labels.BLOCK_SCENARIOS_TITLE }}</h2>
      <p class="ns-section__subtitle">{{ props.labels.BLOCK_SCENARIOS_SUBTITLE }}</p>
    </div>

    <article class="ns-card">
      <h3 class="ns-card__title">{{ props.labels.SCEN_TITLE }}</h3>
      <div class="ns-table-scroll">
        <DataTable :value="rows" class="ns-table ns-table--scenarios" size="small">
          <Column header="">
            <template #body="{data}"><span class="ns-scen-row-label">{{ data.rowLabel }}</span></template>
          </Column>
          <Column :header="columnByKey('OUTSOURCE').header">
            <template #body="{data}">{{ data.cells.OUTSOURCE }}</template>
          </Column>
          <Column :header="columnByKey('FIXED').header">
            <template #body="{data}">{{ data.cells.FIXED }}</template>
          </Column>
          <Column :header="columnByKey('HYBRID').header">
            <template #body="{data}">{{ data.cells.HYBRID }}</template>
          </Column>
        </DataTable>
      </div>
    </article>

    <div class="ns-section__cta">
      <Button class="ns-btn ns-btn--primary" @click="openRecommendation">
        {{ props.labels.REC_BTN }}
      </Button>
    </div>
  </section>
</template>
