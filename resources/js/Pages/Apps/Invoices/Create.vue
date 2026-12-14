<template>
    <Head>
        <title>Buat Tagihan - Perumahan Pondok Asri</title>
    </Head>
    <main class="c-main">
        <div class="container-fluid">
            <div class="fade-in">
                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 rounded-3 shadow border-top-purple">
                            <div class="card-header">
                                <span class="font-weight-bold"
                                    ><i class="fa fa-file-invoice me-1"></i> BUAT TAGIHAN</span
                                >
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info small">
                                    Pilih satu unit untuk tagihan tunggal. Biarkan unit kosong untuk
                                    membuat tagihan bagi
                                    <strong>semua unit yang dihuni/disewa</strong>. Tagihan yang
                                    sudah ada akan dilewati. Kosongkan periode untuk tagihan
                                    insidental (wajib memilih unit).
                                </div>

                                <form @submit.prevent="submit">
                                    <div class="mb-3">
                                        <label class="fw-bold">Jenis Iuran</label>
                                        <select
                                            class="form-select"
                                            v-model.number="form.dues_type_id"
                                            :class="{ 'is-invalid': errors.dues_type_id }"
                                        >
                                            <option :value="null">-- Pilih Jenis Iuran --</option>
                                            <option
                                                v-for="duesType in duesTypes"
                                                :key="duesType.id"
                                                :value="duesType.id"
                                            >
                                                {{ duesType.name }} —
                                                {{ duesType.fund ? duesType.fund.name : "" }}
                                            </option>
                                        </select>
                                        <div v-if="errors.dues_type_id" class="invalid-feedback">
                                            {{ errors.dues_type_id }}
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="fw-bold">Periode</label>
                                                <input
                                                    type="month"
                                                    v-model="form.period"
                                                    class="form-control"
                                                    :class="{ 'is-invalid': errors.period }"
                                                />
                                                <div v-if="errors.period" class="invalid-feedback">
                                                    {{ errors.period }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="fw-bold">Unit (opsional)</label>
                                                <select
                                                    class="form-select"
                                                    v-model.number="form.unit_id"
                                                    :class="{ 'is-invalid': errors.unit_id }"
                                                >
                                                    <option :value="null">Semua unit dihuni</option>
                                                    <option
                                                        v-for="unit in units"
                                                        :key="unit.id"
                                                        :value="unit.id"
                                                    >
                                                        {{ unit.label }}
                                                    </option>
                                                </select>
                                                <div v-if="errors.unit_id" class="invalid-feedback">
                                                    {{ errors.unit_id }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="fw-bold">Nominal (Rp)</label>
                                        <input
                                            class="form-control"
                                            v-model.number="form.amount"
                                            :class="{ 'is-invalid': errors.amount }"
                                            type="number"
                                            min="0"
                                            placeholder="Kosongkan untuk memakai nominal default"
                                        />
                                        <div v-if="errors.amount" class="invalid-feedback">
                                            {{ errors.amount }}
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="fw-bold">Catatan (opsional)</label>
                                        <input
                                            class="form-control"
                                            v-model="form.note"
                                            :class="{ 'is-invalid': errors.note }"
                                            type="text"
                                        />
                                        <div v-if="errors.note" class="invalid-feedback">
                                            {{ errors.note }}
                                        </div>
                                    </div>

                                    <button
                                        class="btn btn-primary shadow-sm rounded-sm"
                                        type="submit"
                                    >
                                        SIMPAN
                                    </button>
                                    <Link
                                        href="/apps/invoices"
                                        class="btn btn-warning shadow-sm rounded-sm ms-3"
                                        >KEMBALI</Link
                                    >
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</template>

<script>
import LayoutApp from "../../../Layouts/App.vue";
import { Head, Link } from "@inertiajs/inertia-vue3";
import { reactive } from "vue";
import { Inertia } from "@inertiajs/inertia";
import Swal from "sweetalert2";

export default {
    layout: LayoutApp,

    components: {
        Head,
        Link,
    },

    props: {
        errors: Object,
        units: Array,
        duesTypes: Array,
    },

    setup() {
        const form = reactive({
            dues_type_id: null,
            period: new Date().toISOString().slice(0, 7),
            unit_id: null,
            amount: null,
            note: "",
        });

        const submit = () => {
            Inertia.post("/apps/invoices", form, {
                onSuccess: () => {
                    Swal.fire({
                        title: "Berhasil!",
                        text: "Tagihan berhasil dibuat.",
                        icon: "success",
                        showConfirmButton: false,
                        timer: 1500,
                    });
                },
            });
        };

        return {
            form,
            submit,
        };
    },
};
</script>

<style></style>
