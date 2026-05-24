<template>
  <div class="min-h-screen flex bg-gray-100">
    <aside class="w-64 bg-gray-900 text-white p-6 flex flex-col">
      <div class="mb-10">
        <h2 class="text-3xl font-bold">Event Booking</h2>
        <p class="text-gray-400 mt-2 text-sm">Admin Dashboard</p>
      </div>

      <nav class="flex flex-col gap-3 flex-1">
        <RouterLink to="/admin" class="px-4 py-3 rounded-lg transition duration-200 hover:bg-gray-800">
          Dashboard
        </RouterLink>

        <RouterLink to="/admin/events" class="px-4 py-3 rounded-lg transition duration-200 hover:bg-gray-800">
          Events
        </RouterLink>

        <RouterLink to="/admin/categories" class="px-4 py-3 rounded-lg transition duration-200 hover:bg-gray-800">
          Categorieën
        </RouterLink>

        <RouterLink to="/admin/artists" class="px-4 py-3 rounded-lg transition duration-200 hover:bg-gray-800">
          Artiesten
        </RouterLink>

        <RouterLink to="/admin/venues" class="px-4 py-3 rounded-lg transition duration-200 hover:bg-gray-800">
          Locaties
        </RouterLink>

        <RouterLink to="/admin/ticket-categories" class="px-4 py-3 rounded-lg transition duration-200 hover:bg-gray-800">
          Ticketcategorieën
        </RouterLink>

        <RouterLink to="/admin/reservations" class="px-4 py-3 rounded-lg transition duration-200 hover:bg-gray-800">
          Reserveringen
        </RouterLink>

        <RouterLink to="/admin/contact-messages" class="px-4 py-3 rounded-lg transition duration-200 hover:bg-gray-800">
          Contactberichten
        </RouterLink>

        <RouterLink to="/admin/users" class="px-4 py-3 rounded-lg transition duration-200 hover:bg-gray-800">
          Gebruikers
        </RouterLink>
      </nav>

      <div class="pt-6 border-t border-gray-700">
        <RouterLink to="/" class="px-4 py-3 rounded-lg block transition duration-200 hover:bg-gray-800">
          Terug naar website
        </RouterLink>
      </div>
    </aside>

    <main class="flex-1 p-8 overflow-y-auto">
      <slot />
    </main>
  </div>
</template>

<script setup lang="ts">
</script>

<style scoped>
.router-link-active {
  background-color: #2563eb;
  color: white;
}
</style>