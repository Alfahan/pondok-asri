<template>
    <Head>
        <title>{{ news.title }} - Perumahan Pondok Asri</title>
    </Head>

    <div class="article-wrap">
        <div class="mb-3">
        <Link href="/" class="public-back">
            <i class="fa fa-arrow-left me-1"></i> Kembali ke beranda
        </Link>
    </div>

    <article class="article-card">
        <img v-if="news.cover_path" class="article-cover" :src="`/storage/${news.cover_path}`" :alt="news.title" />

        <div class="article-body">
            <div class="news-meta mb-2">
                <span class="badge bg-primary">Berita</span>
                <span>{{ news.author ? news.author.name : 'Pengurus' }}</span>
                <span>&bull;</span>
                <span>{{ formatDateTime(news.published_at || news.created_at) }}</span>
            </div>

            <h1 class="article-title mb-3">{{ news.title }}</h1>

            <div class="article-content">{{ news.content }}</div>

            <div class="article-footer">
                <Link href="/" class="btn btn-outline-primary btn-sm">Beranda</Link>
                <Link v-if="!isLoggedIn" href="/login" class="btn btn-primary btn-sm">Masuk</Link>
                <Link v-else href="/apps/dashboard" class="btn btn-primary btn-sm">Dashboard</Link>
            </div>
        </div>
    </article>
    </div>
</template>

<script>
import LayoutPublic from '../../Layouts/Public.vue'
import { Head, Link } from '@inertiajs/inertia-vue3'

export default {
    layout: LayoutPublic,

    components: {
        Head,
        Link,
    },

    props: {
        news: Object,
    },

    computed: {
        isLoggedIn() {
            return !!(this.$page.props.auth && this.$page.props.auth.user)
        },
    },
}
</script>
