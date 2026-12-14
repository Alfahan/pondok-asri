<template>
    <Head>
        <title>Dashboard - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid px-0">
            <div class="fade-in">
                <!-- HERO -->
                <section class="hero-card mb-4">
                    <div>
                        <span class="hero-eyebrow">
                            {{ isPengurus ? 'Panel Pengurus' : 'Panel Warga' }}
                        </span>
                        <h1 class="hero-title">Halo, {{ firstName }}</h1>
                        <p class="hero-sub">{{ heroSub }}</p>
                    </div>
                    <div class="hero-actions">
                        <Link v-if="!isPengurus" href="/apps/payments/create" class="btn btn-light">
                            <i class="fa fa-upload me-1"></i> Bayar Iuran
                        </Link>
                        <Link href="/apps/news" class="btn btn-ghost-light">
                            <i class="fa fa-bullhorn me-1"></i> Berita Warga
                        </Link>
                    </div>
                </section>

                <!-- STATISTIK -->
                <div class="row g-3 mb-4">
                    <div class="col-6 col-xl-3">
                        <div class="stat-card tone-emerald">
                            <div class="stat-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 10.5 12 3l9 7.5" />
                                    <path d="M5 9.5V21h14V9.5" />
                                </svg>
                            </div>
                            <div>
                                <div class="stat-label">Unit Dihuni</div>
                                <div class="stat-value">
                                    {{ summary.occupied_units }}
                                    <span class="text-muted" style="font-size: 0.9rem; font-weight: 600;">/ {{ summary.total_units }}</span>
                                </div>
                                <div class="stat-sub">dari total unit</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-xl-3">
                        <div class="stat-card tone-amber">
                            <div class="stat-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5Z" />
                                    <path d="M14 3v5h5M9 13h6M9 17h4" />
                                </svg>
                            </div>
                            <div>
                                <div class="stat-label">Tagihan Belum Lunas</div>
                                <div class="stat-value">{{ summary.unpaid_invoices }}</div>
                                <div class="stat-sub">Rp {{ formatPrice(summary.unpaid_amount) }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-xl-3">
                        <div class="stat-card tone-blue">
                            <div class="stat-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2.5" y="5" width="19" height="14" rx="3" />
                                    <path d="M2.5 9.5h19" />
                                </svg>
                            </div>
                            <div>
                                <div class="stat-label">Menunggu Verifikasi</div>
                                <div class="stat-value">{{ summary.pending_payments }}</div>
                                <div class="stat-sub">pembayaran</div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-xl-3">
                        <div class="stat-card tone-rose">
                            <div class="stat-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 11.5a8.4 8.4 0 0 1-8.5 8.4 8.6 8.6 0 0 1-3.9-.9L3 21l1.9-5.4A8.4 8.4 0 1 1 21 11.5Z" />
                                </svg>
                            </div>
                            <div>
                                <div class="stat-label">Keluhan Terbuka</div>
                                <div class="stat-value">{{ summary.open_complaints }}</div>
                                <div class="stat-sub">menunggu tindak lanjut</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SALDO KAS -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6" v-for="fund in funds" :key="fund.id">
                        <div class="card fund-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.08em; color: var(--ink-500);">
                                        {{ fund.name }}
                                    </span>
                                    <span class="badge bg-secondary">{{ fund.code }}</span>
                                </div>

                                <div class="fund-balance mb-3">Rp {{ formatPrice(fund.balance) }}</div>

                                <div class="d-flex gap-2 flex-wrap mb-3">
                                    <span class="chip chip-in">
                                        <i class="fa fa-arrow-down"></i> Masuk Rp {{ formatPrice(fund.in_month) }}
                                    </span>
                                    <span class="chip chip-out">
                                        <i class="fa fa-arrow-up"></i> Keluar Rp {{ formatPrice(fund.out_month) }}
                                    </span>
                                </div>

                                <div class="fund-bar">
                                    <span :style="{ width: percentIn(fund) + '%' }"></span>
                                </div>
                                <div class="text-muted small mt-2">
                                    Pemasukan bulan ini {{ percentIn(fund) }}% dari total mutasi
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- WARGA -->
                <div class="row g-3 mb-4" v-if="!isPengurus">
                    <div class="col-xl-7">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span><i class="fa fa-file-invoice me-2 text-brand"></i>Tagihan Saya</span>
                                <Link href="/apps/payments/create" class="btn btn-primary btn-sm">Bayar</Link>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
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
                                                <td class="fw-semibold">{{ invoice.dues_type ? invoice.dues_type.name : '-' }}</td>
                                                <td>{{ invoice.period ? periodLabel(invoice.period) : 'Insidental' }}</td>
                                                <td class="text-end">Rp {{ formatPrice(invoice.amount) }}</td>
                                                <td><span class="badge bg-warning">{{ statusLabel(invoice.status) }}</span></td>
                                            </tr>
                                            <tr v-if="!my_invoices.length">
                                                <td colspan="4" class="text-center text-muted py-4">Tidak ada tagihan belum lunas.</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-5">
                        <div class="card h-100">
                            <div class="card-header">
                                <span><i class="fa fa-receipt me-2 text-brand"></i>Pembayaran Terakhir</span>
                            </div>
                            <div class="card-body">
                                <div v-for="payment in my_payments" :key="payment.id" class="list-row">
                                    <div>
                                        <div class="list-title">Rp {{ formatPrice(payment.total) }}</div>
                                        <div class="list-meta">{{ formatDate(payment.created_at) }}</div>
                                    </div>
                                    <span class="badge" :class="paymentBadge(payment.status)">{{ paymentLabel(payment.status) }}</span>
                                </div>
                                <div v-if="!my_payments.length" class="text-center text-muted py-3">Belum ada pembayaran.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- PENGURUS -->
                <div class="row g-3 mb-4" v-if="isPengurus">
                    <div class="col-xl-6">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span><i class="fa fa-exclamation-circle me-2 text-brand"></i>Keluhan Terbaru</span>
                                <Link href="/apps/complaints" class="btn btn-outline-primary btn-sm">Lihat</Link>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th>Tiket</th>
                                                <th>Unit</th>
                                                <th>Judul</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="complaint in recent_complaints" :key="complaint.id">
                                                <td>
                                                    <Link :href="`/apps/complaints/${complaint.id}`" class="fw-semibold">{{ complaint.ticket_number }}</Link>
                                                </td>
                                                <td>{{ complaint.unit ? complaint.unit.label : '-' }}</td>
                                                <td>{{ complaint.title }}</td>
                                                <td><span class="badge bg-secondary">{{ complaintLabel(complaint.status) }}</span></td>
                                            </tr>
                                            <tr v-if="!recent_complaints.length">
                                                <td colspan="4" class="text-center text-muted py-4">Belum ada keluhan.</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-6">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <span><i class="fa fa-money-check me-2 text-brand"></i>Pembayaran Terbaru</span>
                                <Link href="/apps/payments" class="btn btn-outline-primary btn-sm">Lihat</Link>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th>Unit</th>
                                                <th class="text-end">Total</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="payment in recent_payments" :key="payment.id">
                                                <td class="fw-semibold">{{ payment.unit ? payment.unit.label : '-' }}</td>
                                                <td class="text-end">Rp {{ formatPrice(payment.total) }}</td>
                                                <td><span class="badge" :class="paymentBadge(payment.status)">{{ paymentLabel(payment.status) }}</span></td>
                                            </tr>
                                            <tr v-if="!recent_payments.length">
                                                <td colspan="3" class="text-center text-muted py-4">Belum ada pembayaran.</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BERITA -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="fa fa-newspaper me-2 text-brand"></i>Berita Terbaru</span>
                        <Link href="/apps/news" class="btn btn-outline-primary btn-sm">Lihat semua</Link>
                    </div>
                    <div class="card-body">
                        <div v-for="item in news" :key="item.id" class="list-row">
                            <Link :href="`/apps/news/${item.id}`" class="list-title">{{ item.title }}</Link>
                            <span class="list-meta text-nowrap">{{ formatDate(item.published_at) }}</span>
                        </div>
                        <div v-if="!news.length" class="text-center text-muted py-3">Belum ada berita.</div>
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
        summary: Object,
        funds: Array,
        news: Array,
        isPengurus: Boolean,
        recent_complaints: Array,
        recent_payments: Array,
        my_invoices: Array,
        my_payments: Array,
    },

    computed: {
        user() {
            return this.$page.props.auth ? this.$page.props.auth.user : null
        },

        firstName() {
            if (!this.user || !this.user.name) return 'Warga'

            return this.user.name.split(' ')[0]
        },

        heroSub() {
            if (this.isPengurus) {
                return 'Berikut ringkasan kondisi perumahan dan keuangan hari ini.'
            }

            if (this.user && this.user.unit) {
                return `Unit ${this.user.unit.label} — pantau tagihan dan pembayaran Anda di sini.`
            }

            return 'Pantau tagihan, pembayaran, dan informasi terbaru di sini.'
        },
    },

    methods: {
        percentIn(fund) {
            const total = Number(fund.in_month) + Number(fund.out_month)

            if (total <= 0) return 0

            return Math.round((Number(fund.in_month) / total) * 100)
        },

        periodLabel(period) {
            if (!period) return '-'

            const date = new Date(period)

            if (isNaN(date.getTime())) return period

            return date.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' })
        },

        statusLabel(status) {
            return {
                unpaid: 'Belum Bayar',
                partial: 'Sebagian',
                paid: 'Lunas',
            }[status] || status
        },

        paymentBadge(status) {
            return {
                pending: 'bg-warning',
                verified: 'bg-success',
                rejected: 'bg-danger',
            }[status] || 'bg-secondary'
        },

        paymentLabel(status) {
            return {
                pending: 'Menunggu',
                verified: 'Terverifikasi',
                rejected: 'Ditolak',
            }[status] || status
        },

        complaintLabel(status) {
            return {
                pending: 'Menunggu',
                solved: 'Selesai',
                not_valid: 'Tidak Valid',
            }[status] || status
        },
    },
}
</script>
