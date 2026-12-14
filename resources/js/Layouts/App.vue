<template>
    <div class="c-app">

        <!-- SIDEBAR -->
        <div
            :class="[
                'c-sidebar c-sidebar-dark c-sidebar-fixed',
                { 'c-sidebar-show': isSidebarVisible }
            ]"
            id="sidebar"
        >

            <div class="position-relative">

                <!-- BRAND -->
                <div class="c-sidebar-brand d-lg-down-none brand-area">

                    <img
                        src="/images/icon-cashier.png"
                        class="brand-icon bg-light rounded shadow-sm p-1"
                        width="35"
                    >

                    <span class="brand-text">
                        Toko Alisya
                    </span>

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
                        <strong>Toko URG - Toko Alisya</strong>
                        &copy; 2025 - Toko Alisya
                    </div>
                </footer>

            </div>

        </div>

    </div>
</template>

<script>
import Header from '../Components/Header.vue'
import Sidebar from '../Components/Sidebar.vue'
import { ref } from 'vue'

export default {

    components: {
        Header,
        Sidebar
    },

    setup(){

        const isSidebarVisible = ref(false)

        const toggleSidebar = () => {
            isSidebarVisible.value = !isSidebarVisible.value
        }

        return {
            isSidebarVisible,
            toggleSidebar
        }
    }

}
</script>

<style>

/* =========================
   SIDEBAR BRAND
========================= */

.brand-area{
    background:#2769a0;
    height:56px;
    display:flex;
    align-items:center;
    padding:0 16px;
}

.brand-icon{
    margin-right:10px;
}

.brand-text{
    font-weight:bold;
    color:white;
    font-size:16px;
}

/* =========================
   CLOSE BUTTON
========================= */

.btn-close-sidebar{
    position:absolute;
    top:50%;
    right:12px;
    transform:translateY(-50%);
    font-size:20px;
    color:white;
    background:transparent;
    border:none;
    cursor:pointer;
}

/* =========================
   HEADER HEIGHT SYNC
========================= */

.c-header{
    height:56px;
}

</style>