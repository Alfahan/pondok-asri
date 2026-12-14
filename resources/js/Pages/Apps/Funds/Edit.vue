<template>
    <Head>
        <title>Edit Kas - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header">
                                <span class="font-weight-bold"><i class="fa fa-wallet me-1"></i> EDIT KAS</span>
                            </div>
                            <div class="card-body">
                                <form @submit.prevent="submit">
                                    <div class="mb-3">
                                        <label class="fw-bold">Kode</label>
                                        <input class="form-control" :value="fund.code" type="text" readonly disabled>
                                    </div>

                                    <div class="mb-3">
                                        <label class="fw-bold">Nama Kas</label>
                                        <input class="form-control" v-model="form.name" :class="{ 'is-invalid': errors.name }" type="text">
                                        <div v-if="errors.name" class="invalid-feedback">{{ errors.name }}</div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="fw-bold">Saldo Awal (Rp)</label>
                                        <input class="form-control" v-model.number="form.opening_balance" :class="{ 'is-invalid': errors.opening_balance }" type="number" min="0">
                                        <div v-if="errors.opening_balance" class="invalid-feedback">{{ errors.opening_balance }}</div>
                                    </div>

                                    <button class="btn btn-primary shadow-sm rounded-sm" type="submit">UPDATE</button>
                                    <Link href="/apps/funds" class="btn btn-warning shadow-sm rounded-sm ms-3">KEMBALI</Link>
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
        fund: Object,
    },

    setup(props) {
        const form = reactive({
            name: props.fund.name,
            opening_balance: props.fund.opening_balance,
        })

        const submit = () => {
            Inertia.put(`/apps/funds/${props.fund.id}`, form, {
                onSuccess: () => {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Data kas berhasil diperbarui.',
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
