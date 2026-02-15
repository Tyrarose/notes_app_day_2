import type { RouteRecordRaw } from 'vue-router'
import LoginView from '@/views/loginView.vue'
import NotesView from '@/views/notesView.vue'
import NotFoundView from '@/views/NotFoundView.vue'

const routes: RouteRecordRaw[] = [
  { 
    path: '/', 
    component: LoginView 
  },
  { 
    path: '/notes', 
    component: NotesView,
    meta: { requiresAuth: true } 
  },
  { 
    path: '/:pathMatch(.*)*', 
    name: 'NotFound',
    component: NotFoundView,
  },
]

export default routes