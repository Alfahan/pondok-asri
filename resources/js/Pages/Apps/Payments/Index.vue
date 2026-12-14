<template>
    <Head>
        <title>Pembayaran - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span class="font-weight-bold"><i class="fa fa-credit-card me-1"></i> PEMBAYARAN</span>
                                <Link v-if="isWarga" href="/apps/payments/create" class="btn btn-primary btn-sm">
                                    <i class="fa fa-upload me-1"></i> BAYAR IURAN
                                </Link>
                            </div>
                            <div class="card-body">
                                <div v-if="$page.props.session.success" class="alert alert-success">
                                    {{ $page.props.session.success }}
                                </div>
                                <div v-if="$page.props.session.error" class="alert alert-danger">
                                    {{ $page.props.session.error }}
                                </div>

                                <form @submit.prevent="handleSearch">
                                    <div class="input-group mb-3">
                                        <input type="text" v-model="search" class="form-control" placeholder="cari unit...">
                                        <select v-model="status" class="form-select" style="max-width: 220px">
                                            <option value="">Semua Status</option>
                                            <option v-for="(label, key) in statuses" :key="key" :value="key">{{ label }}</option>
                                        </select>
                                        <button class="btn btn-primary input-group-text" type="submit">
                                            <i class="fa fa-search me-2"></i> SEARCH
                                        </button>
                                    </div>
                                </form>

                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th scope="col">Unit</th>
                                                <th scope="col">Dana</th>
                                                <th scope="col" class="text-end">Total</th>
                                                <th scope="col">Metode</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Tanggal</th>
                                                <th scope="col" style="width: 22%">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="payment in payments.data" :key="payment.id">
                                                <td class="fw-bold">{{ payment.unit ? payment.unit.blok + '-' + payment.unit.nomor : '-' }}</td>
                                                <td>{{ payment.fund ? payment.fund.name : '-' }}</td>
                                                <td class="text-end">Rp {{ formatPrice(payment.total) }}</td>
                                                <td>{{ payment.method }}</td>
                                                <td><span class="badge" :class="statusBadge(payment.status)">{{ statuses[payment.status] || payment.status }}</span></td>
                                                <td>{{ formatDate(payment.created_at) }}</td>
                                                <td class="text-center">
                                                    <Link :href="`/apps/payments/${payment.id}`" class="btn btn-info btn-sm me-1">
                                                        <i class="fa fa-eye"></i>
                                                    </Link>
                                                    <template v-if="!isWarga && payment.status === 'pending'">
                                                        <button @click.prevent="verify(payment.id)" class="btn btn-success btn-sm me-1">
                                                            <i class="fa fa-check"></i>
                                                        </button>
                                                        <button @click.prevent="reject(payment.id)" class="btn btn-danger btn-sm">
                                                            <i class="fa fa-times"></i>
                                                        </button>
                                                    </template>
                                                </td>
                                            </tr>
                                            <tr v-if="!payments.data.length">
                                                <td colspan="7" class="text-center text-muted py-3">Belum ada pembayaran.</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <Pagination :links="payments.links" align="end" />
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
import Pagination from '../../../Components/Pagination.vue'
import { Head, Link } from '@inertiajs/inertia-vue3'
import { ref } from 'vue'
import { Inertia } from '@inertiajs/inertia'
import Swal from 'sweetalert2'

export default {
    layout: LayoutApp,

    components: {
        Head,
        Link,
        Pagination,
    },

    props: {
        payments: Object,
        statuses: Object,
        filters: Object,
        isWarga: Boolean,
    },

    setup(props) {
        const params = new URL(document.location).searchParams
        const search = ref(params.get('q') || '')
        const status = ref(params.get('status') || '')

        const handleSearch = () => {
            Inertia.get('/apps/payments', {
                q: search.value,
                status: status.value,
            })
        }

        const verify = (id) => {
            Swal.fire({
                title: 'Verifikasi pembayaran ini?',
                text: 'Pembayaran akan dicatat sebagai kas masuk dan tagihan diperbarui.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, verifikasi',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) {
                    Inertia.post(`/apps/payments/${id}/verify`)
                }
            })
        }

        const reject = (id) => {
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
                    Inertia.post(`/apps/payments/${id}/reject`, {
                        rejection_note: result.value,
                    })
                }
            })
        }

        return {
            search,
            status,
            handleSearch,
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
    },
}
</script>

<style>
.table-responsive {
    overflow-x: auto;
    width: 100%;
}
</style>
