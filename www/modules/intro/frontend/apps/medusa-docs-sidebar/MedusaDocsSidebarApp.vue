<script setup>
import {nextTick, onBeforeUnmount, onMounted, ref} from 'vue';
import SimpleBar from 'simplebar';
import 'simplebar/dist/simplebar.min.css';

const {navigation, page, open, label} = defineProps(['navigation', 'page', 'open', 'label']);
const emit = defineEmits(['navigate']);
const sidebarScroll = ref(null);
const scrollKey = 'docs-sidebar-scroll';
let sidebarInstance = null;
let scrollElements = [];
let saveFrame = 0;

const getScrollTop = () => scrollElements.reduce((top, element) => Math.max(top, element.scrollTop), 0);

const persistScroll = () => {
  if (scrollElements.length) {
    localStorage.setItem(scrollKey, String(getScrollTop()));
  }
};

const restoreScroll = () => {
  const value = Number.parseInt(localStorage.getItem(scrollKey) ?? '', 10);

  if (Number.isNaN(value)) return;

  scrollElements.forEach((element) => {
    element.scrollTop = value;
  });
};

const scheduleSave = () => {
  if (saveFrame) return;

  saveFrame = requestAnimationFrame(() => {
    saveFrame = 0;
    persistScroll();
  });
};

const handleNavigate = () => {
  persistScroll();
  emit('navigate');
};

const handleVisibilityChange = () => {
  if (document.visibilityState === 'hidden') persistScroll();
};

onMounted(async () => {
  await nextTick();
  if (!sidebarScroll.value) return;

  sidebarInstance = new SimpleBar(sidebarScroll.value);
  scrollElements = [sidebarScroll.value, sidebarInstance.getScrollElement()]
      .filter((element, index, elements) => element instanceof HTMLElement && elements.indexOf(element) === index);

  restoreScroll();
  requestAnimationFrame(restoreScroll);
  window.addEventListener('load', restoreScroll, {once: true});
  scrollElements.forEach((element) => element.addEventListener('scroll', scheduleSave, {passive: true}));
  window.addEventListener('pagehide', persistScroll);
  document.addEventListener('visibilitychange', handleVisibilityChange);
});

onBeforeUnmount(() => {
  if (saveFrame) cancelAnimationFrame(saveFrame);
  scrollElements.forEach((element) => element.removeEventListener('scroll', scheduleSave));
  window.removeEventListener('load', restoreScroll);
  window.removeEventListener('pagehide', persistScroll);
  document.removeEventListener('visibilitychange', handleVisibilityChange);
  persistScroll();
  sidebarInstance?.unMount();
});
</script>

<template>
  <aside class="docs-sidebar" :class="{'is-open': open}" id="docs-sidebar" :aria-label="label">
    <nav ref="sidebarScroll" class="docs-sidebar-scroll">
      <div v-for="section in navigation" :key="section.title" class="docs-nav-section">
        <div class="docs-nav-title">{{ section.title }}</div>
        <div class="docs-nav-items">
          <a
              v-for="item in section.items"
              :key="item.id"
              class="docs-nav-link"
              :class="{'is-active': item.id === page.id}"
              :href="item.url"
              @click="handleNavigate"
          >
            {{ item.title }}
          </a>
        </div>
      </div>
    </nav>
  </aside>
</template>
