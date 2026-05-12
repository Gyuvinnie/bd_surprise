<template>
  <div class="paper-texture min-h-screen">
    <div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
      <span
        v-for="p in petals"
        :key="p.id"
        class="petal"
        :style="p.style"
      >{{ p.emoji }}</span>
    </div>

    <AppNav />

    <main class="relative z-10">
      <slot />
    </main>

    <AppFooter />

    <MusicPlayerBar />
  </div>
</template>

<script setup lang="ts">
const petals = Array.from({ length: 14 }, (_, i) => ({
  id: i,
  emoji: ['🌸', '🎂', '✨', '🍉', '👷🏻‍♀️', '🎨', '🎉'][i % 7],
  image: `/images/petal${(i % 5) + 1}.png`,
  style: {
    left:              `${Math.random() * 100}%`,
    bottom:            '-2rem',
    animationDuration: `${8 + Math.random() * 12}s`,
    animationDelay:    `${Math.random() * 10}s`,
    fontSize:          `${1 + Math.random() * 1}rem`,
    opacity:           0.35 + Math.random() * 0.4,
  },
}))
</script>
