<script setup>
import {nextTick, onBeforeUnmount, onMounted, ref, watch} from 'vue';

const props = defineProps(['items', 'label', 'title']);
const activeId = ref(null);
let headings = [];
let observer = null;

const collectHeadings = () => {
  observer?.disconnect();
  headings = props.items
      .map((item) => document.getElementById(item.id))
      .filter(Boolean);

  const hash = decodeURIComponent(window.location.hash.slice(1));
  activeId.value = headings.some((heading) => heading.id === hash) ? hash : null;

  if (!headings.length || !('IntersectionObserver' in window)) return;

  observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) activeId.value = entry.target.id;
    });
  }, {rootMargin: '0px 0px -70% 0px', threshold: 0.1});

  headings.forEach((heading) => observer.observe(heading));
};

const refreshHeadings = async () => {
  await nextTick();
  requestAnimationFrame(collectHeadings);
};

watch(() => props.items, refreshHeadings, {flush: 'post'});
onMounted(() => {
  refreshHeadings();
});
onBeforeUnmount(() => {
  observer?.disconnect();
});

const scrollTo = (id) => {
  const target = document.getElementById(id);

  if (!target) return;

  activeId.value = id;
  const offset = Number.parseFloat(getComputedStyle(document.documentElement).getPropertyValue('--docs-header-offset')) || 0;
  const top = window.scrollY + target.getBoundingClientRect().top - offset - 8;

  window.scrollTo({top, behavior: 'smooth'});
};
</script>

<template>
  <aside v-if="props.items.length" class="docs-toc" :aria-label="props.label">
    <div class="docs-toc-title">{{ props.title }}</div>
    <nav class="docs-toc-list">
      <a
          v-for="item in props.items"
          :key="item.id"
          class="docs-toc-link"
          :class="{'is-sub': item.level === 'h3', 'is-active': item.id === activeId}"
          :href="`#${item.id}`"
          @click.prevent="scrollTo(item.id)"
      >
        {{ item.text }}
      </a>
    </nav>
  </aside>
</template>
