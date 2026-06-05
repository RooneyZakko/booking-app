<template>
  <div>
    <nav class="bg-white shadow px-6 py-4">
      <div class="max-w-7xl mx-auto flex justify-between items-center">
        <!-- Logo -->
        <RouterLink
            to="/"
            class="flex items-center gap-3"
          >
            <img
              :src="logo"
              alt="Event Booking"
              class="h-20 w-auto"
            />

            
        </RouterLink>

        <!-- Desktop Menu -->
        <div class="hidden md:flex gap-5 items-center">
          <RouterLink to="/" class="nav-link">Home</RouterLink>
          <RouterLink to="/events" class="nav-link">Events</RouterLink>
          <RouterLink to="/contact" class="nav-link">Contact</RouterLink>

          <RouterLink
            v-if="!auth.isAuthenticated"
            to="/login"
            class="nav-link"
          >
            Login
          </RouterLink>

          <RouterLink
            v-if="!auth.isAuthenticated"
            to="/register"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg"
          >
            Register
          </RouterLink>

          <RouterLink
            v-if="auth.isAuthenticated"
            to="/my-reservations"
            class="nav-link"
          >
            Mijn reserveringen
          </RouterLink>

          <RouterLink
            v-if="auth.isAdmin"
            to="/admin"
            class="bg-gray-900 text-white px-4 py-2 rounded-lg"
          >
            Admin
          </RouterLink>

          <button
            v-if="auth.isAuthenticated"
            @click="logout"
            class="bg-red-500 text-white px-4 py-2 rounded-lg"
          >
            Logout
          </button>
        </div>

        <!-- Mobile Button -->
        <button
          @click="isOpen = !isOpen"
          class="md:hidden text-gray-700 focus:outline-none"
        >
          <span v-if="!isOpen" class="text-3xl">☰</span>
          <span v-else class="text-3xl">×</span>
        </button>
      </div>

      <!-- Mobile Menu -->
      <div
        v-if="isOpen"
        class="md:hidden mt-4 border-t pt-4 flex flex-col gap-4"
      >
        <RouterLink @click="closeMenu" to="/" class="mobile-link">
          Home
        </RouterLink>

        <RouterLink @click="closeMenu" to="/events" class="mobile-link">
          Events
        </RouterLink>

        <RouterLink @click="closeMenu" to="/contact" class="mobile-link">
          Contact
        </RouterLink>

        <RouterLink
          v-if="!auth.isAuthenticated"
          @click="closeMenu"
          to="/login"
          class="mobile-link"
        >
          Login
        </RouterLink>

        <RouterLink
          v-if="!auth.isAuthenticated"
          @click="closeMenu"
          to="/register"
          class="bg-blue-600 text-white px-4 py-3 rounded-lg text-center"
        >
          Register
        </RouterLink>

        <RouterLink
          v-if="auth.isAuthenticated"
          @click="closeMenu"
          to="/my-reservations"
          class="mobile-link"
        >
          Mijn reserveringen
        </RouterLink>

        <RouterLink
          v-if="auth.isAdmin"
          @click="closeMenu"
          to="/admin"
          class="bg-gray-900 text-white px-4 py-3 rounded-lg text-center"
        >
          Admin
        </RouterLink>

        <button
          v-if="auth.isAuthenticated"
          @click="logout"
          class="bg-red-500 text-white px-4 py-3 rounded-lg"
        >
          Logout
        </button>
      </div>
    </nav>

    <main>
      <slot />
    </main>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/authStore'
import logo from '@/assets/images/logo.png'

const router = useRouter()
const auth = useAuthStore()

const isOpen = ref(false)

const closeMenu = () => {
  isOpen.value = false
}

const logout = async () => {
  await auth.logout()
  isOpen.value = false
  router.push('/login')
}
</script>

<style scoped>
.nav-link {
  color: #374151;
  font-weight: 500;
}

.nav-link:hover {
  color: #2563eb;
}

.mobile-link {
  padding: 12px 16px;
  border-radius: 8px;
  color: #374151;
  font-weight: 500;
}

.mobile-link:hover {
  background-color: #f3f4f6;
  color: #2563eb;
}

.router-link-active {
  color: #2563eb;
}
</style>