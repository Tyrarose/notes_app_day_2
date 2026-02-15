import { defineStore } from "pinia";
import api from '@/services/api'

export const useAuthStore = defineStore("auth", {
	state: () => ({
		user: null as any,
		token: null as string | null,
		currentTeamId: null as number | null,
		initialized: false,
	}),
	persist: true,
	getters: {
		isAuthenticated: (state) => !!state.token,
		currentTeamName: (state) => {
			if (!state.user?.teams) return "Unknown Team";

			// Use == instead of === or cast both to Number to be safe
			const team = state.user.teams.find(
				(t: any) => Number(t.id) === Number(state.currentTeamId),
			);
			return team ? team.name : "Unknown Team";
		},
	},

	actions: {
		async init() {
    if (this.initialized) return;

    if (this.token) {
        try {
            const res = await api.get('/user');
            this.user = res.data;

            // If no current team, set default from API
            if (!this.currentTeamId && res.data.teams?.length) {
                this.currentTeamId = res.data.teams[0].id;
            }

        } catch (error) {
            this.logout();
        }
    }

    this.initialized = true;
},
		setAuth(payload: { user: any; token: string; teamId: any }) {
			this.user = payload.user;
			this.token = payload.token;
			this.currentTeamId = payload.teamId;
			// No manual localStorage.setItem needed anymore!
		},

		logout() {
			this.user = null;
			this.token = null;
			this.currentTeamId = null;
		},
	},
});
