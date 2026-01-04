<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head, useForm } from '@inertiajs/vue3'
import { ref } from 'vue'
import { type BreadcrumbItem } from '@/types'

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Rooms', href: '/rooms' },
  { title: 'Create', href: '/rooms/create' },
  // { title: 'Room Create', href: '/rooms/create' },
]

const roomId = ref<number | null>(null)

/* ---------------- ROOM ---------------- */
const roomForm = useForm({
  room_number: '',
  rent: '',
  meter_number: '',
  is_occupied: false,
})

const saveRoom = () => {
  roomForm.post('/rooms', {
    onSuccess: (page) => {
      roomId.value = page.props.flash.room_id
    },
  })
}

/* ---------------- TENANT ---------------- */
const tenantForm = useForm({
  room_id: null as number | null,
  name: '',
  phone: '',
  address: '',
})

const saveTenant = () => {
  if (!roomId.value) return alert('Save Room first')
  tenantForm.room_id = roomId.value
  tenantForm.post('/tenants', { onSuccess: () => tenantForm.reset() })
}

/* ---------------- ELECTRICITY BILL ---------------- */
const billForm = useForm({
  room_id: null as number | null,
  previous_reading: '',
  current_reading: '',
  unit_price: '',
})

const saveBill = () => {
  if (!roomId.value) return alert('Save Room first')
  billForm.room_id = roomId.value
  billForm.post('/electricity-bills', { onSuccess: () => billForm.reset() })
}

/* ---------------- FURNITURE ---------------- */
const furnitureForm = useForm({
  room_id: null as number | null,
  name: '',
  quantity: 1,
})

const saveFurniture = () => {
  if (!roomId.value) return alert('Save Room first')
  furnitureForm.room_id = roomId.value
  furnitureForm.post('/furniture', { onSuccess: () => furnitureForm.reset() })
}

/* ---------------- RENT PAYMENT ---------------- */
const rentForm = useForm({
  // room_id: null as number | null,
  paid_amount: '',
  payment_date: '',
})

const saveRent = () => {
  // if (!roomId.value) return alert('Save Room first')
  // rentForm.room_id = roomId.value
  rentForm.post('/rent-payments', { onSuccess: () => rentForm.reset() })
}
</script>

<template>
  <Head title="Room Setup" />

  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="max-w-4xl space-y-8">

      <!-- ROOM -->
      <section class="border rounded-xl p-6">
        <h2 class="text-lg font-semibold mb-4">Room</h2>
        <input v-model="roomForm.room_number" class="input" placeholder="Room Number" />
        <input v-model="roomForm.rent" type="number" class="input mt-2" placeholder="Rent" />
        <input v-model="roomForm.meter_number" class="input mt-2" placeholder="Meter Number" />

        <label class="flex items-center gap-2 mt-2">
          <input type="checkbox" v-model="roomForm.is_occupied" />
          Occupied
        </label>

        <button class="btn-primary mt-4" @click="saveRoom">
          Save Room
        </button>
      </section>

      <!-- TENANT -->
      <section v-if="roomId" class="border rounded-xl p-6">
        <h2 class="text-lg font-semibold mb-4">Tenant</h2>
        <input v-model="tenantForm.name" class="input" placeholder="Name" />
        <input v-model="tenantForm.phone" class="input mt-2" placeholder="Phone" />
        <input v-model="tenantForm.address" class="input mt-2" placeholder="Address" />
        <button class="btn-primary mt-4" @click="saveTenant">
          Save Tenant
        </button>
      </section>

      <!-- ELECTRICITY BILL -->
      <section v-if="roomId" class="border rounded-xl p-6">
        <h2 class="text-lg font-semibold mb-4">Electricity Bill</h2>
        <input v-model="billForm.previous_reading" type="number" class="input" placeholder="Previous" />
        <input v-model="billForm.current_reading" type="number" class="input mt-2" placeholder="Current" />
        <input v-model="billForm.unit_price" type="number" class="input mt-2" placeholder="Unit Price" />
        <button class="btn-primary mt-4" @click="saveBill">
          Save Bill
        </button>
      </section>

      <!-- FURNITURE -->
      <section v-if="roomId" class="border rounded-xl p-6">
        <h2 class="text-lg font-semibold mb-4">Furniture</h2>
        <input v-model="furnitureForm.name" class="input" placeholder="Name" />
        <input v-model="furnitureForm.quantity" type="number" class="input mt-2" />
        <button class="btn-primary mt-4" @click="saveFurniture">
          Save Furniture
        </button>
      </section>

      <!-- RENT PAYMENT -->
      <section v-if="roomId" class="border rounded-xl p-6">
        <h2 class="text-lg font-semibold mb-4">Rent Payment</h2>
        <input v-model="rentForm.paid_amount" type="number" class="input" placeholder="Amount" />
        <input v-model="rentForm.payment_date" type="date" class="input mt-2" />
        <button class="btn-primary mt-4" @click="saveRent">
          Save Payment
        </button>
      </section>

    </div>
  </AppLayout>
</template>
