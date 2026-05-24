<template>
  <AdminLayout>
    <h1 class="text-4xl font-bold mb-6">Gebruikers beheren</h1>

    <p v-if="success" class="bg-green-100 text-green-700 p-3 rounded mb-4">
      {{ success }}
    </p>

    <p v-if="error" class="bg-red-100 text-red-700 p-3 rounded mb-4">
      {{ error }}
    </p>

    <div class="bg-white rounded-xl shadow overflow-hidden">
      <table class="w-full">
        <thead class="bg-gray-200">
          <tr>
            <th class="p-4 text-left">Naam</th>
            <th class="p-4 text-left">Email</th>
            <th class="p-4 text-left">Rol</th>
            <th class="p-4 text-left">Actief</th>
            <th class="p-4 text-left">Acties</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="user in users" :key="user.id" class="border-t">
            <td class="p-4">{{ user.name }}</td>
            <td class="p-4">{{ user.email }}</td>

            <td class="p-4">
              <select
                v-model="user.role"
                class="border border-gray-300 p-2 rounded"
              >
                <option value="user">User</option>
                <option value="admin">Admin</option>
              </select>
            </td>

            <td class="p-4">
              <select
                v-model="user.is_active"
                class="border border-gray-300 p-2 rounded"
              >
                <option :value="true">Ja</option>
                <option :value="false">Nee</option>
              </select>
            </td>

            <td class="p-4">
              <button
                @click="updateUser(user)"
                class="bg-blue-600 text-white px-3 py-1 rounded mr-2"
              >
                Opslaan
              </button>

              <button
                @click="deleteUser(user.id)"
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
import { onMounted, ref } from 'vue'
import AdminLayout from '@/layouts/AdminLayout.vue'
import api from '@/api/axios'

const users = ref<any[]>([])
const success = ref('')
const error = ref('')

const fetchUsers = async () => {
  const response = await api.get('/admin/users')
  users.value = response.data.data ?? response.data
}

const updateUser = async (user: any) => {
  success.value = ''
  error.value = ''

  try {
    await api.put(`/admin/users/${user.id}`, {
      name: user.name,
      email: user.email,
      role: user.role,
      is_active: user.is_active,
    })

    success.value = 'Gebruiker succesvol bijgewerkt.'
    await fetchUsers()
  } catch {
    error.value = 'Gebruiker bijwerken is niet gelukt.'
  }
}

const deleteUser = async (id: number) => {
  success.value = ''
  error.value = ''

  try {
    await api.delete(`/admin/users/${id}`)
    success.value = 'Gebruiker verwijderd.'
    await fetchUsers()
  } catch {
    error.value = 'Gebruiker verwijderen is niet gelukt.'
  }
}

onMounted(fetchUsers)
</script>