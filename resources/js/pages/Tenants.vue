<script setup lang="ts">
import { ref } from 'vue'
import AppLayout from '@/layouts/AppLayout.vue'
import { Head, useForm, router } from '@inertiajs/vue3'
import type { BreadcrumbItem } from '@/types'

/**
 * Props from backend
 * return inertia('Tenants/Index', { tenants })
 */
defineProps<{
  tenants: {
    id: number
    name: string
    room: string
    phone: string
  }[]
}>()

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Tenants', href: '/tenants' },
]

// Modal state
const showDialog = ref(false)

// Inertia form
const form = useForm({
  name: '',
  room: '',
  phone: '',
})

// Submit to backend
const submit = () => {
  form.post('/tenants', {
    preserveScroll: true,
    onSuccess: () => {
      showDialog.value = false
      form.reset()
    },
  })
}
</script>

<template>
  <Head title="Tenants" />

  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-6 space-y-6">

      <!-- Header -->
      <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Tenants</h1>

        <button
          type="button"
          @click="showDialog = true"
          class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700"
        >
           Add Tenant
        </button>
      </div>

      <!-- Tenant Table -->
      <div class="overflow-x-auto rounded-lg border bg-white">
        <table class="w-full border-collapse">
          <thead class="bg-gray-100">
            <tr>
              <th class="border px-4 py-2 text-left">Name</th>
              <th class="border px-4 py-2 text-left">Room</th>
              <th class="border px-4 py-2 text-left">Phone</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="tenant in tenants" :key="tenant.id">
              <td class="border px-4 py-2">{{ tenant.name }}</td>
              <td class="border px-4 py-2">{{ tenant.room }}</td>
              <td class="border px-4 py-2">{{ tenant.phone }}</td>
            </tr>

            <tr v-if="tenants.length === 0">
              <td colspan="3" class="py-6 text-center text-gray-500">
                No tenants found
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
          <h2 class="text-xl font-semibold">Add Tenant</h2>

          <!-- Name -->
          <div>
            <input
              v-model="form.name"
              type="text"
              placeholder="Tenant Name"
              class="w-full border rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500"
            />
            <p v-if="form.errors.name" class="text-sm text-red-600">
              {{ form.errors.name }}
            </p>
          </div>

          <!-- Room -->
          <div>
            <input
              v-model="form.room"
              type="text"
              placeholder="Room Number"
              class="w-full border rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500"
            />
            <p v-if="form.errors.room" class="text-sm text-red-600">
              {{ form.errors.room }}
            </p>
          </div>

          <!-- Phone -->
          <div>
            <input
              v-model="form.phone"
              type="tel"
              placeholder="Phone Number"
              class="w-full border rounded-md px-3 py-2 focus:ring-2 focus:ring-blue-500"
            />
            <p v-if="form.errors.phone" class="text-sm text-red-600">
              {{ form.errors.phone }}
            </p>
          </div>

          <!-- Actions -->
          <div class="flex justify-end gap-3 pt-4">
            <button
              type="button"
              @click="showDialog = false"
              class="btn-primary bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700 transition duration-200"
            >
              Cancel
            </button>

            <button
              type="button"
              :disabled="form.processing"
              @click="submit"
              class="bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 transition duration-200"
            >
              Save
            </button>
          </div>
        </div>
      </div>

    </div>
  </AppLayout>
</template>
