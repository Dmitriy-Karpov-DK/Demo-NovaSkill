<script setup>
import {computed} from 'vue';
import SelectButton from 'primevue/selectbutton';
import {funnelProps} from '../props';
import {funnelValues} from '../script/calculations';

const props = defineProps(funnelProps);
const emit = defineEmits(['update:selected']);

const selected = computed({
    get: () => props.selected,
    set: (value) => {
        if (value) {
            emit('update:selected', value);
        }
    },
});

const modeOptions = computed(() => [
    {value: 'warm', label: props.labels.FUNNEL_WARM || ''},
    {value: 'hot', label: props.labels.FUNNEL_HOT || ''},
]);

const stages = computed(() => {
    const stageKeys = Array.isArray(props.funnel?.stageKeys) ? props.funnel.stageKeys : [];
    const values = funnelValues(props.funnel, props.selected);

    return stageKeys.map((key, index) => {
        const percent = Math.max(0, Math.min(100, Number(values[index]) || 0));

        return {
            key,
            label: props.labels[key] || '',
            percent,
        };
    });
});
</script>

<template>
  <section class="ns-section">
    <div class="ns-section__head">
      <h2 class="ns-section__title">{{ props.labels.BLOCK_FUNNEL_TITLE }}</h2>
      <p class="ns-section__subtitle">{{ props.labels.BLOCK_FUNNEL_SUBTITLE }}</p>
    </div>

    <div class="ns-controls">
      <SelectButton
        v-model="selected"
        :options="modeOptions"
        option-label="label"
        option-value="value"
        :allow-empty="false"
        class="ns-selectbutton"
      />
    </div>

    <div class="ns-card ns-funnel">
      <div v-for="stage in stages" :key="stage.key" class="ns-funnel__stage">
        <div class="ns-funnel__header">
          <span class="ns-funnel__label">{{ stage.label }}</span>
          <span class="ns-funnel__percent">{{ stage.percent }}%</span>
        </div>
        <div class="ns-funnel__track">
          <div class="ns-funnel__bar" :style="{width: stage.percent + '%'}"></div>
        </div>
      </div>
      <p class="ns-card__note">{{ props.labels.FUNNEL_NOTE }}</p>
    </div>
  </section>
</template>
