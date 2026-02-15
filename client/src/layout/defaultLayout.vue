<template>
  <div class="min-h-screen bg-black flex flex-col">
    <AppHeader /> 

    <main class="flex-1">
      <slot />
    </main>

    <AppFooter />
  </div>
</template>

<script>
import AppHeader from '@/components/header.vue';
import AppFooter from '@/components/footer.vue';

export default {
  components: {
    AppHeader,
    AppFooter
  }
}
</script>