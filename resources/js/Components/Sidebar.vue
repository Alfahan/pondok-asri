<template>
    <ul class="c-sidebar-nav">
        <!-- DASHBOARD -->
        <li class="c-sidebar-nav-item">
            <Link
                class="c-sidebar-nav-link"
                :class="{ active: $page.url.startsWith('/apps/dashboard') }"
                href="/apps/dashboard"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="16"
                    height="16"
                    fill="currentColor"
                    class="bi bi-speedometer2"
                    viewBox="0 0 16 16"
                >
                    <path
                        d="M8 4a.5.5 0 0 1 .5.5V6a.5.5 0 0 1-1 0V4.5A.5.5 0 0 1 8 4zM3.732 5.732a.5.5 0 0 1 .707 0l.915.914a.5.5 0 1 1-.708.708l-.914-.915a.5.5 0 0 1 0-.707zM2 10a.5.5 0 0 1 .5-.5h1.586a.5.5 0 0 1 0 1H2.5A.5.5 0 0 1 2 10zm9.5 0a.5.5 0 0 1 .5-.5h1.5a.5.5 0 0 1 0 1H12a.5.5 0 0 1-.5-.5zm.754-4.246a.389.389 0 0 0-.527-.02L7.547 9.31a.91.91 0 1 0 1.302 1.258l3.434-4.297a.389.389 0 0 0-.029-.518z"
                    />
                    <path
                        fill-rule="evenodd"
                        d="M0 10a8 8 0 1 1 15.547 2.661c-.442 1.253-1.845 1.602-2.932 1.25C11.309 13.488 9.475 13 8 13c-1.474 0-3.31.488-4.615.911-1.087.352-2.49.003-2.932-1.25A7.988 7.988 0 0 1 0 10zm8-7a7 7 0 0 0-6.603 9.329c.203.575.923.876 1.68.63C4.397 12.533 6.358 12 8 12s3.604.532 4.923.96c.757.245 1.477-.056 1.68-.631A7 7 0 0 0 8 3z"
                    />
                </svg>
                <span class="ms-2">Dashboard</span>
            </Link>
        </li>

        <!-- MASTER DATA (ADMIN) -->
        <template v-if="hasPermission(['units.view', 'users.view', 'funds.view'])">
            <li class="c-sidebar-nav-title">MASTER DATA</li>

            <li class="c-sidebar-nav-item">
                <Link
                    class="c-sidebar-nav-link"
                    href="/apps/units"
                    :class="{ active: $page.url.startsWith('/apps/units') }"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="16"
                        height="16"
                        fill="currentColor"
                        class="bi bi-house-door"
                        viewBox="0 0 16 16"
                    >
                        <path
                            d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5v-4h3v4a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146zM2.5 14V7.707l5.5-5.5 5.5 5.5V14H10v-4a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5v4H2.5z"
                        />
                    </svg>
                    <span class="ms-2">Unit / Kavling</span>
                </Link>
            </li>

            <li class="c-sidebar-nav-item">
                <Link
                    class="c-sidebar-nav-link"
                    href="/apps/users"
                    :class="{ active: $page.url.startsWith('/apps/users') }"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="16"
                        height="16"
                        fill="currentColor"
                        class="bi bi-people"
                        viewBox="0 0 16 16"
                    >
                        <path
                            d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1h8zm-7.978-1A.261.261 0 0 1 7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002a.274.274 0 0 1-.014.002H7.022zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0zM6.936 9.28a5.88 5.88 0 0 0-1.23-.247A7.35 7.35 0 0 0 5 9c-4 0-5 3-5 4 0 .667.333 1 1 1h4.216A2.238 2.238 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816zM4.92 10A5.493 5.493 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275zM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0zm3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"
                        />
                    </svg>
                    <span class="ms-2">Pengguna</span>
                </Link>
            </li>

            <li class="c-sidebar-nav-item">
                <Link
                    class="c-sidebar-nav-link"
                    href="/apps/funds"
                    :class="{ active: $page.url.startsWith('/apps/funds') }"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="16"
                        height="16"
                        fill="currentColor"
                        class="bi bi-wallet2"
                        viewBox="0 0 16 16"
                    >
                        <path
                            d="M12.136.326A1.5 1.5 0 0 1 14 1.78V3h.5A1.5 1.5 0 0 1 16 4.5v9a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 13.5v-9a1.5 1.5 0 0 1 1.432-1.499L12.136.326zM5.562 3H13V1.78a.5.5 0 0 0-.621-.484L5.562 3zM1.5 4a.5.5 0 0 0-.5.5v9a.5.5 0 0 0 .5.5h13a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 0-.5-.5h-13z"
                        />
                        <path d="M11 8a1 1 0 1 1-2 0 1 1 0 0 1 2 0z" />
                    </svg>
                    <span class="ms-2">Kas</span>
                </Link>
            </li>
        </template>

        <!-- KEUANGAN (BENDAHARA) -->
        <template v-if="hasPermission(['dues_types.view', 'invoices.view', 'cash_categories.view', 'cash_transactions.view'])">
            <li class="c-sidebar-nav-title">KEUANGAN</li>

            <li class="c-sidebar-nav-item">
                <Link
                    class="c-sidebar-nav-link"
                    href="/apps/dues_types"
                    :class="{ active: $page.url.startsWith('/apps/dues_types') }"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="16"
                        height="16"
                        fill="currentColor"
                        class="bi bi-tags"
                        viewBox="0 0 16 16"
                    >
                        <path
                            d="M3 2v4.586l7 7L14.586 9l-7-7H3zM2 2a1 1 0 0 1 1-1h4.586a1 1 0 0 1 .707.293l7 7a1 1 0 0 1 0 1.414l-4.586 4.586a1 1 0 0 1-1.414 0l-7-7A1 1 0 0 1 2 6.586V2z"
                        />
                        <path
                            d="M5.5 5a.5.5 0 1 1 0-1 .5.5 0 0 1 0 1zm0 1a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zM1 7.086a1 1 0 0 0 .293.707L8.75 15.25l-.043.043a1 1 0 0 1-1.414 0l-7-7A1 1 0 0 1 0 7.586V3a1 1 0 0 1 1-1v5.086z"
                        />
                    </svg>
                    <span class="ms-2">Jenis Iuran</span>
                </Link>
            </li>

            <li class="c-sidebar-nav-item">
                <Link
                    class="c-sidebar-nav-link"
                    href="/apps/invoices"
                    :class="{ active: $page.url.startsWith('/apps/invoices') }"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="16"
                        height="16"
                        fill="currentColor"
                        class="bi bi-file-earmark-text"
                        viewBox="0 0 16 16"
                    >
                        <path
                            d="M5.5 7a.5.5 0 0 0 0 1h5a.5.5 0 0 0 0-1h-5zM5 9.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h2a.5.5 0 0 1 0 1h-2a.5.5 0 0 1-.5-.5z"
                        />
                        <path
                            d="M9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.5L9.5 0zm0 1v2A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5z"
                        />
                    </svg>
                    <span class="ms-2">Tagihan</span>
                </Link>
            </li>

            <li class="c-sidebar-nav-item">
                <Link
                    class="c-sidebar-nav-link"
                    href="/apps/cash_categories"
                    :class="{ active: $page.url.startsWith('/apps/cash_categories') }"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="16"
                        height="16"
                        fill="currentColor"
                        class="bi bi-grid"
                        viewBox="0 0 16 16"
                    >
                        <path
                            d="M1 2.5A1.5 1.5 0 0 1 2.5 1h3A1.5 1.5 0 0 1 7 2.5v3A1.5 1.5 0 0 1 5.5 7h-3A1.5 1.5 0 0 1 1 5.5v-3zm8 0A1.5 1.5 0 0 1 10.5 1h3A1.5 1.5 0 0 1 15 2.5v3A1.5 1.5 0 0 1 13.5 7h-3A1.5 1.5 0 0 1 9 5.5v-3zm-8 8A1.5 1.5 0 0 1 2.5 9h3A1.5 1.5 0 0 1 7 10.5v3A1.5 1.5 0 0 1 5.5 15h-3A1.5 1.5 0 0 1 1 13.5v-3zm8 0A1.5 1.5 0 0 1 10.5 9h3a1.5 1.5 0 0 1 1.5 1.5v3a1.5 1.5 0 0 1-1.5 1.5h-3A1.5 1.5 0 0 1 9 13.5v-3z"
                        />
                    </svg>
                    <span class="ms-2">Kategori Kas</span>
                </Link>
            </li>

            <li class="c-sidebar-nav-item">
                <Link
                    class="c-sidebar-nav-link"
                    href="/apps/cash_transactions"
                    :class="{ active: $page.url.startsWith('/apps/cash_transactions') }"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="16"
                        height="16"
                        fill="currentColor"
                        class="bi bi-cash-stack"
                        viewBox="0 0 16 16"
                    >
                        <path
                            d="M1 3a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1H1zm0 2a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V5z"
                        />
                        <path d="M8 5a2 2 0 1 0 0 4 2 2 0 0 0 0-4z" />
                    </svg>
                    <span class="ms-2">Transaksi Kas</span>
                </Link>
            </li>
        </template>

        <!-- PEMBAYARAN -->
        <li class="c-sidebar-nav-title">LAYANAN</li>

        <li class="c-sidebar-nav-item">
            <Link
                class="c-sidebar-nav-link"
                href="/apps/payments"
                :class="{ active: $page.url.startsWith('/apps/payments') }"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="16"
                    height="16"
                    fill="currentColor"
                    class="bi bi-credit-card"
                    viewBox="0 0 16 16"
                >
                    <path
                        d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4zm2-1a1 1 0 0 0-1 1v1h14V4a1 1 0 0 0-1-1H2zm13 4H1v5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V7z"
                    />
                    <path
                        d="M2 10a1 1 0 0 1 1-1h1a1 1 0 0 1 1 1v1a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1v-1z"
                    />
                </svg>
                <span class="ms-2">Pembayaran</span>
            </Link>
        </li>

        <li class="c-sidebar-nav-item">
            <Link
                class="c-sidebar-nav-link"
                href="/apps/complaints"
                :class="{ active: $page.url.startsWith('/apps/complaints') }"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="16"
                    height="16"
                    fill="currentColor"
                    class="bi bi-chat-left-text"
                    viewBox="0 0 16 16"
                >
                    <path
                        d="M14 1a1 1 0 0 1 1 1v8a1 1 0 0 1-1 1H4.414A2 2 0 0 0 3 11.586l-2 2V2a1 1 0 0 1 1-1h12zM2 0a2 2 0 0 0-2 2v12.793a.5.5 0 0 0 .854.353l2.853-2.853A1 1 0 0 1 4.414 12H14a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2z"
                    />
                    <path
                        d="M3 3.5a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9a.5.5 0 0 1-.5-.5zM3 6a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 0 1h-9A.5.5 0 0 1 3 6zm0 2.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5z"
                    />
                </svg>
                <span class="ms-2">Keluhan</span>
            </Link>
        </li>

        <!-- BERITA -->
        <li class="c-sidebar-nav-item">
            <Link
                class="c-sidebar-nav-link"
                href="/apps/news"
                :class="{ active: $page.url.startsWith('/apps/news') }"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="16"
                    height="16"
                    fill="currentColor"
                    class="bi bi-newspaper"
                    viewBox="0 0 16 16"
                >
                    <path
                        d="M0 2.5A1.5 1.5 0 0 1 1.5 1h11A1.5 1.5 0 0 1 14 2.5v10.528c0 .3-.05.654-.238.972h.738a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 1 1 0v9a1.5 1.5 0 0 1-1.5 1.5H1.497A1.497 1.497 0 0 1 0 13.5v-11zM1.5 2a.5.5 0 0 0-.5.5v11c0 .277.225.498.497.5h11.006c.147-.139.217-.35.23-.5V2.5a.5.5 0 0 0-.5-.5H1.5z"
                    />
                    <path
                        d="M2 4.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 .5.5v3a.5.5 0 0 1-.5.5h-4a.5.5 0 0 1-.5-.5v-3zm1 .5v2h3V5H3zm5 0a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 0 1h-3a.5.5 0 0 1-.5-.5zm-5 1a.5.5 0 0 0 0 1h7a.5.5 0 0 0 0-1H3z"
                    />
                </svg>
                <span class="ms-2">Berita</span>
            </Link>
        </li>

        <li
            class="c-sidebar-nav-item"
            v-if="hasPermission('news.manage')"
        >
            <Link
                class="c-sidebar-nav-link"
                href="/apps/news/create"
                :class="{ active: $page.url === '/apps/news/create' }"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="16"
                    height="16"
                    fill="currentColor"
                    class="bi bi-pencil-square"
                    viewBox="0 0 16 16"
                >
                    <path
                        d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.121l6.813-6.813z"
                    />
                    <path
                        fill-rule="evenodd"
                        d="M1 13.5V3a1 1 0 0 1 1-1h5.5a.5.5 0 0 1 0 1H2a.5.5 0 0 0-.5.5v10a.5.5 0 0 0 .5.5h10a.5.5 0 0 0 .5-.5V8.5a.5.5 0 0 1 1 0V13a1 1 0 0 1-1 1H2a1 1 0 0 1-1-.5z"
                    />
                </svg>
                <span class="ms-2">Tulis Berita</span>
            </Link>
        </li>

        <li class="c-sidebar-nav-divider"></li>
    </ul>
</template>

<script>
import { Link } from "@inertiajs/inertia-vue3";

export default {
    components: {
        Link,
    },
};
</script>
