<template>
    <Head>
        <title>Keluhan - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span class="font-weight-bold"><i class="fa fa-comments me-1"></i> KELUHAN WARGA</span>
                                <Link v-if="isWarga" href="/apps/complaints/create" class="btn btn-primary btn-sm">
                                    <i class="fa fa-plus-circle me-1"></i> BUAT KELUHAN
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
                                        <input type="text" v-model="search" class="form-control" placeholder="cari nomor tiket atau judul...">
                                        <select v-model="status" class="form-select" style="max-width: 220px">
                                            <option value="">Semua Status</option>
                                            <option v-for="(label, key) in statuses" :key="key" :value="key">{{ label }}</option>
                                        </select>
                                        <button class="btn btn-primary input-group-text" type="submit">
                                            <i class="fa fa-search me-2"></i> SEARCH
                                        </button>
                                    </div>
                                </form>

                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th scope="col">Tiket</th>
                                                <th scope="col">Unit</th>
                                                <th scope="col">Judul</th>
                                                <th scope="col">Pelapor</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Tanggal</th>
                                                <th scope="col" style="width: 16%">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="complaint in complaints.data" :key="complaint.id">
                                                <td class="fw-bold">{{ complaint.ticket_number }}</td>
                                                <td>{{ complaint.unit ? complaint.unit.blok + '-' + complaint.unit.nomor : '-' }}</td>
                                                <td>{{ complaint.title }}</td>
                                                <td>{{ complaint.user ? complaint.user.name : '-' }}</td>
                                                <td><span class="badge" :class="statusBadge(complaint.status)">{{ statuses[complaint.status] || complaint.status }}</span></td>
                                                <td>{{ formatDate(complaint.created_at) }}</td>
                                                <td class="text-center">
                                                    <Link :href="`/apps/complaints/${complaint.id}`" class="btn btn-info btn-sm me-1">
                                                        <i class="fa fa-eye"></i>
                                                    </Link>
                                                    <button v-if="!isWarga" @click.prevent="destroy(complaint.id)" class="btn btn-danger btn-sm">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <tr v-if="!complaints.data.length">
                                                <td colspan="7" class="text-center text-muted py-3">Belum ada keluhan.</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <Pagination :links="complaints.links" align="end" />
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
        complaints: Object,
        statuses: Object,
        filters: Object,
        isWarga: Boolean,
    },

    setup(props) {
        const params = new URL(document.location).searchParams
        const search = ref(params.get('q') || '')
        const status = ref(params.get('status') || '')

        const handleSearch = () => {
            Inertia.get('/apps/complaints', {
                q: search.value,
                status: status.value,
            })
        }

        const destroy = (id) => {
            Swal.fire({
                title: 'Hapus keluhan ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
            }).then((result) => {
                if (result.isConfirmed) {
                    Inertia.delete(`/apps/complaints/${id}`)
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
        statusBadge(status) {
            return {
                pending: 'bg-warning',
                solved: 'bg-success',
                not_valid: 'bg-secondary',
            }[status] || 'bg-secondary'
        },
    },
}
</script>

<style>
.table-responsive {
    overflow-x: auto;
    width: 100%;
}
</style>
