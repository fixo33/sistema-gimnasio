/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

import "./bootstrap";
import { createApp } from "vue";
import App from "./components/App.vue";
import router from "./router";

/**
 * Next, we will create a fresh Vue application instance. You may then begin
 * registering components with the application instance so they are ready
 * to use in your application's views. An example is included for you.
 */

const app = createApp({});
app.component("panel-component", App);

/**
 * The following block of code may be used to automatically register your
 * Vue components. It will recursively scan this directory for the Vue
 * components and automatically register them with their "basename".
 *
 * Eg. ./components/ExampleComponent.vue -> <example-component></example-component>
 */

// Object.entries(import.meta.glob('./**/*.vue', { eager: true })).forEach(([path, definition]) => {
//     app.component(path.split('/').pop().replace(/\.\w+$/, ''), definition.default);
// });

/**
 * Finally, we will attach the application instance to a HTML element with
 * an "id" attribute of "app". This element is included with the "auth"
 * scaffolding. Otherwise, you will need to add an element yourself.
 */

app.use(router).mount("#app");

(() => {
    const sidebar = $(".main-sidebar");
    const header = $(".main-header");
    const content = $(".main-content");

    document.addEventListener("click", (e) => {
        if (e.target.matches("#btnHideMenu")) {
            const condSidebar =
                !sidebar.style.left ||
                sidebar.style.left == 0 ||
                sidebar.style.left == "0px";
            sidebar.style.left = condSidebar ? "-100%" : 0;
            header.style.paddingLeft = condSidebar ? 0 : "240px";
            content.style.marginLeft = condSidebar ? 0 : "240px";
        }
    });

    window.addEventListener("resize", () => {
        if (window.innerWidth < 900 && sidebar.style.left == 0) {
            sidebar.style.left = "-100%";
            header.style.paddingLeft = 0;
            content.style.marginLeft = 0;
        }
    });
})();
