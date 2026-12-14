<template>
    <Head>
        <title>Kategori Kas - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header">
                                <span class="font-weight-bold"><i class="fa fa-th me-1"></i> KATEGORI KAS</span>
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
                                        <Link href="/apps/cash_categories/create" class="btn btn-primary input-group-text">
                                            <i class="fa fa-plus-circle me-2"></i> NEW
                                        </Link>
                                        <input type="text" v-model="search" class="form-control" placeholder="cari kategori...">
                                        <button class="btn btn-primary input-group-text" type="submit">
                                            <i class="fa fa-search me-2"></i> SEARCH
                                        </button>
                                    </div>
                                </form>

                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th scope="col">Nama Kategori</th>
                                                <th scope="col">Dana</th>
                                                <th scope="col" style="width: 18%">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="category in categories.data" :key="category.id">
                                                <td class="fw-bold">{{ category.name }}</td>
                                                <td>{{ category.fund ? category.fund.name : '-' }}</td>
                                                <td class="text-center">
                                                    <Link :href="`/apps/cash_categories/${category.id}/edit`" class="btn btn-success btn-sm me-2">
                                                        <i class="fa fa-pencil-alt me-1"></i> EDIT
                                                    </Link>
                                                    <button @click.prevent="destroy(category.id)" class="btn btn-danger btn-sm">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <tr v-if="!categories.data.length">
                                                <td colspan="3" class="text-center text-muted py-3">Belum ada kategori.</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <Pagination :links="categories.links" align="end" />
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
        categories: Object,
        filters: Object,
    },

    setup() {
        const search = ref('' || (new URL(document.location)).searchParams.get('q'))

        const handleSearch = () => {
            Inertia.get('/apps/cash_categories', {
                q: search.value,
            })
        }

        const destroy = (id) => {
            Swal.fire({
                title: 'Hapus kategori ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
            }).then((result) => {
                if (result.isConfirmed) {
                    Inertia.delete(`/apps/cash_categories/${id}`)
                }
            })
        }

        return {
            search,
            handleSearch,
            destroy,
        }
    },
}
</script>

<style>
.table-responsive {
    overflow-x: auto;
    width: 100%;
}
</style>
