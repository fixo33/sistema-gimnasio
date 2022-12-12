import { createRouter, createWebHistory } from "vue-router";

import {
    UsersPage,
    ExpensePage,
    SucursalPage,
    CutPage,
    PaymentPage as PaymentListPage,
    BudgetPage,
    ReportPage,
    PaymentRecordPage,
    SearchPaymentPage,
} from "../components/pages";

const routes = [
    {
        path: "/home",
        name: "Expense",
        component: ExpensePage,
        // meta: { requiresAuth: true },
    },
    {
        path: "/users",
        name: "User",
        component: UsersPage,
        // meta: { requiresAuth: true },
    },
    {
        path: "/expenses",
        name: "Expense",
        component: ExpensePage,
    },
    {
        path: "/sucursales",
        name: "Sucursal",
        component: SucursalPage,
    },
    {
        path: "/corte",
        name: "Corte",
        component: CutPage,
    },
    {
        path: "/payment-list",
        name: "Payment",
        component: PaymentListPage,
    },
    {
        path: "/payment-record",
        name: "PaymentRecord",
        component: PaymentRecordPage,
    },
    {
        path: "/presupuesto",
        name: "Presupuesto",
        component: BudgetPage,
    },
    {
        path: "/reportes",
        name: "Reporte",
        component: ReportPage,
    },
    {
        path: "/search-payments",
        name: "Busqueda de pagos",
        component: SearchPaymentPage,
    },
];

const router = createRouter({
    history: createWebHistory(import.meta.env?.VITE_BASE_URL || ""),
    routes,
});

export default router;
