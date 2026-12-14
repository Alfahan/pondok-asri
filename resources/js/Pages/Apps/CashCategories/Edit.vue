<template>
    <Head>
        <title>Edit Kategori Kas - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header">
                                <span class="font-weight-bold"><i class="fa fa-pencil-alt me-1"></i> EDIT KATEGORI KAS</span>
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
                                        <label class="fw-bold">Nama Kategori</label>
                                        <input class="form-control" v-model="form.name" :class="{ 'is-invalid': errors.name }" type="text">
                                        <div v-if="errors.name" class="invalid-feedback">{{ errors.name }}</div>
                                    </div>

                                    <button class="btn btn-primary shadow-sm rounded-sm" type="submit">UPDATE</button>
                                    <Link href="/apps/cash_categories" class="btn btn-warning shadow-sm rounded-sm ms-3">KEMBALI</Link>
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
        category: Object,
        funds: Array,
    },

    setup(props) {
        const form = reactive({
            fund_id: props.category.fund_id,
            name: props.category.name,
        })

        const submit = () => {
            Inertia.put(`/apps/cash_categories/${props.category.id}`, form, {
                onSuccess: () => {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Kategori kas berhasil diperbarui.',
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
