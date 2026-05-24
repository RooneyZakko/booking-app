<template>
  <DefaultLayout>
    <!-- Hero -->
    <section class="relative overflow-hidden bg-gradient-to-br from-blue-700 via-blue-600 to-indigo-900 text-white">
      <div class="absolute inset-0 opacity-20">
        <div class="absolute top-10 left-10 w-72 h-72 bg-white rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-purple-300 rounded-full blur-3xl animate-pulse"></div>
      </div>

      <div class="relative max-w-7xl mx-auto px-8 py-28 grid lg:grid-cols-2 gap-12 items-center">
        <!-- Hero Text -->
        <div class="animate-fade-in">
          <span class="inline-block bg-white/20 text-white px-4 py-2 rounded-full mb-6">
            Event Booking Platform
          </span>

          <h1 class="text-5xl lg:text-6xl font-bold leading-tight mb-6">
            Boek tickets voor onvergetelijke evenementen
          </h1>

          <p class="text-blue-100 text-xl mb-8 leading-relaxed">
            Ontdek concerten, bruiloften, verjaardagen en privé-events. Reserveer eenvoudig jouw tickets online.
          </p>

          <div class="flex gap-4 flex-wrap">
            <RouterLink
              to="/events"
              class="bg-white text-blue-700 px-7 py-4 rounded-xl font-semibold hover:bg-blue-50 hover:scale-105 transition duration-300"
            >
              Bekijk evenementen
            </RouterLink>

            <RouterLink
              to="/contact"
              class="border border-white/40 text-white px-7 py-4 rounded-xl font-semibold hover:bg-white/10 hover:scale-105 transition duration-300"
            >
              Neem contact op
            </RouterLink>
          </div>
        </div>

        <!-- Latest Event in Hero -->
        <div
          v-if="latestEvent"
          class="hidden lg:block animate-slide-up"
        >
          <div class="bg-white/10 backdrop-blur rounded-3xl p-6 shadow-2xl hover:scale-105 transition duration-500">
            <img
              v-if="getEventImage(latestEvent)"
              :src="getEventImage(latestEvent)"
              :alt="latestEvent.title"
              class="rounded-2xl h-[420px] w-full object-cover"
            />

            <div
              v-else
              class="rounded-2xl h-[420px] w-full bg-gray-300 flex items-center justify-center text-gray-500"
            >
              Geen afbeelding
            </div>

            <div class="bg-white text-gray-900 rounded-2xl p-5 -mt-20 relative mx-8 shadow-xl">
              <p class="text-sm text-blue-600 font-semibold">
                Nieuwste evenement
              </p>

              <h3 class="text-2xl font-bold mt-1">
                {{ latestEvent.title }}
              </h3>

              <p class="text-gray-500 mt-2 line-clamp-2">
                {{ latestEvent.description }}
              </p>

              <div class="flex justify-between items-center mt-5">
                <span class="font-bold text-blue-600 text-xl">
                  €{{ latestEvent.base_price }}
                </span>

                <RouterLink
                  :to="`/events/${latestEvent.id}`"
                  class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl transition"
                >
                  Bekijk event
                </RouterLink>
              </div>
            </div>
          </div>
        </div>

        <!-- No Latest Event -->
        <div
          v-else
          class="hidden lg:block animate-slide-up"
        >
          <div class="bg-white/10 backdrop-blur rounded-3xl p-6 shadow-2xl">
            <div class="rounded-2xl h-[420px] w-full bg-gray-300 flex items-center justify-center text-gray-600">
              Nog geen evenement beschikbaar
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Featured Events -->
    <section class="py-20 px-8 bg-white">
      <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-end mb-10">
          <div>
            <span class="text-blue-600 font-semibold">Aanbevolen</span>

            <h2 class="text-4xl font-bold mt-2">
              Populaire evenementen
            </h2>

            <p class="text-gray-500 mt-3">
              Bekijk de nieuwste evenementen die beschikbaar zijn om te reserveren.
            </p>
          </div>

          <RouterLink
            to="/events"
            class="text-blue-600 font-semibold hidden md:block hover:underline"
          >
            Alles bekijken →
          </RouterLink>
        </div>

        <div
          v-if="events.length > 0"
          class="grid md:grid-cols-3 gap-8"
        >
          <div
            v-for="event in events"
            :key="event.id"
            class="group bg-white border border-gray-200 rounded-3xl shadow-sm hover:shadow-2xl hover:-translate-y-3 hover:scale-[1.03] transition-all duration-500 overflow-hidden"
          >
            <div class="overflow-hidden">
              <img
                v-if="getEventImage(event)"
                :src="getEventImage(event)"
                :alt="event.title"
                class="w-full h-60 object-cover group-hover:scale-110 transition-transform duration-700"
              />

              <div
                v-else
                class="w-full h-60 bg-gray-200 flex items-center justify-center text-gray-500"
              >
                Geen afbeelding
              </div>
            </div>

            <div class="p-6">
              <div class="flex items-center justify-between mb-3">
                <span class="text-sm bg-blue-100 text-blue-700 px-3 py-1 rounded-full font-semibold">
                  {{ event.category?.name ?? 'Event' }}
                </span>

                <span class="text-sm text-gray-500">
                  {{ formatDate(event.start_datetime) }}
                </span>
              </div>

              <h3 class="text-2xl font-bold mb-3 group-hover:text-blue-600 transition">
                {{ event.title }}
              </h3>

              <p class="text-gray-600 mb-5 line-clamp-3">
                {{ event.description }}
              </p>

              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm text-gray-500">
                    Vanaf
                  </p>

                  <p class="text-2xl font-bold text-blue-600">
                    €{{ event.base_price }}
                  </p>
                </div>

                <RouterLink
                  :to="`/events/${event.id}`"
                  class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl transition hover:scale-105"
                >
                  Details
                </RouterLink>
              </div>
            </div>
          </div>
        </div>

        <div
          v-else
          class="bg-gray-100 rounded-3xl p-10 text-center text-gray-500"
        >
          Nog geen evenementen beschikbaar.
        </div>
      </div>
    </section>

    <!-- Categories -->
    <section class="py-20 px-8 bg-gray-100">
      <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
          <span class="text-blue-600 font-semibold">
            Categorieën
          </span>

          <h2 class="text-4xl font-bold mt-2">
            Voor elk type evenement
          </h2>
        </div>

        <div class="grid md:grid-cols-4 gap-6">
          <div
            v-for="category in categoryCards"
            :key="category.title"
            class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl hover:-translate-y-2 hover:scale-105 transition-all duration-500 text-center"
          >
            <div class="text-5xl mb-5 transition-transform duration-500 hover:scale-125">
              {{ category.icon }}
            </div>

            <h3 class="font-bold text-xl">
              {{ category.title }}
            </h3>

            <p class="text-gray-500 mt-3">
              {{ category.description }}
            </p>
          </div>
        </div>
      </div>
    </section>


    <!-- How it works -->
    <section class="py-20 px-8 bg-gray-900 text-white">
      <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
          <span class="text-blue-400 font-semibold">
            Proces
          </span>

          <h2 class="text-4xl font-bold mt-2">
            Hoe werkt het?
          </h2>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
          <div
            v-for="step in steps"
            :key="step.number"
            class="bg-white/10 border border-white/10 p-8 rounded-3xl text-center hover:bg-white/20 hover:-translate-y-2 transition-all duration-500"
          >
            <div class="bg-blue-600 text-white w-16 h-16 rounded-2xl flex items-center justify-center mx-auto text-2xl font-bold mb-5 hover:rotate-6 transition duration-300">
              {{ step.number }}
            </div>

            <h3 class="text-xl font-bold mb-3">
              {{ step.title }}
            </h3>

            <p class="text-gray-300">
              {{ step.text }}
            </p>
          </div>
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
const latestEvent = ref<any | null>(null)

const stats = ref({
  events: 0,
  categories: 4,
})

const categoryCards = [
  {
    icon: '🎵',
    title: 'Concerten',
    description: 'Live muziek, artiesten en shows.',
  },
  {
    icon: '💍',
    title: 'Bruiloften',
    description: 'Perfect voor bijzondere momenten.',
  },
  {
    icon: '🎉',
    title: 'Verjaardagen',
    description: 'Vier jouw feest professioneel.',
  },
  {
    icon: '🏢',
    title: 'Privé-events',
    description: 'Voor zakelijke en besloten events.',
  },
]

const steps = [
  {
    number: 1,
    title: 'Kies een event',
    text: 'Bekijk beschikbare evenementen en kies jouw favoriet.',
  },
  {
    number: 2,
    title: 'Reserveer tickets',
    text: 'Selecteer ticketcategorie en aantal tickets.',
  },
  {
    number: 3,
    title: 'Beheer je boeking',
    text: 'Bekijk jouw reserveringen eenvoudig in je account.',
  },
]

const fetchEvents = async () => {
  const response = await api.get('/events')
  const data = response.data.data ?? response.data

  events.value = data.slice(0, 3)
  stats.value.events = response.data.total ?? data.length

  latestEvent.value = data.length > 0 ? data[0] : null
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

<style scoped>
@keyframes fade-in {
  from {
    opacity: 0;
    transform: translateY(24px);
  }

  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes slide-up {
  from {
    opacity: 0;
    transform: translateY(40px);
  }

  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in {
  animation: fade-in 0.8s ease-out both;
}

.animate-slide-up {
  animation: slide-up 1s ease-out both;
}
</style>