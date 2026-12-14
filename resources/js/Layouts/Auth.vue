<template>
    <div class="auth-page">
        <div class="auth-orb auth-orb-1"></div>
        <div class="auth-orb auth-orb-2"></div>

        <div class="auth-wrap">
            <slot />

            <p class="auth-footer">
                &copy; {{ year }} Perumahan Pondok Asri &middot; Sistem Informasi Warga
            </p>
        </div>
    </div>
</template>

<script>
export default {
    computed: {
        year() {
            return new Date().getFullYear()
        },
    },
}
</script>
