<template>
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    <NoteItem
      v-for="note in localNotes"
      :key="note.id"
      :note="note"
      @update="handleUpdate"
      @delete="handleDelete"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, watch } from "vue";
import NoteItem from "@/components/atoms/noteItem.vue";
const props = defineProps<{
  notes: any[];
}>();

// Local reactive copy
const localNotes = ref([...props.notes]);

// Keep in sync if parent updates
watch(
  () => props.notes,
  (newNotes) => {
    localNotes.value = [...newNotes];
  },
  { deep: true }
);

const handleUpdate = (updatedNote: any) => {
  const index = localNotes.value.findIndex(n => n.id === updatedNote.id);
  if (index !== -1) {
    localNotes.value[index] = updatedNote;
  }
};

const handleDelete = (id: string) => {
  localNotes.value = localNotes.value.filter(n => n.id !== id);
};
</script>
