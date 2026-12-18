<script setup>
import {computed, nextTick, onMounted, ref, watch} from 'vue';
import highlight from 'highlight.js/lib/core';
import bash from 'highlight.js/lib/languages/bash';
import css from 'highlight.js/lib/languages/css';
import ini from 'highlight.js/lib/languages/ini';
import javascript from 'highlight.js/lib/languages/javascript';
import json from 'highlight.js/lib/languages/json';
import php from 'highlight.js/lib/languages/php';
import plaintext from 'highlight.js/lib/languages/plaintext';
import twig from 'highlight.js/lib/languages/twig';
import vbnet from 'highlight.js/lib/languages/vbnet';
import xml from 'highlight.js/lib/languages/xml';

const {page} = defineProps(['page']);
const emit = defineEmits(['toc']);
const rootElement = ref(null);

const languageMap = {
  php: 'php',
  javascript: 'javascript',
  jsx: 'jsx',
  html: 'xml',
  css: 'css',
  twig: 'twig',
};

Object.entries({bash, css, ini, javascript, json, php, plaintext, twig, vbnet, xml})
    .forEach(([name, definition]) => highlight.registerLanguage(name, definition));

const escapeCode = (code) => code
    .replace(/&(?!(?:#\d+|#x[\da-f]+|[a-z][\da-z]+);)/gi, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;');

const normalizeLanguage = (open) => open.replace(
    /\blanguage-(php|javascript|jsx|html|css|twig)\b/gi,
    (_, language) => `language-${languageMap[language.toLowerCase()]}`,
);

const slugify = (value) => value
    .toLowerCase()
    .trim()
    .replace(/[^\p{L}\p{N}]+/gu, '-')
    .replace(/(^-|-$)/g, '') || 'section';

const restoreHashPosition = () => {
  const hash = window.location.hash.slice(1);

  if (!hash) return;

  document.getElementById(decodeURIComponent(hash))?.scrollIntoView({block: 'start'});
};

const article = computed(() => {
  if (page.notFound) return {content: '', toc: []};

  const toc = [];
  const usedIds = new Map();
  const code = String(page.content ?? '').replace(
      /(<code\b[^>]*>)([\s\S]*?)(<\/code>)/gi,
      (_, open, value, close) => `${normalizeLanguage(open)}${escapeCode(value)}${close}`,
  );
  const content = code.replace(/<(h[23])\b([^>]*)>([\s\S]*?)<\/\1>/gi, (match, tag, attributes, value) => {
    const text = value.replace(/<[^>]+>/g, '').trim();
    const idMatch = attributes.match(/\bid=(['"])(.*?)\1/i);
    const baseId = slugify(text);
    const count = usedIds.get(baseId) ?? 0;
    const id = idMatch?.[2] ?? (count ? `${baseId}-${count + 1}` : baseId);

    usedIds.set(baseId, count + 1);
    toc.push({id, text, level: tag.toLowerCase()});

    return idMatch ? match : `<${tag}${attributes} id="${id}">${value}</${tag}>`;
  });

  return {content, toc};
});

watch(article, ({toc}) => emit('toc', toc), {immediate: true});

onMounted(async () => {
  await nextTick();
  rootElement.value?.querySelectorAll('pre code').forEach((block) => {
    highlight.highlightElement(block);
  });
  requestAnimationFrame(restoreHashPosition);
});
</script>

<template>
  <article ref="rootElement" class="docs-article">
    <template v-if="page.notFound">
      <h1>{{ page.title }}</h1>
      <p>{{ page.description }}</p>
    </template>
    <div v-else v-html="article.content"></div>
  </article>
</template>
