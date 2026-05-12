<template>
  <section class="px-6 py-16 max-w-4xl mx-auto">
    <h1 class="section-title mb-10">Memories</h1>
    <p class="font-body text-center text-brown/80 max-w-xl mx-auto mb-12">
      The Memories Gallery is a special place where every photo holds a story and 
      every moment lives forever. It’s a collection of laughter, adventures, and 
      unforgettable times we’ve shared together. From the smallest candid smiles 
      to the biggest celebrations, each picture reflects how meaningful our journey 
      has been. Even if time passes and distances grow, these memories remain close 
      to the heart, reminding us of the bond we will always cherish.
    </p>
    <div class="vintage-card rounded-lg p-6 md:p-8">
      <p class="text-xl font-bold mb-4 flex justify-center">Gallery</p>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <button
          v-for="img in images"
          :key="img.src"
          type="button"
          class="gallery-item aspect-square rounded overflow-hidden text-left focus:outline-none"
          :aria-label="`Open ${img.alt}`"
          @click="open(img)"
        >
          <img :src="img.src" :alt="img.alt">
        </button>
      </div>
    </div>

    <div
      v-if="active"
      class="fixed inset-0 z-[60] bg-espresso/80 backdrop-blur-sm flex items-center justify-center p-6"
      role="dialog"
      aria-modal="true"
      :aria-label="active.alt"
      @click.self="close"
    >
      <div class="max-w-5xl w-full">
        <div class="flex justify-end mb-3">
          <button
            type="button"
            class="btn-gold px-4 py-2 rounded"
            aria-label="Close image"
            @click="close"
          >
            Close
          </button>
        </div>
        <div class="vintage-card rounded-lg p-3 md:p-4">
          <img :src="active.src" :alt="active.alt" class="w-full h-auto rounded">
        </div>
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
type GalleryImage = { src: string; alt: string }

const images: GalleryImage[] = [
  { src: '/kickflip.jpg', alt: 'Gallery photo 1' },
  { src: '/kickflip.jpg', alt: 'Gallery photo 2' },
  { src: '/kickflip.jpg', alt: 'Gallery photo 3' },
  { src: '/kickflip.jpg', alt: 'Gallery photo 4' },
  { src: '/kickflip.jpg', alt: 'Gallery photo 5' },
  { src: '/kickflip.jpg', alt: 'Gallery photo 6' },
]

const active = ref<GalleryImage | null>(null)

function open(img: GalleryImage) {
  active.value = img
}

function close() {
  active.value = null
}

onMounted(() => {
  const onKeyDown = (e: KeyboardEvent) => {
    if (e.key === 'Escape') close()
  }
  window.addEventListener('keydown', onKeyDown)
  onBeforeUnmount(() => window.removeEventListener('keydown', onKeyDown))
})
</script>
