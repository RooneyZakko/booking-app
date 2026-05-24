<template>
  <AdminLayout>
    <h1 class="text-4xl font-bold mb-6">Events beheren</h1>

    <div class="bg-white p-8 rounded-2xl shadow mb-10">
      <h2 class="text-2xl font-bold mb-6">
        {{ editingId ? 'Event bewerken' : 'Nieuw event toevoegen' }}
      </h2>

      <AlertMessage :message="success" type="success" />
      <AlertMessage :message="error" type="error" />

      <form @submit.prevent="saveEvent" class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <input
          v-model="form.title"
          class="w-full border border-gray-300 rounded-xl p-3"
          placeholder="Titel"
        />

        <select v-model="form.category_id" class="w-full border border-gray-300 rounded-xl p-3">
          <option value="">Kies categorie</option>
          <option v-for="category in categories" :key="category.id" :value="category.id">
            {{ category.name }}
          </option>
        </select>

        <select v-model="form.artist_id" class="w-full border border-gray-300 rounded-xl p-3">
          <option value="">Kies artiest</option>
          <option v-for="artist in artists" :key="artist.id" :value="artist.id">
            {{ artist.name }}
          </option>
        </select>

        <select v-model="form.venue_id" class="w-full border border-gray-300 rounded-xl p-3">
          <option value="">Kies locatie</option>
          <option v-for="venue in venues" :key="venue.id" :value="venue.id">
            {{ venue.name }}
          </option>
        </select>

        <input
          v-model="form.start_datetime"
          type="datetime-local"
          class="w-full border border-gray-300 rounded-xl p-3"
        />

        <input
          v-model="form.end_datetime"
          type="datetime-local"
          class="w-full border border-gray-300 rounded-xl p-3"
        />

        <input
          v-model="form.base_price"
          type="number"
          step="0.01"
          class="w-full border border-gray-300 rounded-xl p-3"
          placeholder="Prijs"
        />

        <input
          v-model="form.capacity"
          type="number"
          class="w-full border border-gray-300 rounded-xl p-3"
          placeholder="Capaciteit"
        />

        <select v-model="form.status" class="w-full border border-gray-300 rounded-xl p-3">
          <option value="draft">Draft</option>
          <option value="published">Published</option>
          <option value="cancelled">Cancelled</option>
          <option value="completed">Completed</option>
        </select>

        <label class="flex items-center gap-2">
          <input v-model="form.is_featured" type="checkbox" />
          Featured event
        </label>

        <textarea
          v-model="form.description"
          rows="5"
          class="w-full border border-gray-300 rounded-xl p-3 md:col-span-2"
          placeholder="Beschrijving"
        ></textarea>

        <div class="md:col-span-2">
          <label class="block font-semibold mb-2">Event afbeelding</label>

          <input
            type="file"
            accept="image/*"
            @change="handleImageUpload"
            class="w-full border border-gray-300 rounded-xl p-3"
          />

          <p class="text-sm text-gray-500 mt-2">
            Upload een JPG, PNG of WEBP afbeelding.
          </p>

          <div v-if="imagePreview" class="mt-4">
            <img
              :src="imagePreview"
              alt="Preview"
              class="w-64 h-40 object-cover rounded-xl border"
            />
          </div>
        </div>

        <div class="md:col-span-2 flex gap-3">
          <button class="bg-blue-600 text-white px-6 py-3 rounded-xl">
            {{ editingId ? 'Wijzigingen opslaan' : 'Event opslaan' }}
          </button>

          <button
            v-if="editingId"
            type="button"
            @click="resetForm"
            class="bg-gray-500 text-white px-6 py-3 rounded-xl"
          >
            Annuleren
          </button>
        </div>
      </form>
    </div>

    <div class="bg-white rounded-2xl shadow overflow-hidden">
      <table class="w-full">
        <thead class="bg-gray-100">
          <tr>
            <th class="text-left p-4 font-semibold">Foto</th>
            <th class="text-left p-4 font-semibold">Titel</th>
            <th class="text-left p-4 font-semibold">Categorie</th>
            <th class="text-left p-4 font-semibold">Locatie</th>
            <th class="text-left p-4 font-semibold">Prijs</th>
            <th class="text-left p-4 font-semibold">Status</th>
            <th class="text-left p-4 font-semibold">Acties</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="event in events" :key="event.id" class="border-t">
            <td class="p-4">
              <img
                v-if="getEventImage(event)"
                :src="getEventImage(event)"
                :alt="event.title"
                class="w-20 h-14 object-cover rounded"
              />

              <div
                v-else
                class="w-20 h-14 bg-gray-200 rounded flex items-center justify-center text-xs text-gray-500"
              >
                Geen foto
              </div>
            </td>

            <td class="p-4">{{ event.title }}</td>
            <td class="p-4">{{ event.category?.name }}</td>
            <td class="p-4">{{ event.venue?.name }}</td>
            <td class="p-4">€{{ event.base_price }}</td>
            <td class="p-4">{{ event.status }}</td>

            <td class="p-4">
              <button
                @click="editEvent(event)"
                class="bg-yellow-500 text-white px-3 py-1 rounded mr-2"
              >
                Bewerken
              </button>

              <button
                @click="deleteEvent(event.id)"
                class="bg-red-500 text-white px-3 py-1 rounded"
              >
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

const events = ref<any[]>([])
const categories = ref<any[]>([])
const artists = ref<any[]>([])
const venues = ref<any[]>([])

const success = ref('')
const error = ref('')
const editingId = ref<number | null>(null)

const selectedImage = ref<File | null>(null)
const imagePreview = ref<string | null>(null)

const form = reactive({
  title: '',
  category_id: '',
  artist_id: '',
  venue_id: '',
  description: '',
  start_datetime: '',
  end_datetime: '',
  base_price: '',
  capacity: '',
  status: 'published',
  is_featured: false,
})

const fetchEvents = async () => {
  const response = await api.get('/admin/events')
  events.value = response.data.data ?? response.data
}

const fetchOptions = async () => {
  const categoriesResponse = await api.get('/categories')
  const artistsResponse = await api.get('/artists')
  const venuesResponse = await api.get('/venues')

  categories.value = categoriesResponse.data.data ?? categoriesResponse.data
  artists.value = artistsResponse.data.data ?? artistsResponse.data
  venues.value = venuesResponse.data.data ?? venuesResponse.data
}

const getEventImage = (event: any) => {
  const mainImage = event.images?.find((image: any) => image.is_main)
  const firstImage = event.images?.[0]
  const image = mainImage ?? firstImage

  if (!image) {
    return null
  }

  return `http://127.0.0.1:8000/storage/${image.image_path}`
}

const handleImageUpload = (event: Event) => {
  const target = event.target as HTMLInputElement
  const file = target.files?.[0] ?? null

  selectedImage.value = file

  if (file) {
    imagePreview.value = URL.createObjectURL(file)
  } else {
    imagePreview.value = null
  }
}

const uploadImage = async (eventId: number) => {
  if (!selectedImage.value) {
    return
  }

  const imageData = new FormData()
  imageData.append('image', selectedImage.value)
  imageData.append('is_main', '1')

  await api.post(`/admin/events/${eventId}/images`, imageData, {
    headers: {
      'Content-Type': 'multipart/form-data',
    },
  })
}

const saveEvent = async () => {
  success.value = ''
  error.value = ''

  try {
    let eventId: number

    if (editingId.value) {
      const response = await api.put(`/admin/events/${editingId.value}`, form)
      eventId = response.data.event.id
      success.value = 'Event succesvol bijgewerkt.'
    } else {
      const response = await api.post('/admin/events', form)
      eventId = response.data.event.id
      success.value = 'Event succesvol aangemaakt.'
    }

    await uploadImage(eventId)

    resetForm()
    await fetchEvents()
  } catch (err: any) {
  console.log(err.response)

  if (err.response?.data?.message) {
    error.value = err.response.data.message
  }

  else if (err.response?.data?.errors) {
    const validationErrors = Object.values(
      err.response.data.errors
    )
      .flat()
      .join(' | ')

    error.value = validationErrors
  }

  else {
    error.value =
      'Er is iets fout gegaan. Controleer alle velden.'
  }
}
}

const editEvent = (event: any) => {
  editingId.value = event.id

  form.title = event.title
  form.category_id = event.category_id
  form.artist_id = event.artist_id ?? ''
  form.venue_id = event.venue_id
  form.description = event.description
  form.start_datetime = event.start_datetime?.slice(0, 16)
  form.end_datetime = event.end_datetime?.slice(0, 16)
  form.base_price = event.base_price
  form.capacity = event.capacity
  form.status = event.status
  form.is_featured = event.is_featured

  imagePreview.value = getEventImage(event)
  selectedImage.value = null
}

const deleteEvent = async (id: number) => {
  await api.delete(`/admin/events/${id}`)
  await fetchEvents()
}

const resetForm = () => {
  editingId.value = null

  form.title = ''
  form.category_id = ''
  form.artist_id = ''
  form.venue_id = ''
  form.description = ''
  form.start_datetime = ''
  form.end_datetime = ''
  form.base_price = ''
  form.capacity = ''
  form.status = 'published'
  form.is_featured = false

  selectedImage.value = null
  imagePreview.value = null
}

onMounted(async () => {
  await fetchEvents()
  await fetchOptions()
})
</script>