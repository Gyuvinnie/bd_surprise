<template>
  <div>
    <section class="px-6 pt-12 pb-4 text-center max-w-3xl mx-auto">
      <p class="font-script text-4xl md:text-5xl text-sepia-dark mb-3">
        For {{ config.public.birthdayName }}
      </p>
      <p class="font-body text-brown/80 text-lg italic">
        Friendship is one of the most beautiful things life has given me, 
        and having you in my life is something I will always be proud of. 
        Through every laugh, every quiet moment, and even the difficult days, 
        you have been there in a way that words can hardly explain. You understand 
        me without needing long explanations, and you support me even when I doubt myself. 
        I truly appreciate every memory we have created together — the small moments that 
        may seem simple but mean everything to me. You have taught me what it means to trust, 
        to care deeply, and to never take a real connection for granted. I am so proud of the 
        person you are becoming, your strength, your kindness, and your heart. No matter where 
        life takes us, I hope you always remember that you have someone who believes in you, 
        who is grateful for you, and who will always cherish this friendship. Thank you for 
        being not just a friend, but a part of my life that makes everything brighter and more 
        meaningful.
      </p>
    </section>

    <CountdownTimer />
  </div>
</template>

<script setup lang="ts">
const config = useRuntimeConfig()
</script>
