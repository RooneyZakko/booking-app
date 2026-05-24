<template>
  <AdminLayout>
    <h1 class="text-4xl font-bold mb-6">Ticketcategorieën beheren</h1>

    <p v-if="success" class="bg-green-100 text-green-700 p-4 rounded-xl mb-4">
      {{ success }}
    </p>

    <p v-if="error" class="bg-red-100 text-red-700 p-4 rounded-xl mb-4">
      {{ error }}
    </p>

    <form @submit.prevent="saveTicketCategory" class="bg-white p-6 rounded-xl shadow mb-8">
      <select
        v-model="form.event_id"
        class="w-full border border-gray-300 p-3 rounded mb-4"
      >
        <option value="">Kies event</option>

        <option
          v-for="event in events"
          :key="event.id"
          :value="event.id"
        >
          {{ event.title }} - capaciteit: {{ event.capacity }}
        </option>
      </select>

      <input
        v-model="form.name"
        class="w-full border border-gray-300 p-3 rounded mb-4"
        placeholder="Naam ticketcategorie"
      />

      <textarea
        v-model="form.description"
        class="w-full border border-gray-300 p-3 rounded mb-4"
        placeholder="Beschrijving"
      ></textarea>

      <input
        v-model="form.price"
        type="number"
        step="0.01"
        class="w-full border border-gray-300 p-3 rounded mb-4"
        placeholder="Prijs"
      />

      <input
        v-model="form.quantity_available"
        type="number"
        class="w-full border border-gray-300 p-3 rounded mb-4"
        placeholder="Aantal beschikbaar"
      />

      <button class="bg-blue-600 text-white px-4 py-2 rounded">
        {{ editingId ? 'Bijwerken' : 'Opslaan' }}
      </button>

      <button
        v-if="editingId"
        type="button"
        @click="resetForm"
        class="bg-gray-500 text-white px-4 py-2 rounded ml-2"
      >
        Annuleren
      </button>
    </form>

    <div class="bg-white rounded-xl shadow overflow-hidden">
      <table class="w-full">
        <thead class="bg-gray-200">
          <tr>
            <th class="p-4 text-left">Event</th>
            <th class="p-4 text-left">Event capaciteit</th>
            <th class="p-4 text-left">Naam</th>
            <th class="p-4 text-left">Prijs</th>
            <th class="p-4 text-left">Verkocht</th>
            <th class="p-4 text-left">Beschikbaar</th>
            <th class="p-4 text-left">Acties</th>
          </tr>
        </thead>

        <tbody>
          <tr
            v-for="ticket in ticketCategories"
            :key="ticket.id"
            class="border-t"
          >
            <td class="p-4">{{ ticket.event?.title }}</td>
            <td class="p-4">{{ ticket.event?.capacity }}</td>
            <td class="p-4">{{ ticket.name }}</td>
            <td class="p-4">€{{ ticket.price }}</td>
            <td class="p-4">{{ ticket.quantity_sold }}</td>
            <td class="p-4">{{ ticket.quantity_available }}</td>

            <td class="p-4">
              <button
                @click="editTicketCategory(ticket)"
                class="bg-yellow-500 text-white px-3 py-1 rounded mr-2"
              >
                Bewerken
              </button>

              <button
                @click="deleteTicketCategory(ticket.id)"
                class="bg-red-500 text-white px-3 py-1 rounded"
              >
                Verwijderen
              </button>
            </td>
          </tr>
        </tbody>
      </table>

      <div
        v-if="ticketCategories.length === 0"
        class="p-8 text-center text-gray-500"
      >
        Geen ticketcategorieën gevonden.
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { onMounted, reactive, ref } from 'vue'
import AdminLayout from '@/layouts/AdminLayout.vue'
import api from '@/api/axios'

const events = ref<any[]>([])
const ticketCategories = ref<any[]>([])

const success = ref('')
const error = ref('')
const editingId = ref<number | null>(null)

const form = reactive({
  event_id: '',
  name: '',
  description: '',
  price: '',
  quantity_available: '',
})

const fetchEvents = async () => {
  const response = await api.get('/events')
  events.value = response.data.data ?? response.data
}

const fetchTicketCategories = async () => {
  const response = await api.get('/admin/ticket-categories')
  ticketCategories.value = response.data.data ?? response.data
}

const saveTicketCategory = async () => {
  success.value = ''
  error.value = ''

  try {
    if (editingId.value) {
      await api.put(`/admin/ticket-categories/${editingId.value}`, form)
      success.value = 'Ticketcategorie succesvol bijgewerkt.'
    } else {
      await api.post('/admin/ticket-categories', form)
      success.value = 'Ticketcategorie succesvol aangemaakt.'
    }

    resetForm()
    await fetchTicketCategories()
  } catch (err: any) {
    if (err.response?.data?.message) {
      error.value = err.response.data.message
    } else if (err.response?.data?.errors) {
      error.value = Object.values(err.response.data.errors)
        .flat()
        .join(' | ')
    } else {
      error.value = 'Er is iets fout gegaan.'
    }
  }
}

const editTicketCategory = (ticket: any) => {
  editingId.value = ticket.id

  form.event_id = ticket.event_id
  form.name = ticket.name
  form.description = ticket.description ?? ''
  form.price = ticket.price
  form.quantity_available = ticket.quantity_available
}

const deleteTicketCategory = async (id: number) => {
  success.value = ''
  error.value = ''

  try {
    await api.delete(`/admin/ticket-categories/${id}`)
    success.value = 'Ticketcategorie verwijderd.'
    await fetchTicketCategories()
  } catch (err: any) {
    error.value =
      err.response?.data?.message ??
      'Ticketcategorie verwijderen is niet gelukt.'
  }
}

const resetForm = () => {
  editingId.value = null

  form.event_id = ''
  form.name = ''
  form.description = ''
  form.price = ''
  form.quantity_available = ''
}

onMounted(async () => {
  await fetchEvents()
  await fetchTicketCategories()
})
</script>