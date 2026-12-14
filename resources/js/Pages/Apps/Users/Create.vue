<template>
    <Head>
        <title>Tambah Pengguna - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header">
                                <span class="font-weight-bold"
                                    ><i class="fa fa-user-plus me-1"></i> TAMBAH PENGGUNA</span
                                >
                            </div>
                            <div class="card-body">
                                <form @submit.prevent="submit">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="fw-bold">Nama</label>
                                                <input
                                                    class="form-control"
                                                    v-model="form.name"
                                                    :class="{ 'is-invalid': errors.name }"
                                                    type="text"
                                                    placeholder="Nama lengkap"
                                                />
                                                <div v-if="errors.name" class="invalid-feedback">
                                                    {{ errors.name }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="fw-bold">Username</label>
                                                <input
                                                    class="form-control"
                                                    v-model="form.username"
                                                    :class="{ 'is-invalid': errors.username }"
                                                    type="text"
                                                    placeholder="Contoh: A-01"
                                                />
                                                <div
                                                    v-if="errors.username"
                                                    class="invalid-feedback"
                                                >
                                                    {{ errors.username }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="fw-bold">Password</label>
                                                <input
                                                    class="form-control"
                                                    v-model="form.password"
                                                    :class="{ 'is-invalid': errors.password }"
                                                    type="password"
                                                    placeholder="Minimal 6 karakter"
                                                />
                                                <div
                                                    v-if="errors.password"
                                                    class="invalid-feedback"
                                                >
                                                    {{ errors.password }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="fw-bold">Konfirmasi Password</label>
                                                <input
                                                    class="form-control"
                                                    v-model="form.password_confirmation"
                                                    type="password"
                                                    placeholder="Ulangi password"
                                                />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="fw-bold">Role</label>
                                                <select
                                                    class="form-select"
                                                    v-model="form.role"
                                                    :class="{ 'is-invalid': errors.role }"
                                                >
                                                    <option
                                                        v-for="(label, key) in roles"
                                                        :key="key"
                                                        :value="key"
                                                    >
                                                        {{ label }}
                                                    </option>
                                                </select>
                                                <div v-if="errors.role" class="invalid-feedback">
                                                    {{ errors.role }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6" v-if="form.role === 'warga'">
                                            <div class="mb-3">
                                                <label class="fw-bold">Unit</label>
                                                <select
                                                    class="form-select"
                                                    v-model.number="form.unit_id"
                                                    :class="{ 'is-invalid': errors.unit_id }"
                                                >
                                                    <option :value="null">-- Pilih Unit --</option>
                                                    <option
                                                        v-for="unit in units"
                                                        :key="unit.id"
                                                        :value="unit.id"
                                                    >
                                                        {{ unit.label }}
                                                    </option>
                                                </select>
                                                <div v-if="errors.unit_id" class="invalid-feedback">
                                                    {{ errors.unit_id }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-check mb-3">
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            v-model="form.is_active"
                                            id="is_active"
                                        />
                                        <label class="form-check-label" for="is_active"
                                            >Akun aktif</label
                                        >
                                    </div>

                                    <button
                                        class="btn btn-primary shadow-sm rounded-sm"
                                        type="submit"
                                    >
                                        SAVE
                                    </button>
                                    <Link
                                        href="/apps/users"
                                        class="btn btn-warning shadow-sm rounded-sm ms-3"
                                        >KEMBALI</Link
                                    >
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
import LayoutApp from "../../../Layouts/App.vue";
import { Head, Link } from "@inertiajs/inertia-vue3";
import { reactive } from "vue";
import { Inertia } from "@inertiajs/inertia";
import Swal from "sweetalert2";

export default {
    layout: LayoutApp,

    components: {
        Head,
        Link,
    },

    props: {
        errors: Object,
        roles: Object,
        units: Array,
    },

    setup() {
        const form = reactive({
            name: "",
            username: "",
            password: "",
            password_confirmation: "",
            role: "warga",
            is_active: true,
            unit_id: null,
        });

        const submit = () => {
            Inertia.post("/apps/users", form, {
                onSuccess: () => {
                    Swal.fire({
                        title: "Berhasil!",
                        text: "Akun berhasil ditambahkan.",
                        icon: "success",
                        showConfirmButton: false,
                        timer: 1500,
                    });
                },
            });
        };

        return {
            form,
            submit,
        };
    },
};
</script>

<style></style>
