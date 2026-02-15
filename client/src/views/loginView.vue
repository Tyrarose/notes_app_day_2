<template>
	<div
		class="container mx-auto h-screen flex items-center justify-center p-4"
	>
		<!-- COLUMN WRAPPER -->
		<div class="flex flex-col items-center">
			<!-- Logo at top, centered -->
			<logo class="mb-6" />

			<!-- Login Card -->
			<div
				class="p-6 bg-neutral-900 border border-pink-500 rounded-xl shadow-sm hover:shadow-md transition-shadow relative w-full max-w-sm shadow-pink-100"
			>
				<h1 class="text-xl font-bold mb-4 text-white text-left">
					Login
				</h1>

				<form
					@submit.prevent="handleLogin"
					class="flex flex-col gap-4 text-white"
				>
					<div class="flex items-center gap-3">
						<label for="email" class="w-20 shrink-0">Email</label>
						<input
							id="email"
							v-model="email"
							type="email"
							required
							placeholder="Enter your email"
							class="flex-1 p-2 rounded border border-neutral-700 bg-neutral-800 text-white"
						/>
					</div>

					<div class="flex items-center gap-3">
						<label for="password" class="w-20 shrink-0">
							Password
						</label>
						<input
							id="password"
							v-model="password"
							type="password"
							required
							placeholder="Enter your password"
							class="flex-1 p-2 rounded border border-neutral-700 bg-neutral-800 text-white"
						/>
					</div>

					<button
						class="bg-pink-500 text-white p-2 rounded hover:bg-pink-700 w-full"
					>
						Login
					</button>
				</form>

				<p v-if="error" class="text-red-400 mt-3 text-sm text-center">
					{{ error }}
				</p>
			</div>
		</div>
	</div>
</template>

<script setup lang="ts">
import { onMounted, ref } from "vue";
import api from "@/api/axios";
import { useAuthStore } from "@/stores/auth";
import { useRouter } from "vue-router";
import axios from "axios";
import logo from "@/components/atoms/logo.vue";

interface LoginResponse {
	user: {
		id: string;
		name: string;
		email: string;
		roles: string[];
		teams: any[];
	};
	token: string;
	default_team_id: string;
	message: string;
}

const email = ref<string>("");
const password = ref<string>("");
const error = ref<string | null>(null);

const auth = useAuthStore();
const router = useRouter();

const handleLogin = async (): Promise<void> => {
	error.value = null;

	try {
		const res = await api.post<LoginResponse>("/login", {
			email: email.value,
			password: password.value,
		});

		auth.setAuth({
			user: res.data.user,
			token: res.data.token,
			teamId: res.data.default_team_id,
		});

		await router.push("/notes");
	} catch (err) {
		if (axios.isAxiosError(err)) {
			error.value = err.response?.data?.message ?? "Login failed";
		} else {
			error.value = "An unexpected error occurred";
		}
	}
};
</script>

<style scoped>
* {
	/* border: 0.1px pink dotted; */
}
</style>
