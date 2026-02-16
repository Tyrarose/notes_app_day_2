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

router.beforeEach(async (to, from, next) => {
  const auth = useAuthStore()

  if (!auth.initialized) {
    await auth.init()
  }

  // If logged in and going to Login page, send to Notes
  if (to.path === '/' && auth.isAuthenticated) {
    return next('/notes')
  }

  if (to.meta.requiresAuth && !auth.isAuthenticated) {
    return next('/')
  }

  next()
})

export default router;