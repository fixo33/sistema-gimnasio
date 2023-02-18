<script setup>
import SearchPaymentFormat from "../partials/SearchPaymentFormat.vue";
import Table from "../partials/Table.vue";
import { ref, onMounted } from "vue";
import axios from "axios";

const fechaInicial = ref("");
const fechaFinal = ref("");
const sucursalSelected = ref(null);
const egresoSelected = ref(null);
const idTr = ref(null);
const fileInput = ref(null);
const loading = ref(false);

const cols = [
    { title: "#", key: "id" },
    { title: "Fecha", key: "admission_date" },
    { title: "Egreso", key: "transaction_description" },
    { title: "Concepto", key: "general_description" },
    { title: "Monto", key: "amount" },
];

const addFile = ({ id }) => {
    idTr.value = id;
    fileInput.value.click();
    console.log("add file");
};
const viewFile = async ({ id }) => {
    const res = await axios.post("/api/transactions/files", {
        tr_id: id,
        action: "view",
    });

    const link = res.data.data;
    if (link) window.open(link, "_blank");

    console.log("view file");
};
const deleteFile = async ({ id }) => {
    idTr.value = id;
    fileInput.value.value = "";
    transactions.value.find(({ id }) => id == idTr.value).file = null;

    const res = await axios.post("/api/transactions/files", {
        tr_id: id,
        action: "delete",
    });
    console.log("status delete file", res.data.status);
    toast.fire({
        icon: "success",
        title: `Archivo Eliminado!`,
    });
    await getTransactions();
};

const buttons = [
    {
        name: "",
        key: "id",
        fun: () => console.log("ver"),
        icon: "fa-solid fa-gear",
        class: "btn-warning text-white me-1",
        dropdown: [
            {
                name: "Adjuntar Archivo",
                class: "text-danger",
                icon: "fa-solid fa-paperclip",
                fun: addFile,
                show: (item) => !item.file,
            },
            {
                name: "Borrar Archivo",
                icon: "fa-solid fa-trash",
                fun: deleteFile,
                show: (item) => item.file,
            },
            {
                name: "Ver Archivo",
                icon: "fa-solid fa-file-lines",
                fun: viewFile,
                show: (item) => item.file,
            },
        ],
    },
];
const transactions = ref([]);

const getTransactions = async () => {
    const res = await axios.get("/api/transactions");
    transactions.value = res.data.transactions;
};

const onFileChanged = async (e) => {
    const appFile = e.target.files;
    if (appFile && appFile[0] /*&& appFile[0].type.includes("image")*/) {
        let index = transactions.value.findIndex(({ id }) => id == idTr.value);
        if (index !== -1) {
            // transactions.value[index].file = appFile[0];
            const formData = new FormData();
            formData.append("tr_id", idTr.value);
            formData.append("action", "add");
            formData.append("file", appFile[0]);
            const res = await axios.post("/api/transactions/files", formData, {
                "Content-Type": "multipart/form-data",
            });
            console.log("status add file", res.data.status);
            toast.fire({
                icon: "success",
                title: `Archivo subido!`,
            });
            await getTransactions();
        }
    }
    fileInput.value.value = "";
    idTr.value = null;
    console.log(fileInput.value);
};

const filterTransactions = async () => {
    if (!sucursalSelected.value || sucursalSelected.value.length === 0) {
        toast.fire({
            icon: "error",
            title: "Debe seleccionar al menos una sucursal",
        });
        return;
    }
    loading.value = true;
    const sucursales = sucursalSelected.value.map((e) => e.id).join(",");
    const egresos = (egresoSelected.value) ? egresoSelected.value.map((e) => e.name).join(",") : '';
    const res = await axios.get(
        `/api/transactions?fecha_inicial=${fechaInicial.value}&fecha_final=${fechaFinal.value}&sucursales=${sucursales}&egresos=${egresos}`
    );
    transactions.value = res.data.transactions;
    loading.value = false;
};

onMounted(async () => {
    loading.value = true;
    await getTransactions();
    loading.value = false;
});
</script>
<template>
    <SearchPaymentFormat
        v-model:fecha-inicial="fechaInicial"
        v-model:fecha-final="fechaFinal"
        v-model:sucursal-selected="sucursalSelected"
        v-model:egreso-selected="egresoSelected"
    />
    <div class="d-flex justify-content-center mb-5" style="margin-top: -20px">
        <button class="btn btn-primary" @click="filterTransactions">
            <i v-if="searching" class="spinner-border spinner-border-sm"></i>
            {{ !searching ? "Buscar" : "Buscando..." }}
        </button>
    </div>
    <!--
        monto
        nombre egreso
        concepto
        acciones
     -->
    <div class="text-center" v-if="loading">
        <div
            class="spinner-border text-primary"
            role="status"
            style="width: 3rem; height: 3rem"
        >
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
    <Table v-else :columns="cols" :items="transactions" :buttons="buttons" />
    <input type="file" class="d-none" ref="fileInput" @change="onFileChanged" />
</template>
