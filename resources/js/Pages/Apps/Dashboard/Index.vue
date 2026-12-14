<template>
    <Head>
        <title>Dashboard - Perumahan Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple mb-4">
                            <div
                                class="card-body d-flex justify-content-between align-items-center flex-wrap"
                            >
                                <div>
                                    <h4 class="mb-1">
                                        Selamat datang, {{ $page.props.auth.user.name }}
                                    </h4>
                                    <p class="text-muted mb-0">
                                        {{
                                            $page.props.auth.user.role === "warga"
                                                ? "Warga"
                                                : "Pengurus"
                                        }}
                                        <span v-if="$page.props.auth.user.unit">
                                            &middot; Unit
                                            {{ $page.props.auth.user.unit.label }}</span
                                        >
                                    </p>
                                </div>
                                <Link
                                    href="/apps/news"
                                    class="btn btn-outline-primary mt-2 mt-md-0"
                                >
                                    <i class="fa fa-bullhorn me-1"></i> Berita Warga
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- STATISTIK -->
                <div class="row">
                    <div class="col-md-3 col-6">
                        <div class="card border-0 rounded-3 shadow mb-4">
                            <div class="card-body">
                                <div class="text-muted small text-uppercase">Unit Dihuni</div>
                                <div class="fs-4 fw-bold">
                                    {{ summary.occupied_units }} / {{ summary.total_units }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card border-0 rounded-3 shadow mb-4">
                            <div class="card-body">
                                <div class="text-muted small text-uppercase">
                                    Tagihan Belum Lunas
                                </div>
                                <div class="fs-4 fw-bold">{{ summary.unpaid_invoices }}</div>
                                <div class="text-muted small">
                                    Rp {{ formatPrice(summary.unpaid_amount) }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card border-0 rounded-3 shadow mb-4">
                            <div class="card-body">
                                <div class="text-muted small text-uppercase">
                                    Pembayaran Menunggu
                                </div>
                                <div class="fs-4 fw-bold">{{ summary.pending_payments }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="card border-0 rounded-3 shadow mb-4">
                            <div class="card-body">
                                <div class="text-muted small text-uppercase">Keluhan Terbuka</div>
                                <div class="fs-4 fw-bold">{{ summary.open_complaints }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SALDO KAS -->
                <div class="row">
                    <div class="col-md-6" v-for="fund in funds" :key="fund.id">
                        <div class="card border-0 rounded-3 shadow mb-4">
                            <div class="card-header bg-white">
                                <span class="fw-bold"
                                    ><i class="fa fa-wallet me-1"></i> {{ fund.name }}</span
                                >
                            </div>
                            <div class="card-body">
                                <div class="fs-4 fw-bold mb-2">
                                    Rp {{ formatPrice(fund.balance) }}
                                </div>
                                <div class="d-flex justify-content-between text-muted small">
                                    <span
                                        >Masuk bulan ini: Rp {{ formatPrice(fund.in_month) }}</span
                                    >
                                    <span
                                        >Keluar bulan ini: Rp
                                        {{ formatPrice(fund.out_month) }}</span
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KHUSUS WARGA -->
                <div class="row" v-if="!isPengurus">
                    <div class="col-md-7">
                        <div class="card border-0 rounded-3 shadow mb-4">
                            <div class="card-header bg-white fw-bold">
                                <i class="fa fa-file-invoice me-1"></i> Tagihan Saya
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-striped mb-0">
                                        <thead>
                                            <tr>
                                                <th>Jenis Iuran</th>
                                                <th>Periode</th>
                                                <th class="text-end">Nominal</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="invoice in my_invoices" :key="invoice.id">
                                                <td>{{ invoice.dues_type.name }}</td>
                                                <td>
                                                    {{
                                                        invoice.period
                                                            ? momentPeriod(invoice.period)
                                                            : "Insidental"
                                                    }}
                                                </td>
                                                <td class="text-end">
                                                    Rp {{ formatPrice(invoice.amount) }}
                                                </td>
                                                <td>
                                                    <span class="badge badge-warning">{{
                                                        invoice.status
                                                    }}</span>
                                                </td>
                                            </tr>
                                            <tr v-if="!my_invoices.length">
                                                <td colspan="4" class="text-center text-muted py-3">
                                                    Tidak ada tagihan belum lunas.
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer bg-white text-end">
                                <Link href="/apps/payments/create" class="btn btn-primary btn-sm">
                                    <i class="fa fa-upload me-1"></i> Bayar Iuran
                                </Link>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="card border-0 rounded-3 shadow mb-4">
                            <div class="card-header bg-white fw-bold">
                                <i class="fa fa-receipt me-1"></i> Pembayaran Terakhir
                            </div>
                            <div class="card-body">
                                <div
                                    v-for="payment in my_payments"
                                    :key="payment.id"
                                    class="d-flex justify-content-between border-bottom py-2"
                                >
                                    <div>
                                        <div class="fw-bold">
                                            Rp {{ formatPrice(payment.total) }}
                                        </div>
                                        <div class="text-muted small">
                                            {{ formatDate(payment.created_at) }}
                                        </div>
                                    </div>
                                    <span class="badge" :class="paymentBadge(payment.status)">{{
                                        payment.status
                                    }}</span>
                                </div>
                                <div v-if="!my_payments.length" class="text-center text-muted py-3">
                                    Belum ada pembayaran.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KHUSUS PENGURUS -->
                <div class="row" v-if="isPengurus">
                    <div class="col-md-6">
                        <div class="card border-0 rounded-3 shadow mb-4">
                            <div class="card-header bg-white fw-bold">
                                <i class="fa fa-exclamation-circle me-1"></i> Keluhan Terbaru
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-striped mb-0">
                                        <thead>
                                            <tr>
                                                <th>Tiket</th>
                                                <th>Unit</th>
                                                <th>Judul</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr
                                                v-for="complaint in recent_complaints"
                                                :key="complaint.id"
                                            >
                                                <td>
                                                    <Link
                                                        :href="`/apps/complaints/${complaint.id}`"
                                                        >{{ complaint.ticket_number }}</Link
                                                    >
                                                </td>
                                                <td>
                                                    {{
                                                        complaint.unit ? complaint.unit.label : "-"
                                                    }}
                                                </td>
                                                <td>{{ complaint.title }}</td>
                                                <td>
                                                    <span class="badge bg-secondary">{{
                                                        complaint.status
                                                    }}</span>
                                                </td>
                                            </tr>
                                            <tr v-if="!recent_complaints.length">
                                                <td colspan="4" class="text-center text-muted py-3">
                                                    Belum ada keluhan.
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 rounded-3 shadow mb-4">
                            <div class="card-header bg-white fw-bold">
                                <i class="fa fa-money-check me-1"></i> Pembayaran Terbaru
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-striped mb-0">
                                        <thead>
                                            <tr>
                                                <th>Unit</th>
                                                <th>Total</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr
                                                v-for="payment in recent_payments"
                                                :key="payment.id"
                                            >
                                                <td>
                                                    {{ payment.unit ? payment.unit.label : "-" }}
                                                </td>
                                                <td>Rp {{ formatPrice(payment.total) }}</td>
                                                <td>
                                                    <span
                                                        class="badge"
                                                        :class="paymentBadge(payment.status)"
                                                        >{{ payment.status }}</span
                                                    >
                                                </td>
                                            </tr>
                                            <tr v-if="!recent_payments.length">
                                                <td colspan="3" class="text-center text-muted py-3">
                                                    Belum ada pembayaran.
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BERITA -->
                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 rounded-3 shadow mb-4">
                            <div class="card-header bg-white fw-bold">
                                <i class="fa fa-newspaper me-1"></i> Berita Terbaru
                            </div>
                            <div class="card-body">
                                <div v-for="item in news" :key="item.id" class="border-bottom py-2">
                                    <Link
                                        :href="`/apps/news/${item.id}`"
                                        class="fw-bold text-decoration-none"
                                        >{{ item.title }}</Link
                                    >
                                    <div class="text-muted small">
                                        {{ formatDate(item.published_at) }}
                                    </div>
                                </div>
                                <div v-if="!news.length" class="text-center text-muted py-3">
                                    Belum ada berita.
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
import LayoutApp from "../../../Layouts/App.vue";
import { Head, Link } from "@inertiajs/inertia-vue3";

export default {
    layout: LayoutApp,

    components: {
        Head,
        Link,
    },

    props: {
        summary: Object,
        funds: Array,
        news: Array,
        isPengurus: Boolean,
        recent_complaints: Array,
        recent_payments: Array,
        my_invoices: Array,
        my_payments: Array,
    },

    methods: {
        paymentBadge(status) {
            return (
                {
                    pending: "bg-warning",
                    verified: "bg-success",
                    rejected: "bg-danger",
                }[status] || "bg-secondary"
            );
        },

        momentPeriod(period) {
            if (!period) return "-";
            const date = new Date(period);
            if (isNaN(date.getTime())) return period;
            return date.toLocaleDateString("id-ID", { month: "long", year: "numeric" });
        },
    },
};
</script>

<style>
.fs-4 {
    font-size: 1.4rem;
}
</style>
