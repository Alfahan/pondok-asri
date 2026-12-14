<template>
    <Head>
        <title>Buat Keluhan - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header">
                                <span class="font-weight-bold"><i class="fa fa-comment-medical me-1"></i> BUAT KELUHAN</span>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info small">
                                    Keluhan diajukan untuk unit <strong>{{ unit ? unit.blok + '-' + unit.nomor : '-' }}</strong>.
                                </div>

                                <form @submit.prevent="submit">
                                    <div class="mb-3">
                                        <label class="fw-bold">Judul</label>
                                        <input class="form-control" v-model="form.title" :class="{ 'is-invalid': errors.title }" type="text" placeholder="Ringkasan masalah">
                                        <div v-if="errors.title" class="invalid-feedback">{{ errors.title }}</div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="fw-bold">Deskripsi</label>
                                        <textarea class="form-control" v-model="form.description" :class="{ 'is-invalid': errors.description }" rows="5" placeholder="Jelaskan keluhan Anda secara detail"></textarea>
                                        <div v-if="errors.description" class="invalid-feedback">{{ errors.description }}</div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="fw-bold">Lampiran (opsional)</label>
                                        <input class="form-control" type="file" accept="image/jpeg,image/png,.jpg,.jpeg,.png" multiple @change="onFiles">
                                        <div class="form-text">Maksimal 5 foto JPG/PNG, masing-masing 1 MB.</div>
                                        <div v-if="errors.attachments" class="text-danger small mt-1">{{ errors.attachments }}</div>
                                    </div>

                                    <button class="btn btn-primary shadow-sm rounded-sm" type="submit">KIRIM</button>
                                    <Link href="/apps/complaints" class="btn btn-warning shadow-sm rounded-sm ms-3">KEMBALI</Link>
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
import { validateImageFile } from '../../../utils/validateImage'

export default {
    layout: LayoutApp,

    components: {
        Head,
        Link,
    },

    props: {
        errors: Object,
        unit: Object,
    },

    setup() {
        const form = reactive({
            title: '',
            description: '',
            attachments: [],
        })

        const onFiles = (event) => {
            const files = Array.from(event.target.files || [])

            if (files.length > 5) {
                Swal.fire({
                    title: 'Terlalu banyak file',
                    text: 'Maksimal 5 lampiran.',
                    icon: 'warning',
                    confirmButtonText: 'OK',
                })
                event.target.value = ''
                form.attachments = []
                return
            }

            for (const file of files) {
                if (!validateImageFile(file)) {
                    event.target.value = ''
                    form.attachments = []
                    return
                }
            }

            form.attachments = files
        }

        const submit = () => {
            Inertia.post('/apps/complaints', form, {
                onSuccess: () => {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Keluhan berhasil dikirim.',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 1500,
                    })
                },
            })
        }

        return {
            form,
            onFiles,
            submit,
        }
    },
}
</script>

<style></style>
