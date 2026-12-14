<template>
    <Head>
        <title>Perumahan Pondok Asri - Informasi Warga</title>
    </Head>

    <!-- HERO -->
    <section class="public-hero">
        <span class="hero-eyebrow">Portal Warga</span>
        <h1 class="public-hero-title">Informasi &amp; Berita<br />Perumahan Pondok Asri</h1>
        <p class="public-hero-sub">
            Ikuti kabar terbaru seputar kegiatan, iuran, dan agenda lingkungan.
        </p>
        <div class="public-hero-actions">
            <Link :href="isLoggedIn ? '/apps/dashboard' : '/login'" class="btn btn-light">
                {{ isLoggedIn ? 'Buka Dashboard' : 'Masuk ke Akun' }}
            </Link>
            <a href="#berita" class="btn btn-ghost-light">Lihat Berita</a>
        </div>
    </section>

    <!-- DAFTAR BERITA -->
    <div id="berita" class="public-section-head">
        <div>
            <div class="public-section-eyebrow">Berita Terbaru</div>
            <h2 class="public-section-title">Kabar dari lingkungan</h2>
        </div>
        <span v-if="news.total" class="text-muted small">{{ news.total }} berita</span>
    </div>

    <div v-if="news.data.length" class="news-grid">
        <article v-for="item in news.data" :key="item.id" class="news-card">
            <Link :href="`/berita/${item.slug}`" class="news-cover">
                <img v-if="item.cover_path" :src="`/storage/${item.cover_path}`" :alt="item.title" />
                <span v-else>Berita</span>
            </Link>

            <div class="news-body">
                <div class="news-meta">
                    <span>{{ item.author ? item.author.name : 'Pengurus' }}</span>
                    <span>&bull;</span>
                    <span>{{ formatDate(item.published_at) }}</span>
                </div>

                <Link :href="`/berita/${item.slug}`" class="news-title">{{ item.title }}</Link>

                <p class="news-excerpt">{{ excerpt(item.content) }}</p>

                <Link :href="`/berita/${item.slug}`" class="news-more">
                    Baca selengkapnya <i class="fa fa-arrow-right"></i>
                </Link>
            </div>
        </article>
    </div>

    <div v-else class="empty-news">
        <i class="fa fa-newspaper"></i>
        <h3>Belum ada berita</h3>
        <p>Berita yang diterbitkan pengurus akan tampil di sini.</p>
    </div>

    <div v-if="news.links && news.links.length > 3" class="d-flex justify-content-end mt-4">
        <Pagination :links="news.links" align="end" />
    </div>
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
    },
}
</script>
