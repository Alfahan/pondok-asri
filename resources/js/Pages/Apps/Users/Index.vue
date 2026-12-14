<template>
    <Head>
        <title>Pengguna - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header">
                                <span class="font-weight-bold"
                                    ><i class="fa fa-users me-1"></i> PENGGUNA</span
                                >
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
                                        <Link
                                            href="/apps/users/create"
                                            class="btn btn-primary input-group-text"
                                        >
                                            <i class="fa fa-plus-circle me-2"></i> NEW
                                        </Link>
                                        <input
                                            type="text"
                                            v-model="search"
                                            class="form-control"
                                            placeholder="cari nama atau username..."
                                        />
                                        <select
                                            v-model="role"
                                            class="form-select"
                                            style="max-width: 220px"
                                        >
                                            <option value="">Semua Role</option>
                                            <option
                                                v-for="(label, key) in roles"
                                                :key="key"
                                                :value="key"
                                            >
                                                {{ label }}
                                            </option>
                                        </select>
                                        <button
                                            class="btn btn-primary input-group-text"
                                            type="submit"
                                        >
                                            <i class="fa fa-search me-2"></i> SEARCH
                                        </button>
                                    </div>
                                </form>

                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th scope="col">Nama</th>
                                                <th scope="col">Username</th>
                                                <th scope="col">Role</th>
                                                <th scope="col">Unit</th>
                                                <th scope="col">Status</th>
                                                <th scope="col" style="width: 18%">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="user in users.data" :key="user.id">
                                                <td>{{ user.name }}</td>
                                                <td class="fw-bold">{{ user.username }}</td>
                                                <td>
                                                    <span
                                                        class="badge"
                                                        :class="roleBadge(user.role)"
                                                        >{{ roles[user.role] || user.role }}</span
                                                    >
                                                </td>
                                                <td>
                                                    {{
                                                        user.unit
                                                            ? user.unit.blok + "-" + user.unit.nomor
                                                            : "-"
                                                    }}
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge"
                                                        :class="
                                                            user.is_active
                                                                ? 'bg-success'
                                                                : 'bg-secondary'
                                                        "
                                                    >
                                                        {{ user.is_active ? "Aktif" : "Nonaktif" }}
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <Link
                                                        :href="`/apps/users/${user.id}/edit`"
                                                        class="btn btn-success btn-sm me-2"
                                                    >
                                                        <i class="fa fa-pencil-alt me-1"></i> EDIT
                                                    </Link>
                                                    <button
                                                        @click.prevent="destroy(user.id)"
                                                        class="btn btn-danger btn-sm"
                                                    >
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            <tr v-if="!users.data.length">
                                                <td colspan="6" class="text-center text-muted py-3">
                                                    Belum ada data pengguna.
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <Pagination :links="users.links" align="end" />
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
import Pagination from "../../../Components/Pagination.vue";
import { Head, Link } from "@inertiajs/inertia-vue3";
import { ref } from "vue";
import { Inertia } from "@inertiajs/inertia";
import Swal from "sweetalert2";

export default {
    layout: LayoutApp,

    components: {
        Head,
        Link,
        Pagination,
    },

    props: {
        users: Object,
        roles: Object,
        filters: Object,
    },

    setup() {
        const params = new URL(document.location).searchParams;
        const search = ref(params.get("q") || "");
        const role = ref(params.get("role") || "");

        const handleSearch = () => {
            Inertia.get("/apps/users", {
                q: search.value,
                role: role.value,
            });
        };

        const destroy = (id) => {
            Swal.fire({
                title: "Hapus akun ini?",
                text: "Akun yang dihapus tidak dapat dikembalikan.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Ya, hapus!",
            }).then((result) => {
                if (result.isConfirmed) {
                    Inertia.delete(`/apps/users/${id}`);
                }
            });
        };

        return {
            search,
            role,
            handleSearch,
            destroy,
        };
    },

    methods: {
        roleBadge(role) {
            return (
                {
                    admin: "bg-dark",
                    bendahara_lingkungan: "bg-primary",
                    bendahara_dkm: "bg-info",
                    warga: "bg-secondary",
                }[role] || "bg-secondary"
            );
        },
    },
};
</script>

<style>
.table-responsive {
    overflow-x: auto;
    width: 100%;
}
</style>
