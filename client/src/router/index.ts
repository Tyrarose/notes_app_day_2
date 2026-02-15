// @/router/index.ts
import { createRouter, createWebHistory } from "vue-router";
import { useAuthStore } from '@/stores/auth'
import routes from "./routes";

export const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior() {
        return { top: 0 , behavior: 'smooth'}
    }
});

router.beforeEach(async (to) => {
  const auth = useAuthStore()

  if (!auth.initialized) {
    await auth.init()
  }

  if (to.meta.requiresAuth && !auth.token) {
    return '/'
  }

  if (to.path === '/' && auth.token) {
    return '/notes'
  }
});

export default router;