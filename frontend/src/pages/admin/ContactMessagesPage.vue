<template>
  <AdminLayout>
    <h1 class="text-4xl font-bold mb-6">Contactberichten</h1>

    <p v-if="success" class="bg-green-100 text-green-700 p-3 rounded mb-4">
      {{ success }}
    </p>

    <p v-if="error" class="bg-red-100 text-red-700 p-3 rounded mb-4">
      {{ error }}
    </p>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <!-- Messages table -->
      <div class="lg:col-span-2 bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full">
          <thead class="bg-gray-200">
            <tr>
              <th class="p-4 text-left">Naam</th>
              <th class="p-4 text-left">E-mail</th>
              <th class="p-4 text-left">Onderwerp</th>
              <th class="p-4 text-left">Status</th>
              <th class="p-4 text-left">Acties</th>
            </tr>
          </thead>

          <tbody>
            <tr
              v-for="message in messages"
              :key="message.id"
              class="border-t hover:bg-gray-50"
            >
              <td class="p-4">{{ message.name }}</td>
              <td class="p-4">{{ message.email }}</td>
              <td class="p-4">{{ message.subject }}</td>

              <td class="p-4">
                <select
                  v-model="message.status"
                  @change="updateStatus(message)"
                  class="border border-gray-300 p-2 rounded"
                >
                  <option value="new">Nieuw</option>
                  <option value="read">Gelezen</option>
                  <option value="answered">Beantwoord</option>
                </select>
              </td>

              <td class="p-4 flex gap-2">
                <button
                  @click="selectMessage(message)"
                  class="bg-blue-600 text-white px-3 py-1 rounded"
                >
                  Bekijken
                </button>

                <button
                  @click="deleteMessage(message.id)"
                  class="bg-red-500 text-white px-3 py-1 rounded"
                >
                  Verwijderen
                </button>
              </td>
            </tr>
          </tbody>
        </table>

        <div v-if="messages.length === 0" class="p-8 text-center text-gray-500">
          Geen contactberichten gevonden.
        </div>
      </div>

      <!-- Message detail -->
      <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-2xl font-bold mb-4">Bericht details</h2>

        <div v-if="selectedMessage">
          <p class="mb-3">
            <strong>Naam:</strong><br />
            {{ selectedMessage.name }}
          </p>

          <p class="mb-3">
            <strong>E-mail:</strong><br />
            {{ selectedMessage.email }}
          </p>

          <p class="mb-3">
            <strong>Onderwerp:</strong><br />
            {{ selectedMessage.subject }}
          </p>

          <p class="mb-3">
            <strong>Status:</strong><br />
            {{ selectedMessage.status }}
          </p>

          <div class="mt-6">
            <strong>Bericht:</strong>

            <div class="mt-3 bg-gray-100 p-4 rounded-lg whitespace-pre-line">
              {{ selectedMessage.message }}
            </div>
          </div>

          <a
            :href="`mailto:${selectedMessage.email}?subject=Re: ${selectedMessage.subject}`"
            class="inline-block mt-6 bg-green-600 text-white px-4 py-2 rounded"
          >
            Beantwoorden via e-mail
          </a>
        </div>

        <div v-else class="text-gray-500">
          Klik op “Bekijken” om een bericht te openen.
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup lang="ts">
import { onMounted, ref } from 'vue'
import AdminLayout from '@/layouts/AdminLayout.vue'
import api from '@/api/axios'

const messages = ref<any[]>([])
const selectedMessage = ref<any | null>(null)

const success = ref('')
const error = ref('')

const fetchMessages = async () => {
  const response = await api.get('/admin/contact-messages')
  messages.value = response.data.data ?? response.data
}

const selectMessage = async (message: any) => {
  selectedMessage.value = message

  if (message.status === 'new') {
    try {
      message.status = 'read'

      await api.put(`/admin/contact-messages/${message.id}`, {
        status: 'read',
      })

      selectedMessage.value.status = 'read'
    } catch {
      error.value = 'Status automatisch wijzigen naar gelezen is niet gelukt.'
    }
  }
}

const updateStatus = async (message: any) => {
  success.value = ''
  error.value = ''

  try {
    await api.put(`/admin/contact-messages/${message.id}`, {
      status: message.status,
    })

    success.value = 'Status bijgewerkt.'

    if (selectedMessage.value?.id === message.id) {
      selectedMessage.value.status = message.status
    }
  } catch {
    error.value = 'Status bijwerken is niet gelukt.'
  }
}

const deleteMessage = async (id: number) => {
  success.value = ''
  error.value = ''

  try {
    await api.delete(`/admin/contact-messages/${id}`)

    if (selectedMessage.value?.id === id) {
      selectedMessage.value = null
    }

    success.value = 'Bericht verwijderd.'
    await fetchMessages()
  } catch {
    error.value = 'Bericht verwijderen is niet gelukt.'
  }
}

onMounted(fetchMessages)
</script>