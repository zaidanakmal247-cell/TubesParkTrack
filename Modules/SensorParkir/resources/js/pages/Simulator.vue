<script setup>
import { Head } from '@inertiajs/vue3';
import { AlertTriangle, CarFront, CheckCircle2, Radio } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import StatusBadge from '@/components/StatusBadge.vue';
import AppLayout from '@/layouts/AppLayout.vue';

const props = defineProps({
    sensors: {
        type: Array,
        required: true,
    },
    logs: {
        type: Array,
        required: true,
    },
});

const sensorList = ref([...props.sensors]);
const logList = ref([...props.logs]);

const modeManual = ref(false);
const selectedKodeSensor = ref(props.sensors[0]?.kode_sensor || '');
const manualKodeSensor = ref('SNS-A99');
const keterangan = ref('');

const loadingAksi = ref('');
const errorMsg = ref('');
const lastResult = ref(null);

const kodeSensorAktif = computed(() =>
    modeManual.value ? manualKodeSensor.value.trim().toUpperCase() : selectedKodeSensor.value,
);

const sensorTerpilih = computed(() =>
    sensorList.value.find((item) => item.kode_sensor === kodeSensorAktif.value) || null,
);

async function kirimSinyal(aksi) {
    if (!kodeSensorAktif.value) {
        errorMsg.value = 'Pilih atau masukkan kode sensor terlebih dahulu.';
        return;
    }

    loadingAksi.value = aksi;
    errorMsg.value = '';

    try {
        const response = await window.axios.post('/sensor-parkir/simulasi', {
            kode_sensor: kodeSensorAktif.value,
            aksi,
            keterangan: aksi === 'gangguan' && keterangan.value.trim() ? keterangan.value.trim() : undefined,
        });

        lastResult.value = {
            http_status: response.data.http_status,
            durasi_ms: response.data.durasi_ms,
            request_payload: response.data.request_payload,
            response_payload: response.data.response_payload,
        };
        sensorList.value = response.data.sensors;
        logList.value = response.data.logs;
    } catch (error) {
        errorMsg.value = error.response?.data?.message || 'Gagal mengirim sinyal sensor.';
    } finally {
        loadingAksi.value = '';
    }
}
</script>

<template>
    <Head title="Sensor Parkir" />

    <AppLayout
        title="Sensor Parkir"
        subtitle="Pantau dan uji respons perangkat sensor parkir per slot"
    >
        <div class="grid gap-5 lg:grid-cols-12">
            <section class="space-y-4 rounded-xl border border-line bg-surface p-5 lg:col-span-5">
                <div class="flex items-center justify-between gap-2 border-b border-line pb-3">
                    <div class="flex items-center gap-2">
                        <Radio class="h-4 w-4 text-brand" />
                        <h2 class="text-base font-bold text-ink">Kirim Sinyal Sensor</h2>
                    </div>
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-muted">
                        <input
                            v-model="modeManual"
                            type="checkbox"
                            class="h-3.5 w-3.5 rounded border-line text-brand"
                        />
                        <span>Input manual</span>
                    </label>
                </div>

                <div v-if="!modeManual" class="space-y-1.5">
                    <label for="pilih-sensor" class="block text-sm font-semibold text-ink">
                        Pilih Sensor / Slot
                    </label>
                    <select
                        id="pilih-sensor"
                        v-model="selectedKodeSensor"
                        class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 font-mono text-sm text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                    >
                        <option v-for="sensor in sensorList" :key="sensor.id" :value="sensor.kode_sensor">
                            {{ sensor.kode_sensor }} — Slot {{ sensor.slot?.kode_slot }} ({{ sensor.slot?.status_slot }})
                        </option>
                    </select>
                </div>

                <div v-else class="space-y-1.5">
                    <label for="manual-sensor" class="block text-sm font-semibold text-ink">
                        Kode Sensor Manual
                    </label>
                    <input
                        id="manual-sensor"
                        v-model="manualKodeSensor"
                        type="text"
                        placeholder="SNS-A99"
                        class="w-full rounded-lg border border-line bg-surface px-3.5 py-2.5 font-mono text-sm uppercase text-ink focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                    />
                    <p class="text-xs text-muted">Masukkan kode yang tidak terdaftar untuk melihat respons HTTP 404.</p>
                </div>

                <div
                    v-if="sensorTerpilih"
                    class="rounded-lg border border-line bg-surface-alt p-3.5 text-xs"
                >
                    <div class="flex items-center justify-between">
                        <span class="font-mono font-bold text-ink">
                            {{ sensorTerpilih.slot?.kode_slot }} · {{ sensorTerpilih.kode_sensor }}
                        </span>
                        <StatusBadge
                            :status="sensorTerpilih.slot?.perlu_cek_sensor ? 'Perlu Cek Sensor' : sensorTerpilih.slot?.status_slot"
                            size="xs"
                        />
                    </div>
                    <p class="mt-1.5 text-muted">
                        {{ sensorTerpilih.slot?.lokasi_zona }} · {{ sensorTerpilih.slot?.lantai }}
                    </p>
                </div>

                <div class="space-y-1.5">
                    <label for="keterangan" class="block text-sm font-semibold text-ink">
                        Catatan Gangguan <span class="font-normal text-muted">(Opsional)</span>
                    </label>
                    <input
                        id="keterangan"
                        v-model="keterangan"
                        type="text"
                        placeholder="Kabel sensor terputus atau timeout"
                        class="w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink placeholder:text-muted/70 focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/20"
                    />
                </div>

                <div
                    v-if="errorMsg"
                    role="alert"
                    class="rounded-lg border border-[#B91C1C]/30 bg-[#B91C1C]/10 px-3.5 py-2.5 text-xs font-medium text-[#991B1B] dark:text-[#FCA5A5]"
                >
                    {{ errorMsg }}
                </div>

                <div class="grid gap-2.5 pt-1">
                    <button
                        type="button"
                        :disabled="loadingAksi !== ''"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#B91C1C] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#991B1B] disabled:opacity-60"
                        @click="kirimSinyal('terisi')"
                    >
                        <CarFront class="h-4 w-4" />
                        <span>{{ loadingAksi === 'terisi' ? 'Mengirim...' : 'Kendaraan Masuk (Terisi)' }}</span>
                    </button>

                    <button
                        type="button"
                        :disabled="loadingAksi !== ''"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#15803D] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#166534] disabled:opacity-60"
                        @click="kirimSinyal('tersedia')"
                    >
                        <CheckCircle2 class="h-4 w-4" />
                        <span>{{ loadingAksi === 'tersedia' ? 'Mengirim...' : 'Kendaraan Keluar (Tersedia)' }}</span>
                    </button>

                    <button
                        type="button"
                        :disabled="loadingAksi !== ''"
                        class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#C2410C]/40 bg-[#C2410C]/10 px-4 py-2.5 text-sm font-semibold text-[#C2410C] transition hover:bg-[#C2410C] hover:text-white disabled:opacity-60 dark:text-[#FDBA74]"
                        @click="kirimSinyal('gangguan')"
                    >
                        <AlertTriangle class="h-4 w-4" />
                        <span>{{ loadingAksi === 'gangguan' ? 'Mengirim...' : 'Laporkan Gangguan Sensor' }}</span>
                    </button>
                </div>
            </section>

            <section class="flex flex-col rounded-xl border border-line bg-surface p-5 lg:col-span-7">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line pb-3">
                    <h2 class="text-base font-bold text-ink">Pratinjau Paket JSON & Respons</h2>
                    <div v-if="lastResult" class="flex items-center gap-2 text-xs">
                        <span
                            :class="
                                lastResult.http_status >= 200 && lastResult.http_status < 300
                                    ? 'bg-[#15803D]/10 text-[#15803D] border-[#15803D]/30 dark:text-[#4ADE80]'
                                    : 'bg-[#B91C1C]/10 text-[#B91C1C] border-[#B91C1C]/30 dark:text-[#F87171]'
                            "
                            class="rounded-md border px-2.5 py-0.5 font-mono font-bold"
                        >
                            HTTP {{ lastResult.http_status }}
                        </span>
                        <span class="rounded-md border border-line bg-surface-alt px-2.5 py-0.5 font-mono font-semibold text-ink">
                            {{ lastResult.durasi_ms }} ms
                        </span>
                    </div>
                </div>

                <div v-if="!lastResult" class="flex flex-1 flex-col items-center justify-center py-12 text-center">
                    <p class="text-sm font-semibold text-ink">Belum ada sinyal yang dikirim</p>
                    <p class="mt-1 max-w-sm text-xs text-muted">
                        Pilih salah satu tombol di panel kiri untuk melihat payload JSON dan respons server.
                    </p>
                </div>

                <div v-else class="mt-4 grid flex-1 gap-4">
                    <div>
                        <p class="mb-1.5 text-xs font-semibold text-muted">
                            Request · <span class="font-mono text-ink">{{ lastResult.request_payload.endpoint }}</span>
                        </p>
                        <pre class="overflow-x-auto rounded-lg bg-[#14171A] p-4 font-mono text-xs leading-relaxed text-slate-100">{{ JSON.stringify(lastResult.request_payload.body, null, 2) }}</pre>
                    </div>
                    <div>
                        <p class="mb-1.5 text-xs font-semibold text-muted">Response Server</p>
                        <pre class="overflow-x-auto rounded-lg bg-[#14171A] p-4 font-mono text-xs leading-relaxed text-[#86EFAC]">{{ JSON.stringify(lastResult.response_payload, null, 2) }}</pre>
                    </div>
                </div>

                <p class="mt-4 border-t border-line pt-3 text-xs text-muted">
                    Endpoint perangkat: <code class="rounded bg-surface-alt px-1.5 py-0.5 font-mono text-ink">POST /api/sensor/update</code> dan <code class="rounded bg-surface-alt px-1.5 py-0.5 font-mono text-ink">POST /api/sensor/report-error</code> (header <code class="rounded bg-surface-alt px-1.5 py-0.5 font-mono text-ink">X-Sensor-Key</code>).
                </p>
            </section>
        </div>

        <section class="overflow-hidden rounded-xl border border-line bg-surface">
            <div class="border-b border-line px-5 py-4">
                <h2 class="text-base font-bold text-ink">Riwayat Log Sinyal Sensor</h2>
                <p class="text-xs text-muted">20 aktivitas sinyal sensor terakhir yang tercatat server.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-surface-alt text-xs font-semibold text-muted">
                        <tr>
                            <th class="px-5 py-3">Waktu</th>
                            <th class="px-5 py-3">Kode Sensor</th>
                            <th class="px-5 py-3">Hasil</th>
                            <th class="px-5 py-3">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        <tr v-if="logList.length === 0">
                            <td colspan="4" class="px-5 py-8 text-center text-muted">
                                Belum ada log sinyal sensor tercatat.
                            </td>
                        </tr>
                        <tr v-for="log in logList" :key="log.id" class="hover:bg-surface-alt/60">
                            <td class="px-5 py-3 font-mono text-xs whitespace-nowrap text-muted">{{ log.created_at }}</td>
                            <td class="px-5 py-3 font-mono font-bold text-ink">{{ log.kode_sensor_input }}</td>
                            <td class="px-5 py-3"><StatusBadge :status="log.hasil" size="xs" /></td>
                            <td class="px-5 py-3 text-xs text-muted">{{ log.pesan }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </AppLayout>
</template>
