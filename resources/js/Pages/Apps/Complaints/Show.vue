<template>
    <Head>
        <title>Detail Keluhan - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span class="font-weight-bold"><i class="fa fa-comment me-1"></i> {{ complaint.ticket_number }}</span>
                                <span class="badge" :class="statusBadge(complaint.status)">{{ statuses[complaint.status] || complaint.status }}</span>
                            </div>
                            <div class="card-body">
                                <div v-if="$page.props.session.success" class="alert alert-success">
                                    {{ $page.props.session.success }}
                                </div>
                                <div v-if="$page.props.session.error" class="alert alert-danger">
                                    {{ $page.props.session.error }}
                                </div>

                                <h5 class="mb-1">{{ complaint.title }}</h5>
                                <div class="text-muted small mb-3">
                                    Unit {{ complaint.unit ? complaint.unit.blok + '-' + complaint.unit.nomor : '-' }}
                                    &middot; {{ complaint.user ? complaint.user.name : '-' }}
                                    &middot; {{ formatDateTime(complaint.created_at) }}
                                </div>

                                <p style="white-space: pre-line">{{ complaint.description }}</p>

                                <div v-if="complaint.attachments.length" class="mt-3">
                                    <div class="text-muted small mb-2">Lampiran</div>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a v-for="attachment in complaint.attachments" :key="attachment.id" :href="`/storage/${attachment.file_path}`" target="_blank">
                                            <img :src="`/storage/${attachment.file_path}`" class="rounded border" style="width: 110px; height: 110px; object-fit: cover;">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header">
                                <span class="font-weight-bold"><i class="fa fa-history me-1"></i> RIWAYAT STATUS</span>
                            </div>
                            <div class="card-body">
                                <div v-for="log in complaint.logs" :key="log.id" class="border-bottom pb-2 mb-2">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <span class="badge" :class="statusBadge(log.new_status)">{{ statuses[log.new_status] || log.new_status }}</span>
                                            <span v-if="log.old_status" class="text-muted small ms-1">(dari {{ statuses[log.old_status] || log.old_status }})</span>
                                        </div>
                                        <div class="text-muted small">{{ formatDateTime(log.created_at) }}</div>
                                    </div>
                                    <div v-if="log.note" class="small mt-1">{{ log.note }}</div>
                                    <div class="text-muted small">oleh {{ log.user ? log.user.name : '-' }}</div>
                                </div>
                                <div v-if="!complaint.logs.length" class="text-muted text-center py-2">Belum ada riwayat.</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 mt-3" v-if="$page.props.auth.user.role !== 'warga'">
                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header">
                                <span class="font-weight-bold"><i class="fa fa-edit me-1"></i> UBAH STATUS</span>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="fw-bold">Status</label>
                                    <select class="form-select" v-model="form.status">
                                        <option v-for="(label, key) in statuses" :key="key" :value="key">{{ label }}</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="fw-bold">Catatan</label>
                                    <textarea class="form-control" v-model="form.note" rows="3" placeholder="Catatan penanganan (opsional)"></textarea>
                                </div>
                                <button class="btn btn-primary w-100" type="button" @click="submit">SIMPAN</button>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 mt-3">
                        <Link href="/apps/complaints" class="btn btn-warning shadow-sm rounded-sm">KEMBALI</Link>
                    </div>
                </div>
            </div>
        </div>
    </main>
</template>

<script>
import LayoutApp from '../../../Layouts/App.vue'
import { Head, Link } from '@inertiajs/inertia-vue3'
import { reactive } from 'vue'
import { Inertia } from '@inertiajs/inertia'
import Swal from 'sweetalert2'

export default {
    layout: LayoutApp,

    components: {
        Head,
        Link,
    },

    props: {
        complaint: Object,
        statuses: Object,
    },

    setup(props) {
        const form = reactive({
            status: props.complaint.status,
            note: '',
        })

        const submit = () => {
            Inertia.post(`/apps/complaints/${props.complaint.id}/status`, form, {
                onSuccess: () => {
                    form.note = ''
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Status keluhan berhasil diperbarui.',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 1500,
                    })
                },
            })
        }

        return {
            form,
            submit,
        }
    },

    methods: {
        statusBadge(status) {
            return {
                pending: 'bg-warning',
                solved: 'bg-success',
                not_valid: 'bg-secondary',
            }[status] || 'bg-secondary'
        },
    },
}
</script>

<style></style>
