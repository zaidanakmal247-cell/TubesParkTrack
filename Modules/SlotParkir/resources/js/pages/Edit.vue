<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import SlotForm from '../components/SlotForm.vue';

const props = defineProps({
    slotParkir: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    kode_slot: props.slotParkir.kode_slot,
    kode_sensor: props.slotParkir.sensor?.kode_sensor || '',
    tipe_slot: props.slotParkir.tipe_slot,
    lantai: props.slotParkir.lantai,
    lokasi_zona: props.slotParkir.lokasi_zona,
    tarif_per_jam: props.slotParkir.tarif_per_jam,
    status_slot: props.slotParkir.status_slot,
    perlu_cek_sensor: Boolean(props.slotParkir.perlu_cek_sensor),
});

function submit() {
    form.put(`/slot-parkir/${props.slotParkir.id}`);
}
</script>

<template>
    <Head :title="`Edit Slot ${slotParkir.kode_slot}`" />

    <AppLayout
        :title="`Edit Slot ${slotParkir.kode_slot}`"
        subtitle="Perbarui informasi lokasi, tarif, status, atau kode sensor slot"
    >
        <SlotForm :form="form" submit-label="Simpan Perubahan" @submit="submit" />
    </AppLayout>
</template>
