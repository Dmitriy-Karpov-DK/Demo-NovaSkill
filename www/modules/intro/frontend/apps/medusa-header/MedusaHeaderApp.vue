<script setup>
import medusaLogo from '../../templates/medusa/assets/images/medusa-logo.png';

const {brand, statusText} = defineProps(['brand', 'statusText']);
</script>

<template>
  <header class="header">
    <div class="container nav">
      <a class="brand" href="/" :aria-label="brand.linkAriaLabel">
        <img :src="medusaLogo" :alt="brand.logoAlt">
        <span>{{ brand.name }}</span>
      </a>
      <div class="status-pill" role="status" aria-live="polite">
        {{ statusText }}
      </div>
    </div>
  </header>
</template>
