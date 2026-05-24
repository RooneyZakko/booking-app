<template>
  <AdminLayout>
    <h1 class="text-4xl font-bold mb-6">Categorieën beheren</h1>

    <div class="bg-white p-6 rounded-xl shadow mb-8">
      <AlertMessage :message="success" type="success" />
      <AlertMessage :message="error" type="error" />

      <form @submit.prevent="saveCategory">
        <input v-model="form.name" class="w-full border border-gray-300 p-3 rounded mb-4" placeholder="Categorie naam" />
        <textarea v-model="form.description" class="w-full border border-gray-300 p-3 rounded mb-4" placeholder="Beschrijving"></textarea>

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
            <th class="p-4 text-left">Beschrijving</th>
            <th class="p-4 text-left">Acties</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="category in categories" :key="category.id" class="border-t">
            <td class="p-4">{{ category.name }}</td>
            <td class="p-4">{{ category.description }}</td>
            <td class="p-4">
              <button @click="editCategory(category)" class="bg-yellow-500 text-white px-3 py-1 rounded mr-2">
                Bewerken
              </button>
              <button @click="deleteCategory(category.id)" class="bg-red-500 text-white px-3 py-1 rounded">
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

const categories = ref<any[]>([])
const success = ref('')
const error = ref('')
const editingId = ref<number | null>(null)

const form = reactive({
  name: '',
  description: '',
})

const fetchCategories = async () => {
  const response = await api.get('/admin/categories')
  categories.value = response.data.data ?? response.data
}

const saveCategory = async () => {
  success.value = ''
  error.value = ''

  try {
    if (editingId.value) {
      await api.put(`/admin/categories/${editingId.value}`, form)
      success.value = 'Categorie bijgewerkt.'
    } else {
      await api.post('/admin/categories', form)
      success.value = 'Categorie aangemaakt.'
    }

    resetForm()
    await fetchCategories()
  } catch {
    error.value = 'Er is iets fout gegaan.'
  }
}

const editCategory = (category: any) => {
  editingId.value = category.id
  form.name = category.name
  form.description = category.description ?? ''
}

const deleteCategory = async (id: number) => {
  await api.delete(`/admin/categories/${id}`)
  await fetchCategories()
}

const resetForm = () => {
  editingId.value = null
  form.name = ''
  form.description = ''
}

onMounted(fetchCategories)
</script>