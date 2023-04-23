<script>
import axios from "axios";
import FileUpload from "../partials/FileUpload.vue";
import Table from "../partials/Table.vue";
// import { Bootstrap5Pagination } from "laravel-vue-pagination";
import Pagination from "../partials/Pagination.vue";
import { Modal } from "bootstrap";
import Multiselect from "vue-multiselect";
import SearchFormat from "../partials/SearchFormat.vue";

export default {
    components: {
        Table,
        FileUpload,
        Pagination,
        Multiselect,
        SearchFormat,
    },
    created() {
        this.baseExpend = {
            amount: "",
            description_id: "",
            general_description: "",
            file: null,
        };
        this.cols = [
            { title: "Sucursal", key: "sucursal_name" },
            { title: "Fecha", key: "registration_date" },
            { title: "Turno", key: "shift_name" },
        ];
        this.colsDet = [
            { title: "Descripción", key: "description" },
            { title: "Monto", key: "amount" },
        ];
    },
    data() {
        return {
            action: "get",
            boxcuts: {},
            boxcut_id: null,
            loading: false,
            turno: "matutino",
            fecha: new Date().toISOString().slice(0, 10),
            fechaInicial: "",
            fechaFinal: "",
            sucursalSelected: null,
            searching: false,
            query: "",
            sucursal_id: null,
            itemsDet: [],
            listSucursal: [],
            listEgresosDescription: [],
            listExpend: [],
            listIncome: [
                {
                    amount: "",
                    income_description: "Venta de suscripciones",
                    general_description: "",
                },
                {
                    amount: "",
                    income_description: "Venta de productos",
                    general_description: "",
                },
            ],
            buttons: [
                {
                    name: "",
                    fun: this.viewBoxcut,
                    icon: "fa-solid fa-eye",
                    class: "btn-info text-white me-1",
                },
                {
                    name: "",
                    key: "id",
                    fun: this.editBoxcut,
                    icon: "fa-solid fa-pencil",
                    class: "btn-primary text-white me-1",
                },
                {
                    name: "",
                    key: "id",
                    fun: this.deleteBoxcut,
                    icon: "fa-solid fa-trash",
                    class: "btn-danger text-white me-1",
                },
            ],
        };
    },
    methods: {
        init() {
            const base = Object.assign({}, { ...this.baseExpend });
            if (this.listEgresosDescription.length > 0)
                base.description_id = this.listEgresosDescription[0];
            this.listExpend.push(base);
        },
        addExpend(e) {
            e.preventDefault();
            // console.log(this.listExpend.length);
            const base = Object.assign({}, this.baseExpend);
            if (this.listEgresosDescription.length > 0)
                base.description_id = this.listEgresosDescription[0];
            this.listExpend.push(base);
            console.log(this.listExpend);
        },
        deleteExpend(id) {
            this.listExpend.splice(id, 1);
        },
        async getSucursales() {
            // listSucursal
            const response = await axios.get(`/api/sucursales`);
            // response.value = response.data;
            this.listSucursal = response.data.data;
            this.sucursal_id = this.listSucursal[0].id;
        },
        async getListEgresos() {
            const response = await axios.get(`/api/expenses`);
            // response.value = response.data;
            this.listEgresosDescription = response.data.data.sort((a, b) =>
                a.name > b.name ? 1 : -1
            );
        },
        async saveFiles(transactions) {
            for (let i in transactions) {
                // enviar si file es de tipo file y no string o null
                if (
                    !this.listExpend[i].file ||
                    typeof this.listExpend[i].file === "string"
                )
                    continue;
                console.log("file tr", typeof this.listExpend[i].file);
                let tr = transactions[i];
                const formData = new FormData();
                formData.append("tr_id", tr.id);
                formData.append("file", this.listExpend[i].file);

                try {
                    const { data } = await axios.post(
                        "/api/boxcuts/savefile",
                        formData,
                        {
                            "Content-Type": "multipart/form-data",
                        }
                    );
                } catch (error) {
                    console.log(error);
                    throw error;
                }
            }
        },
        async saveCut() {
            this.saving = true;
            const listTransactions = [];
            const baseTrans = {
                admission_date: this.fecha,
                shift: this.turno,
                sucursal_id: this.sucursal_id,
            };
            this.listIncome.forEach((item) => {
                const newItem = Object.assign(
                    { ...baseTrans },
                    {
                        type: "ingreso",
                        // income_description: item.income_description,
                    }
                );
                listTransactions.push(Object.assign({ ...item }, newItem));
            });
            this.listExpend.forEach((item) => {
                const newItem = Object.assign(
                    { ...baseTrans },
                    {
                        type: "egreso",
                        expense_id: item.description_id.id,
                    }
                );
                listTransactions.push(Object.assign({ ...item }, newItem));
            });
            const data = {
                registration_date: this.fecha,
                transactions: listTransactions,
            };
            try {
                const confirm = await Swal.fire({
                    title: "Está seguro que desea guardar?",
                    // text: "Esta acción no se podrá revertir!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "Si",
                });
                if (confirm.isConfirmed) {
                    const path =
                        this.action == "create"
                            ? "register"
                            : "update/" + this.boxcut_id;
                    const res = await axios.post(`/api/boxcuts/${path}`, data);
                    // console.log({ data });
                    // console.log(response.data);
                    console.log(res);
                    await this.saveFiles(res.data.transactions);
                    await this.getBoxcuts();

                    toast.fire({
                        icon: "success",
                        title: `Corte de caja registrado!`,
                    });
                    this.clearData();
                    this.action = "get";
                }
            } catch (error) {
                console.log(error);
                Swal.fire(
                    "Fallido!",
                    error?.response?.data?.message || "Se produjo un error",
                    "error"
                );
            }
            console.log("fue cancelado");
            this.saving = false;
        },
        clearData() {
            this.turno = "matutino";
            this.fecha = new Date().toISOString().slice(0, 10);
            if (this.listSucursal.length > 0)
                this.sucursal_id = this.listSucursal[0].id;
            this.listIncome[0].amount = "";
            this.listIncome[0].general_description = "";
            this.listIncome[1].amount = "";
            this.listIncome[1].general_description = "";
            this.listExpend.length = 0;
            this.init();
        },
        async notice() {
            const { data } = await axios.get(`/api/payment-record?notice=1`);
            const records = data.data;
            if (records.length) {
                let list = `<h4>${FullDay}</h4>`;
                list += "<ul class='list-group'>";
                records.forEach((r) => {
                    list += `<li class='list-group-item list-group-item-warning d-flex justify-content-between'><span><strong>${r.payment_name}</strong> - ${r.sucursal_name}</span>  <span>$${r.amount}</span></li>`;
                });
                list += "</ul>";
                await Swal.fire({
                    title: "Pagos pendientes del día",
                    text: "2022-11-22",
                    html: list,
                    icon: "warning",
                    showCancelButton: false,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    cancelButtonText: "Cancelar",
                    confirmButtonText: "OK",
                });
            }
        },
        async getBoxcuts(page = 1) {
            this.loading = true;
            const res = await axios.get(
                `/api/boxcuts?page=${page}${this.query}`
            );
            console.log(res);
            this.formatDataBoxcuts(res.data);
            this.loading = false;
        },
        formatDataBoxcuts(data) {
            this.boxcuts = data;
            this.boxcuts.data = data.data.map((item) =>
                Object.assign(item, {
                    shift_name: item.transactions[0]?.shift || "",
                    sucursal_name: item.transactions[0]?.sucursal_name || "",
                })
            );
        },
        deleteBoxcut(id) {
            Swal.fire({
                title: "Seguro que quieres eliminarlo?",
                text: "Esta acción no se revertirá!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Si, eliminalo!",
            })
                .then(async (result) => {
                    if (result.value) {
                        await axios.delete(`/api/boxcuts/${id}`);
                        Swal.fire(
                            "Deleted!",
                            "Your file has been deleted.",
                            "success"
                        );
                        await this.getBoxcuts();
                    }
                })
                .catch((err) => {
                    console.error(err);
                    Swal.fire("Failed!", "There was something wrong", "error");
                });
        },
        editBoxcut(id) {
            const item = this.boxcuts.data.find((b) => b.id == id);
            console.log("edit item", item);
            this.boxcut_id = item.id;
            this.fecha = item.registration_date;
            this.sucursal_id = item.transactions[0]?.sucursal_id || null;
            this.turno = item.transactions[0]?.shift || "";
            // this.listIncome
            /*amount: "",
            description_id: "",
            general_description: "",
            file: null,
             */

            const formatIncome = ({
                id,
                general_description,
                income_description,
                amount,
            }) => ({
                id,
                general_description,
                income_description,
                amount,
            });

            for (let i in this.listIncome) {
                const indexLstInc = item.transactions.findIndex(
                    (e) =>
                        e.income_description ==
                        this.listIncome[i].income_description
                );
                if (indexLstInc !== -1)
                    this.listIncome[i] = formatIncome(
                        item.transactions[indexLstInc]
                    );
            }

            this.listExpend = item.transactions
                .filter((i) => i.type == "egreso")
                .map(
                    ({
                        id,
                        amount,
                        expense,
                        file,
                        general_description,
                        transaction_description,
                    }) => ({
                        id,
                        amount,
                        description_id: expense || {
                            name: transaction_description,
                        },
                        general_description,
                        file,
                    })
                );
            this.action = "edit";
        },
        viewBoxcut(item) {
            this.itemsDet = item.transactions.map((tr) => ({
                amount: tr.amount,
                description:
                    tr.type == "egreso"
                        ? tr?.expense?.name || tr?.transaction_description || ""
                        : tr?.income_description ||
                          tr?.transaction_description ||
                          "",
            }));
            const myModal = new Modal(document.getElementById("detailModal"), {
                keyboard: false,
            });
            myModal.toggle();
        },
        async addTagExpend(newValue, index) {
            console.log("tag", newValue);
            const res = await axios.post(`/api/expenses`, { name: newValue });
            await this.getListEgresos();
            this.listExpend[index].description_id = res.data.data;
        },
        async filterItems() {
            if (!this.sucursalSelected || this.sucursalSelected.length === 0) {
                // toast.fire({
                //     icon: "error",
                //     title: "Debe seleccionar al menos una sucursal",
                // });
                // return;
                this.sucursalSelected = [];
            }

            const sucursales = this.sucursalSelected.map((e) => e.id).join(",");
            this.query = `&fecha_inicial=${this.fechaInicial}&fecha_final=${this.fechaFinal}&sucursales=${sucursales}`;
            await this.getBoxcuts();
            // const res = await axios.get(`/api/boxcuts?`);
        },
        setMultiselect(item) {
            console.log("ref", this.$refs);
            console.log("msl", this.$refs.multiselect);
            console.log("item", item);
            // this.$refs.multiselect.
        },
    },
    async mounted() {
        await this.getBoxcuts();
        await this.getSucursales();
        await this.getListEgresos();
        this.init();
        await this.notice();
    },
    watch: {
        action(val) {
            if (val != "get") {
                console.log("editor", this.$refs.editor);
                // this.$refs.multiselect.open();
            }
        },
    },
};
</script>
<template>
    <section v-if="action != 'get'" ref="editor">
        <div class="mb-5">
            <button class="btn btn-primary" @click="action = 'get'">
                Regresar
            </button>
        </div>
        <form @submit.prevent="saveCut">
            <div class="row g-3 mb-5">
                <div class="col-md-4">
                    <label for="sucursal" class="form-label">Sucursal</label>
                    <select
                        id="sucursal"
                        v-model="sucursal_id"
                        class="form-control"
                    >
                        <option v-for="suc in listSucursal" :value="suc.id">
                            {{ suc.name }}
                        </option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="fecha" class="form-label">Fecha</label>
                    <input
                        id="fecha"
                        v-model="fecha"
                        type="date"
                        class="form-control"
                    />
                </div>
                <div class="col-md-4">
                    <label for="turno" class="form-label">Turno</label>
                    <select id="turno" v-model="turno" class="form-control">
                        <option value="matutino">Matutino</option>
                        <option value="vespertino">Vespertino</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <h4>Ingresos</h4>
            </div>
            <div class="row g-3 mb-5">
                <div class="col-md-6">
                    <label for="amount_subscription" class="form-label"
                        >Venta de suscripciones</label
                    >
                    <input
                        id="amount_subscription"
                        v-model="listIncome[0].amount"
                        type="number"
                        class="form-control"
                        required
                    />
                </div>
                <div class="col-md-6">
                    <label for="amount_product" class="form-label"
                        >Venta de productos</label
                    >
                    <input
                        id="amount_product"
                        v-model="listIncome[1].amount"
                        type="number"
                        class="form-control"
                        required
                    />
                </div>
                <div class="col-md-6">
                    <label for="description_subscription" class="form-label"
                        >Descripción v/s</label
                    >
                    <input
                        v-model="listIncome[0].general_description"
                        id="description_subscription"
                        type="text"
                        class="form-control"
                    />
                </div>
                <div class="col-md-6">
                    <label for="description_product" class="form-label"
                        >Descripción v/p</label
                    >
                    <input
                        v-model="listIncome[1].general_description"
                        id="description_product"
                        type="text"
                        class="form-control"
                    />
                </div>
            </div>

            <div class="mb-3 d-flex justify-content-between">
                <h4>Egresos</h4>
                <button class="btn btn-info text-white" @click="addExpend">
                    Agregar
                </button>
            </div>
            <div
                class="row g-3 mb-3"
                v-for="(item, index) in listExpend"
                :key="item"
                :id="index"
            >
                <div class="col-md-2">
                    <label :for="'amount_egreso_' + index" class="form-label"
                        >Monto</label
                    >
                    <input
                        :id="'amount_egreso_' + index"
                        v-model="item.amount"
                        type="number"
                        class="form-control"
                    />
                </div>
                <div class="col-md-4">
                    <label :for="'list_egresos_' + index" class="form-label"
                        >Lista de egresos</label
                    >
                    <select
                        v-if="false"
                        :id="'list_egresos_' + index"
                        class="form-control"
                        v-model="item.description_id"
                    >
                        <option
                            v-for="eg in listEgresosDescription"
                            :value="eg.id"
                        >
                            {{ eg.name }}
                        </option>
                    </select>
                    <Multiselect
                        v-model="item.description_id"
                        :options="listEgresosDescription"
                        :multiple="false"
                        :taggable="true"
                        @tag="addTagExpend($event, index)"
                        track-by="name"
                        label="name"
                        placeholder="Elegir al menos una"
                        ref="multiselect"
                        required
                        @vnodeMounted="setMultiselect(item)"
                    ></Multiselect>
                </div>
                <div class="col-md-4">
                    <label
                        :for="'description_egreso_' + index"
                        class="form-label"
                        >Descripción</label
                    >
                    <input
                        :id="'description_egreso_' + index"
                        type="text"
                        class="form-control"
                        v-model="item.general_description"
                    />
                </div>
                <div class="col-md-1 d-flex justify-content-center">
                    <FileUpload v-model="item.file" class="align-self-end" />
                </div>
                <div class="col-md-1 d-flex justify-content-end">
                    <button
                        class="btn btn-danger align-self-end"
                        @click="deleteExpend(index)"
                    >
                        Eliminar
                    </button>
                </div>
            </div>
            <div class="mt-5 mb-3">
                <button class="btn btn-primary" type="submit">
                    <template v-if="saving"
                        ><i class="spinner-border spinner-border-sm me-2"></i
                        >Guardando...
                    </template>
                    <template v-else>Guardar</template>
                </button>
            </div>
        </form>
    </section>
    <section v-else>
        <div class="mb-5">
            <button class="btn btn-primary" @click="action = 'create'">
                Registrar
            </button>
        </div>
        <div class="d-flex justify-content-between">
            <SearchFormat
                style="width: 90%"
                v-model:fecha-inicial="fechaInicial"
                v-model:fecha-final="fechaFinal"
                v-model:sucursal-selected="sucursalSelected"
                :reqsuc="false"
            />
            <div
                class="d-flex justify-content-center align-items-start mb-5 mt-4"
                style=""
            >
                <button class="btn btn-primary" @click="filterItems">
                    <i
                        v-if="searching"
                        class="spinner-border spinner-border-sm"
                    ></i>
                    {{ !searching ? "Buscar" : "Buscando..." }}
                </button>
            </div>
        </div>

        <div class="text-center" v-if="loading">
            <div
                class="spinner-border text-primary"
                role="status"
                style="width: 3rem; height: 3rem"
            >
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
        <div v-else>
            <Table
                :columns="cols"
                :buttons="buttons"
                :items="boxcuts.data"
            ></Table>
            <div class="d-flex justify-content-center">
                <Pagination
                    :data="boxcuts"
                    :pagination="getBoxcuts"
                ></Pagination>
            </div>
        </div>
        <div
            class="modal fade"
            id="detailModal"
            tabindex="-1"
            aria-labelledby="detailModalLabel"
            aria-hidden="true"
        >
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="detailModalLabel">
                            Detalle
                        </h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Close"
                        ></button>
                    </div>
                    <div class="modal-body">
                        <Table
                            :columns="colsDet"
                            :items="itemsDet"
                            :actions="false"
                        ></Table>
                    </div>
                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal"
                        >
                            Close
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
