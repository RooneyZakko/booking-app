<template>
  <AdminLayout>
    <h1 class="text-4xl font-bold mb-8">Dashboard</h1>

    <div class="grid md:grid-cols-4 gap-6">
      <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-gray-500">Events</h2>
        <p class="text-3xl font-bold">{{ stats.events }}</p>
      </div>

      <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-gray-500">Reserveringen</h2>
        <p class="text-3xl font-bold">{{ stats.reservations }}</p>
      </div>

      <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-gray-500">Gebruikers</h2>
        <p class="text-3xl font-bold">{{ stats.users }}</p>
      </div>

      <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-gray-500">Omzet</h2>
        <p class="text-3xl font-bold">€{{ stats.revenue }}</p>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { onMounted, ref } from 'vue'
import AdminLayout from '@/layouts/AdminLayout.vue'
import api from '@/api/axios'

const stats = ref({
  events: 0,
  reservations: 0,
  users: 0,
  revenue: 0,
})

onMounted(async () => {
  const response = await api.get('/admin/dashboard')
  stats.value = response.data
})
</script>