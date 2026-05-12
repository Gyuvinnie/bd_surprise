<template>
  <nav class="sticky top-0 z-50 bg-cream/90 backdrop-blur-sm border-b border-sepia/30">
    <div class="max-w-6xl mx-auto px-6 py-3 flex items-center justify-between">
      <!-- Logo / name -->
      <NuxtLink to="/" class="font-script text-2xl text-sepia-dark hover:text-brown transition-colors">
        ✦ Celebrate
      </NuxtLink>

      <!-- Links -->
      <div class="hidden md:flex items-center gap-8">
        <NuxtLink
          v-for="link in links"
          :key="link.to"
          :to="link.to"
          class="nav-link"
          active-class="active"
        >
          {{ link.label }}
        </NuxtLink>
      </div>

      <!-- Mobile menu button -->
      <button
        class="md:hidden text-brown"
        aria-label="Toggle menu"
        @click="menuOpen = !menuOpen"
      >
        <span class="text-xl">☰</span>
      </button>
    </div>

    <!-- Mobile menu -->
    <Transition name="slide-down">
      <div v-if="menuOpen" class="md:hidden bg-cream border-t border-sepia/20 px-6 py-4 flex flex-col gap-4">
        <NuxtLink
          v-for="link in links"
          :key="link.to"
          :to="link.to"
          class="nav-link"
          @click="menuOpen = false"
        >
          {{ link.label }}
        </NuxtLink>
      </div>
    </Transition>
  </nav>
</template>

<script setup lang="ts">
const menuOpen = ref(false)

const links = [
  { to: '/',        label: 'Home' },
  { to: '/gallery', label: 'Memories' },
  { to: '/wishes',  label: 'Wishes' },
  { to: '/music',   label: 'Music' },
]
</script>

<style scoped>
.slide-down-enter-active,
.slide-down-leave-active { transition: all 0.3s ease; }
.slide-down-enter-from,
.slide-down-leave-to { opacity: 0; transform: translateY(-8px); }
</style>
