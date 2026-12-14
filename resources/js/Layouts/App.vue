<template>
    <div class="c-app">
        <!-- SIDEBAR -->
        <div
            :class="[
                'c-sidebar c-sidebar-dark c-sidebar-fixed',
                { 'c-sidebar-show': isSidebarVisible },
            ]"
            id="sidebar"
        >
            <div class="position-relative">
                <!-- BRAND -->
                <div class="c-sidebar-brand d-lg-down-none brand-area">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="26"
                        height="26"
                        fill="currentColor"
                        class="text-white me-2"
                        viewBox="0 0 16 16"
                    >
                        <path
                            d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5v-4h3v4a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146z"
                        />
                    </svg>

                    <span class="brand-text"> Perumahan Asri </span>
                </div>

                <!-- CLOSE BUTTON MOBILE -->
                <button
                    class="btn-close-sidebar d-lg-none"
                    type="button"
                    @click="toggleSidebar"
                    aria-label="Close sidebar"
                >
                    ✕
                </button>
            </div>

            <!-- SIDEBAR MENU -->
            <Sidebar />
            <!-- END SIDEBAR -->
        </div>

        <!-- WRAPPER -->
        <div class="c-wrapper c-fixed-components">
            <!-- HEADER -->
            <Header />
            <!-- END HEADER -->

            <div class="c-body">
                <!-- CONTENT -->
                <slot />
                <!-- END CONTENT -->

                <footer class="c-footer">
                    <div>
                        <strong>Perumahan Asri</strong>
                        &copy; {{ new Date().getFullYear() }} - Sistem Kepengurusan Perumahan
                    </div>
                </footer>
            </div>
        </div>
    </div>
</template>

<script>
import Header from "../Components/Header.vue";
import Sidebar from "../Components/Sidebar.vue";
import { ref } from "vue";

export default {
    components: {
        Header,
        Sidebar,
    },

    setup() {
        const isSidebarVisible = ref(false);

        const toggleSidebar = () => {
            isSidebarVisible.value = !isSidebarVisible.value;
        };

        return {
            isSidebarVisible,
            toggleSidebar,
        };
    },
};
</script>

<style>
/* =========================
   SIDEBAR BRAND
========================= */

.brand-area {
    background: #2769a0;
    height: 56px;
    display: flex;
    align-items: center;
    padding: 0 16px;
}

.brand-icon {
    margin-right: 10px;
}

.brand-text {
    font-weight: bold;
    color: white;
    font-size: 16px;
}

/* =========================
   CLOSE BUTTON
========================= */

.btn-close-sidebar {
    position: absolute;
    top: 50%;
    right: 12px;
    transform: translateY(-50%);
    font-size: 20px;
    color: white;
    background: transparent;
    border: none;
    cursor: pointer;
}

/* =========================
   HEADER HEIGHT SYNC
========================= */

.c-header {
    height: 56px;
}
</style>
