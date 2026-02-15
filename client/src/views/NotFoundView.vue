<template>
    <div class="flex flex-col min-h-screen bg-black">
        <Header />
        
        <main class="flex-grow flex items-center justify-center">
            <div class="text-center">
                <h1 class="text-white text-7xl md:text-9xl font-black tracking-tighter uppercase">
                    404
                </h1>
                <p class="text-pink-500 text-xl font-medium tracking-widest uppercase mt-[-1rem]">
                    Page Not Found
                </p>
            </div>
        </main>
    </div>
</template>

<script setup lang="ts">
import Header from "@/components/header.vue";
</script>

<style scoped>
</style>