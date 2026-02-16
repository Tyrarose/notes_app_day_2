<script setup lang="ts">
import { onMounted, ref } from "vue";
import { useAuthStore } from "@/stores/auth";
import { useRouter } from "vue-router";
import api from "@/services/api";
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
const showPassword = ref(false);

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
						<label for="password" class="w-20 shrink-0"
							>Password</label
						>
						<div class="relative flex-1">
							<input
								id="password"
								v-model="password"
								:type="showPassword ? 'text' : 'password'"
								required
								placeholder="Enter your password"
								class="w-full p-2 pr-10 rounded border border-neutral-700 bg-neutral-800 text-white"
							/>
							<button
								type="button"
								@click="showPassword = !showPassword"
								class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-pink-500 transition-colors"
							>
								<svg
									v-if="!showPassword"
									xmlns="http://www.w3.org/2000/svg"
									width="20"
									height="20"
									viewBox="0 0 24 24"
									fill="none"
									stroke="currentColor"
									stroke-width="2"
									stroke-linecap="round"
									stroke-linejoin="round"
								>
									<path
										d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"
									></path>
									<circle cx="12" cy="12" r="3"></circle>
								</svg>
								<svg
									v-else
									xmlns="http://www.w3.org/2000/svg"
									width="20"
									height="20"
									viewBox="0 0 24 24"
									fill="none"
									stroke="currentColor"
									stroke-width="2"
									stroke-linecap="round"
									stroke-linejoin="round"
								>
									<path
										d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"
									></path>
									<line x1="1" y1="1" x2="23" y2="23"></line>
								</svg>
							</button>
						</div>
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

<style scoped>
* {
	/* border: 0.1px pink dotted; */
}
</style>
