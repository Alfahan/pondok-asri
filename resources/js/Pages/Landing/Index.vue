<template>
    <Head>
        <title>Perumahan Pondok Asri - Informasi Warga</title>
    </Head>

    <!-- HERO -->
    <section class="landing-hero">
        <div class="landing-hero-inner">
            <div class="hero-copy">
                <span class="hero-eyebrow">Portal Warga &middot; Perumahan Pondok Asri</span>

                <h1 class="landing-title">
                    Kabar terbaru dari
                    <span>lingkungan Anda</span>
                </h1>

                <p class="landing-sub">
                    Ikuti kegiatan, pengumuman, dan informasi iuran yang diterbitkan pengurus
                    perumahan — semua dalam satu tempat.
                </p>

                <div class="landing-actions">
                    <Link :href="isLoggedIn ? '/apps/dashboard' : '/login'" class="btn btn-glow">
                        <i class="fa fa-sign-in-alt"></i>
                        {{ isLoggedIn ? 'Buka Dashboard' : 'Masuk ke Akun' }}
                    </Link>
                    <a href="#berita" class="btn btn-ghost">
                        <i class="fa fa-newspaper"></i>
                        Jelajahi Berita
                    </a>
                </div>

                <div class="hero-chips">
                    <span><i class="fa fa-check-circle"></i> Informasi resmi pengurus</span>
                    <span><i class="fa fa-clock"></i> Diperbarui berkala</span>
                    <span><i class="fa fa-shield-alt"></i> Khusus warga terdaftar</span>
                </div>
            </div>

            <div class="hero-visual">
                <Link v-if="featured" :href="`/berita/${featured.slug}`" class="hero-feature">
                    <div class="hero-feature-cover">
                        <img
                            v-if="featured.cover_path"
                            :src="`/storage/${featured.cover_path}`"
                            :alt="featured.title"
                        />
                        <i v-else class="fa fa-newspaper hero-feature-placeholder"></i>
                        <span class="hero-feature-tag">Berita Utama</span>
                    </div>
                    <div class="hero-feature-body">
                        <h3>{{ featured.title }}</h3>
                        <div class="hero-feature-meta">
                            <span>{{ featured.author ? featured.author.name : 'Pengurus' }}</span>
                            <span>&bull;</span>
                            <span>{{ formatDate(featured.published_at) }}</span>
                        </div>
                        <span class="hero-feature-link">
                            Baca selengkapnya <i class="fa fa-arrow-right"></i>
                        </span>
                    </div>
                </Link>

                <div v-else class="hero-feature hero-feature-empty">
                    <div>
                        <i class="fa fa-newspaper"></i>
                        <div>Belum ada berita utama</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="hero-stats">
            <div class="hero-stat">
                <strong>{{ stats.news }}</strong>
                <span>Berita Terbit</span>
            </div>
            <div class="hero-stat">
                <strong>{{ stats.units }}</strong>
                <span>Unit Perumahan</span>
            </div>
            <div class="hero-stat">
                <strong>{{ stats.warga }}</strong>
                <span>Akun Terhubung</span>
            </div>
        </div>
    </section>

    <!-- DAFTAR BERITA -->
    <section id="berita" class="landing-section">
        <div class="landing-section-head">
            <div>
                <div class="landing-eyebrow">Berita Terbaru</div>
                <h2 class="landing-heading">Kabar dari lingkungan</h2>
                <p class="landing-head-sub">
                    Pengumuman, kegiatan, dan informasi terbaru dari pengurus perumahan.
                </p>
            </div>
            <span v-if="news.total" class="landing-count">{{ news.total }} berita lainnya</span>
        </div>

        <div v-if="news.data.length" class="post-grid">
            <article
                v-for="(item, index) in news.data"
                :key="item.id"
                class="post-card"
                :style="{ animationDelay: `${index * 60}ms` }"
            >
                <Link
                    :href="`/berita/${item.slug}`"
                    class="post-cover"
                    :class="`cover-${(index % 3) + 1}`"
                >
                    <img v-if="item.cover_path" :src="`/storage/${item.cover_path}`" :alt="item.title" />
                    <span v-else class="post-cover-label">Berita</span>
                </Link>

                <div class="post-body">
                    <div class="post-meta">
                        <span class="post-avatar">{{ initial(item.author ? item.author.name : 'P') }}</span>
                        <span class="post-author">{{ item.author ? item.author.name : 'Pengurus' }}</span>
                        <span class="post-dot">&bull;</span>
                        <span>{{ formatDate(item.published_at) }}</span>
                    </div>

                    <Link :href="`/berita/${item.slug}`" class="post-title">{{ item.title }}</Link>

                    <p class="post-excerpt">{{ excerpt(item.content) }}</p>

                    <div class="post-foot">
                        <span class="post-read">{{ readTime(item.content) }}</span>
                        <Link :href="`/berita/${item.slug}`" class="post-more">
                            Baca <i class="fa fa-arrow-right"></i>
                        </Link>
                    </div>
                </div>
            </article>
        </div>

        <div v-else class="empty-posts">
            <i class="fa fa-newspaper"></i>
            <h3>Belum ada berita lainnya</h3>
            <p>Berita yang diterbitkan pengurus akan tampil di sini.</p>
        </div>

        <div v-if="news.links && news.links.length > 3" class="d-flex justify-content-end mt-4">
            <Pagination :links="news.links" align="end" />
        </div>
    </section>

    <!-- CTA -->
    <section class="landing-cta">
        <div class="landing-cta-inner">
            <div>
                <h2>Sudah punya akun warga?</h2>
                <p>
                    Masuk untuk melihat tagihan, melakukan pembayaran iuran, dan mengirim keluhan
                    langsung ke pengurus.
                </p>
            </div>
            <Link :href="isLoggedIn ? '/apps/dashboard' : '/login'" class="btn btn-glow">
                {{ isLoggedIn ? 'Buka Dashboard' : 'Masuk Sekarang' }}
                <i class="fa fa-arrow-right"></i>
            </Link>
        </div>
    </section>
</template>

<script>
import LayoutPublic from '../../Layouts/Public.vue'
import Pagination from '../../Components/Pagination.vue'
import { Head, Link } from '@inertiajs/inertia-vue3'

export default {
    layout: LayoutPublic,

    components: {
        Head,
        Link,
        Pagination,
    },

    props: {
        news: Object,
        featured: Object,
        stats: Object,
    },

    computed: {
        isLoggedIn() {
            return !!(this.$page.props.auth && this.$page.props.auth.user)
        },
    },

    methods: {
        excerpt(content) {
            if (!content) return ''

            const text = content.replace(/\s+/g, ' ').trim()

            return text.length > 150 ? text.slice(0, 150) + '…' : text
        },

        initial(name) {
            return (name || 'P').trim().charAt(0).toUpperCase()
        },

        readTime(content) {
            if (!content) return '1 menit baca'

            const words = content.trim().split(/\s+/).length
            const minutes = Math.max(1, Math.ceil(words / 200))

            return `${minutes} menit baca`
        },
    },
}
</script>
