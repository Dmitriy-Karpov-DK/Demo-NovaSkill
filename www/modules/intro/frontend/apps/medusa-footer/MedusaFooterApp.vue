<script setup>
import medusaLogo from '../../templates/medusa/assets/images/medusa-logo.png';

const {brand, copyright} = defineProps(['brand', 'copyright']);
</script>

<template>
  <footer class="footer">
    <div class="container footer-inner">
      <a class="brand" href="/">
        <img :src="medusaLogo" :alt="brand.logoAlt">
        <span>{{ brand.name }}</span>
      </a>
      <div>{{ copyright }}</div>
    </div>
  </footer>
</template>
