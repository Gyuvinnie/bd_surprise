<!-- <script setup lang="ts">
const title = '🎂 A Birthday Surprise'
const description = 'A vintage birthday surprise website'

useHead({
  meta: [
    { name: 'viewport', content: 'width=device-width, initial-scale=1' },
  ],
  link: [
    { rel: 'icon', href: '/favicon.ico' },
  ],
  htmlAttrs: {
    lang: 'en',
  },
})

useSeoMeta({
  title,
  description,
  ogTitle: title,
  ogDescription: description,
  twitterCard: 'summary_large_image',
})
</script>

<template>
  <NuxtLayout>
    <NuxtPage />
  </NuxtLayout>
</template> -->

<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'

const title = '🎂 A Birthday Surprise'
const description = 'A vintage birthday surprise website'

const router = useRouter()

// 🎵 Music reference
const bgMusic = ref<HTMLAudioElement | null>(null)

// 🎁 Button action: play music + go to surprise page
const goToSurprise = () => {
  if (bgMusic.value) {
    bgMusic.value.muted = false
    bgMusic.value.volume = 0.8
    bgMusic.value.play().catch(() => {})
  }

  setTimeout(() => {
    router.push('/surprise')
  }, 500)
}

useHead({
  meta: [
    { name: 'viewport', content: 'width=device-width, initial-scale=1' },
  ],
  link: [
    { rel: 'icon', href: '/favicon.png' },
  ],
  htmlAttrs: {
    lang: 'en',
  },
})

useSeoMeta({
  title,
  description,
  ogTitle: title,
  ogDescription: description,
  twitterCard: 'summary_large_image',
})
</script>

<template>
  <NuxtLayout>
    <NuxtPage />

    <!-- 🎁 Surprise Button -->
    <div class="fixed bottom-6 left-1/2 transform -translate-x-1/2 z-50">
      <button
        @click="goToSurprise"
        class="px-6 py-3 bg-sepia-dark text-white rounded-full shadow-lg hover:scale-105 active:scale-95 transition font-body"
      >
        🎁 Click here for more surprise🎊
      </button>
    </div>

    <!-- 🎵 Hidden Music -->
    <!-- <audio
      ref="bgMusic"
      src="/bdsong.m4a"
      loop
      preload="auto"
      style="display: none;"
    ></audio> -->
  </NuxtLayout>
</template>