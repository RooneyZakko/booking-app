import { defineStore } from 'pinia'
import api from '@/api/axios'

interface User {
  id: number
  name: string
  email: string
  role: 'admin' | 'user'
}

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null as User | null,
    token: localStorage.getItem('token') || null,
  }),

  getters: {
    isAuthenticated: (state) => !!state.token,
    isAdmin: (state) => state.user?.role === 'admin',
  },

  actions: {
    async register(data: {
      name: string
      email: string
      password: string
      password_confirmation: string
    }) {
      const response = await api.post('/register', data)

      this.token = response.data.token
      this.user = response.data.user

      localStorage.setItem('token', response.data.token)
    },

    async login(data: { email: string; password: string }) {
      const response = await api.post('/login', data)

      this.token = response.data.token
      this.user = response.data.user

      localStorage.setItem('token', response.data.token)
    },

    async fetchUser() {
      const response = await api.get('/user')
      this.user = response.data
    },

    async logout() {
      await api.post('/logout')

      this.user = null
      this.token = null

      localStorage.removeItem('token')
    },
  },
})