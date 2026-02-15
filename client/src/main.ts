import './assets/main.css'
import { createApp } from 'vue'
import { createPinia } from 'pinia'
// Remove the { brackets } and the "-2" from the package name
import piniaPluginPersistedstate from 'pinia-plugin-persistedstate' 
import App from './App.vue'
import router from './router'

const app = createApp(App)
const pinia = createPinia()

// Use it without extra parentheses inside the .use() if you are using the default export
pinia.use(piniaPluginPersistedstate) 

app.use(pinia)
app.use(router)
app.mount('#app')