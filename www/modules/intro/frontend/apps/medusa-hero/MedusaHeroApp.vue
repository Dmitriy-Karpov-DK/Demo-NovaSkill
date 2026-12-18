<script setup>
import medusaLogo from '../../templates/medusa/assets/images/medusa-logo.png';

const {
  title,
  subtitle,
  description,
  note,
  docsLink,
  logoAlt,
  logoAriaLabel
} = defineProps([
  'title',
  'subtitle',
  'description',
  'note',
  'docsLink',
  'logoAlt',
  'logoAriaLabel'
]);
</script>

<template>
  <section id="top" class="hero">
    <div class="container hero-grid">
      <div>
        <h1>
          <span class="gradient-text">{{ title }}</span>
          <br>
          {{ subtitle }}
        </h1>
        <p class="hero-text">
          {{ description }}
        </p>
        <div class="hero-note">
          {{ note }}
        </div>
        <a class="hero-docs-link" :href="docsLink.href">
          <span>{{ docsLink.label }}</span>
          <span aria-hidden="true">↗</span>
        </a>
      </div>

      <aside class="logo-card" :aria-label="logoAriaLabel">
        <img :src="medusaLogo" :alt="logoAlt">
      </aside>
    </div>
  </section>
</template>
