<template>
    <Head>
        <title>Unit / Kavling - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header">
                                <span class="font-weight-bold"><i class="fa fa-home me-1"></i> UNIT / KAVLING</span>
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
                                        <Link href="/apps/units/create" class="btn btn-primary input-group-text">
                                            <i class="fa fa-plus-circle me-2"></i> NEW
                                        </Link>
                                        <input type="text" v-model="search" class="form-control" placeholder="cari blok, nomor, nama/username penghuni, atau no. HP...">
                                        <button class="btn btn-primary input-group-text" type="submit">
                                            <i class="fa fa-search me-2"></i> SEARCH
                                        </button>
                                    </div>
                                </form>

                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th scope="col">Unit</th>
                                                <th scope="col">Blok</th>
                                                <th scope="col">Nomor</th>
                                                <th scope="col">Penghuni</th>
                                                <th scope="col">Akun</th>
                                                <th scope="col">No. HP</th>
                                                <th scope="col">Status</th>
                                                <th scope="col" style="width: 18%">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="unit in units.data" :key="unit.id">
                                                <td class="fw-bold">{{ unit.label }}</td>
                                                <td>{{ unit.blok }}</td>
                                                <td>{{ unit.nomor }}</td>
                                                <td>
                                                    <div v-for="account in unit.users" :key="account.id" class="fw-semibold">{{ account.name }}</div>
                                                    <span v-if="!unit.users.length" class="text-muted">-</span>
                                                </td>
                                                <td>
                                                    <div v-for="account in unit.users" :key="`akun-${account.id}`">
                                                        <Link :href="`/apps/users/${account.id}/edit`" class="text-brand fw-semibold">
                                                            {{ account.username }}
                                                        </Link>
                                                    </div>
                                                    <span v-if="!unit.users.length" class="text-muted">-</span>
                                                </td>
                                                <td>
                                                    <div v-for="account in unit.users" :key="`hp-${account.id}`">{{ account.no_hp || '-' }}</div>
                                                    <span v-if="!unit.users.length" class="text-muted">-</span>
                                                </td>
                                                <td>
                                                    <span class="badge" :class="statusBadge(unit.status_huni)">
                                                        {{ statuses[unit.status_huni] || unit.status_huni }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <Link :href="`/apps/units/${unit.id}/edit`" class="btn btn-success btn-sm me-2">
                                                        <i class="fa fa-pencil-alt me-1"></i> EDIT
                                                    </Link>
                                                    <button @click.prevent="destroy(unit.id)" class="btn btn-danger btn-sm">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <tr v-if="!units.data.length">
                                                <td colspan="8" class="text-center text-muted py-3">Belum ada data unit.</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <Pagination :links="units.links" align="end" />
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
        units: Object,
        statuses: Object,
        filters: Object,
    },

    setup() {
        const search = ref('' || (new URL(document.location)).searchParams.get('q'))

        const handleSearch = () => {
            Inertia.get('/apps/units', {
                q: search.value,
            })
        }

        const destroy = (id) => {
            Swal.fire({
                title: 'Hapus unit ini?',
                text: 'Data tagihan dan pembayaran terkait juga akan terhapus.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
            }).then((result) => {
                if (result.isConfirmed) {
                    Inertia.delete(`/apps/units/${id}`)
                }
            })
        }

        return {
            search,
            handleSearch,
            destroy,
        }
    },

    methods: {
        statusBadge(status) {
            return {
                dihuni: 'bg-success',
                kosong: 'bg-secondary',
                sewa: 'bg-info',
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
