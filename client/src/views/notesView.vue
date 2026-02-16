<template>
	<DefaultLayout>
		<div class="flex h-[calc(100vh-64px)]">
			<aside
				class="w-1/3 p-4 border-r border-neutral-800 overflow-y-auto flex flex-col items-center bg-neutral-900"
			>
				<div class="flex flex-col items-center gap-4 mb-8 w-full">
					<img
						src="/src/assets/logo.svg"
						alt="Profile"
						class="w-16 h-16 rounded-full border-2 border-pink-500 p-1 shadow-lg shadow-pink-500/20"
					/>

					<div class="w-full max-w-[200px] space-y-2">
						<div class="flex flex-col items-center mb-2">
							<span
								class="text-pink-400 text-xs uppercase tracking-widest font-bold"
								>Welcome</span
							>
							<p class="text-white text-lg font-semibold">
								{{ auth.user?.name ?? "No Name" }}
							</p>
						</div>

						<hr class="border-neutral-700" />

						<div class="flex justify-between text-xs">
							<span class="text-pink-400 font-medium">Role:</span>
							<span class="text-white capitalize">{{
								auth.user?.roles?.[0] ?? "No Role"
							}}</span>
						</div>

						<div class="flex justify-between text-xs">
							<span class="text-pink-400 font-medium">Team:</span>
							<span class="text-white">{{
								auth.currentTeamName ?? "No Team"
							}}</span>
						</div>
					</div>
				</div>

				<div
					v-if="canCreate"
					class="p-6 bg-black border border-pink-500 rounded-xl text-white w-full max-w-sm"
				>
					<h1 class="text-xl font-bold mb-4 text-pink-500">
						Create Note
					</h1>
					<form @submit.prevent="handleSubmit">
						<div class="mb-4">
							<label
								for="title"
								class="block text-sm font-medium mb-1"
								>Title</label
							>
							<input
								v-model="title"
								type="text"
								id="title"
								class="w-full px-3 py-2 bg-neutral-800 border border-neutral-700 rounded focus:outline-none focus:ring-2 focus:ring-pink-500 text-white"
								required
							/>
						</div>
						<div class="mb-4">
							<label
								for="content"
								class="block text-sm font-medium mb-1"
								>Content</label
							>
							<textarea
								v-model="content"
								id="content"
								rows="4"
								class="w-full px-3 py-2 bg-neutral-800 border border-neutral-700 rounded focus:outline-none focus:ring-2 focus:ring-pink-500 text-white"
								required
							></textarea>
						</div>
						<button
							type="submit"
							class="w-full py-2 bg-pink-500 hover:bg-pink-600 text-white font-bold rounded transition duration-200"
						>
							{{ isSubmitting ? "Saving..." : "Create Note" }}
						</button>
					</form>
				</div>

				<div
					v-else
					class="p-6 bg-neutral-900 border border-neutral-800 rounded-xl text-neutral-500 w-full max-w-sm text-center italic"
				>
					<p>
						You do not have permission to create notes in this team.
					</p>
				</div>
			</aside>

			<main class="w-2/3 p-4 overflow-y-auto bg-black">
				<NotesGrid :notes="notes" />
			</main>
		</div>
	</DefaultLayout>
</template>

<script setup lang="ts">
import { onMounted, ref, computed, watch } from "vue";
import api from "@/api/axios";
import DefaultLayout from "@/layout/defaultLayout.vue";
import NotesGrid from "@/components/notesGrid.vue";
import { useAuthStore } from "@/stores/auth";
import debounce from 'lodash.debounce';

const auth = useAuthStore();
const notes = ref([]);

const title = ref("");
const content = ref("");
const isSubmitting = ref(false);
const searchQuery = ref("");

const canCreate = computed(() => auth.can("create notes"));

const fetchNotes = async (search = "") => {
  const res = await api.get("/notes", {
    params: { search }
  });
  notes.value = res.data.data;
};

const handleSubmit = async () => {
	if (isSubmitting.value) return;
	isSubmitting.value = true;

	try {
		await api.post("/notes", {
			title: title.value,
			content: content.value,
			// user_id and team_id are typically handled by the Laravel Controller
			// via $request->user() and the team context middleware.
		});

		// Clear form
		title.value = "";
		content.value = "";

		// Refresh the list
		await fetchNotes();
	} catch (error) {
		console.error("Failed to create note", error);
		alert("Error creating note. Check console.");
	} finally {
		isSubmitting.value = false;
	}
};

watch(
  searchQuery,
  debounce((val: string) => {
    fetchNotes(val);
  }, 300)
);

onMounted(fetchNotes);
</script>
