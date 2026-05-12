<template>
  <div class="relative">

    <!-- ── Success State ──────────────────────────────────── -->
    <Transition name="bloom">
      <div
        v-if="submitted"
        class="vintage-card rounded-lg p-10 text-center"
      >
        <div class="text-5xl mb-4 animate-bounce-slow">🌸</div>
        <h3 class="font-display text-2xl italic text-brown mb-2">
          Your wish has been sealed with love
        </h3>
        <p class="font-body text-brown/70 mb-6">
          It shall be cherished forever among these memories.
        </p>
        <button
          class="btn-gold px-6 py-2 rounded text-sm"
          @click="resetForm"
        >
          Send Another Wish
        </button>
      </div>
    </Transition>

    <!-- ── Form ───────────────────────────────────────────── -->
    <Transition name="bloom">
      <div v-if="!submitted" class="vintage-card rounded-lg overflow-hidden">

        <!-- Card header -->
        <div class="bg-sepia/10 border-b border-sepia/30 px-8 pt-8 pb-6 text-center">
          <p class="font-script text-sepia text-xl mb-1">leave a message</p>
          <h2 class="font-display text-3xl italic text-brown">
            Write a Birthday Wish
          </h2>
          <div class="ornament mt-4">
            <span class="text-sepia text-sm">✦</span>
          </div>
        </div>

        <!-- Form body -->
        <form class="px-8 py-8 space-y-6" @submit.prevent="submitWish" novalidate>

          <!-- Guest name -->
          <div class="space-y-1">
            <label class="block font-display text-sm tracking-widest uppercase text-brown/70">
              Your Name <span class="text-rose">*</span>
            </label>
            <div class="relative">
              <span class="absolute left-3 top-1/2 -translate-y-1/2 text-sepia/60 pointer-events-none">✦</span>
              <input
                v-model="form.guest_name"
                type="text"
                placeholder="e.g. Amelia Hartley"
                maxlength="100"
                class="vintage-input w-full rounded px-10 py-3"
                :class="{ 'border-rose': errors.guest_name }"
                @blur="validateField('guest_name')"
              />
            </div>
            <p v-if="errors.guest_name" class="text-rose text-xs font-body italic pl-1">
              {{ errors.guest_name }}
            </p>
          </div>

          <!-- Message -->
          <div class="space-y-1">
            <label class="block font-display text-sm tracking-widest uppercase text-brown/70">
              Your Message <span class="text-rose">*</span>
            </label>
            <div class="relative">
              <!-- Decorative quote mark -->
              <span
                class="absolute top-3 left-3 font-display text-3xl text-sepia/20 leading-none pointer-events-none select-none"
              >"</span>
              <textarea
                v-model="form.message"
                rows="5"
                maxlength="1000"
                placeholder="Share a memory, a wish, or a few words from the heart…"
                class="vintage-input w-full rounded px-5 pt-4 pb-3 pl-9 resize-none leading-relaxed"
                :class="{ 'border-rose': errors.message }"
                @blur="validateField('message')"
              />
              <span
                class="absolute bottom-3 right-3 font-body text-xs text-brown/30 tabular-nums select-none"
              >{{ form.message.length }} / 1000</span>
            </div>
            <p v-if="errors.message" class="text-rose text-xs font-body italic pl-1">
              {{ errors.message }}
            </p>
          </div>

          <!-- Mood selector -->
          <div class="space-y-2">
            <label class="block font-display text-sm tracking-widest uppercase text-brown/70">
              Mood of your wish
            </label>
            <div class="flex flex-wrap gap-2">
              <button
                v-for="mood in moods"
                :key="mood.value"
                type="button"
                class="flex items-center gap-1.5 px-4 py-1.5 rounded-full border font-body text-sm transition-all duration-200"
                :class="
                  form.mood === mood.value
                    ? 'bg-sepia text-espresso border-sepia shadow-sm scale-105'
                    : 'border-sepia/40 text-brown hover:border-sepia hover:bg-sepia/10'
                "
                @click="form.mood = mood.value"
              >
                <span>{{ mood.emoji }}</span>
                <span>{{ mood.label }}</span>
              </button>
            </div>
          </div>

          <!-- API error -->
          <Transition name="fade">
            <div
              v-if="apiError"
              class="flex items-start gap-3 bg-rose/10 border border-rose/30 rounded p-3"
            >
              <span class="text-rose mt-0.5">⚠</span>
              <p class="font-body text-sm text-brown">{{ apiError }}</p>
            </div>
          </Transition>

          <!-- Submit row -->
          <div class="flex items-center justify-between pt-2">
            <p class="font-body text-xs text-brown/40 italic">
              * Required fields
            </p>
            <button
              type="submit"
              class="btn-gold px-8 py-3 rounded flex items-center gap-2 text-sm tracking-widest uppercase"
              :disabled="loading"
            >
              <span v-if="loading" class="inline-block w-4 h-4 border-2 border-espresso/40 border-t-espresso rounded-full animate-spin" />
              <span>{{ loading ? 'Sending…' : 'Send Wish ✦' }}</span>
            </button>
          </div>

        </form>
      </div>
    </Transition>

  </div>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue'
import { useApi } from '../../composables/useApi'

const emit = defineEmits<{
  (e: 'submitted', wish: Record<string, unknown>): void
}>()

/* ── State ────────────────────────────────────────────── */
const form = reactive({
  guest_name: '',
  message:    '',
  mood:       'heartfelt',
})

const errors  = reactive({ guest_name: '', message: '' })
const loading  = ref(false)
const submitted = ref(false)
const apiError  = ref('')

/* ── Mood options ────────────────────────────────────── */
const moods = [
  { value: 'heartfelt', emoji: '💛', label: 'Heartfelt'  },
  { value: 'playful',   emoji: '🎉', label: 'Playful'    },
  { value: 'poetic',    emoji: '🌹', label: 'Poetic'     },
  { value: 'nostalgic', emoji: '📷', label: 'Nostalgic'  },
  { value: 'grateful',  emoji: '🙏', label: 'Grateful'   },
]

/* ── Validation ──────────────────────────────────────── */
const validateField = (field: 'guest_name' | 'message') => {
  if (field === 'guest_name') {
    errors.guest_name = form.guest_name.trim()
      ? ''
      : 'Please tell us your name.'
  }
  if (field === 'message') {
    if (!form.message.trim()) {
      errors.message = 'A wish without words is like a letter with no ink.'
    } else if (form.message.trim().length < 10) {
      errors.message = 'Your wish deserves at least a few more words.'
    } else {
      errors.message = ''
    }
  }
}

const isValid = () => {
  validateField('guest_name')
  validateField('message')
  return !errors.guest_name && !errors.message
}

/* ── Submit ──────────────────────────────────────────── */
const { post } = useApi()

const submitWish = async () => {
  if (!isValid()) return

  loading.value  = true
  apiError.value = ''

  try {
    const data = await post<{ data: Record<string, unknown> }>('/wishes', {
      guest_name: form.guest_name.trim(),
      message:    form.message.trim(),
    })
    submitted.value = true
    emit('submitted', data.data)
  } catch (err: unknown) {
    const e = err as { data?: { message?: string } }
    apiError.value =
      e?.data?.message ||
      'Something went wrong. Please try again in a moment.'
  } finally {
    loading.value = false
  }
}

/* ── Reset ───────────────────────────────────────────── */
const resetForm = () => {
  form.guest_name = ''
  form.message    = ''
  form.mood       = 'heartfelt'
  errors.guest_name = ''
  errors.message    = ''
  apiError.value    = ''
  submitted.value   = false
}
</script>

<style scoped>
/* Bloom transition */
.bloom-enter-active { animation: bloomIn 0.5s ease forwards; }
.bloom-leave-active { animation: bloomIn 0.3s ease reverse; }
@keyframes bloomIn {
  from { opacity: 0; transform: scale(0.97) translateY(10px); }
  to   { opacity: 1; transform: scale(1) translateY(0); }
}

/* Fade */
.fade-enter-active,
.fade-leave-active { transition: opacity 0.3s; }
.fade-enter-from,
.fade-leave-to { opacity: 0; }
</style>