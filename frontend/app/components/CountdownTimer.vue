<template>
  <section class="py-16 px-6">
    <div class="max-w-3xl mx-auto text-center">
      <p class="font-script text-3xl text-sepia mb-2">the big day arrives in</p>

      <div v-if="!isPast" class="flex justify-center gap-4 md:gap-10 mt-8 flex-wrap">
        <div v-for="unit in units" :key="unit.label" class="vintage-card rounded px-6 py-5 min-w-[90px]">
          <div class="countdown-digit">{{ String(unit.value).padStart(2, '0') }}</div>
          <div class="countdown-label mt-1">{{ unit.label }}</div>
        </div>
      </div>

      <div v-else class="mt-8">
        <p class="font-display text-4xl italic text-rose">
          🎂 Happy Birthday! 🎂
        </p>
        <p class="font-body text-brown mt-2">The day is finally here — celebrate!🎉</p>
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useCountdown } from '@vueuse/core'

const props = defineProps<{ targetDate?: string }>()

const targetDate = computed(() => props.targetDate ?? '2025-12-31T23:59:59')

const initialCountdown = computed(() => {
  const date = new Date(targetDate.value)
  if (Number.isNaN(date.getTime())) {
    return 0
  }
  return Math.max(0, Math.floor((date.getTime() - Date.now()) / 1000))
})

const { remaining } = useCountdown(initialCountdown, {
  immediate: true,
})

const units = computed(() => {
  const total = remaining.value
  const days = Math.floor(total / 86400)
  const hours = Math.floor((total % 86400) / 3600)
  const minutes = Math.floor((total % 3600) / 60)
  const seconds = total % 60

  return [
    { label: 'Days', value: days },
    { label: 'Hours', value: hours },
    { label: 'Minutes', value: minutes },
    { label: 'Seconds', value: seconds },
  ]
})

const isPast = computed(() => remaining.value <= 0)
</script>
