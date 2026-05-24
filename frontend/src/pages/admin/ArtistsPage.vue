<template>
  <AdminLayout>
    <h1 class="text-4xl font-bold mb-6">Artiesten beheren</h1>

    <div class="bg-white p-6 rounded-xl shadow mb-8">
      <AlertMessage :message="success" type="success" />
      <AlertMessage :message="error" type="error" />

      <form @submit.prevent="saveArtist">
        <input v-model="form.name" class="w-full border border-gray-300 p-3 rounded mb-4" placeholder="Naam artiest" />
        <textarea v-model="form.bio" class="w-full border border-gray-300 p-3 rounded mb-4" placeholder="Biografie"></textarea>
        <input v-model="form.website" class="w-full border border-gray-300 p-3 rounded mb-4" placeholder="Website" />
        <input v-model="form.instagram" class="w-full border border-gray-300 p-3 rounded mb-4" placeholder="Instagram" />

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
            <th class="p-4 text-left">Website</th>
            <th class="p-4 text-left">Acties</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="artist in artists" :key="artist.id" class="border-t">
            <td class="p-4">{{ artist.name }}</td>
            <td class="p-4">{{ artist.website }}</td>
            <td class="p-4">
              <button @click="editArtist(artist)" class="bg-yellow-500 text-white px-3 py-1 rounded mr-2">
                Bewerken
              </button>
              <button @click="deleteArtist(artist.id)" class="bg-red-500 text-white px-3 py-1 rounded">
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

const artists = ref<any[]>([])
const success = ref('')
const error = ref('')
const editingId = ref<number | null>(null)

const form = reactive({
  name: '',
  bio: '',
  website: '',
  instagram: '',
})

const fetchArtists = async () => {
  const response = await api.get('/admin/artists')
  artists.value = response.data.data ?? response.data
}

const saveArtist = async () => {
  success.value = ''
  error.value = ''

  try {
    if (editingId.value) {
      await api.put(`/admin/artists/${editingId.value}`, form)
      success.value = 'Artiest bijgewerkt.'
    } else {
      await api.post('/admin/artists', form)
      success.value = 'Artiest aangemaakt.'
    }

    resetForm()
    await fetchArtists()
  } catch {
    error.value = 'Er is iets fout gegaan.'
  }
}

const editArtist = (artist: any) => {
  editingId.value = artist.id
  form.name = artist.name
  form.bio = artist.bio ?? ''
  form.website = artist.website ?? ''
  form.instagram = artist.instagram ?? ''
}

const deleteArtist = async (id: number) => {
  await api.delete(`/admin/artists/${id}`)
  await fetchArtists()
}

const resetForm = () => {
  editingId.value = null
  form.name = ''
  form.bio = ''
  form.website = ''
  form.instagram = ''
}

onMounted(fetchArtists)
</script>