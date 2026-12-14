<template>
    <Head>
        <title>Edit Tagihan - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header">
                                <span class="font-weight-bold"><i class="fa fa-file-invoice me-1"></i> EDIT TAGIHAN</span>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="fw-bold">Unit</label>
                                        <input class="form-control" :value="invoice.unit ? invoice.unit.blok + '-' + invoice.unit.nomor : '-'" type="text" readonly disabled>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="fw-bold">Jenis Iuran</label>
                                        <input class="form-control" :value="invoice.dues_type ? invoice.dues_type.name : '-'" type="text" readonly disabled>
                                    </div>
                                </div>

                                <form @submit.prevent="submit">
                                    <div class="mb-3">
                                        <label class="fw-bold">Nominal (Rp)</label>
                                        <input class="form-control" v-model.number="form.amount" :class="{ 'is-invalid': errors.amount }" type="number" min="0">
                                        <div v-if="errors.amount" class="invalid-feedback">{{ errors.amount }}</div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="fw-bold">Status</label>
                                        <select class="form-select" v-model="form.status" :class="{ 'is-invalid': errors.status }">
                                            <option v-for="(label, key) in statuses" :key="key" :value="key">{{ label }}</option>
                                        </select>
                                        <div v-if="errors.status" class="invalid-feedback">{{ errors.status }}</div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="fw-bold">Catatan (opsional)</label>
                                        <input class="form-control" v-model="form.note" :class="{ 'is-invalid': errors.note }" type="text">
                                        <div v-if="errors.note" class="invalid-feedback">{{ errors.note }}</div>
                                    </div>

                                    <button class="btn btn-primary shadow-sm rounded-sm" type="submit">UPDATE</button>
                                    <Link href="/apps/invoices" class="btn btn-warning shadow-sm rounded-sm ms-3">KEMBALI</Link>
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
        errors: Object,
        invoice: Object,
        units: Array,
        duesTypes: Array,
        statuses: Object,
    },

    setup(props) {
        const form = reactive({
            amount: props.invoice.amount,
            status: props.invoice.status,
            note: props.invoice.note || '',
        })

        const submit = () => {
            Inertia.put(`/apps/invoices/${props.invoice.id}`, form, {
                onSuccess: () => {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Tagihan berhasil diperbarui.',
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
}
</script>

<style></style>
