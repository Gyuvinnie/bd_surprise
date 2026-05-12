<script setup lang="ts">
import { ref, onMounted } from 'vue'

const showCelebrate = ref(false)

// 🎉 trigger animation when page loads
onMounted(() => {
  setTimeout(() => {
    showCelebrate.value = true
  }, 300)
})

useHead({
  title: '🎉 Surprise!',
})
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-parchment relative overflow-hidden">

    <!-- 🎊 Falling Celebration Layer -->
    <div v-if="showCelebrate" class="celebrate-layer">
      <span v-for="n in 25" :key="n" class="confetti">
        {{ ['🎉','🎊','🎉','🎊','🎉'][n % 5] }}
      </span>
    </div>

    <!-- 🎂 Main Card -->
    <div class="vintage-card text-center max-w-xl mx-4 p-10 relative z-10">

      <h1 class="font-script text-5xl text-sepia-dark mb-4">
        🎉 Surprise!
      </h1>
      <img class="rounded-lg p-6 md:p-8" src="/bdcake.png" alt="">

      <p class="font-body text-brown/80 text-lg leading-relaxed">
        Wishing you a day filled with happiness, love, and beautiful memories.<br />
        You are special today and always 💖
      </p>

      <p class="mt-6 font-display text-2xl text-sepia-dark">
        Happy Birthday 🎂
      </p>

    </div>
  </div>
</template>

<style scoped>
.bg-parchment {
  background: #f6f0e6;
}

/* 🎊 celebration container */
.celebrate-layer {
  position: absolute;
  inset: 0;
  overflow: hidden;
  pointer-events: none;
  z-index: 20;
}

/* 🎉 falling animation */
.confetti {
  position: absolute;
  top: -50px;
  font-size: 24px;
  animation: fall 5s linear infinite;
  opacity: 0.9;
}

/* random positions */
.confetti:nth-child(odd) { left: 10%; animation-duration: 3s; }
.confetti:nth-child(even) { left: 30%; animation-duration: 4s; }
.confetti:nth-child(3n) { left: 50%; animation-duration: 2.8s; }
.confetti:nth-child(4n) { left: 70%; animation-duration: 3.5s; }
.confetti:nth-child(5n) { left: 85%; animation-duration: 3.2s; }

@keyframes fall {
  0% {
    transform: translateY(-100px) rotate(0deg);
    opacity: 1;
  }
  100% {
    transform: translateY(110vh) rotate(360deg);
    opacity: 0;
  }
}

/* 🎞️ vintage card */
.vintage-card {
  background: var(--parchment, #fff);
  border: 1px solid var(--sepia, #c9a96e);
  box-shadow:
    inset 0 0 0 4px var(--parchment, #fff),
    inset 0 0 0 5px var(--sepia, #c9a96e),
    0 8px 32px rgba(44, 24, 16, 0.15);
  position: relative;
}
</style>