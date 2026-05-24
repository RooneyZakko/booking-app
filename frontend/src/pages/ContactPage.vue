<template>
  <DefaultLayout>
    <section class="min-h-screen bg-gray-100 flex items-center justify-center p-8">
      <form
        @submit.prevent="submit"
        class="bg-white p-8 rounded-xl shadow w-full max-w-xl"
      >
        <h1 class="text-3xl font-bold mb-6">Contact</h1>

        <p v-if="success" class="bg-green-100 text-green-700 p-3 rounded mb-4">
          Bericht succesvol verzonden.
        </p>

        <p v-if="error" class="bg-red-100 text-red-700 p-3 rounded mb-4">
          {{ error }}
        </p>

        <input
          v-model="form.name"
          type="text"
          class="w-full border border-gray-300 p-3 rounded mb-4"
          placeholder="Naam"
        />

        <input
          v-model="form.email"
          type="email"
          class="w-full border border-gray-300 p-3 rounded mb-4"
          placeholder="E-mail"
        />

        <input
          v-model="form.subject"
          type="text"
          class="w-full border border-gray-300 p-3 rounded mb-4"
          placeholder="Onderwerp"
        />

        <textarea
          v-model="form.message"
          class="w-full border border-gray-300 p-3 rounded mb-4"
          rows="5"
          placeholder="Bericht"
        ></textarea>

        <button
          type="submit"
          class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded cursor-pointer"
        >
          Verzenden
        </button>
      </form>
    </section>
  </DefaultLayout>
</template>

<script setup lang="ts">
import { reactive, ref } from 'vue'
import DefaultLayout from '@/layouts/DefaultLayout.vue'
import api from '@/api/axios'

const success = ref(false)
const error = ref('')

const form = reactive({
  name: '',
  email: '',
  subject: '',
  message: '',
})

const submit = async () => {
  success.value = false
  error.value = ''

  try {
    await api.post('/contact-messages', form)

    success.value = true

    form.name = ''
    form.email = ''
    form.subject = ''
    form.message = ''
  } catch (err: any) {
    error.value =
      err.response?.data?.message ??
      'Bericht verzenden is niet gelukt. Controleer je gegevens.'
  }
}
</script>