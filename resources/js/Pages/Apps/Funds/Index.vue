<template>
    <Head>
        <title>Kas - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple mb-4">
                            <div class="card-header">
                                <span class="font-weight-bold"><i class="fa fa-wallet me-1"></i> DANA / KAS</span>
                            </div>
                            <div class="card-body">
                                <div v-if="$page.props.session.success" class="alert alert-success">
                                    {{ $page.props.session.success }}
                                </div>
                                <div class="row">
                                    <div class="col-md-6" v-for="fund in funds" :key="fund.id">
                                        <div class="card border-0 rounded-3 shadow-sm mb-3">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div>
                                                        <div class="h5 mb-1">{{ fund.name }}</div>
                                                        <div class="text-muted small">Kode: {{ fund.code }}</div>
                                                    </div>
                                                    <Link :href="`/apps/funds/${fund.id}/edit`" class="btn btn-success btn-sm">
                                                        <i class="fa fa-pencil-alt me-1"></i> EDIT
                                                    </Link>
                                                </div>
                                                <hr>
                                                <div class="fs-4 fw-bold mb-2">Rp {{ formatPrice(fund.balance) }}</div>
                                                <div class="d-flex justify-content-between text-muted small">
                                                    <span>Saldo awal: Rp {{ formatPrice(fund.opening_balance) }}</span>
                                                </div>
                                                <div class="d-flex justify-content-between text-muted small mt-1">
                                                    <span>{{ fund.dues_types_count }} jenis iuran</span>
                                                    <span>{{ fund.cash_categories_count }} kategori</span>
                                                    <span>{{ fund.cash_transactions_count }} transaksi</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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

export default {
    layout: LayoutApp,

    components: {
        Head,
        Link,
    },

    props: {
        funds: Array,
    },
}
</script>

<style>
.fs-4 {
    font-size: 1.4rem;
}
</style>
