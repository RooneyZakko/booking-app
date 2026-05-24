<template>
  <div
    v-if="message"
    :class="[
      'p-4 rounded-xl mb-4',
      type === 'success'
        ? 'bg-green-100 text-green-700'
        : 'bg-red-100 text-red-700'
    ]"
  >
    {{ message }}
  </div>
</template>

<script setup lang="ts">
defineProps<{
  message: string
  type: 'success' | 'error'
}>()
</script>