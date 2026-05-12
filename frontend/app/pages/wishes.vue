<template>
  <div class="max-w-5xl mx-auto px-6 py-16">

    <!-- Page header -->
    <div class="text-center mb-14 reveal">
      <p class="font-script text-sepia text-2xl mb-1">words from the heart</p>
      <h1 class="section-title">Birthday Wishes</h1>
      <div class="ornament mt-4 max-w-xs mx-auto">
        <span class="text-sepia/60 text-xs tracking-widest">✦ ✦ ✦</span>
      </div>
      <p class="font-body text-brown/60 mt-4 max-w-lg mx-auto italic">
        Leave a note, a memory, or simply a word of love for this special day.
      </p>
    </div>

    <div class="grid lg:grid-cols-2 gap-14 items-start">

      <!-- ── Left: Form ─────────────────────────────────── -->
      <div class="reveal">
        <WishForm @submitted="onNewWish" />
      </div>

      <!-- ── Right: Wishes wall ─────────────────────────── -->
      <div class="space-y-4 reveal">

        <!-- Wall header -->
        <div class="flex items-center justify-between mb-2">
          <h2 class="font-display text-xl italic text-brown">
            Messages Wall
            <span class="text-sepia/50 text-base font-normal ml-1">({{ wishes.length }})</span>
          </h2>
          <button
            class="text-xs font-display tracking-widest uppercase text-sepia hover:text-sepia-dark transition-colors flex items-center gap-1"
            :class="{ 'opacity-50 pointer-events-none': pending }"
            @click="fetchWishes"
          >
            <span :class="{ 'animate-spin inline-block': pending }">↻</span>
            Refresh
          </button>
        </div>

        <!-- Loading skeleton -->
        <template v-if="pending">
          <div v-for="i in 3" :key="i" class="wish-card rounded p-5 animate-pulse">
            <div class="flex items-center gap-3 mb-3">
              <div class="w-9 h-9 rounded-full bg-sepia/20" />
              <div class="space-y-1.5">
                <div class="h-3 bg-sepia/20 rounded w-24" />
                <div class="h-2.5 bg-sepia/10 rounded w-16" />
              </div>
            </div>
            <div class="h-3 bg-sepia/10 rounded w-full mb-2" />
            <div class="h-3 bg-sepia/10 rounded w-2/3" />
          </div>
        </template>

        <!-- Empty state -->
        <div v-else-if="!wishes.length" class="vintage-card rounded p-10 text-center">
          <p class="text-4xl mb-3">🌷</p>
          <p class="font-display italic text-brown/60">Be the first to leave a wish…</p>
        </div>

        <!-- Wishes list -->
        <TransitionGroup v-else name="wish-list" tag="div" class="space-y-4">
          <div
            v-for="wish in wishes"
            :key="wish.id"
            class="wish-card rounded p-5 group relative"
            :class="{ 'opacity-40 scale-95 transition-all': deletingId === wish.id }"
          >
            <!-- Avatar + name row -->
            <div class="flex items-start justify-between gap-2 mb-3">
              <div class="flex items-center gap-3">
                <div
                  class="w-9 h-9 rounded-full flex items-center justify-center text-white font-display font-bold text-sm shrink-0"
                  :style="{ background: wish.avatar_color }"
                >
                  {{ wish.guest_name.charAt(0).toUpperCase() }}
                </div>
                <div>
                  <p class="font-display font-semibold text-brown text-sm leading-tight">
                    {{ wish.guest_name }}
                  </p>
                  <p class="font-body text-brown/40 text-xs italic">
                    {{ formatDate(wish.created_at) }}
                  </p>
                </div>
              </div>

              <!-- Delete button -->
              <button
                class="delete-btn shrink-0 w-7 h-7 rounded-full flex items-center justify-center
                       border border-rose/30 text-rose/50 hover:bg-rose/10 hover:text-rose hover:border-rose
                       transition-all duration-200 opacity-0 group-hover:opacity-100 text-xs"
                :class="{ 'opacity-100': deletingId === wish.id }"
                :disabled="deletingId === wish.id"
                :title="'Delete ' + wish.guest_name + '\'s wish'"
                @click="confirmDelete(wish)"
              >
                <span v-if="deletingId === wish.id" class="inline-block w-3 h-3 border border-rose/50 border-t-rose rounded-full animate-spin" />
                <span v-else>✕</span>
              </button>
            </div>

            <!-- Message -->
            <p class="font-body text-brown/80 leading-relaxed text-[1rem] pl-1">
              {{ wish.message }}
            </p>
          </div>
        </TransitionGroup>

      </div>
    </div>

    <!-- ── Delete Confirm Modal ────────────────────────── -->
    <Transition name="modal">
      <div
        v-if="wishToDelete"
        class="fixed inset-0 z-50 flex items-center justify-center px-6"
        style="background: rgba(44,24,16,0.5); backdrop-filter: blur(2px);"
        @click.self="wishToDelete = null"
      >
        <div class="vintage-card rounded-lg max-w-sm w-full p-8 text-center">
          <p class="text-3xl mb-4">🗑️</p>
          <h3 class="font-display text-xl italic text-brown mb-2">Remove this wish?</h3>
          <p class="font-body text-brown/60 text-sm mb-1">
            From <strong class="text-brown">{{ wishToDelete.guest_name }}</strong>
          </p>
          <p class="font-body text-brown/50 text-sm italic mb-6 line-clamp-2">
            "{{ wishToDelete.message }}"
          </p>
          <div class="flex gap-3 justify-center">
            <button
              class="px-6 py-2 rounded border border-sepia/40 font-display text-xs tracking-widest uppercase text-brown hover:bg-sepia/10 transition-colors"
              @click="wishToDelete = null"
            >
              Cancel
            </button>
            <button
              class="px-6 py-2 rounded font-display text-xs tracking-widest uppercase text-white transition-colors"
              style="background: var(--rose);"
              @click="deleteWish"
            >
              Yes, Remove
            </button>
          </div>
        </div>
      </div>
    </Transition>

  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useHead } from '#app'
import { useApi } from '../../composables/useApi'
import { useReveal } from '../../composables/useReveal'

useHead({ title: 'Birthday Wishes ✦ Celebrate' })
useReveal()

interface Wish {
  id:           number
  guest_name:   string
  message:      string
  avatar_color: string
  created_at:   string
}

const { get, del } = useApi()

const wishes      = ref<Wish[]>([])
const pending     = ref(true)
const deletingId  = ref<number | null>(null)
const wishToDelete = ref<Wish | null>(null)

/* ── Fetch all wishes from API (persists across refresh) ── */
const fetchWishes = async () => {
  pending.value = true
  try {
    const res = await get<{ data: Wish[] }>('/wishes')
    wishes.value = res.data
  } catch (e) {
    console.error('Failed to fetch wishes:', e)
    wishes.value = []
  } finally {
    pending.value = false
  }
}

/* ── Add new wish to top of list when form submits ──────── */
const onNewWish = (wish: Record<string, unknown>) => {
  wishes.value.unshift(wish as unknown as Wish)
}

/* ── Delete flow ────────────────────────────────────────── */
const confirmDelete = (wish: Wish) => {
  wishToDelete.value = wish
}

const deleteWish = async () => {
  if (!wishToDelete.value) return
  const id = wishToDelete.value.id
  deletingId.value = id
  wishToDelete.value = null

  try {
    await del(`/wishes/${id}`)
    wishes.value = wishes.value.filter(w => w.id !== id)
  } catch (e) {
    console.error('Failed to delete wish:', e)
  } finally {
    deletingId.value = null
  }
}

/* ── Format date nicely ─────────────────────────────────── */
const formatDate = (iso: string) =>
  new Date(iso).toLocaleDateString('en-GB', {
    day: 'numeric', month: 'long', year: 'numeric',
  })

/* ── Fetch on every page load / refresh ─────────────────── */
onMounted(fetchWishes)
</script>

<style scoped>
.wish-list-enter-active { transition: all 0.45s ease; }
.wish-list-enter-from   { opacity: 0; transform: translateX(-16px); }
.wish-list-leave-active { transition: all 0.35s ease; }
.wish-list-leave-to     { opacity: 0; transform: translateX(16px) scale(0.97); }

.modal-enter-active,
.modal-leave-active { transition: opacity 0.25s ease; }
.modal-enter-from,
.modal-leave-to     { opacity: 0; }
.modal-enter-active .vintage-card,
.modal-leave-active .vintage-card { transition: transform 0.25s ease; }
.modal-enter-from .vintage-card   { transform: scale(0.95) translateY(8px); }
.modal-leave-to .vintage-card     { transform: scale(0.95) translateY(8px); }

.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>