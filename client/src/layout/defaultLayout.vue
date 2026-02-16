<template>
  <div class="min-h-screen bg-black flex flex-col">
    <Header v-model="searchQuery" /> 

    <main class="flex-1">
      <slot />
    </main>

    <Footer />
  </div>
</template>

<script>
import Header from '@/components/header.vue';
import Footer from '@/components/footer.vue';

export default {
  components: {
    Header,
    Footer
  }
}
</script>