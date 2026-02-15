import { defineStore } from 'pinia';
import api from '../services/api';

export interface Note {
  id: number;
  title: string;
  content: string;
  created_at?: string;
  updated_at?: string;
}

export const useNotesStore = defineStore('notes', {
  state: () => ({
    notes: [] as Note[],
  }),
  actions: {
    async fetchNotes(): Promise<Note[]> {
      try {
        const response = await api.get('/notes');
        this.notes = response.data.data as Note[];
        return this.notes;
      } catch (err) {
        console.error('Error fetching notes:', err);
        return [];
      }
    },

    // Add a new note
    async addNote(note: { title: string; content: string }): Promise<Note | null> {
      try {
        const response = await api.post('/notes', note);
        const newNote: Note = response.data.data;
        this.notes.unshift(newNote);
        return newNote;
      } catch (err) {
        console.error('Error adding note:', err);
        return null;
      }
    },

    // Update a note
    async updateNote(updatedNote: Note): Promise<Note | null> {
      try {
        const response = await api.put(`/notes/${updatedNote.id}`, {
          title: updatedNote.title,
          content: updatedNote.content,
        });
        const note: Note = response.data.data;
        const index = this.notes.findIndex(n => n.id === note.id);
        if (index !== -1) this.notes[index] = note;
        return note;
      } catch (err) {
        console.error('Error updating note:', err);
        return null;
      }
    },

    // Delete a note
    async deleteNote(id: number): Promise<boolean> {
      try {
        await api.delete(`/notes/${id}`);
        this.notes = this.notes.filter(n => n.id !== id);
        return true;
      } catch (err) {
        console.error('Error deleting note:', err);
        return false;
      }
    },
  },
});
