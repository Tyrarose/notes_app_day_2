import axios from 'axios';
import { useAuthStore } from '@/stores/auth';

const api = axios.create({
  baseURL: 'http://localhost:8000/api',
  withCredentials: true,
});

api.interceptors.request.use((config) => {
    const auth = useAuthStore();

    if (auth.token) {
        config.headers.Authorization = `Bearer ${auth.token}`;
    }

    if (auth.currentTeamId) {
        config.headers['X-Team-ID'] = auth.currentTeamId;
    }

    return config;
});

export default api;