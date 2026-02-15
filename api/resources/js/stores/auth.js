import { defineStore } from 'pinia'
import api from '@/services/api'

interface User {
  id: string
  name: string
  email: string
}

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null as User | null,
    token: localStorage.getItem('token'),
    currentTeamId: localStorage.getItem('team_id'),
    isAuthenticated: !!localStorage.getItem('token'),
  }),

  actions: {
    async login(credentials: { email: string; password: string }) {
      const { data } = await api.post('/login', credentials)

      this.user = data.user
      this.token = data.token
      this.currentTeamId = data.default_team_id
      this.isAuthenticated = true

      localStorage.setItem('token', data.token)
      localStorage.setItem('team_id', data.default_team_id)
    },

    logout() {
      this.user = null
      this.token = null
      this.currentTeamId = null
      this.isAuthenticated = false

      localStorage.removeItem('token')
      localStorage.removeItem('team_id')
    },

    switchTeam(teamId: string) {
      this.currentTeamId = teamId
      localStorage.setItem('team_id', teamId)
    },
  },
})
