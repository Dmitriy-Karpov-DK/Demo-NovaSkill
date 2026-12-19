<script setup>
import {computed} from 'vue';
import {speedProps} from '../props';
import {speedMetrics, teamMetrics} from '../script/sections';

const props = defineProps(speedProps);

const speedItems = computed(() => speedMetrics(props.labels, props.speed));
const teamItems = computed(() => teamMetrics(props.labels, props.team));
</script>

<template>
  <section class="ns-section">
    <div class="ns-section__head">
      <h2 class="ns-section__title">{{ props.labels.BLOCK_SPEED_TITLE }}</h2>
      <p class="ns-section__subtitle">{{ props.labels.BLOCK_SPEED_SUBTITLE }}</p>
    </div>

    <div class="ns-speed-grid">
      <article v-for="item in speedItems" :key="item.key" class="ns-card ns-speed-card">
        <span class="ns-speed-card__label">{{ item.label }}</span>
        <span class="ns-speed-card__value">{{ item.value }}</span>
        <span v-if="item.note" class="ns-speed-card__note">{{ item.note }}</span>
      </article>
    </div>

    <article class="ns-card">
      <h3 class="ns-card__title">{{ props.labels.TEAM_TITLE }}</h3>
      <div class="ns-team-grid">
        <div v-for="item in teamItems" :key="item.key" class="ns-mini">
          <span class="ns-mini__value">{{ item.value }}</span>
          <span class="ns-mini__label">{{ item.label }}</span>
        </div>
      </div>
    </article>
  </section>
</template>
