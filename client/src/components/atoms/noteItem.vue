<template>
	<div
		class="p-6 mb-4 bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-shadow relative"
	>
		<div
			v-if="showToast"
			class="absolute -top-4 left-1/2 -translate-x-1/2 bg-green-600 text-white px-4 py-1 rounded-full text-sm font-medium shadow-lg animate-bounce"
		>
			Note deleted successfully!
		</div>

		<div v-if="editing" class="flex flex-col gap-3">
			<input
				v-model="editableNote.title"
				class="text-xl font-bold border-b border-blue-500 focus:outline-none pb-1"
				placeholder="Edit title..."
			/>
			<textarea
				v-model="editableNote.content"
				class="text-gray-600 border border-gray-200 p-2 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none h-24"
				placeholder="Edit content..."
			></textarea>
			<div class="flex gap-2 justify-end">
				<button
					@click="save"
					class="bg-blue-600 text-white px-4 py-1.5 rounded-lg font-medium hover:bg-blue-700"
				>
					Save
				</button>
				<button
					@click="cancel"
					class="bg-gray-200 text-gray-700 px-4 py-1.5 rounded-lg font-medium hover:bg-gray-300"
				>
					Cancel
				</button>
			</div>
		</div>

		<div v-else>
			<div v-if="!confirmingDelete">
				<h3 class="text-xl font-bold text-gray-800 mb-2">
					{{ note.title }}
				</h3>
				<p class="text-gray-600 mb-4 whitespace-pre-wrap">
					{{ note.content }}
				</p>
				<div class="flex gap-3 justify-end">
					<button
						@click="startEdit"
						class="text-blue-600 font-semibold hover:text-blue-800 underline-offset-4 hover:underline"
					>
						Edit
					</button>
					<button
						@click="confirmingDelete = true"
						class="text-red-500 font-semibold hover:text-red-700 underline-offset-4 hover:underline"
					>
						Delete
					</button>
				</div>
			</div>

			<div
				v-else
				class="bg-red-50 p-4 rounded-lg border border-red-100 flex flex-col items-center"
			>
				<p class="text-red-700 font-medium mb-3">
					Are you sure you want to delete this?
				</p>
				<div class="flex gap-2">
					<button
						@click="deleteNote"
						class="bg-red-600 text-white px-4 py-1 rounded-md hover:bg-red-700"
					>
						Yes, Delete
					</button>
					<button
						@click="confirmingDelete = false"
						class="bg-white border border-gray-300 px-4 py-1 rounded-md hover:bg-gray-50"
					>
						Cancel
					</button>
				</div>
			</div>
		</div>
	</div>
</template>

<script lang="ts">
import { defineComponent, ref } from "vue";
import { useNotesStore } from "../../stores/notes";
import axios from "axios";

export default defineComponent({
	name: "NoteItem",
	props: {
		note: { type: Object as () => any, required: true },
	},
	emits: ["update", "delete"],
	setup(props, { emit }) {
		const notesStore = useNotesStore();
		const editing = ref(false);
		const confirmingDelete = ref(false);
		const showToast = ref(false);
		const editableNote = ref({ title: "", content: "" });

		const startEdit = () => {
			editing.value = true;
			editableNote.value = {
				title: props.note.title,
				content: props.note.content,
			};
		};

		const cancel = () => {
			editing.value = false;
			confirmingDelete.value = false;
		};

		const save = async () => {
			try {
				const response = await api.put(
					`/notes/${props.note.id}`,
					editableNote.value,
				);
				emit("update", response.data.data);
				cancel();
			} catch (err) {
				console.error("Update failed:", err);
			}
		};

		const deleteNote = async () => {
			try {
				await notesStore.deleteNote(props.note.id);
				showToast.value = true;

				setTimeout(() => {
					emit("delete", props.note.id);
					showToast.value = false;
					confirmingDelete.value = false;
				}, 1500);
			} catch (err) {
				console.error(err);
			}
		};

		return {
			editing,
			confirmingDelete,
			showToast,
			editableNote,
			startEdit,
			cancel,
			save,
			deleteNote,
		};
	},
});
</script>
