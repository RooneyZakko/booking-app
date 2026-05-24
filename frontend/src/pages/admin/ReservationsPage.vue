<template>
  <AdminLayout>
    <h1 class="text-4xl font-bold mb-6">Reserveringen beheren</h1>

    <div class="bg-white rounded-xl shadow overflow-hidden">
      <table class="w-full">
        <thead class="bg-gray-200">
          <tr>
            <th class="p-4 text-left">Code</th>
            <th class="p-4 text-left">Gebruiker</th>
            <th class="p-4 text-left">Event</th>
            <th class="p-4 text-left">Aantal</th>
            <th class="p-4 text-left">Totaal</th>
            <th class="p-4 text-left">Status</th>
            <th class="p-4 text-left">Acties</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="reservation in reservations" :key="reservation.id" class="border-t">
            <td class="p-4">{{ reservation.reservation_code }}</td>
            <td class="p-4">{{ reservation.user?.name }}</td>
            <td class="p-4">{{ reservation.event?.title }}</td>
            <td class="p-4">{{ reservation.quantity }}</td>
            <td class="p-4">€{{ reservation.total_price }}</td>
            <td class="p-4">
              <select
                v-model="reservation.status"
                @change="updateStatus(reservation)"
                class="border p-2 rounded"
              >
                <option value="pending">Pending</option>
                <option value="confirmed">Confirmed</option>
                <option value="cancelled">Cancelled</option>
                <option value="completed">Completed</option>
              </select>
            </td>
            <td class="p-4">
              <button @click="deleteReservation(reservation.id)" class="bg-red-500 text-white px-3 py-1 rounded">
                Verwijderen
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { onMounted, ref } from 'vue'
import AdminLayout from '@/layouts/AdminLayout.vue'
import api from '@/api/axios'

const reservations = ref<any[]>([])

const fetchReservations = async () => {
  const response = await api.get('/admin/reservations')
  reservations.value = response.data.data ?? response.data
}

const updateStatus = async (reservation: any) => {
  await api.put(`/admin/reservations/${reservation.id}`, {
    status: reservation.status,
  })
}

const deleteReservation = async (id: number) => {
  await api.delete(`/admin/reservations/${id}`)
  await fetchReservations()
}

onMounted(fetchReservations)
</script>