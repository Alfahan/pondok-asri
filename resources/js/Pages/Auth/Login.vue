<template>
    <Head>
        <title>Login - Perumahan Asri</title>
    </Head>
    <div class="col-md-4 col-12">
        <div class="fade-in">
            <div class="text-center mb-4">
                <div
                    class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary text-white shadow"
                    style="width: 70px; height: 70px"
                >
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="34"
                        height="34"
                        fill="currentColor"
                        class="bi bi-house-door"
                        viewBox="0 0 16 16"
                    >
                        <path
                            d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5v-4h3v4a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.354 1.146z"
                        />
                    </svg>
                </div>
                <h3 class="mt-3 font-weight-bold">Perumahan Asri</h3>
                <p class="text-muted mb-0">Sistem Kepengurusan Perumahan</p>
            </div>
            <div class="card-group">
                <div class="card border-top-purple border-0 shadow-sm rounded-3">
                    <div class="card-body">
                        <div class="text-start">
                            <h5>LOGIN</h5>
                            <p class="text-muted">Masuk menggunakan username Anda</p>
                        </div>
                        <hr />
                        <div v-if="session.status" class="alert alert-success mt-2">
                            {{ session.status }}
                        </div>
                        <form @submit.prevent="submit">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                        <i class="fa fa-user"></i>
                                    </span>
                                </div>
                                <input
                                    class="form-control"
                                    v-model="form.username"
                                    :class="{ 'is-invalid': errors.username }"
                                    type="text"
                                    placeholder="Username (contoh: A-01)"
                                />
                            </div>
                            <div v-if="errors.username" class="alert alert-danger">
                                {{ errors.username }}
                            </div>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                        <i class="fa fa-lock"></i>
                                    </span>
                                </div>
                                <input
                                    class="form-control"
                                    v-model="form.password"
                                    :class="{ 'is-invalid': errors.password }"
                                    type="password"
                                    placeholder="Password"
                                />
                            </div>
                            <div v-if="errors.password" class="alert alert-danger">
                                {{ errors.password }}
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <button
                                        class="btn btn-primary shadow-sm rounded-sm px-4 w-100"
                                        type="submit"
                                    >
                                        LOGIN
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
//import layout
import LayoutAuth from "../../Layouts/Auth.vue";

//import reactive
import { reactive } from "vue";

//import inertia adapter
import { Inertia } from "@inertiajs/inertia";

//import Head from Inertia
import { Head } from "@inertiajs/inertia-vue3";

export default {
    //layout
    layout: LayoutAuth,

    //register component
    components: {
        Head,
    },

    props: {
        errors: Object,
        session: Object,
    },

    //define composition API
    setup() {
        //define form state
        const form = reactive({
            username: "",
            password: "",
        });

        //submit method
        const submit = () => {
            //send data to server
            Inertia.post("/login", {
                username: form.username,
                password: form.password,
            });
        };

        //return form state and submit method
        return {
            form,
            submit,
        };
    },
};
</script>

<style></style>
