<template>
    <Head>
        <title>Transaksi Kas - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span class="font-weight-bold"><i class="fa fa-cash-register me-1"></i> TRANSAKSI KAS</span>
                                <Link href="/apps/cash_transactions/create" class="btn btn-primary btn-sm">
                                    <i class="fa fa-plus-circle me-1"></i> CATAT TRANSAKSI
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
                                        <div class="col-md-4">
                                            <select v-model="form.fund_id" class="form-select">
                                                <option value="">Semua Dana</option>
                                                <option v-for="fund in funds" :key="fund.id" :value="fund.id">{{ fund.name }}</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <select v-model="form.type" class="form-select">
                                                <option value="">Semua Tipe</option>
                                                <option value="in">Masuk</option>
                                                <option value="out">Keluar</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <input type="month" v-model="form.month" class="form-control">
                                        </div>
                                        <div class="col-md-2">
                                            <button class="btn btn-primary w-100" type="submit">
                                                <i class="fa fa-search me-1"></i> FILTER
                                            </button>
                                        </div>
                                    </div>
                                </form>

                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th scope="col">Tanggal</th>
                                                <th scope="col">Dana</th>
                                                <th scope="col">Kategori</th>
                                                <th scope="col">Tipe</th>
                                                <th scope="col" class="text-end">Nominal</th>
                                                <th scope="col">Deskripsi</th>
                                                <th scope="col" style="width: 18%">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="transaction in transactions.data" :key="transaction.id">
                                                <td>{{ formatDate(transaction.transaction_date) }}</td>
                                                <td>{{ transaction.fund ? transaction.fund.name : '-' }}</td>
                                                <td>{{ transaction.category ? transaction.category.name : '-' }}</td>
                                                <td>
                                                    <span class="badge" :class="transaction.type === 'in' ? 'bg-success' : 'bg-danger'">
                                                        {{ transaction.type === 'in' ? 'Masuk' : 'Keluar' }}
                                                    </span>
                                                </td>
                                                <td class="text-end">Rp {{ formatPrice(transaction.amount) }}</td>
                                                <td>
                                                    {{ transaction.description || '-' }}
                                                    <span v-if="transaction.reversal_of_id" class="badge bg-secondary ms-1">pembalik</span>
                                                    <span v-if="transaction.payment_id" class="badge bg-info ms-1">iuran</span>
                                                </td>
                                                <td class="text-center">
                                                    <Link v-if="!transaction.payment_id && !transaction.reversal_of_id" :href="`/apps/cash_transactions/${transaction.id}/edit`" class="btn btn-success btn-sm me-1">
                                                        <i class="fa fa-pencil-alt"></i>
                                                    </Link>
                                                    <button v-if="!transaction.reversal_of_id" @click.prevent="reverse(transaction.id)" class="btn btn-warning btn-sm">
                                                        <i class="fa fa-undo"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <tr v-if="!transactions.data.length">
                                                <td colspan="7" class="text-center text-muted py-3">Belum ada transaksi.</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <Pagination :links="transactions.links" align="end" />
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
        transactions: Object,
        funds: Array,
        filters: Object,
    },

    setup(props) {
        const form = reactive({
            fund_id: props.filters.fund_id || '',
            type: props.filters.type || '',
            month: props.filters.month || '',
        })

        const handleSearch = () => {
            Inertia.get('/apps/cash_transactions', {
                fund_id: form.fund_id,
                type: form.type,
                month: form.month,
            })
        }

        const reverse = (id) => {
            Swal.fire({
                title: 'Buat transaksi pembalik?',
                text: 'Transaksi baru dengan arah berlawanan akan dibuat untuk menetralkan transaksi ini.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, balik',
                cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) {
                    Inertia.post(`/apps/cash_transactions/${id}/reverse`)
                }
            })
        }

        return {
            form,
            handleSearch,
            reverse,
        }
    },
}
</script>

<style>
.table-responsive {
    overflow-x: auto;
    width: 100%;
}
</style>
