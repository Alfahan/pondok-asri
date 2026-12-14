<template>
    <Head>
        <title>Masuk - Perumahan Pondok Asri</title>
    </Head>

    <div class="auth-card">
        <div class="auth-brand">
            <div class="brand-mark">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 10.5 12 3l9 7.5" />
                    <path d="M5 9.5V21h14V9.5" />
                    <path d="M9.5 21v-6h5v6" />
                </svg>
            </div>
            <div>
                <div class="auth-title">Perumahan Pondok Asri</div>
                <div class="auth-sub">Sistem Informasi Warga</div>
            </div>
        </div>

        <h2 class="auth-heading">Masuk ke akun</h2>
        <p class="auth-sub mb-0">Gunakan username yang diberikan pengurus.</p>

        <div v-if="session.status" class="alert alert-success mt-3">
            {{ session.status }}
        </div>

        <form class="mt-4" @submit.prevent="submit" novalidate>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-user"></i></span>
                    <input
                        v-model="form.username"
                        class="form-control"
                        :class="{ 'is-invalid': errors.username }"
                        type="text"
                        placeholder="Contoh: A-01"
                        autocomplete="username"
                        autofocus
                    />
                </div>
                <div v-if="errors.username" class="text-danger small mt-1">{{ errors.username }}</div>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa fa-lock"></i></span>
                    <input
                        v-model="form.password"
                        class="form-control"
                        :class="{ 'is-invalid': errors.password }"
                        :type="showPassword ? 'text' : 'password'"
                        placeholder="Password"
                        autocomplete="current-password"
                    />
                    <button class="btn btn-outline-secondary" type="button" @click="showPassword = !showPassword">
                        <i class="fa" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                    </button>
                </div>
                <div v-if="errors.password" class="text-danger small mt-1">{{ errors.password }}</div>
            </div>

            <button class="btn btn-primary w-100 py-2" type="submit">
                Masuk <i class="fa fa-arrow-right ms-1"></i>
            </button>
        </form>

        <div class="auth-hint">
            Belum punya akun atau lupa password? Hubungi pengurus lingkungan.
        </div>
    </div>
</template>

<script>
import LayoutAuth from '../../Layouts/Auth.vue'
import { reactive, ref } from 'vue'
import { Inertia } from '@inertiajs/inertia'
import { Head } from '@inertiajs/inertia-vue3'

export default {
    layout: LayoutAuth,

    components: {
        Head,
    },

    props: {
        errors: Object,
        session: Object,
    },

    setup() {
        const form = reactive({
            username: '',
            password: '',
        })

        const showPassword = ref(false)

        const submit = () => {
            Inertia.post('/login', {
                username: form.username,
                password: form.password,
            })
        }

        return {
            form,
            showPassword,
            submit,
        }
    },
}
</script>
