import { createRouter, createWebHistory } from '@ionic/vue-router'
import { RouteRecordRaw } from 'vue-router'
import TabsPage from '../views/TabsPage.vue'
const isAuthenticated = () => {
  return !!localStorage.getItem('user')
}

const routes: Array<RouteRecordRaw> = [
  {
    path: '/',
    redirect: () => (isAuthenticated() ? '/tabs/tab1' : '/login')
  },

  {
    path: '/login',
    component: () => import('@/views/LoginView.vue')
  },

  {
    path: '/register',
    component: () => import('@/views/RegisterView.vue')
  },

  {
    path: '/tabs/',
    component: TabsPage,
    children: [
      {
        path: '',
        redirect: '/tabs/tab1'
      },
      {
        path: 'tab1',
        component: () => import('@/views/Tab1Page.vue')
      },
      {
        path: 'tab2',
        component: () => import('@/views/Tab2Page.vue')
      },
      {
        path: 'tab3',
        component: () => import('@/views/Tab3Page.vue')
      }
    ],
    meta: { requiresAuth: true } // hanya bisa diakses jika sudah login
  }
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes
})

// 🔒 Navigation Guard
router.beforeEach((to, from, next) => {
  const loggedIn = isAuthenticated()

  if (to.meta.requiresAuth && !loggedIn) {
    next('/login')
  } else if ((to.path === '/login' || to.path === '/register') && loggedIn) {
    next('/tabs/tab1')
  } else {
    next()
  }
})

export default router
