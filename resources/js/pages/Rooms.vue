<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref, reactive } from 'vue';
import { type BreadcrumbItem } from '@/types';
import { Inertia } from '@inertiajs/inertia';

// Breadcrumbs
const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Rooms', href: '/rooms' },
];

// Props from backend
defineProps<{ rooms: any[] }>();
const rooms = ref(__props.rooms);

// Modal state
const showAddRoomModal = ref(false);

// Add Room Form
const roomForm = useForm({
    room_number: '',
    rent: '',
    meter_number: '',
    is_occupied: false,
});

// Open Add Room Modal
const openAddRoomModal = () => {
    showAddRoomModal.value = true;
    roomForm.reset();
};

// Save Room
const saveRoom = () => {
    roomForm.post('/rooms', {
        onSuccess: (page) => {
            rooms.value = page.props.rooms; // update table after add
            showAddRoomModal.value = false;
        },
    });
};

// Delete Room
const deleteRoom = (id: number) => {
    if (!confirm('Are you sure you want to delete this room?')) return;
    Inertia.delete(`/rooms/${id}`, {
        onSuccess: (page) => {
            rooms.value = page.props.rooms; // update table after delete
        },
    });
};
</script>

<template>
    <Head title="Rooms Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-4 p-4">

            <!-- Top Add Room button -->
            <div class="flex justify-end">
                <button @click="openAddRoomModal" class="btn-primary bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700">
                    Add Room
                </button>
            </div>

            <!-- Rooms Table -->
            <div class="overflow-x-auto rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-800">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Room Number</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rent</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Meter Number</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Occupied</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-900 dark:divide-gray-700">
                        <tr v-for="(room, index) in rooms" :key="room.id">
                            <td class="px-6 py-4 whitespace-nowrap">{{ index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ room.room_number }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ room.rent }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ room.meter_number }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span
                                    :class="room.is_occupied ? 'text-red-500 font-semibold' : 'text-green-500 font-semibold'"
                                >
                                    {{ room.is_occupied ? 'Yes' : 'No' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                                <a
                                    :href="`/rooms/${room.id}/edit`"
                                    class="btn-secondary"
                                >
                                    Edit
                                </a>
                                <button
                                    @click="deleteRoom(room.id)"
                                    class="btn-danger"
                                >
                                    Delete
                                </button>
                            </td>
                        </tr>
                        <tr v-if="rooms.length === 0">
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                No rooms found.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Add Room Modal -->
            <transition name="fade">
                <div
                    v-if="showAddRoomModal"
                    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50"
                >
                    <div class="w-full max-w-lg rounded-xl bg-white p-6 dark:bg-gray-900">
                        <h2 class="text-lg font-semibold mb-4 ">Add Room</h2>

                      <div class="flex flex-col p-6 gap-6">
    <input
        v-model="roomForm.room_number"
        class="input border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        placeholder="Room Number"
    />

    <input
        v-model="roomForm.rent"
        type="number"
        class="input border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        placeholder="Rent"
    />

    <input
        v-model="roomForm.meter_number"
        class="input border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        placeholder="Meter Number"
    />

    <label class="flex items-center gap-2 text-gray-700">
        <input
            type="checkbox"
            v-model="roomForm.is_occupied"
            class="w-4 h-4 text-green-600 border-black-300 rounded focus:ring-green-500"
        />
        Occupied
    </label>


</div>

                        <div class="mt-4 flex justify-end gap-2">
                            <button
                                class="btn-secondary btn-primary bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700 transition duration-200"
                                @click="showAddRoomModal = false"
                            >
                                Cancel
                            </button>
                            <button
                                class="btn-primary bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 transition duration-200"
                                @click="saveRoom"
                                :disabled="roomForm.processing"
                            >
                                Save
                            </button>
                        </div>
                    </div>
                </div>
            </transition>

        </div>
    </AppLayout>
</template>

<style scoped>
.fade-enter-active, .fade-leave-active {
    transition: opacity 0.2s;
}
.fade-enter-from, .fade-leave-to {
    opacity: 0;
}
</style>
