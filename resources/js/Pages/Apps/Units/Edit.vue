<template>
    <Head>
        <title>Edit Unit - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header">
                                <span class="font-weight-bold"><i class="fa fa-home me-1"></i> EDIT UNIT {{ unit.label }}</span>
                            </div>
                            <div class="card-body">
                                <form @submit.prevent="submit">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="fw-bold">Blok</label>
                                                <input class="form-control" v-model="form.blok" :class="{ 'is-invalid': errors.blok }" type="text">
                                                <div v-if="errors.blok" class="invalid-feedback">{{ errors.blok }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="fw-bold">Nomor</label>
                                                <input class="form-control" v-model="form.nomor" :class="{ 'is-invalid': errors.nomor }" type="text">
                                                <div v-if="errors.nomor" class="invalid-feedback">{{ errors.nomor }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="fw-bold">Status Huni</label>
                                        <select class="form-select" v-model="form.status_huni" :class="{ 'is-invalid': errors.status_huni }">
                                            <option v-for="(label, key) in statuses" :key="key" :value="key">{{ label }}</option>
                                        </select>
                                        <div v-if="errors.status_huni" class="invalid-feedback">{{ errors.status_huni }}</div>
                                    </div>

                                    <div class="alert alert-info small">
                                        Data penghuni dan nomor HP dikelola melalui menu <strong>Pengguna</strong>.
                                    </div>

                                    <button class="btn btn-primary shadow-sm rounded-sm" type="submit">UPDATE</button>
                                    <Link href="/apps/units" class="btn btn-warning shadow-sm rounded-sm ms-3">KEMBALI</Link>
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
        unit: Object,
        statuses: Object,
    },

    setup(props) {
        const form = reactive({
            blok: props.unit.blok,
            nomor: props.unit.nomor,
            status_huni: props.unit.status_huni,
        })

        const submit = () => {
            Inertia.put(`/apps/units/${props.unit.id}`, form, {
                onSuccess: () => {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Unit berhasil diperbarui.',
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
