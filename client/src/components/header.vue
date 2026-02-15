<script setup lang="ts">
import { useRouter } from 'vue-router';
import { useAuthStore } from '@/stores/auth';
import Logo from './atoms/logo.vue';

const auth = useAuthStore();
const router = useRouter();

const handleLogout = async () => {
    await auth.logout();
    router.push('/');
};
</script>

<template>
    <header class="w-full h-16 px-6 flex items-center justify-between border-b border-neutral-800">
        <div class="flex items-center">
            <Logo />
        </div>

        <div class="absolute left-1/2 -translate-x-1/2">
            <input 
                type="text" 
                placeholder="Search..." 
                class="px-4 py-2 rounded text-white w-64 border border-pink-300 bg-transparent focus:outline-none focus:ring-2 focus:ring-pink-500" 
            />
        </div>

        <div class="flex items-center gap-4">
            <button 
        @click="handleLogout" 
        class="bg-pink-500 text-white border border-transparent hover:text-pink-500 hover:bg-transparent hover:border-pink-500 transition-all duration-300 px-4 py-2 rounded font-medium"
    >
        Logout
    </button>
        </div>
    </header>
</template>