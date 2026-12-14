<template>
    <Head>
        <title>Edit Berita - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header">
                                <span class="font-weight-bold"><i class="fa fa-pencil-square me-1"></i> EDIT BERITA</span>
                            </div>
                            <div class="card-body">
                                <form @submit.prevent="submit">
                                    <div class="mb-3">
                                        <label class="fw-bold">Judul</label>
                                        <input class="form-control" v-model="form.title" :class="{ 'is-invalid': errors.title }" type="text">
                                        <div v-if="errors.title" class="invalid-feedback">{{ errors.title }}</div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="fw-bold">Isi Berita</label>
                                        <textarea class="form-control" v-model="form.content" :class="{ 'is-invalid': errors.content }" rows="8"></textarea>
                                        <div v-if="errors.content" class="invalid-feedback">{{ errors.content }}</div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="fw-bold">Status</label>
                                                <select class="form-select" v-model="form.status" :class="{ 'is-invalid': errors.status }">
                                                    <option v-for="(label, key) in statuses" :key="key" :value="key">{{ label }}</option>
                                                </select>
                                                <div v-if="errors.status" class="invalid-feedback">{{ errors.status }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="fw-bold">Cover (opsional)</label>
                                                <input class="form-control" type="file" accept="image/jpeg,image/png,.jpg,.jpeg,.png" @change="onFile">
                                                <div class="form-text">JPG/PNG, maksimal 1 MB. <span v-if="news.cover_path">Kosongkan jika tidak ingin mengganti cover.</span></div>
                                                <div v-if="errors.cover" class="text-danger small mt-1">{{ errors.cover }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" v-model="form.allow_comments" id="allow_comments">
                                        <label class="form-check-label" for="allow_comments">Izinkan komentar</label>
                                    </div>

                                    <button class="btn btn-primary shadow-sm rounded-sm" type="submit">UPDATE</button>
                                    <Link href="/apps/news" class="btn btn-warning shadow-sm rounded-sm ms-3">KEMBALI</Link>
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
        news: Object,
        statuses: Object,
    },

    setup(props) {
        const form = reactive({
            title: props.news.title,
            content: props.news.content,
            status: props.news.status,
            allow_comments: !!props.news.allow_comments,
            cover: null,
        })

        const onFile = (event) => {
            const file = event.target.files[0] || null

            if (file && !validateImageFile(file)) {
                event.target.value = ''
                form.cover = null
                return
            }

            form.cover = file
        }

        const submit = () => {
            Inertia.put(`/apps/news/${props.news.id}`, form, {
                onSuccess: () => {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Berita berhasil diperbarui.',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 1500,
                    })
                },
            })
        }

        return {
            form,
            onFile,
            submit,
        }
    },
}
</script>

<style></style>
