<template>
  <DefaultLayout>
    <section class="p-8 bg-gray-100 min-h-screen">
      <h1 class="text-4xl font-bold mb-6">Mijn reserveringen</h1>

      <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full">
          <thead class="bg-gray-200">
            <tr>
              <th class="p-4 text-left">Code</th>
              <th class="p-4 text-left">Event</th>
              <th class="p-4 text-left">Aantal</th>
              <th class="p-4 text-left">Totaal</th>
              <th class="p-4 text-left">Status</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="reservation in reservations" :key="reservation.id" class="border-t">
              <td class="p-4">{{ reservation.reservation_code }}</td>
              <td class="p-4">{{ reservation.event?.title }}</td>
              <td class="p-4">{{ reservation.quantity }}</td>
              <td class="p-4">€{{ reservation.total_price }}</td>
              <td class="p-4">{{ reservation.status }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>
  </DefaultLayout>
</template>

<script setup lang="ts">
import { onMounted, ref } from 'vue'
import DefaultLayout from '@/layouts/DefaultLayout.vue'
import api from '@/api/axios'

const reservations = ref<any[]>([])

onMounted(async () => {
  const response = await api.get('/my-reservations')
  reservations.value = response.data.data ?? response.data
})
</script>