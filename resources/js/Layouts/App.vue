<template>
    <div class="app-shell" :class="{ 'sidebar-open': sidebarOpen }">
        <!-- SIDEBAR -->
        <aside class="app-sidebar">
            <div class="sidebar-brand">
                <div class="brand-mark">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 10.5 12 3l9 7.5" />
                        <path d="M5 9.5V21h14V9.5" />
                        <path d="M9.5 21v-6h5v6" />
                    </svg>
                </div>
                <div class="brand-text">
                    <span class="brand-name">Perumahan Pondok Asri</span>
                    <span class="brand-sub">Warga &amp; Keuangan</span>
                </div>
                <button
                    class="sidebar-close d-lg-none"
                    type="button"
                    aria-label="Tutup menu"
                    @click="sidebarOpen = false"
                >
                    ✕
                </button>
            </div>

            <div class="sidebar-scroll">
                <Sidebar />
            </div>

            <div class="sidebar-footer">
                <div class="sidebar-user">
                    <img :src="avatarUrl" alt="Avatar" />
                    <div class="overflow-hidden">
                        <div class="name text-truncate">{{ user ? user.name : 'Pengguna' }}</div>
                        <div class="sub text-truncate">{{ roleLabel }}</div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- BACKDROP MOBILE -->
        <div
            v-if="sidebarOpen"
            class="sidebar-backdrop d-lg-none"
            @click="sidebarOpen = false"
        ></div>

        <!-- MAIN -->
        <div class="app-main">
            <Header @toggle-sidebar="sidebarOpen = !sidebarOpen" />

            <div class="app-content">
                <slot />
            </div>

            <footer class="app-footer">
                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <span>&copy; {{ year }} Perumahan Pondok Asri</span>
                    <span>Sistem Informasi Warga</span>
                </div>
            </footer>
        </div>
    </div>
</template>

<script>
import Header from '../Components/Header.vue'
import Sidebar from '../Components/Sidebar.vue'

export default {
    components: {
        Header,
        Sidebar,
    },

    data() {
        return {
            sidebarOpen: false,
        }
    },

    computed: {
        user() {
            return this.$page.props.auth ? this.$page.props.auth.user : null
        },

        year() {
            return new Date().getFullYear()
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
    },
}
</script>
