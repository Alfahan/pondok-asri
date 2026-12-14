<template>
    <Head>
        <title>Detail Pembayaran - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span class="font-weight-bold"><i class="fa fa-receipt me-1"></i> DETAIL PEMBAYARAN</span>
                                <span class="badge" :class="statusBadge(payment.status)">{{ statuses[payment.status] || payment.status }}</span>
                            </div>
                            <div class="card-body">
                                <div v-if="$page.props.session.success" class="alert alert-success">
                                    {{ $page.props.session.success }}
                                </div>
                                <div v-if="$page.props.session.error" class="alert alert-danger">
                                    {{ $page.props.session.error }}
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="text-muted small">Unit</div>
                                        <div class="fw-bold">{{ payment.unit ? payment.unit.blok + '-' + payment.unit.nomor : '-' }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="text-muted small">Dana</div>
                                        <div class="fw-bold">{{ payment.fund ? payment.fund.name : '-' }}</div>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="text-muted small">Total</div>
                                        <div class="fs-5 fw-bold">Rp {{ formatPrice(payment.total) }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="text-muted small">Metode</div>
                                        <div class="fw-bold text-uppercase">{{ payment.method }}</div>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="text-muted small">Dibayar pada</div>
                                        <div class="fw-bold">{{ formatDateTime(payment.paid_at || payment.created_at) }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="text-muted small">Diverifikasi oleh</div>
                                        <div class="fw-bold">{{ payment.verifier ? payment.verifier.name : '-' }}</div>
                                    </div>
                                </div>

                                <div v-if="payment.rejection_note" class="alert alert-danger">
                                    <strong>Alasan penolakan:</strong> {{ payment.rejection_note }}
                                </div>

                                <div v-if="payment.proof_path" class="mb-3">
                                    <div class="text-muted small mb-1">Bukti Pembayaran</div>
                                    <a :href="`/storage/${payment.proof_path}`" target="_blank" class="btn btn-outline-primary btn-sm">
                                        <i class="fa fa-paperclip me-1"></i> Lihat Bukti
                                    </a>
                                </div>

                                <hr>

                                <div class="text-muted small mb-2">Rincian Tagihan</div>
                                <div class="table-responsive">
                                    <table class="table table-bordered mb-0">
                                        <thead>
                                            <tr>
                                                <th>Jenis Iuran</th>
                                                <th>Periode</th>
                                                <th class="text-end">Nominal Dibayar</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="item in payment.items" :key="item.id">
                                                <td>{{ item.invoice && item.invoice.dues_type ? item.invoice.dues_type.name : '-' }}</td>
                                                <td>{{ item.invoice && item.invoice.period ? monthLabel(item.invoice.period) : 'Insidental' }}</td>
                                                <td class="text-end">Rp {{ formatPrice(item.amount) }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="mt-3 d-flex justify-content-between" v-if="$page.props.auth.user.role !== 'warga' && payment.status === 'pending'">
                                    <Link href="/apps/payments" class="btn btn-warning shadow-sm rounded-sm">KEMBALI</Link>
                                    <div>
                                        <button class="btn btn-danger shadow-sm rounded-sm me-2" type="button" @click="reject">TOLAK</button>
                                        <button class="btn btn-success shadow-sm rounded-sm" type="button" @click="verify">VERIFIKASI</button>
                                    </div>
                                </div>
                                <div class="mt-3" v-else>
                                    <Link href="/apps/payments" class="btn btn-warning shadow-sm rounded-sm">KEMBALI</Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</template>

<script>
import LayoutApp from '../../../Layouts/App.vue'
import { Head, Link } from '@inertiajs/inertia-vue3'
import { Inertia } from '@inertiajs/inertia'
import Swal from 'sweetalert2'

export default {
    layout: LayoutApp,

    components: {
        Head,
        Link,
    },

    props: {
        payment: Object,
        statuses: Object,
    },

    setup(props) {
        const verify = () => {
            Swal.fire({
                title: 'Verifikasi pembayaran ini?',
                text: 'Pembayaran akan dicatat sebagai kas masuk dan tagihan diperbarui.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, verifikasi',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) {
                    Inertia.post(`/apps/payments/${props.payment.id}/verify`)
                }
            })
        }

        const reject = () => {
            Swal.fire({
                title: 'Tolak pembayaran',
                input: 'text',
                inputLabel: 'Alasan penolakan',
                inputPlaceholder: 'Contoh: bukti transfer tidak jelas',
                showCancelButton: true,
                confirmButtonText: 'Tolak',
                cancelButtonText: 'Batal',
                inputValidator: (value) => {
                    if (!value) return 'Alasan penolakan wajib diisi'
                },
            }).then((result) => {
                if (result.isConfirmed) {
                    Inertia.post(`/apps/payments/${props.payment.id}/reject`, {
                        rejection_note: result.value,
                    })
                }
            })
        }

        return {
            verify,
            reject,
        }
    },

    methods: {
        statusBadge(status) {
            return {
                pending: 'bg-warning',
                verified: 'bg-success',
                rejected: 'bg-danger',
            }[status] || 'bg-secondary'
        },

        monthLabel(period) {
            if (!period) return '-'
            const date = new Date(period)
            if (isNaN(date.getTime())) return period
            return date.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' })
        },
    },
}
</script>

<style>
.fs-5 {
    font-size: 1.15rem;
}
</style>
