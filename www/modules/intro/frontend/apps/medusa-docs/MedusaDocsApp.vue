<script setup>
import {onBeforeUnmount, onMounted, ref} from 'vue';
import MedusaDocsArticleApp from '../medusa-docs-article/MedusaDocsArticleApp.vue';
import MedusaDocsSidebarApp from '../medusa-docs-sidebar/MedusaDocsSidebarApp.vue';
import MedusaDocsTocApp from '../medusa-docs-toc/MedusaDocsTocApp.vue';

const {navigation, page, copy} = defineProps(['navigation', 'page', 'copy']);
const isMenuOpen = ref(false);
const tocItems = ref([]);

const setHeaderOffset = () => {
  const header = document.querySelector('.header');

  if (!header) return;

  document.documentElement.style.setProperty('--docs-header-offset', `${Math.round(header.getBoundingClientRect().height)}px`);
};

onMounted(() => {
  setHeaderOffset();
  requestAnimationFrame(setHeaderOffset);
  window.addEventListener('resize', setHeaderOffset);
});

onBeforeUnmount(() => {
  window.removeEventListener('resize', setHeaderOffset);
});
</script>

<template>
  <button
      class="docs-menu"
      type="button"
      aria-controls="docs-sidebar"
      :aria-expanded="isMenuOpen"
      @click="isMenuOpen = !isMenuOpen"
  >
    {{ copy.menuLabel }}
  </button>

  <div class="docs-overlay" :class="{'is-open': isMenuOpen}" @click="isMenuOpen = false"></div>

  <div class="docs-layout">
    <MedusaDocsSidebarApp
        :navigation="navigation"
        :page="page"
        :open="isMenuOpen"
        :label="copy.navigationLabel"
        @navigate="isMenuOpen = false"
    />

    <main class="docs-main" id="main-content">
      <MedusaDocsArticleApp :page="page" @toc="tocItems = $event"/>
      <footer class="docs-footer">{{ copy.footer }}</footer>
    </main>

    <MedusaDocsTocApp
        :items="tocItems"
        :label="copy.tocLabel"
        :title="copy.tocTitle"
    />
  </div>
</template>
