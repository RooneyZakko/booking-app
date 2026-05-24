<template>
  <DefaultLayout>
    <section class="min-h-screen bg-gray-100 p-8">
      <div
        v-if="event"
        class="max-w-6xl mx-auto bg-white rounded-2xl shadow overflow-hidden"
      >
        <!-- IMAGE -->
        <img
          v-if="getEventImage(event)"
          :src="getEventImage(event)"
          :alt="event.title"
          class="w-full h-[450px] object-cover"
        />

        <div
          v-else
          class="w-full h-[450px] bg-gray-300 flex items-center justify-center text-gray-500 text-2xl"
        >
          Geen afbeelding beschikbaar
        </div>

        <!-- CONTENT -->
        <div class="p-8">
          <div class="flex justify-between items-start flex-wrap gap-4">
            <div>
              <span class="text-blue-600 font-semibold">
                {{ event.category?.name ?? 'Event' }}
              </span>

              <h1 class="text-5xl font-bold mt-3">
                {{ event.title }}
              </h1>

              <p class="text-gray-600 mt-6 text-lg leading-relaxed">
                {{ event.description }}
              </p>
            </div>

            <div
              class="bg-blue-600 text-white px-6 py-4 rounded-2xl text-center min-w-[180px]"
            >
              <p class="text-sm opacity-80 mb-1">Vanaf</p>

              <p class="text-3xl font-bold">
                €{{ event.base_price }}
              </p>
            </div>
          </div>

          <!-- EVENT INFO -->
          <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mt-10">
            <div class="bg-gray-100 p-5 rounded-2xl">
              <p class="text-gray-500 text-sm mb-2">
                Startdatum
              </p>

              <p class="font-bold text-lg">
                {{ formatDate(event.start_datetime) }}
              </p>
            </div>

            <div class="bg-gray-100 p-5 rounded-2xl">
              <p class="text-gray-500 text-sm mb-2">
                Einddatum
              </p>

              <p class="font-bold text-lg">
                {{ formatDate(event.end_datetime) }}
              </p>
            </div>

            <div class="bg-gray-100 p-5 rounded-2xl">
              <p class="text-gray-500 text-sm mb-2">
                Locatie
              </p>

              <p class="font-bold text-lg">
                {{ event.venue?.name ?? 'Geen locatie' }}
              </p>
            </div>

            <div class="bg-gray-100 p-5 rounded-2xl">
              <p class="text-gray-500 text-sm mb-2">
                Capaciteit
              </p>

              <p class="font-bold text-lg">
                {{ event.capacity }} personen
              </p>
            </div>
          </div>

          <!-- RESERVATION -->
          <div class="mt-14 border-t pt-10">
            <h2 class="text-3xl font-bold mb-6">
              Tickets reserveren
            </h2>

            <p
              v-if="success"
              class="bg-green-100 text-green-700 p-4 rounded-xl mb-6"
            >
              Reservering succesvol aangemaakt.
            </p>

            <p
              v-if="error"
              class="bg-red-100 text-red-700 p-4 rounded-xl mb-6"
            >
              {{ error }}
            </p>

            <form
              v-if="event.ticket_categories && event.ticket_categories.length > 0"
              @submit.prevent="reserve"
              class="grid md:grid-cols-2 gap-6"
            >
              <div>
                <label class="block font-semibold mb-2">
                  Ticketcategorie
                </label>

                <select
                  v-model="form.ticket_category_id"
                  class="w-full border border-gray-300 rounded-xl p-4"
                >
                  <option value="">
                    Kies ticketcategorie
                  </option>

                  <option
                    v-for="ticket in event.ticket_categories"
                    :key="ticket.id"
                    :value="ticket.id"
                  >
                    {{ ticket.name }}
                    - €{{ ticket.price }}
                    -
                    beschikbaar:
                    {{ ticket.quantity_available - ticket.quantity_sold }}
                  </option>
                </select>
              </div>

              <div>
                <label class="block font-semibold mb-2">
                  Aantal tickets
                </label>

                <input
                  v-model.number="form.quantity"
                  type="number"
                  min="1"
                  class="w-full border border-gray-300 rounded-xl p-4"
                />
              </div>

              <div class="md:col-span-2">
                <button
                  class="bg-blue-600 hover:bg-blue-700 transition text-white px-8 py-4 rounded-xl text-lg"
                >
                  Tickets reserveren
                </button>
              </div>
            </form>

            <div
              v-else
              class="bg-yellow-100 text-yellow-800 p-5 rounded-xl"
            >
              Voor dit evenement zijn nog geen ticketcategorieën beschikbaar.
            </div>
          </div>
        </div>
      </div>
    </section>
  </DefaultLayout>
</template>

<script setup lang="ts">
import { onMounted, reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'

import DefaultLayout from '@/layouts/DefaultLayout.vue'
import api from '@/api/axios'

const route = useRoute()
const router = useRouter()

const event = ref<any>(null)

const success = ref(false)
const error = ref('')

const form = reactive({
  ticket_category_id: '',
  quantity: 1,
})

const fetchEvent = async () => {
  const response = await api.get(`/events/${route.params.id}`)

  event.value = response.data.data ?? response.data

  if (event.value.ticket_categories?.length > 0) {
    form.ticket_category_id =
      event.value.ticket_categories[0].id
  }
}

const reserve = async () => {
  success.value = false
  error.value = ''

  if (!form.ticket_category_id) {
    error.value = 'Kies eerst een ticketcategorie.'
    return
  }

  try {
    await api.post('/reservations', {
      event_id: event.value.id,
      ticket_category_id: form.ticket_category_id,
      quantity: form.quantity,
    })

    success.value = true

    setTimeout(() => {
      router.push('/my-reservations')
    }, 1000)
  } catch (err: any) {
    if (err.response?.status === 401) {
      router.push('/login')
      return
    }

    error.value =
      err.response?.data?.message ??
      'Reserveren is niet gelukt.'
  }
}

const getEventImage = (event: any) => {
  const mainImage = event.images?.find(
    (image: any) => image.is_main
  )

  const firstImage = event.images?.[0]

  const image = mainImage ?? firstImage

  if (!image) {
    return null
  }

  return `http://127.0.0.1:8000/storage/${image.image_path}`
}

const formatDate = (date: string) => {
  return new Date(date).toLocaleString('nl-NL', {
    weekday: 'long',
    day: '2-digit',
    month: 'long',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}

onMounted(fetchEvent)
</script>