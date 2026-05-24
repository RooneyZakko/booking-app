import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'

import HomePage from '@/pages/HomePage.vue'
import EventsPage from '@/pages/EventsPage.vue'
import EventDetailPage from '@/pages/EventDetailPage.vue'
import LoginPage from '@/pages/LoginPage.vue'
import RegisterPage from '@/pages/RegisterPage.vue'
import MyReservationsPage from '@/pages/MyReservationsPage.vue'
import ContactPage from '@/pages/ContactPage.vue'

import AdminDashboardPage from '@/pages/admin/DashboardPage.vue'
import AdminEventsPage from '@/pages/admin/EventsPage.vue'
import AdminReservationsPage from '@/pages/admin/ReservationsPage.vue'
import AdminUsersPage from '@/pages/admin/UsersPage.vue'
import AdminCategoriesPage from '@/pages/admin/CategoriesPage.vue'
import AdminArtistsPage from '@/pages/admin/ArtistsPage.vue'
import AdminVenuesPage from '@/pages/admin/VenuesPage.vue'
import AdminTicketCategoriesPage from '@/pages/admin/TicketCategoriesPage.vue'
import AdminContactMessagesPage from '@/pages/admin/ContactMessagesPage.vue'

const router = createRouter({
  history: createWebHistory(),

  routes: [
    {
      path: '/',
      component: HomePage,
    },
    {
      path: '/events',
      component: EventsPage,
    },
    {
      path: '/events/:id',
      component: EventDetailPage,
    },
    {
      path: '/login',
      component: LoginPage,
    },
    {
      path: '/register',
      component: RegisterPage,
    },
    {
      path: '/contact',
      component: ContactPage,
    },
    {
      path: '/my-reservations',
      component: MyReservationsPage,
      meta: {
        requiresAuth: true,
      },
    },

    {
      path: '/admin',
      component: AdminDashboardPage,
      meta: {
        requiresAuth: true,
        requiresAdmin: true,
      },
    },
    {
      path: '/admin/events',
      component: AdminEventsPage,
      meta: {
        requiresAuth: true,
        requiresAdmin: true,
      },
    },
    {
      path: '/admin/categories',
      component: AdminCategoriesPage,
      meta: {
        requiresAuth: true,
        requiresAdmin: true,
      },
    },
    {
      path: '/admin/artists',
      component: AdminArtistsPage,
      meta: {
        requiresAuth: true,
        requiresAdmin: true,
      },
    },
    {
      path: '/admin/venues',
      component: AdminVenuesPage,
      meta: {
        requiresAuth: true,
        requiresAdmin: true,
      },
    },
    {
      path: '/admin/ticket-categories',
      component: AdminTicketCategoriesPage,
      meta: {
        requiresAuth: true,
        requiresAdmin: true,
      },
    },
    {
      path: '/admin/reservations',
      component: AdminReservationsPage,
      meta: {
        requiresAuth: true,
        requiresAdmin: true,
      },
    },
    {
      path: '/admin/contact-messages',
      component: AdminContactMessagesPage,
      meta: {
        requiresAuth: true,
        requiresAdmin: true,
      },
    },
    {
      path: '/admin/users',
      component: AdminUsersPage,
      meta: {
        requiresAuth: true,
        requiresAdmin: true,
      },
    },
  ],
})

router.beforeEach(async (to, from, next) => {
  const auth = useAuthStore()

  if (auth.token && !auth.user) {
    try {
      await auth.fetchUser()
    } catch {
      localStorage.removeItem('token')
      auth.token = null
      auth.user = null
    }
  }

  if (to.meta.requiresAuth && !auth.isAuthenticated) {
    return next('/login')
  }

  if (to.meta.requiresAdmin && !auth.isAdmin) {
    return next('/')
  }

  next()
})

export default router