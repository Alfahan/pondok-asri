<template>
    <Head>
        <title>Berita - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span class="font-weight-bold"><i class="fa fa-newspaper me-1"></i> BERITA WARGA</span>
                                <Link v-if="isPengurus" href="/apps/news/create" class="btn btn-primary btn-sm">
                                    <i class="fa fa-plus-circle me-1"></i> TULIS BERITA
                                </Link>
                            </div>
                            <div class="card-body">
                                <div v-if="$page.props.session.success" class="alert alert-success">
                                    {{ $page.props.session.success }}
                                </div>
                                <div v-if="$page.props.session.error" class="alert alert-danger">
                                    {{ $page.props.session.error }}
                                </div>

                                <form @submit.prevent="handleSearch">
                                    <div class="input-group mb-3">
                                        <input type="text" v-model="search" class="form-control" placeholder="cari berita...">
                                        <select v-if="isPengurus" v-model="status" class="form-select" style="max-width: 220px">
                                            <option value="">Semua Status</option>
                                            <option v-for="(label, key) in statuses" :key="key" :value="key">{{ label }}</option>
                                        </select>
                                        <button class="btn btn-primary input-group-text" type="submit">
                                            <i class="fa fa-search me-2"></i> SEARCH
                                        </button>
                                    </div>
                                </form>

                                <div class="row">
                                    <div class="col-md-6" v-for="item in news.data" :key="item.id">
                                        <div class="card border-0 shadow-sm mb-3">
                                            <img v-if="item.cover_path" :src="`/storage/${item.cover_path}`" class="card-img-top" style="height: 180px; object-fit: cover;">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <h6 class="mb-1">
                                                        <Link :href="`/apps/news/${item.id}`" class="text-decoration-none">{{ item.title }}</Link>
                                                    </h6>
                                                    <span v-if="isPengurus" class="badge" :class="item.status === 'published' ? 'bg-success' : 'bg-secondary'">
                                                        {{ statuses[item.status] || item.status }}
                                                    </span>
                                                </div>
                                                <div class="text-muted small mb-2">
                                                    {{ item.author ? item.author.name : '-' }}
                                                    &middot; {{ formatDate(item.published_at || item.created_at) }}
                                                </div>
                                                <p class="mb-2 small">{{ excerpt(item.content) }}</p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <Link :href="`/apps/news/${item.id}`" class="btn btn-info btn-sm">
                                                        <i class="fa fa-eye me-1"></i> BACA
                                                    </Link>
                                                    <div v-if="isPengurus">
                                                        <Link :href="`/apps/news/${item.id}/edit`" class="btn btn-success btn-sm me-1">
                                                            <i class="fa fa-pencil-alt"></i>
                                                        </Link>
                                                        <button @click.prevent="destroy(item.id)" class="btn btn-danger btn-sm">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12" v-if="!news.data.length">
                                        <div class="text-center text-muted py-3">Belum ada berita.</div>
                                    </div>
                                </div>

                                <Pagination :links="news.links" align="end" />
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
import Pagination from '../../../Components/Pagination.vue'
import { Head, Link } from '@inertiajs/inertia-vue3'
import { ref } from 'vue'
import { Inertia } from '@inertiajs/inertia'
import Swal from 'sweetalert2'

export default {
    layout: LayoutApp,

    components: {
        Head,
        Link,
        Pagination,
    },

    props: {
        news: Object,
        statuses: Object,
        filters: Object,
        isPengurus: Boolean,
    },

    setup(props) {
        const params = new URL(document.location).searchParams
        const search = ref(params.get('q') || '')
        const status = ref(params.get('status') || '')

        const handleSearch = () => {
            Inertia.get('/apps/news', {
                q: search.value,
                status: status.value,
            })
        }

        const destroy = (id) => {
            Swal.fire({
                title: 'Hapus berita ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
            }).then((result) => {
                if (result.isConfirmed) {
                    Inertia.delete(`/apps/news/${id}`)
                }
            })
        }

        return {
            search,
            status,
            handleSearch,
            destroy,
        }
    },

    methods: {
        excerpt(content) {
            if (!content) return ''
            const text = content.replace(/\s+/g, ' ').trim()
            return text.length > 140 ? text.slice(0, 140) + '…' : text
        },
    },
}
</script>

<style></style>
