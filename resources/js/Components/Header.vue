<template>
    <header class="app-header">
        <!-- BURGER (MOBILE) -->
        <button
            class="icon-btn d-lg-none"
            type="button"
            aria-label="Buka menu"
            @click="$emit('toggle-sidebar')"
        >
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <path d="M4 7h16M4 12h16M4 17h16" />
            </svg>
        </button>

        <!-- PAGE TITLE -->
        <div class="header-page d-none d-md-block">
            <div class="crumb">{{ pageMeta.crumb }}</div>
            <div class="title">{{ pageMeta.title }}</div>
        </div>

        <div class="header-spacer"></div>

        <!-- DATE -->
        <div class="header-date d-none d-xl-inline-flex">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="5" width="18" height="16" rx="3" />
                <path d="M8 3v4M16 3v4M3 10h18" />
            </svg>
            <span>{{ today }}</span>
        </div>

        <!-- USER -->
        <div class="header-user" ref="userMenu">
            <button class="header-user-btn" type="button" @click="open = !open">
                <img class="header-avatar" :src="avatarUrl" alt="Avatar" />
                <span class="d-none d-sm-block text-start">
                    <span class="header-user-name">{{ user ? user.name : 'Pengguna' }}</span>
                    <span class="header-user-role">{{ roleLabel }}</span>
                </span>
                <svg class="header-chevron d-none d-sm-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m6 9 6 6 6-6" />
                </svg>
            </button>

            <div v-if="open" class="header-dropdown">
                <Link href="/apps/dashboard" class="item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7" rx="1.6" />
                        <rect x="14" y="3" width="7" height="7" rx="1.6" />
                        <rect x="3" y="14" width="7" height="7" rx="1.6" />
                        <rect x="14" y="14" width="7" height="7" rx="1.6" />
                    </svg>
                    <span>Dashboard</span>
                </Link>

                <div class="divider"></div>

                <Link href="/logout" method="POST" as="button" class="item danger">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <path d="m16 17 5-5-5-5" />
                        <path d="M21 12H9" />
                    </svg>
                    <span>Keluar</span>
                </Link>
            </div>
        </div>
    </header>
</template>

<script>
import { Link } from '@inertiajs/inertia-vue3'

export default {
    components: {
        Link,
    },

    data() {
        return {
            open: false,
        }
    },

    computed: {
        user() {
            return this.$page.props.auth ? this.$page.props.auth.user : null
        },

        roleLabel() {
            const labels = {
                admin: 'Administrator',
                bendahara_lingkungan: 'Bendahara Lingkungan',
                bendahara_dkm: 'Bendahara DKM',
                warga: 'Warga',
            }

            const roles = (this.$page.props.auth && this.$page.props.auth.roles) || []

            if (!roles.length) return 'Pengguna'

            return roles.map((role) => labels[role] || role).join(' · ')
        },

        avatarUrl() {
            const name = this.user && this.user.name ? this.user.name : 'Pengguna'

            return `https://ui-avatars.com/api/?name=${encodeURIComponent(name)}&background=10b981&color=ffffff&bold=true&size=100`
        },

        today() {
            return new Date().toLocaleDateString('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric',
            })
        },

        pageMeta() {
            const url = this.$page.url.split('?')[0]

            const map = [
                ['/apps/dashboard', 'Ringkasan', 'Dashboard'],
                ['/apps/units', 'Master Data', 'Unit / Kavling'],
                ['/apps/users', 'Master Data', 'Pengguna'],
                ['/apps/funds', 'Master Data', 'Kas'],
                ['/apps/dues_types', 'Keuangan', 'Jenis Iuran'],
                ['/apps/invoices', 'Keuangan', 'Tagihan'],
                ['/apps/cash_categories', 'Keuangan', 'Kategori Kas'],
                ['/apps/cash_transactions', 'Keuangan', 'Transaksi Kas'],
                ['/apps/payments', 'Layanan', 'Pembayaran'],
                ['/apps/complaints', 'Layanan', 'Keluhan'],
                ['/apps/news', 'Informasi', 'Berita Warga'],
            ]

            const found = map.find(([prefix]) => url === prefix || url.startsWith(prefix + '/'))

            return found
                ? { crumb: found[1], title: found[2] }
                : { crumb: 'Perumahan Pondok Asri', title: 'Dashboard' }
        },
    },

    mounted() {
        document.addEventListener('click', this.onDocumentClick)
    },

    beforeUnmount() {
        document.removeEventListener('click', this.onDocumentClick)
    },

    methods: {
        onDocumentClick(event) {
            if (this.$refs.userMenu && !this.$refs.userMenu.contains(event.target)) {
                this.open = false
            }
        },
    },
}
</script>
