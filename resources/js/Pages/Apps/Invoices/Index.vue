<template>
    <Head>
        <title>Tagihan - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span class="font-weight-bold"><i class="fa fa-file-invoice me-1"></i> TAGIHAN / INVOICE</span>
                                <Link href="/apps/invoices/create" class="btn btn-primary btn-sm">
                                    <i class="fa fa-plus-circle me-1"></i> BUAT TAGIHAN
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
                                    <div class="row g-2 mb-3">
                                        <div class="col-md-2">
                                            <input type="text" v-model="form.q" class="form-control" placeholder="Cari unit...">
                                        </div>
                                        <div class="col-md-2">
                                            <select v-model="form.unit_id" class="form-select">
                                                <option value="">Semua Unit</option>
                                                <option v-for="unit in units" :key="unit.id" :value="unit.id">{{ unit.label }}</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <select v-model="form.dues_type_id" class="form-select">
                                                <option value="">Semua Jenis Iuran</option>
                                                <option v-for="duesType in duesTypes" :key="duesType.id" :value="duesType.id">{{ duesType.name }}</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <select v-model="form.status" class="form-select">
                                                <option value="">Semua Status</option>
                                                <option v-for="(label, key) in statuses" :key="key" :value="key">{{ label }}</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <input type="month" v-model="form.period" class="form-control">
                                        </div>
                                        <div class="col-md-1">
                                            <button class="btn btn-primary w-100" type="submit">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>

                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th scope="col">Unit</th>
                                                <th scope="col">Jenis Iuran</th>
                                                <th scope="col">Periode</th>
                                                <th scope="col" class="text-end">Nominal</th>
                                                <th scope="col">Status</th>
                                                <th scope="col" style="width: 18%">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="invoice in invoices.data" :key="invoice.id">
                                                <td class="fw-bold">{{ invoice.unit ? invoice.unit.blok + '-' + invoice.unit.nomor : '-' }}</td>
                                                <td>{{ invoice.dues_type ? invoice.dues_type.name : '-' }}</td>
                                                <td>{{ invoice.period ? monthLabel(invoice.period) : 'Insidental' }}</td>
                                                <td class="text-end">Rp {{ formatPrice(invoice.amount) }}</td>
                                                <td><span class="badge" :class="statusBadge(invoice.status)">{{ statuses[invoice.status] || invoice.status }}</span></td>
                                                <td class="text-center">
                                                    <Link :href="`/apps/invoices/${invoice.id}/edit`" class="btn btn-success btn-sm me-2">
                                                        <i class="fa fa-pencil-alt me-1"></i> EDIT
                                                    </Link>
                                                    <button @click.prevent="destroy(invoice.id)" class="btn btn-danger btn-sm">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <tr v-if="!invoices.data.length">
                                                <td colspan="6" class="text-center text-muted py-3">Belum ada tagihan.</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <Pagination :links="invoices.links" align="end" />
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
import { reactive } from 'vue'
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
        invoices: Object,
        units: Array,
        duesTypes: Array,
        statuses: Object,
        filters: Object,
    },

    setup(props) {
        const form = reactive({
            q: props.filters.q || '',
            unit_id: props.filters.unit_id || '',
            dues_type_id: props.filters.dues_type_id || '',
            status: props.filters.status || '',
            period: props.filters.period || '',
        })

        const handleSearch = () => {
            Inertia.get('/apps/invoices', {
                q: form.q,
                unit_id: form.unit_id,
                dues_type_id: form.dues_type_id,
                status: form.status,
                period: form.period,
            })
        }

        const destroy = (id) => {
            Swal.fire({
                title: 'Hapus tagihan ini?',
                text: 'Tindakan ini tidak dapat dibatalkan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
            }).then((result) => {
                if (result.isConfirmed) {
                    Inertia.delete(`/apps/invoices/${id}`)
                }
            })
        }

        return {
            form,
            handleSearch,
            destroy,
        }
    },

    methods: {
        statusBadge(status) {
            return {
                unpaid: 'bg-danger',
                partial: 'bg-warning',
                paid: 'bg-success',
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
.table-responsive {
    overflow-x: auto;
    width: 100%;
}
</style>
