<template>
  <DefaultLayout>
    <section class="min-h-[80vh] flex items-center justify-center bg-gray-100">
      <form
        @submit.prevent="submit"
        class="bg-white p-8 rounded-xl shadow w-full max-w-md"
      >
        <h1 class="text-3xl font-bold mb-6">Registreren</h1>

        <p v-if="error" class="bg-red-100 text-red-700 p-3 rounded mb-4">
          {{ error }}
        </p>

        <input
          v-model="form.name"
          type="text"
          placeholder="Naam"
          class="w-full border border-gray-300 p-3 rounded mb-4"
        />

        <input
          v-model="form.email"
          type="email"
          placeholder="E-mailadres"
          class="w-full border border-gray-300 p-3 rounded mb-4"
        />

        <input
          v-model="form.password"
          type="password"
          placeholder="Wachtwoord"
          class="w-full border border-gray-300 p-3 rounded mb-4"
        />

        <input
          v-model="form.password_confirmation"
          type="password"
          placeholder="Herhaal wachtwoord"
          class="w-full border border-gray-300 p-3 rounded mb-4"
        />

        <button
          type="submit"
          class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded cursor-pointer"
        >
          Registreren
        </button>
      </form>
    </section>
  </DefaultLayout>
</template>

<script setup lang="ts">
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import DefaultLayout from '@/layouts/DefaultLayout.vue'
import { useAuthStore } from '@/stores/authStore'

const router = useRouter()
const auth = useAuthStore()

const error = ref('')

const form = reactive({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
})

const submit = async () => {
  error.value = ''

  try {
    await auth.register(form)
    router.push('/')
  } catch (err: any) {
    error.value =
      err.response?.data?.message ??
      'Registreren is niet gelukt. Controleer je gegevens.'
  }
}
</script>