<template>
  <AdminLayout>
    <h1 class="text-4xl font-bold mb-6">Locaties beheren</h1>

    <div class="bg-white p-6 rounded-xl shadow mb-8">
      <AlertMessage :message="success" type="success" />
      <AlertMessage :message="error" type="error" />

      <form @submit.prevent="saveVenue">
        <input v-model="form.name" class="w-full border border-gray-300 p-3 rounded mb-4" placeholder="Naam locatie" />
        <input v-model="form.address" class="w-full border border-gray-300 p-3 rounded mb-4" placeholder="Adres" />
        <input v-model="form.city" class="w-full border border-gray-300 p-3 rounded mb-4" placeholder="Stad" />
        <input v-model="form.postal_code" class="w-full border border-gray-300 p-3 rounded mb-4" placeholder="Postcode" />
        <input v-model="form.capacity" type="number" class="w-full border border-gray-300 p-3 rounded mb-4" placeholder="Capaciteit" />
        <textarea v-model="form.description" class="w-full border border-gray-300 p-3 rounded mb-4" placeholder="Beschrijving"></textarea>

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
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
      <table class="w-full">
        <thead class="bg-gray-200">
          <tr>
            <th class="p-4 text-left">Naam</th>
            <th class="p-4 text-left">Stad</th>
            <th class="p-4 text-left">Capaciteit</th>
            <th class="p-4 text-left">Acties</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="venue in venues" :key="venue.id" class="border-t">
            <td class="p-4">{{ venue.name }}</td>
            <td class="p-4">{{ venue.city }}</td>
            <td class="p-4">{{ venue.capacity }}</td>
            <td class="p-4">
              <button @click="editVenue(venue)" class="bg-yellow-500 text-white px-3 py-1 rounded mr-2">
                Bewerken
              </button>
              <button @click="deleteVenue(venue.id)" class="bg-red-500 text-white px-3 py-1 rounded">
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
import { onMounted, reactive, ref } from 'vue'
import AdminLayout from '@/layouts/AdminLayout.vue'
import AlertMessage from '@/components/common/AlertMessage.vue'
import api from '@/api/axios'

const venues = ref<any[]>([])
const success = ref('')
const error = ref('')
const editingId = ref<number | null>(null)

const form = reactive({
  name: '',
  address: '',
  city: '',
  postal_code: '',
  capacity: '',
  description: '',
})

const fetchVenues = async () => {
  const response = await api.get('/admin/venues')
  venues.value = response.data.data ?? response.data
}

const saveVenue = async () => {
  success.value = ''
  error.value = ''

  try {
    if (editingId.value) {
      await api.put(`/admin/venues/${editingId.value}`, form)
      success.value = 'Locatie bijgewerkt.'
    } else {
      await api.post('/admin/venues', form)
      success.value = 'Locatie aangemaakt.'
    }

    resetForm()
    await fetchVenues()
  } catch {
    error.value = 'Er is iets fout gegaan.'
  }
}

const editVenue = (venue: any) => {
  editingId.value = venue.id
  form.name = venue.name
  form.address = venue.address
  form.city = venue.city
  form.postal_code = venue.postal_code ?? ''
  form.capacity = venue.capacity
  form.description = venue.description ?? ''
}

const deleteVenue = async (id: number) => {
  await api.delete(`/admin/venues/${id}`)
  await fetchVenues()
}

const resetForm = () => {
  editingId.value = null
  form.name = ''
  form.address = ''
  form.city = ''
  form.postal_code = ''
  form.capacity = ''
  form.description = ''
}

onMounted(fetchVenues)
</script>