<template>
    <Head>
        <title>Catat Transaksi Kas - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header">
                                <span class="font-weight-bold"><i class="fa fa-plus me-1"></i> CATAT TRANSAKSI KAS</span>
                            </div>
                            <div class="card-body">
                                <form @submit.prevent="submit">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="fw-bold">Dana</label>
                                                <select class="form-select" v-model.number="form.fund_id" :class="{ 'is-invalid': errors.fund_id }">
                                                    <option :value="null">-- Pilih Dana --</option>
                                                    <option v-for="fund in funds" :key="fund.id" :value="fund.id">{{ fund.name }}</option>
                                                </select>
                                                <div v-if="errors.fund_id" class="invalid-feedback">{{ errors.fund_id }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="fw-bold">Kategori (opsional)</label>
                                                <select class="form-select" v-model.number="form.category_id" :class="{ 'is-invalid': errors.category_id }">
                                                    <option :value="null">-- Tanpa Kategori --</option>
                                                    <option v-for="category in filteredCategories" :key="category.id" :value="category.id">{{ category.name }}</option>
                                                </select>
                                                <div v-if="errors.category_id" class="invalid-feedback">{{ errors.category_id }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="fw-bold">Tipe</label>
                                                <select class="form-select" v-model="form.type" :class="{ 'is-invalid': errors.type }">
                                                    <option value="in">Masuk</option>
                                                    <option value="out">Keluar</option>
                                                </select>
                                                <div v-if="errors.type" class="invalid-feedback">{{ errors.type }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="fw-bold">Tanggal</label>
                                                <input class="form-control" v-model="form.transaction_date" :class="{ 'is-invalid': errors.transaction_date }" type="date">
                                                <div v-if="errors.transaction_date" class="invalid-feedback">{{ errors.transaction_date }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="fw-bold">Nominal (Rp)</label>
                                        <input class="form-control" v-model.number="form.amount" :class="{ 'is-invalid': errors.amount }" type="number" min="1">
                                        <div v-if="errors.amount" class="invalid-feedback">{{ errors.amount }}</div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="fw-bold">Deskripsi</label>
                                        <input class="form-control" v-model="form.description" :class="{ 'is-invalid': errors.description }" type="text" placeholder="Contoh: Pembelian lampu jalan">
                                        <div v-if="errors.description" class="invalid-feedback">{{ errors.description }}</div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="fw-bold">Bukti (opsional)</label>
                                        <input class="form-control" type="file" accept="image/jpeg,image/png,.jpg,.jpeg,.png" @change="onFile">
                                        <div class="form-text">JPG/PNG, maksimal 1 MB.</div>
                                        <div v-if="errors.proof" class="text-danger small mt-1">{{ errors.proof }}</div>
                                    </div>

                                    <button class="btn btn-primary shadow-sm rounded-sm" type="submit">SIMPAN</button>
                                    <Link href="/apps/cash_transactions" class="btn btn-warning shadow-sm rounded-sm ms-3">KEMBALI</Link>
                                </form>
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
        funds: Array,
        categories: Array,
    },

    setup(props) {
        const form = reactive({
            fund_id: props.funds.length ? props.funds[0].id : null,
            category_id: null,
            type: 'out',
            amount: 0,
            transaction_date: new Date().toISOString().slice(0, 10),
            description: '',
            proof: null,
        })

        const filteredCategories = computed(() =>
            props.categories.filter((category) => category.fund_id === form.fund_id)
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
            Inertia.post('/apps/cash_transactions', form, {
                onSuccess: () => {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Transaksi kas berhasil dicatat.',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 1500,
                    })
                },
            })
        }

        return {
            form,
            filteredCategories,
            onFile,
            submit,
        }
    },
}
</script>

<style></style>
