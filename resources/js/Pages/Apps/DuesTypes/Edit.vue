<template>
    <Head>
        <title>Edit Jenis Iuran - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header">
                                <span class="font-weight-bold"><i class="fa fa-tag me-1"></i> EDIT JENIS IURAN</span>
                            </div>
                            <div class="card-body">
                                <form @submit.prevent="submit">
                                    <div class="mb-3">
                                        <label class="fw-bold">Dana</label>
                                        <select class="form-select" v-model.number="form.fund_id" :class="{ 'is-invalid': errors.fund_id }">
                                            <option v-for="fund in funds" :key="fund.id" :value="fund.id">{{ fund.name }} ({{ fund.code }})</option>
                                        </select>
                                        <div v-if="errors.fund_id" class="invalid-feedback">{{ errors.fund_id }}</div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="fw-bold">Nama Iuran</label>
                                        <input class="form-control" v-model="form.name" :class="{ 'is-invalid': errors.name }" type="text">
                                        <div v-if="errors.name" class="invalid-feedback">{{ errors.name }}</div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="fw-bold">Nominal Default (Rp)</label>
                                        <input class="form-control" v-model.number="form.default_amount" :class="{ 'is-invalid': errors.default_amount }" type="number" min="0">
                                        <div v-if="errors.default_amount" class="invalid-feedback">{{ errors.default_amount }}</div>
                                    </div>

                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" v-model="form.is_active" id="is_active">
                                        <label class="form-check-label" for="is_active">Aktif</label>
                                    </div>

                                    <button class="btn btn-primary shadow-sm rounded-sm" type="submit">UPDATE</button>
                                    <Link href="/apps/dues_types" class="btn btn-warning shadow-sm rounded-sm ms-3">KEMBALI</Link>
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
        duesType: Object,
        funds: Array,
    },

    setup(props) {
        const form = reactive({
            fund_id: props.duesType.fund_id,
            name: props.duesType.name,
            default_amount: props.duesType.default_amount,
            is_active: !!props.duesType.is_active,
        })

        const submit = () => {
            Inertia.put(`/apps/dues_types/${props.duesType.id}`, form, {
                onSuccess: () => {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Jenis iuran berhasil diperbarui.',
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
