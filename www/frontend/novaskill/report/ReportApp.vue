<script setup>
import {computed, ref} from 'vue';
import {reportProps} from './props';
import {findPeriod} from './script/calculations';
import HeroSection from './components/HeroSection.vue';
import FlowSection from './components/FlowSection.vue';
import FunnelSection from './components/FunnelSection.vue';
import SpeedSection from './components/SpeedSection.vue';
import CalculatorSection from './components/CalculatorSection.vue';
import ScenariosSection from './components/ScenariosSection.vue';
import RecommendationModal from './components/RecommendationModal.vue';

const props = defineProps(reportProps);

const periodKey = ref(props.defaults?.period || props.periods[0]?.key || '');
const funnelMode = ref(props.defaults?.funnel || 'warm');
const recommendationVisible = ref(false);

const selectedPeriod = computed(() => findPeriod(props.periods, periodKey.value));

function selectPeriod(key) {
    periodKey.value = key;
}

function selectFunnel(mode) {
    funnelMode.value = mode;
}

function openRecommendation() {
    recommendationVisible.value = true;
}
</script>

<template>
  <div class="report">
    <main class="report__main">
      <HeroSection
        :labels="labels"
        :period="selectedPeriod"
        :evening="evening"
        :speed="speed"
        @open-recommendation="openRecommendation"
      />

      <FlowSection
        :labels="labels"
        :periods="periods"
        :selected="periodKey"
        :peak="peak"
        :evening="evening"
        :calc="calc"
        @update:selected="selectPeriod"
      />

      <FunnelSection
        :labels="labels"
        :funnel="funnel"
        :selected="funnelMode"
        @update:selected="selectFunnel"
      />

      <SpeedSection :labels="labels" :speed="speed" :team="team" />

      <CalculatorSection :labels="labels" :calc="calc" />

      <ScenariosSection :labels="labels" @open-recommendation="openRecommendation" />
    </main>

    <footer class="report-footer">
      <p>{{ labels.FOOTER_NOTE }}</p>
    </footer>

    <RecommendationModal v-model:visible="recommendationVisible" :labels="labels" />
  </div>
</template>
