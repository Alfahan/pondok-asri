<template>
    <Head>
        <title>{{ news.title }} - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row justify-content-center">
                    <div class="col-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple mb-4">
                            <img v-if="news.cover_path" :src="`/storage/${news.cover_path}`" class="card-img-top" style="max-height: 320px; object-fit: cover;">
                            <div class="card-body">
                                <div v-if="$page.props.session.success" class="alert alert-success">
                                    {{ $page.props.session.success }}
                                </div>
                                <div v-if="$page.props.session.error" class="alert alert-danger">
                                    {{ $page.props.session.error }}
                                </div>

                                <h3 class="mb-2">{{ news.title }}</h3>
                                <div class="text-muted small mb-4">
                                    {{ news.author ? news.author.name : '-' }}
                                    &middot; {{ formatDateTime(news.published_at || news.created_at) }}
                                    <span v-if="news.status !== 'published'" class="badge bg-secondary ms-2">Draft</span>
                                </div>

                                <div style="white-space: pre-line; line-height: 1.8">{{ news.content }}</div>

                                <div class="mt-4">
                                    <Link href="/apps/news" class="btn btn-warning shadow-sm rounded-sm">KEMBALI</Link>
                                    <Link v-if="isPengurus" :href="`/apps/news/${news.id}/edit`" class="btn btn-success shadow-sm rounded-sm ms-2">
                                        <i class="fa fa-pencil-alt me-1"></i> EDIT
                                    </Link>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header">
                                <span class="font-weight-bold"><i class="fa fa-comments me-1"></i> KOMENTAR</span>
                            </div>
                            <div class="card-body">
                                <div v-for="comment in news.comments" :key="comment.id" class="border-bottom pb-3 mb-3">
                                    <div class="d-flex justify-content-between">
                                        <div class="fw-bold">{{ comment.user ? comment.user.name : '-' }}</div>
                                        <div class="text-muted small">{{ formatDateTime(comment.created_at) }}</div>
                                    </div>
                                    <div class="mt-1" style="white-space: pre-line">{{ comment.body }}</div>

                                    <div class="mt-1">
                                        <button v-if="news.allow_comments" class="btn btn-link btn-sm p-0 me-2" @click.prevent="replyTo = replyTo === comment.id ? null : comment.id">
                                            Balas
                                        </button>
                                        <button v-if="canDelete(comment)" class="btn btn-link btn-sm text-danger p-0" @click.prevent="destroy(comment.id)">
                                            Hapus
                                        </button>
                                    </div>

                                    <div v-if="comment.replies && comment.replies.length" class="ms-4 mt-3">
                                        <div v-for="reply in comment.replies" :key="reply.id" class="border-start ps-3 mb-2">
                                            <div class="d-flex justify-content-between">
                                                <div class="fw-bold small">{{ reply.user ? reply.user.name : '-' }}</div>
                                                <div class="text-muted small">{{ formatDateTime(reply.created_at) }}</div>
                                            </div>
                                            <div class="small" style="white-space: pre-line">{{ reply.body }}</div>
                                            <button v-if="canDelete(reply)" class="btn btn-link btn-sm text-danger p-0" @click.prevent="destroy(reply.id)">
                                                Hapus
                                            </button>
                                        </div>
                                    </div>

                                    <div v-if="replyTo === comment.id" class="ms-4 mt-2">
                                        <textarea class="form-control mb-2" v-model="body" rows="2" placeholder="Tulis balasan..."></textarea>
                                        <button class="btn btn-primary btn-sm" @click.prevent="submit(comment.id)">KIRIM BALASAN</button>
                                    </div>
                                </div>

                                <div v-if="!news.comments.length" class="text-muted text-center py-2">Belum ada komentar.</div>

                                <hr>

                                <div v-if="news.allow_comments">
                                    <label class="fw-bold">Tulis Komentar</label>
                                    <textarea class="form-control mb-2" v-model="body" rows="3" placeholder="Tulis komentar..."></textarea>
                                    <button class="btn btn-primary btn-sm" @click.prevent="submit(null)">KIRIM</button>
                                </div>
                                <div v-else class="text-muted small">Komentar dinonaktifkan untuk berita ini.</div>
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
import { ref } from 'vue'
import { Inertia } from '@inertiajs/inertia'
import Swal from 'sweetalert2'

export default {
    layout: LayoutApp,

    components: {
        Head,
        Link,
    },

    props: {
        news: Object,
        isPengurus: Boolean,
    },

    setup(props) {
        const body = ref('')
        const replyTo = ref(null)

        const submit = (parentId) => {
            if (!body.value.trim()) {
                Swal.fire({
                    title: 'Komentar kosong',
                    text: 'Tulis komentar terlebih dahulu.',
                    icon: 'warning',
                })
                return
            }

            Inertia.post(`/apps/news/${props.news.id}/comments`, {
                body: body.value,
                parent_id: parentId,
            }, {
                onSuccess: () => {
                    body.value = ''
                    replyTo.value = null
                },
            })
        }

        const destroy = (id) => {
            Swal.fire({
                title: 'Hapus komentar ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
            }).then((result) => {
                if (result.isConfirmed) {
                    Inertia.delete(`/apps/news/${props.news.id}/comments/${id}`)
                }
            })
        }

        return {
            body,
            replyTo,
            submit,
            destroy,
        }
    },

    methods: {
        canDelete(comment) {
            const user = this.$page.props.auth.user
            return user && (comment.user_id === user.id || this.isPengurus)
        },
    },
}
</script>

<style></style>
