<script>
import CustomTable from "../partials/Table.vue";
import { Modal } from "bootstrap";

export default {
    components: {
        CustomTable,
    },
    data() {
        return {
            saving: false,
            action: "get",
            textAction: "Registrar",
            sucursal_name: "",
            payment_name: "",
            item_id: "",
            monthVar: new Date().toISOString().slice(0, 7),
            listSucursal: [],
            listTypePayments: [],
            listFijos: [],
            listVariables: [],
            operationsFij: [],
            operationsVarb: [],
            cols: [
                { title: "#", key: "id" },
                { title: "Mes", key: "month" },
                { title: "Total", key: "total" },
            ],
            colsOpr: [
                { title: "Sucursal", key: "sucursal" },
                { title: "Tipo de gasto", key: "type", uppercase: true },
                { title: "Descripción", key: "description" },
                { title: "Monto", key: "amount" },
            ],
            items: [],
            itemsOpr: [],
            buttons: [
                {
                    name: "",
                    key: "id",
                    fun: this.showOperations,
                    icon: "fa-solid fa-eye",
                    class: "btn-info text-white me-1",
                },
                {
                    name: "",
                    key: "id",
                    fun: this.editBudget,
                    icon: "fa-solid fa-pencil",
                    class: "btn-primary text-white me-1",
                },
                {
                    name: "",
                    key: "id",
                    fun: this.deleteBudget,
                    icon: "fa-solid fa-trash",
                    class: "btn-danger text-white me-1",
                },
                {
                    name: "",
                    key: "id",
                    fun: this.downloadExcel,
                    icon: "fa-solid fa-file-excel",
                    class: "btn-primary text-white me-1",
                },
            ],
        };
    },
    async mounted() {
        this.getBudgets();
        this.getSucursales();
        this.getTypePayments();
    },
    methods: {
        async getSucursales() {
            // listSucursal
            const response = await axios.get(`/api/sucursales`);
            this.response = response.data;
            this.listSucursal = response.data.data;
            this.sucursal_name = this.listSucursal[0].name;
        },
        async getTypePayments() {
            const response = await axios.get(`/api/payment-list`);
            this.response = response.data;
            this.listTypePayments = response.data.data;
            if (this.listTypePayments.length > 0) {
                this.payment_name = this.listTypePayments[0].name;
                this.listFijos = this.listTypePayments.filter(
                    (e) => e.type == "fijo"
                );
                this.listVariables = this.listTypePayments.filter(
                    (e) => e.type == "variable"
                );
            }
            // Asignar pagos fijos
            for (let op of this.listFijos) {
                this.operationsFij.push({
                    amount: "",
                    payment_name: op.name,
                    payment_type: "fijo",
                    key: `montoFijo_${op.id}`,
                });
            }
            if (this.listVariables.length > 0) {
                this.operationsVarb.push({
                    amount: "",
                    payment_type: "variable",
                    payment_name: this.listVariables[0].name,
                });
            }
        },
        async addVariable(e) {
            e.preventDefault();
            if (this.listVariables.length > 0) {
                this.operationsVarb.push({
                    amount: "",
                    payment_name: this.listVariables[0].name,
                    payment_type: "variable",
                });
            }
        },
        deleteVariable(id) {
            this.operationsVarb.splice(id, 1);
        },
        async saveBudget() {
            this.saving = true;
            const listOperations = [];
            [...this.operationsFij, ...this.operationsVarb].forEach((item) => {
                listOperations.push(
                    Object.assign(item, { sucursal_name: this.sucursal_name })
                );
            });
            const total = listOperations
                .map((item) => parseInt(item.amount === "" ? 0 : item.amount))
                .reduce((prev, curr) => prev + curr, 0);
            const data = {
                month: this.monthVar,
                total,
                operations: listOperations,
            };

            try {
                const endpoint =
                    this.action == "create" ? "" : `/${this.item_id}`;
                const reqType = this.action == "create" ? "post" : "put";
                const response = await axios[reqType](
                    `/api/budgets${endpoint}`,
                    data
                );

                await this.getBudgets();
                // console.log({ data });
                console.log(response.data);
                const msg =
                    this.action == "create" ? "registrado" : "actualizado";
                toast.fire({
                    icon: "success",
                    title: `Presupuesto ${msg}!`,
                });
                this.clearData();
                this.action = "get";
            } catch (error) {
                console.log(error);
                Swal.fire(
                    "Fallido!",
                    error?.response?.data?.message || "Se produjo un error",
                    "error"
                );
            } finally {
                this.saving = false;
            }
        },
        clearData() {
            if (this.listSucursal.length > 0)
                this.sucursal_name = this.listSucursal[0].name;
            if (this.listTypePayments.length > 0)
                this.payment_name = this.listTypePayments[0].name;
            this.monthVar = new Date().toISOString().slice(0, 7);
            for (let i in this.operationsFij) {
                this.operationsFij[i].amount = "";
                this.operationsFij[i].key = "";
                this.operationsFij[i].payment_type = "fijo";
                this.operationsFij[i].id = "";
            }
            if (this.listVariables.length > 0) {
                this.operationsVarb.length = 0;
                this.operationsVarb.push({
                    amount: "",
                    payment_type: "variable",
                    payment_name: this.listVariables[0].name,
                });
            }
        },
        async getBudgets() {
            const response = await axios.get(`/api/budgets`);
            this.items = response.data.data;
        },
        editBudget(id) {
            const item = this.items.find((b) => b.id == id);
            console.log("edit item", item);
            this.item_id = item.id;

            this.operationsFij = item.operations
                .filter((f) => f.payment_type == "fijo")
                .map((f) => ({
                    amount: f.amount,
                    payment_name: f.payment_name,
                    payment_type: f.payment_type,
                    key: `montoFijo_${f.payment_name}`,
                    id: f.id,
                }));

            if (this.operationsFij.length < this.listFijos.length) {
                for (
                    let i = this.operationsFij.length;
                    i < this.listFijos.length;
                    i++
                ) {
                    this.operationsFij.push({
                        amount: "",
                        payment_name: this.listFijos[i].name,
                        payment_type: "fijo",
                        key: `montoFijo_${this.listFijos[i].id}`,
                    });
                }
            }

            this.operationsVarb = item.operations
                .filter((f) => f.payment_type == "variable")
                .map((f) => ({
                    amount: f.amount,
                    payment_name: f.payment_name,
                    payment_type: f.payment_type,
                    id: f.id,
                }));
            /* if (
                (this.listSucursal.length > 0 &&
                !this.listSucursal.find(
                    (s) => s.id == item.operations[0]?.sucursal_name
                    ) && item.operations[0]?.sucursal_name
                ) || item.operations[0]?.sucursal_name == null
            ) {
            } */
            this.sucursal_name = item.operations[0]?.sucursal_name || "";
            this.monthVar = item.month;
            this.action = "edit";
        },
        async deleteBudget(id) {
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
                        await axios.delete(`/api/budgets/${id}`);
                        Swal.fire(
                            "Deleted!",
                            "Se eliminó correctamente.",
                            "success"
                        );
                        await this.getBudgets();
                    }
                })
                .catch((err) => {
                    console.error(err);
                    Swal.fire("Failed!", "There was something wrong", "error");
                });
        },
        async showOperations(id) {
            const response = await axios.get(`/api/budgets/${id}`);
            const operations = response.data.data;
            console.log({ operations });
            this.itemsOpr = operations;
            const myModal = new Modal(
                document.getElementById("operationsModal"),
                {
                    keyboard: false,
                }
            );
            myModal.toggle();
        },
        downloadExcel(id) {
            console.log("budget_id", id);
            window.location = `budget/download/${id}`;
        },
        changeAction() {
            if (this.action != "get") {
                this.item_id = "";
                this.clearData();
            }
            this.action = this.action == "get" ? "create" : "get";
        },
    },
    watch: {
        action(newValue) {
            this.textAction = newValue == "get" ? "Registrar" : "Regresar";
        },
    },
};
</script>
<template>
    <div class="row mb-3">
        <div class="ms-auto">
            <button class="btn btn-primary" @click="changeAction">
                {{ textAction }}
            </button>
        </div>
    </div>
    <template v-if="action !== 'get'">
        <div class="mb-3">
            <h2>Registrar Presupuesto</h2>
        </div>
        <form @submit.prevent="saveBudget">
            <div class="row g-3 mb-5">
                <div class="col-md-4">
                    <label for="sucursal" class="form-label">Sucursal</label>
                    <select
                        id="sucursal"
                        v-model="sucursal_name"
                        class="form-control"
                    >
                        <option v-for="suc in listSucursal" :value="suc.name">
                            {{ suc.name }}
                        </option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="fecha" class="form-label">Mes</label>
                    <input
                        id="fecha"
                        type="month"
                        class="form-control"
                        v-model="monthVar"
                    />
                </div>
            </div>
            <div class="mb-3">
                <h4>Gastos Fijos</h4>
            </div>
            <div class="row g-3 mb-5">
                <div
                    class="col-md-3"
                    v-for="(fj, index) in listFijos"
                    :key="fj"
                >
                    <label :for="'montoFijo_' + fj.id" class="form-label">{{
                        fj.name
                    }}</label>
                    <input
                        :id="'montoFijo_' + fj.id"
                        v-model="operationsFij[index].amount"
                        type="number"
                        class="form-control"
                        required
                    />
                </div>
            </div>
            <div class="mb-3 d-flex justify-content-between">
                <h4>Gastos Variables</h4>
                <button class="btn btn-info text-white" @click="addVariable">
                    Agregar
                </button>
            </div>
            <div
                class="row g-3 mb-3"
                v-for="(item, index) in operationsVarb"
                :key="item"
                :id="index"
            >
                <div class="col-md-4">
                    <label :for="'montoVarb_' + index" class="form-label"
                        >Monto</label
                    >
                    <input
                        :id="'montoVarb_' + index"
                        v-model="item.amount"
                        type="number"
                        class="form-control"
                    />
                </div>
                <div class="col-md-6">
                    <label :for="'list_varb_' + index" class="form-label"
                        >Lista de gastos variables</label
                    >
                    <select
                        :id="'list_varb_' + index"
                        class="form-control"
                        v-model="item.payment_name"
                    >
                        <option v-for="vrb in listVariables" :value="vrb.name">
                            {{ vrb.name }}
                        </option>
                    </select>
                </div>
                <div class="col-md-2 d-flex justify-content-end">
                    <button
                        class="btn btn-danger align-self-end"
                        @click="deleteVariable(index)"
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
    </template>
    <CustomTable
        v-else-if="action == 'get'"
        :columns="cols"
        :items="items"
        :editData="() => console.log('Editar')"
        :deleteData="() => console.log('Eliminar')"
        :buttons="buttons"
    ></CustomTable>

    <div
        class="modal fade"
        id="operationsModal"
        tabindex="-1"
        aria-labelledby="exampleModalLabel"
        aria-hidden="true"
    >
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Detalle</h5>
                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>
                </div>
                <div class="modal-body">
                    <CustomTable
                        :columns="colsOpr"
                        :items="itemsOpr"
                        :actions="false"
                    ></CustomTable>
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
</template>
