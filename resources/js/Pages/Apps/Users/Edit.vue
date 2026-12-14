<template>
    <Head>
        <title>Edit Pengguna - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header">
                                <span class="font-weight-bold"><i class="fa fa-user-edit me-1"></i> EDIT PENGGUNA</span>
                            </div>
                            <div class="card-body">
                                <form @submit.prevent="submit">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="fw-bold">Nama</label>
                                                <input class="form-control" v-model="form.name" :class="{ 'is-invalid': errors.name }" type="text">
                                                <div v-if="errors.name" class="invalid-feedback">{{ errors.name }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="fw-bold">Username</label>
                                                <input class="form-control" v-model="form.username" :class="{ 'is-invalid': errors.username }" type="text">
                                                <div v-if="errors.username" class="invalid-feedback">{{ errors.username }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="fw-bold">No. HP</label>
                                                <input class="form-control" v-model="form.no_hp" :class="{ 'is-invalid': errors.no_hp }" type="text" placeholder="08xxxxxxxxxx">
                                                <div v-if="errors.no_hp" class="invalid-feedback">{{ errors.no_hp }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="fw-bold">Unit</label>
                                                <select class="form-select" v-model.number="form.unit_id" :class="{ 'is-invalid': errors.unit_id }">
                                                    <option :value="null">-- Pilih Unit --</option>
                                                    <option v-for="unit in units" :key="unit.id" :value="unit.id">{{ unit.label }}</option>
                                                </select>
                                                <div v-if="errors.unit_id" class="invalid-feedback">{{ errors.unit_id }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="fw-bold">Password</label>
                                                <input class="form-control" v-model="form.password" :class="{ 'is-invalid': errors.password }" type="password" placeholder="Kosongkan jika tidak diubah">
                                                <div v-if="errors.password" class="invalid-feedback">{{ errors.password }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="fw-bold">Konfirmasi Password</label>
                                                <input class="form-control" v-model="form.password_confirmation" type="password" placeholder="Ulangi password baru">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="fw-bold">Role</label>
                                        <div class="d-flex flex-wrap gap-3">
                                            <div class="form-check" v-for="(label, key) in roles" :key="key">
                                                <input class="form-check-input" type="checkbox" :id="`role-${key}`" :value="key" v-model="form.roles">
                                                <label class="form-check-label" :for="`role-${key}`">{{ label }}</label>
                                            </div>
                                        </div>
                                        <div v-if="errors.roles" class="text-danger small mt-1">{{ errors.roles }}</div>
                                        <div v-if="errors['roles.0']" class="text-danger small mt-1">{{ errors['roles.0'] }}</div>
                                    </div>

                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" v-model="form.is_active" id="is_active">
                                        <label class="form-check-label" for="is_active">Akun aktif</label>
                                    </div>

                                    <button class="btn btn-primary shadow-sm rounded-sm" type="submit">UPDATE</button>
                                    <Link href="/apps/users" class="btn btn-warning shadow-sm rounded-sm ms-3">KEMBALI</Link>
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
        user: Object,
        roles: Object,
        units: Array,
    },

    setup(props) {
        const form = reactive({
            name: props.user.name,
            username: props.user.username,
            no_hp: props.user.no_hp || '',
            password: '',
            password_confirmation: '',
            roles: props.user.roles ? props.user.roles.map((role) => role.name) : [],
            is_active: !!props.user.is_active,
            unit_id: props.user.unit_id || null,
        })

        const submit = () => {
            Inertia.put(`/apps/users/${props.user.id}`, form, {
                onSuccess: () => {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Akun berhasil diperbarui.',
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
