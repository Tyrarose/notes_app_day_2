<script setup lang="ts">
import { RouterLink, RouterView } from "vue-router";
import { vNeonTrail } from "@/directives/neonTrail";
</script>

<template>
	<div class="w-screen h-screen bg-black">
		<RouterView />
	</div>
</template>

<style scoped>
.w-screen {
  overflow: hidden;
}
</style>