// import './bootstrap';

import { createApp } from "vue";
import { createRouter, createWebHistory } from "vue-router";
import App from "./app.vue";
import Home from "./components/Home.vue";
import Cart from "./pages/Cart.vue";

// setup router
const router = createRouter({
    history: createWebHistory(),
    routes: [
        { path: "/", component: Home },
        { path: "/cart", component: Cart },
    ],
});

// mount root with router
createApp(App).use(router).mount("#app");
