<template>
  <DefaultLayout>
    <section class="p-8 bg-gray-100 min-h-screen">
      <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-8">
          <div>
            <h1 class="text-4xl font-bold">
              Alle evenementen
            </h1>

            <p class="text-gray-500 mt-2">
              Ontdek concerten, privé-evenementen en meer.
            </p>
          </div>
        </div>

        <!-- Search -->
        <div class="mb-8">
          <input
            v-model="search"
            @input="fetchEvents"
            type="text"
            placeholder="Zoek evenementen..."
            class="w-full md:w-96 border border-gray-300 rounded-xl p-3"
          />
        </div>

        <!-- Events -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div
            v-for="event in events"
            :key="event.id"
            class="bg-white rounded-2xl shadow overflow-hidden hover:shadow-xl transition"
          >
            <!-- IMAGE -->
            <img
              v-if="getEventImage(event)"
              :src="getEventImage(event)"
              :alt="event.title"
              class="w-full h-56 object-cover"
            />

            <div
              v-else
              class="w-full h-56 bg-gray-200 flex items-center justify-center text-gray-500"
            >
              Geen afbeelding
            </div>

            <!-- CONTENT -->
            <div class="p-6">
              <span class="text-sm text-blue-600 font-semibold">
                {{ event.category?.name ?? 'Event' }}
              </span>

              <h2 class="text-2xl font-bold mt-2 mb-3">
                {{ event.title }}
              </h2>

              <p class="text-gray-600 mb-4 line-clamp-3">
                {{ event.description }}
              </p>

              <div class="space-y-2 mb-5">
                <p class="text-sm text-gray-500">
                  📍 {{ event.venue?.name ?? 'Geen locatie' }}
                </p>

                <p class="text-sm text-gray-500">
                  📅 {{ formatDate(event.start_datetime) }}
                </p>

                <p class="font-bold text-lg">
                  €{{ event.base_price }}
                </p>
              </div>

              <RouterLink
                :to="`/events/${event.id}`"
                class="block text-center bg-blue-600 hover:bg-blue-700 transition text-white py-3 rounded-xl"
              >
                Bekijk details
              </RouterLink>
            </div>
          </div>
        </div>

        <!-- Empty -->
        <div
          v-if="events.length === 0"
          class="text-center py-20"
        >
          <h2 class="text-2xl font-bold mb-2">
            Geen evenementen gevonden
          </h2>

          <p class="text-gray-500">
            Probeer een andere zoekopdracht.
          </p>
        </div>
      </div>
    </section>
  </DefaultLayout>
</template>

<script setup lang="ts">
import { onMounted, ref } from 'vue'
import DefaultLayout from '@/layouts/DefaultLayout.vue'
import api from '@/api/axios'

const events = ref<any[]>([])
const search = ref('')

const fetchEvents = async () => {
  const response = await api.get('/events', {
    params: {
      search: search.value,
    },
  })

  events.value = response.data.data ?? response.data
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

const formatDate = (date: string) => {
  return new Date(date).toLocaleDateString('nl-NL', {
    day: '2-digit',
    month: 'long',
    year: 'numeric',
  })
}

onMounted(fetchEvents)
</script>