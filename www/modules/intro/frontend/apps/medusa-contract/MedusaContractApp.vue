<script setup>
import {useHighlightExamples} from './script.js';
import twigLogo from './assets/icon/twig.svg';
import vueLogo from './assets/icon/vue.svg';
import reactLogo from './assets/icon/react.svg';

const {rootElement, languageClass} = useHighlightExamples();
const {
  eyebrow,
  stackTitle,
  stackDescription,
  technologies,
  examples
} = defineProps(['eyebrow', 'stackTitle', 'stackDescription', 'technologies', 'examples']);
const technologyLogos = {
  twig: twigLogo,
  vue: vueLogo,
  react: reactLogo,
};
</script>

<template>
  <section ref="rootElement" class="contract" aria-labelledby="contract-stack-title">
    <div class="container">
      <div class="contract-shell">
        <div class="contract-stack-head">
          <div class="contract-stack-eyebrow">
            <span class="contract-stack-eyebrow-mark" aria-hidden="true">✦</span>
            {{ eyebrow }}
          </div>
          <h2 id="contract-stack-title">{{ stackTitle }}</h2>
          <p>{{ stackDescription }}</p>
        </div>

        <div class="contract-stack-grid">
          <article v-for="tech in technologies" :key="tech.name" class="contract-stack-card">
            <div class="contract-stack-card-top">
              <div class="contract-stack-card-title">
                <img class="contract-stack-card-icon" :src="technologyLogos[tech.icon]" alt="" aria-hidden="true">
                <h3>{{ tech.name }}</h3>
              </div>
              <span class="contract-stack-card-tag">{{ tech.tag }}</span>
            </div>
            <p>{{ tech.description }}</p>
          </article>
        </div>

        <div class="contract-examples">
          <div
              v-for="example in examples"
              :key="example.file"
              class="contract-terminal"
              :aria-label="example.file"
          >
            <div class="contract-terminal-head">
              <span class="contract-dot"></span>
              <span class="contract-dot"></span>
              <span class="contract-dot"></span>
              <span class="contract-terminal-title">{{ example.file }}</span>
            </div>
            <pre><code :class="languageClass(example.language)">{{ example.code }}</code></pre>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>
