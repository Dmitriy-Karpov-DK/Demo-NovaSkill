<script setup>
import {computed} from 'vue';
import Button from 'primevue/button';
import Dialog from 'primevue/dialog';
import {recommendationProps} from '../props';
import {labelList} from '../script/sections';

const props = defineProps(recommendationProps);
const emit = defineEmits(['update:visible']);

const visible = computed({
    get: () => props.visible,
    set: (value) => emit('update:visible', value),
});

const whyItems = computed(() => labelList(props.labels, 'REC_WHY', 4));
const howItems = computed(() => labelList(props.labels, 'REC_HOW', 4));
const riskItems = computed(() => labelList(props.labels, 'REC_RISK', 4));

function close() {
    emit('update:visible', false);
}
</script>

<template>
  <Dialog
    v-model:visible="visible"
    modal
    dismissableMask
    :header="props.labels.REC_TITLE"
    :style="{width: 'min(720px, 94vw)'}"
    class="ns-dialog"
  >
    <div class="ns-rec">
      <p class="ns-rec__verdict">{{ props.labels.REC_VERDICT }}</p>

      <div class="ns-rec__block">
        <h3 class="ns-rec__title">{{ props.labels.REC_WHY_TITLE }}</h3>
        <ol class="ns-rec__list">
          <li v-for="(item, index) in whyItems" :key="'why-' + index">{{ item }}</li>
        </ol>
      </div>

      <div class="ns-rec__block">
        <h3 class="ns-rec__title">{{ props.labels.REC_HOW_TITLE }}</h3>
        <ol class="ns-rec__list">
          <li v-for="(item, index) in howItems" :key="'how-' + index">{{ item }}</li>
        </ol>
      </div>

      <div class="ns-rec__block">
        <h3 class="ns-rec__title">{{ props.labels.REC_RISK_TITLE }}</h3>
        <ol class="ns-rec__list ns-rec__list--risk">
          <li v-for="(item, index) in riskItems" :key="'risk-' + index">{{ item }}</li>
        </ol>
      </div>

      <p class="ns-rec__note">{{ props.labels.REC_NOTE }}</p>
    </div>

    <template #footer>
      <Button class="ns-btn ns-btn--primary" @click="close">
        {{ props.labels.REC_CLOSE }}
      </Button>
    </template>
  </Dialog>
</template>
