<script setup>
const {eyebrow, title, description, items} = defineProps(['eyebrow', 'title', 'description', 'items']);
</script>

<template>
  <section class="capabilities" aria-labelledby="capabilities-title">
    <div class="container">
      <div class="capabilities-shell">
        <div class="capabilities-head">
          <div class="capabilities-eyebrow">
            <span class="capabilities-eyebrow-mark" aria-hidden="true">✦</span>
            {{ eyebrow }}
          </div>
          <h2 id="capabilities-title">{{ title }}</h2>
          <p>{{ description }}</p>
        </div>

        <div class="capabilities-grid">
          <article v-for="item in items" :key="item.title" class="capability-card">
            <div class="capability-card-top">
              <div class="capability-icon" aria-hidden="true">{{ item.icon }}</div>
              <h3>{{ item.title }}</h3>
            </div>
            <p>{{ item.description }}</p>
          </article>
        </div>
      </div>
    </div>
  </section>
</template>
