<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import SlotForm from '../components/SlotForm.vue';

const form = useForm({
    kode_slot: '',
    kode_sensor: '',
    tipe_slot: 'Reguler',
    lantai: 'Lantai 1',
    lokasi_zona: 'Zona A - Reguler',
    tarif_per_jam: 4000,
    status_slot: 'Tersedia',
    perlu_cek_sensor: false,
});

function submit() {
    form.post('/slot-parkir');
}
</script>

<template>
    <Head title="Tambah Slot Parkir" />

    <AppLayout
        title="Tambah Slot Parkir"
        subtitle="Sensor parkir baru akan dibuat otomatis dan terhubung ke slot ini"
    >
        <SlotForm :form="form" submit-label="Simpan Slot" @submit="submit" />
    </AppLayout>
</template>
