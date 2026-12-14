<template>
    <div class="public-page">
        <header class="public-nav">
            <div class="public-nav-inner">
                <Link href="/" class="public-brand">
                    <span class="brand-mark">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 10.5 12 3l9 7.5" />
                            <path d="M5 9.5V21h14V9.5" />
                            <path d="M9.5 21v-6h5v6" />
                        </svg>
                    </span>
                    <span>
                        <span class="public-brand-name">Perumahan Pondok Asri</span>
                        <span class="public-brand-sub">Sistem Informasi Warga</span>
                    </span>
                </Link>

                <nav class="public-links">
                    <a href="/" class="public-link d-none d-sm-inline">Beranda</a>
                    <a href="/#berita" class="public-link d-none d-sm-inline">Berita</a>
                    <Link v-if="isLoggedIn" href="/apps/dashboard" class="btn btn-glow">
                        <i class="fa fa-th-large"></i> Dashboard
                    </Link>
                    <Link v-else href="/login" class="btn btn-glow">
                        <i class="fa fa-sign-in-alt"></i> Masuk
                    </Link>
                </nav>
            </div>
        </header>

        <main class="public-main">
            <slot />
        </main>

        <footer class="public-footer">
            <div class="public-footer-brand">
                <span class="brand-mark">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 10.5 12 3l9 7.5" />
                        <path d="M5 9.5V21h14V9.5" />
                        <path d="M9.5 21v-6h5v6" />
                    </svg>
                </span>
                Perumahan Pondok Asri
            </div>
            <span>&copy; {{ year }} &middot; Sistem Informasi Warga</span>
        </footer>
    </div>
</template>

<script>
import { Link } from '@inertiajs/inertia-vue3'

export default {
    components: {
        Link,
    },

    computed: {
        isLoggedIn() {
            return !!(this.$page.props.auth && this.$page.props.auth.user)
        },

        year() {
            return new Date().getFullYear()
        },
    },
}
</script>
