<template>
    <nav class="sidebar-nav">
        <div class="nav-section">Utama</div>

        <Link
            class="nav-link"
            href="/apps/dashboard"
            :class="{ active: isModuleActive('/apps/dashboard') }"
        >
            <span class="nav-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1.6" />
                    <rect x="14" y="3" width="7" height="7" rx="1.6" />
                    <rect x="3" y="14" width="7" height="7" rx="1.6" />
                    <rect x="14" y="14" width="7" height="7" rx="1.6" />
                </svg>
            </span>
            <span class="nav-text">Dashboard</span>
        </Link>

        <!-- MASTER DATA -->
        <template v-if="hasPermission(['units.view', 'users.view', 'funds.view'])">
            <div class="nav-section">Master Data</div>

            <Link
                v-if="hasPermission('units.view')"
                class="nav-link"
                href="/apps/units"
                :class="{ active: isModuleActive('/apps/units') }"
            >
                <span class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 10.5 12 3l9 7.5" />
                        <path d="M5 9.5V21h14V9.5" />
                        <path d="M9.5 21v-6h5v6" />
                    </svg>
                </span>
                <span class="nav-text">Unit / Kavling</span>
            </Link>

            <Link
                v-if="hasPermission('users.view')"
                class="nav-link"
                href="/apps/users"
                :class="{ active: isModuleActive('/apps/users') }"
            >
                <span class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="8" r="3.2" />
                        <path d="M3.5 20a5.5 5.5 0 0 1 11 0" />
                        <path d="M16 5.5a3 3 0 0 1 0 5.8" />
                        <path d="M17.5 14.4A5.4 5.4 0 0 1 21 20" />
                    </svg>
                </span>
                <span class="nav-text">Pengguna</span>
            </Link>

            <Link
                v-if="hasPermission('funds.view')"
                class="nav-link"
                href="/apps/funds"
                :class="{ active: isModuleActive('/apps/funds') }"
            >
                <span class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="6" width="18" height="13" rx="3" />
                        <path d="M3 9h18" />
                        <circle cx="17" cy="14.5" r="1.3" />
                    </svg>
                </span>
                <span class="nav-text">Kas</span>
            </Link>
        </template>

        <!-- KEUANGAN -->
        <template v-if="hasPermission(['dues_types.view', 'invoices.view', 'cash_categories.view', 'cash_transactions.view'])">
            <div class="nav-section">Keuangan</div>

            <Link
                v-if="hasPermission('dues_types.view')"
                class="nav-link"
                href="/apps/dues_types"
                :class="{ active: isModuleActive('/apps/dues_types') }"
            >
                <span class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3H5a2 2 0 0 0-2 2v7l9 9 9-9-9-9Z" />
                        <circle cx="7.5" cy="7.5" r="1.2" />
                    </svg>
                </span>
                <span class="nav-text">Jenis Iuran</span>
            </Link>

            <Link
                v-if="hasPermission('invoices.view')"
                class="nav-link"
                href="/apps/invoices"
                :class="{ active: isModuleActive('/apps/invoices') }"
            >
                <span class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5Z" />
                        <path d="M14 3v5h5" />
                        <path d="M9 13h6M9 17h4" />
                    </svg>
                </span>
                <span class="nav-text">Tagihan</span>
            </Link>

            <Link
                v-if="hasPermission('cash_categories.view')"
                class="nav-link"
                href="/apps/cash_categories"
                :class="{ active: isModuleActive('/apps/cash_categories') }"
            >
                <span class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 6h6M4 12h6M4 18h6" />
                        <rect x="14" y="4" width="6" height="6" rx="1.5" />
                        <rect x="14" y="14" width="6" height="6" rx="1.5" />
                    </svg>
                </span>
                <span class="nav-text">Kategori Kas</span>
            </Link>

            <Link
                v-if="hasPermission('cash_transactions.view')"
                class="nav-link"
                href="/apps/cash_transactions"
                :class="{ active: isModuleActive('/apps/cash_transactions') }"
            >
                <span class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="4" y="3" width="16" height="18" rx="2.5" />
                        <path d="M8 8h8M8 12h8M8 16h5" />
                    </svg>
                </span>
                <span class="nav-text">Transaksi Kas</span>
            </Link>
        </template>

        <!-- LAYANAN -->
        <template v-if="hasPermission(['payments.view', 'complaints.view'])">
            <div class="nav-section">Layanan</div>

            <Link
                v-if="hasPermission('payments.view')"
                class="nav-link"
                href="/apps/payments"
                :class="{ active: isModuleActive('/apps/payments') }"
            >
                <span class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2.5" y="5" width="19" height="14" rx="3" />
                        <path d="M2.5 9.5h19" />
                        <path d="M6 15h4" />
                    </svg>
                </span>
                <span class="nav-text">Pembayaran</span>
            </Link>

            <Link
                v-if="hasPermission('complaints.view')"
                class="nav-link"
                href="/apps/complaints"
                :class="{ active: isModuleActive('/apps/complaints') }"
            >
                <span class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 11.5a8.4 8.4 0 0 1-8.5 8.4 8.6 8.6 0 0 1-3.9-.9L3 21l1.9-5.4a8.4 8.4 0 1 1 16.1-4.1Z" />
                    </svg>
                </span>
                <span class="nav-text">Keluhan</span>
            </Link>
        </template>

        <!-- INFORMASI -->
        <template v-if="hasPermission('news.view')">
            <div class="nav-section">Informasi</div>

            <Link
                class="nav-link"
                href="/apps/news"
                :class="{ active: isNewsActive() }"
            >
                <span class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 5h13a2 2 0 0 1 2 2v12H6a2 2 0 0 1-2-2V5Z" />
                        <path d="M19 8h1.5A1.5 1.5 0 0 1 22 9.5V17a2 2 0 0 1-2 2" />
                        <path d="M7.5 8.5h7M7.5 12h7M7.5 15.5h4" />
                    </svg>
                </span>
                <span class="nav-text">Berita</span>
            </Link>

            <Link
                v-if="hasPermission('news.manage')"
                class="nav-link"
                href="/apps/news/create"
                :class="{ active: isNewsFormActive() }"
            >
                <span class="nav-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 20h9" />
                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z" />
                    </svg>
                </span>
                <span class="nav-text">Tulis Berita</span>
            </Link>
        </template>
    </nav>
</template>

<script>
import { Link } from '@inertiajs/inertia-vue3'

export default {
    components: {
        Link,
    },

    methods: {
        currentPath() {
            return this.$page.url.split('?')[0]
        },

        isModuleActive(prefix) {
            const url = this.currentPath()

            return url === prefix || url.startsWith(prefix + '/')
        },

        isNewsActive() {
            const url = this.currentPath()

            if (url === '/apps/news') return true
            if (this.isNewsFormActive()) return false

            return url.startsWith('/apps/news/')
        },

        isNewsFormActive() {
            const url = this.currentPath()

            return url === '/apps/news/create' || url.endsWith('/edit')
        },
    },
}
</script>
