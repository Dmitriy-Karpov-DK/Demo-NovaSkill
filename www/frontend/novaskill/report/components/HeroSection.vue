<script setup>
import {computed} from 'vue';
import Button from 'primevue/button';
import {heroProps} from '../props';


const props = defineProps(heroProps);
const emit = defineEmits(['open-recommendation']);

const kpis = computed(() => [
    {
        key: 'WARM',
        label: props.labels.KPI_WARM || '',
        value: props.period?.warm ?? 0,
        accent: 'warm',
    },
    {
        key: 'HOT',
        label: props.labels.KPI_HOT || '',
        value: props.period?.hot ?? 0,
        accent: 'hot',
    },
    {
        key: 'FIRST_TOUCH',
        label: props.labels.KPI_FIRST_TOUCH || '',
        value: props.speed?.median ?? '',
        accent: 'ratio',
    },
    {
        key: 'EVENING',
        label: props.labels.KPI_EVENING || '',
        value: `${props.evening?.share ?? 0}%`,
        accent: 'evening',
    },
]);

function openRecommendation() {
    emit('open-recommendation');
}
</script>

<template>
  <header class="ns-hero">
    <div class="ns-hero__glow ns-hero__glow--one" aria-hidden="true"></div>
    <div class="ns-hero__glow ns-hero__glow--two" aria-hidden="true"></div>

    <p class="ns-eyebrow">{{ props.labels.HERO_EYEBROW }}</p>
    <h1 class="ns-hero__title">{{ props.labels.HERO_TITLE }}</h1>
    <p class="ns-hero__subtitle">{{ props.labels.HERO_SUBTITLE }}</p>

    <div class="ns-kpi-grid">
      <article
        v-for="item in kpis"
        :key="item.key"
        class="ns-kpi"
        :class="`ns-kpi--${item.accent}`"
      >
        <span class="ns-kpi__value">{{ item.value }}</span>
        <span class="ns-kpi__label">{{ item.label }}</span>
      </article>
    </div>

    <div class="ns-hero__verdict">
      <p>{{ props.labels.HERO_VERDICT_SHORT }}</p>
      <Button class="ns-btn ns-btn--primary" @click="openRecommendation">
        {{ props.labels.HERO_BTN_RECOMMENDATION }}
      </Button>
    </div>
  </header>
</template>
