import { createRouter, createWebHistory } from "vue-router";

import Users from "../components/pages/UsersPage.vue";
import Expense from "../components/pages/ExpensePage.vue";
import Sucursal from "../components/pages/SucursalPage.vue";
import Cut from "../components/pages/CutPage.vue";
import Payment from "../components/pages/PaymentPage.vue";
import Budget from "../components/pages/BudgetPage.vue";
import Report from "../components/pages/ReportPage.vue";

const routes = [
    {
        path: "/home",
        name: "Expense",
        component: Expense,
        // meta: { requiresAuth: true },
    },
    {
        path: "/users",
        name: "User",
        component: Users,
        // meta: { requiresAuth: true },
    },
    {
        path: "/expenses",
        name: "Expense",
        component: Expense,
    },
    {
        path: "/sucursales",
        name: "Sucursal",
        component: Sucursal,
    },
    {
        path: "/corte",
        name: "Corte",
        component: Cut,
    },
    {
        path: "/payments",
        name: "Payment",
        component: Payment,
    },
    {
        path: "/presupuesto",
        name: "Presupuesto",
        component: Budget,
    },
    {
        path: "/reportes",
        name: "Reporte",
        component: Report,
    },
];

const router = createRouter({
    history: createWebHistory(import.meta.env?.VITE_BASE_URL || ""),
    routes,
});

export default router;
