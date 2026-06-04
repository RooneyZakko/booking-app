<template>
  <DefaultLayout>
    <section class="min-h-[80vh] flex items-center justify-center bg-gray-100">
      <form @submit.prevent="submit" class="bg-white p-8 rounded-xl shadow w-full max-w-md">
        <h1 class="text-3xl font-bold mb-6">Login</h1>

        <p v-if="error" class="bg-red-100 text-red-700 p-3 rounded mb-4">
          {{ error }}
        </p>

        <input
          v-model="form.email"
          type="email"
          placeholder="E-mailadres"
          class="w-full border p-3 rounded mb-4"
        />

        <input
          v-model="form.password"
          type="password"
          placeholder="Wachtwoord"
          class="w-full border p-3 rounded mb-4"
        />

        <button class="w-full bg-blue-600 text-white py-3 rounded">
          Inloggen
        </button>
        <div class="mt-6 text-center border-t pt-6">
          <p class="text-gray-500 mb-2">
            Heb je nog geen account?
          </p>

          <RouterLink
            to="/register"
            class="inline-block bg-gray-100 hover:bg-gray-200 px-5 py-2 rounded-lg font-medium transition"
          >
            Account aanmaken
          </RouterLink>
        </div>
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
  email: '',
  password: '',
})

const submit = async () => {
  try {
    error.value = ''
    await auth.login(form)
    router.push('/')
  } catch {
    error.value = 'Ongeldige login gegevens.'
  }
}
</script>