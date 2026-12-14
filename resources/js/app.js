import { createApp, h } from "vue";
import { createInertiaApp } from "@inertiajs/inertia-vue3";

import { InertiaProgress } from "@inertiajs/progress";
import "sweetalert2/dist/sweetalert2.min.css";

createInertiaApp({
    resolve: (name) => require(`./Pages/${name}`),
    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            //set mixins
            .mixin({
                methods: {
                    //cek role user
                    hasRole: function (roles) {
                        const userRoles = this.$page.props.auth?.roles || [];

                        if (!userRoles.length) return false;

                        const list = Array.isArray(roles) ? roles : [roles];

                        return list.some(function (role) {
                            return userRoles.includes(role);
                        });
                    },

                    //cek permission user (admin memiliki semua permission)
                    hasPermission: function (permissions) {
                        const all = this.$page.props.auth?.permissions || {};

                        const list = Array.isArray(permissions) ? permissions : [permissions];

                        return list.some(function (permission) {
                            return !!all[permission];
                        });
                    },

                    //apakah user admin
                    isAdmin: function () {
                        const roles = this.$page.props.auth?.roles || [];

                        return roles.includes("admin");
                    },

                    // format price
                    formatPrice(value) {
                        let val = (Number(value) / 1).toFixed(0).replace(".", ",");
                        return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                    },

                    // format tanggal (YYYY-MM-DD / ISO -> dd-mm-yyyy)
                    formatDate(value) {
                        if (!value) return "-";

                        const date = new Date(value);

                        if (isNaN(date.getTime())) return value;

                        return date.toLocaleDateString("id-ID", {
                            day: "2-digit",
                            month: "2-digit",
                            year: "numeric",
                        });
                    },

                    // format tanggal + jam
                    formatDateTime(value) {
                        if (!value) return "-";

                        const date = new Date(value);

                        if (isNaN(date.getTime())) return value;

                        return date.toLocaleString("id-ID", {
                            day: "2-digit",
                            month: "2-digit",
                            year: "numeric",
                            hour: "2-digit",
                            minute: "2-digit",
                        });
                    },
                },
            })
            .use(plugin)
            .mount(el);
    },
});

InertiaProgress.init();
