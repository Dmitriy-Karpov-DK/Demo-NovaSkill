<script setup>
const {
  eyebrow,
  title,
  accentTitle,
  description,
  workflowLabel,
  workflowSteps,
  principles
} = defineProps([
  'eyebrow',
  'title',
  'accentTitle',
  'description',
  'workflowLabel',
  'workflowSteps',
  'principles'
]);
</script>

<template>
  <section class="ai-agents" aria-labelledby="ai-agents-title">
    <div class="container">
      <div class="ai-agents-shell">
        <div class="ai-agents-intro">
          <div class="ai-agents-eyebrow">
            <span class="ai-agents-eyebrow-mark" aria-hidden="true">✦</span>
            {{ eyebrow }}
          </div>
          <h2 id="ai-agents-title">
            {{ title }}
            <span>{{ accentTitle }}</span>
          </h2>
          <p>{{ description }}</p>
        </div>

        <div class="agent-journey" aria-labelledby="agent-journey-title">
          <div class="agent-journey-head">
            <span class="agent-journey-spark" aria-hidden="true">✦</span>
            <span id="agent-journey-title">{{ workflowLabel }}</span>
          </div>
          <ol class="agent-journey-steps">
            <li v-for="step in workflowSteps" :key="step.label" class="agent-journey-step">
              <div class="agent-journey-content">
                <div class="agent-journey-step-head">
                  <span class="agent-journey-icon" aria-hidden="true">{{ step.icon }}</span>
                  <div>
                    <span class="agent-journey-label">{{ step.label }}</span>
                    <h3>{{ step.title }}</h3>
                  </div>
                </div>
                <p>{{ step.description }}</p>
              </div>
            </li>
          </ol>
        </div>

        <div class="ai-agents-benefits">
          <article v-for="principle in principles" :key="principle.title" class="ai-agents-benefit">
            <span class="ai-agents-benefit-mark" aria-hidden="true"></span>
            <div>
              <h3>{{ principle.title }}</h3>
              <p>{{ principle.description }}</p>
            </div>
          </article>
        </div>
      </div>
    </div>
  </section>
</template>
