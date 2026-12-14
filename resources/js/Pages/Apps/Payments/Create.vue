<template>
    <Head>
        <title>Bayar Iuran - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header">
                                <span class="font-weight-bold"><i class="fa fa-upload me-1"></i> BAYAR IURAN</span>
                            </div>
                            <div class="card-body">
                                <div v-if="!funds.length" class="alert alert-info mb-0">
                                    Tidak ada tagihan yang perlu dibayar. Terima kasih!
                                </div>

                                <template v-else>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="fw-bold">Dana</label>
                                                <select class="form-select" v-model.number="form.fund_id">
                                                    <option v-for="fund in funds" :key="fund.id" :value="fund.id">{{ fund.name }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="fw-bold">Metode</label>
                                                <select class="form-select" v-model="form.method">
                                                    <option v-for="(label, key) in methods" :key="key" :value="key">{{ label }}</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="fw-bold">Tagihan</label>
                                        <div class="table-responsive">
                                            <table class="table table-bordered mb-0">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 40px"></th>
                                                        <th>Jenis Iuran</th>
                                                        <th>Periode</th>
                                                        <th class="text-end">Sisa</th>
                                                        <th style="width: 160px">Bayar</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="invoice in filteredInvoices" :key="invoice.id">
                                                        <td class="text-center">
                                                            <input class="form-check-input" type="checkbox" v-model="selected[invoice.id]">
                                                        </td>
                                                        <td>{{ invoice.label }}</td>
                                                        <td>{{ invoice.period ? monthLabel(invoice.period) : 'Insidental' }}</td>
                                                        <td class="text-end">Rp {{ formatPrice(invoice.remaining) }}</td>
                                                        <td>
                                                            <input class="form-control form-control-sm" type="number" min="1" :max="invoice.remaining" v-model.number="amounts[invoice.id]">
                                                        </td>
                                                    </tr>
                                                    <tr v-if="!filteredInvoices.length">
                                                        <td colspan="5" class="text-center text-muted py-3">Tidak ada tagihan pada dana ini.</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="fw-bold">Bukti Transfer (opsional)</label>
                                        <input class="form-control" type="file" accept="image/jpeg,image/png,.jpg,.jpeg,.png" @change="onFile">
                                        <div class="form-text">JPG/PNG, maksimal 1 MB.</div>
                                        <div v-if="errors.proof" class="text-danger small mt-1">{{ errors.proof }}</div>
                                    </div>

                                    <div v-if="errors.items" class="alert alert-danger">{{ errors.items }}</div>

                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="text-muted">Total</span>
                                            <span class="fs-5 fw-bold ms-2">Rp {{ formatPrice(total) }}</span>
                                        </div>
                                        <div>
                                            <Link href="/apps/payments" class="btn btn-warning shadow-sm rounded-sm me-2">KEMBALI</Link>
                                            <button class="btn btn-primary shadow-sm rounded-sm" type="button" @click="submit">KIRIM</button>
                                        </div>
                                    </div>
                                </template>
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
import { reactive, computed } from 'vue'
import { Inertia } from '@inertiajs/inertia'
import Swal from 'sweetalert2'
import { validateImageFile } from '../../../utils/validateImage'

export default {
    layout: LayoutApp,

    components: {
        Head,
        Link,
    },

    props: {
        errors: Object,
        invoices: Array,
        funds: Array,
        methods: Object,
    },

    setup(props) {
        const form = reactive({
            fund_id: props.funds.length ? props.funds[0].id : null,
            method: 'transfer',
            proof: null,
        })

        const selected = reactive({})
        const amounts = reactive({})

        props.invoices.forEach((invoice) => {
            selected[invoice.id] = true
            amounts[invoice.id] = invoice.remaining
        })

        const filteredInvoices = computed(() =>
            props.invoices.filter((invoice) => invoice.fund_id === form.fund_id)
        )

        const selectedItems = computed(() =>
            filteredInvoices.value
                .filter((invoice) => selected[invoice.id])
                .map((invoice) => ({
                    invoice_id: invoice.id,
                    amount: Number(amounts[invoice.id] || 0),
                }))
                .filter((item) => item.amount > 0)
        )

        const total = computed(() =>
            selectedItems.value.reduce((sum, item) => sum + item.amount, 0)
        )

        const onFile = (event) => {
            const file = event.target.files[0] || null

            if (file && !validateImageFile(file)) {
                event.target.value = ''
                form.proof = null
                return
            }

            form.proof = file
        }

        const submit = () => {
            if (!selectedItems.value.length) {
                Swal.fire({
                    title: 'Belum ada tagihan dipilih',
                    text: 'Pilih minimal satu tagihan dengan nominal lebih dari 0.',
                    icon: 'warning',
                })
                return
            }

            Inertia.post('/apps/payments', {
                fund_id: form.fund_id,
                method: form.method,
                proof: form.proof,
                items: selectedItems.value,
            })
        }

        return {
            form,
            selected,
            amounts,
            filteredInvoices,
            total,
            onFile,
            submit,
        }
    },

    methods: {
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
