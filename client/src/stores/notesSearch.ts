import { ref, watch } from "vue";
import { defineStore } from "pinia";
import api from "@/api/axios";
import debounce from "lodash.debounce";

export const useNotesSearchStore = defineStore("notesSearch", () => {
	const searchQuery = ref("");
	const notes = ref([]);
	const loading = ref(false);

	const fetchNotes = debounce(async (query: string) => {
		loading.value = true;
		try {
			const res = await api.get("/notes", { params: { search: query } });
			notes.value = res.data.data;
		} finally {
			loading.value = false;
		}
	}, 300);

	watch(searchQuery, (val) => fetchNotes(val));

	return { searchQuery, notes, loading, fetchNotes };
});
