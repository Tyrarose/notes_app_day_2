<template>
	<div
		class="flex items-center justify-center cursor-pointer"
		@click="goHome"
	>
		<h1 class="text-4xl font-bold select-none text-white">
			💗 My Notes App
		</h1>
	</div>
</template>

<script>
export default {
	methods: {
		goHome() {
			this.$router.push("/");
		},
	},
};
</script>
