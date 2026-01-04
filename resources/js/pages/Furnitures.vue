<script setup lang="ts">
import { ref } from 'vue'
import AppLayout from '@/layouts/AppLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'
import type { BreadcrumbItem } from '@/types'

/**
 * Props from backend
 * return inertia('Furnitures/Index', { furnitures })
 */
defineProps<{
  furnitures: {
    id: number
    name: string
    quantity: number
    condition: string
  }[]
}>()

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Furnitures', href: '/furnitures' },
]

// Modal state
const showDialog = ref(false)

// Inertia form
const form = useForm({
  name: '',
  quantity: '',
  condition: '',
})

// Submit
const submit = () => {
  form.post('/furnitures', {
    preserveScroll: true,
    onSuccess: () => {
      form.reset()
      showDialog.value = false
    },
  })
}
</script>

<template>
  <Head title="Furnitures" />

  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6 space-y-6">

      <!-- Header -->
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Furnitures</h1>

        <button
          type="button"
          @click="showDialog = true"
          class="rounded-md bg-green-600 px-4 py-2 text-white hover:bg-Green-700"
        >
        Add Furniture
        </button>
      </div>

      <!-- Furniture Table -->
      <div class="overflow-x-auto rounded-lg border bg-white">
        <table class="w-full border-collapse">
          <thead class="bg-gray-100">
            <tr>
              <th class="border px-4 py-2 text-left">Name</th>
              <th class="border px-4 py-2 text-left">Quantity</th>
              <th class="border px-4 py-2 text-left">Condition</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="item in furnitures" :key="item.id">
              <td class="border px-4 py-2">{{ item.name }}</td>
              <td class="border px-4 py-2">{{ item.quantity }}</td>
              <td class="border px-4 py-2">{{ item.condition }}</td>
            </tr>

            <tr v-if="furnitures.length === 0">
              <td colspan="3" class="py-6 text-center text-gray-500">
                No furnitures found
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Modal -->
      <div
        v-if="showDialog"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50"
        @click.self="showDialog = false"
      >
        <div class="w-full max-w-md rounded-lg bg-white p-6 space-y-4">
          <h2 class="text-xl font-semibold">Add Furniture</h2>

          <!-- Name -->
          <div>
            <input
              v-model="form.name"
              type="text"
              placeholder="Furniture Name"
              class="w-full rounded-md border px-3 py-2 focus:ring-2 focus:ring-blue-500"
            />
            <p v-if="form.errors.name" class="text-sm text-red-600">
              {{ form.errors.name }}
            </p>
          </div>

          <!-- Quantity -->
          <div>
            <input
              v-model="form.quantity"
              type="number"
              placeholder="Quantity"
              class="w-full rounded-md border px-3 py-2 focus:ring-2 focus:ring-blue-500"
            />
            <p v-if="form.errors.quantity" class="text-sm text-red-600">
              {{ form.errors.quantity }}
            </p>
          </div>

          <!-- Condition -->
          <div>
            <select
              v-model="form.condition"
              class="w-full rounded-md border px-3 py-2 focus:ring-2 focus:ring-blue-500"
            >
              <option value="">Select Condition</option>
              <option value="New">New</option>
              <option value="Good">Good</option>
              <option value="Damaged">Damaged</option>
            </select>
            <p v-if="form.errors.condition" class="text-sm text-red-600">
              {{ form.errors.condition }}
            </p>
          </div>

          <!-- Actions -->
          <div class="flex justify-end gap-3 pt-4">
            <button
              type="button"
              @click="showDialog = false"
              class="rounded-md border px-4 py-2"
            >
              Cancel
            </button>

            <button
              type="button"
              :disabled="form.processing"
              @click="submit"
              class="rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
            >
              Save
            </button>
          </div>
        </div>
      </div>

    </div>
  </AppLayout>
</template>
