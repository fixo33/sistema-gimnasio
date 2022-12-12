<script>
import axios from "axios";
import FileUpload from "../partials/FileUpload.vue";

export default {
    data() {
        return {
            saving: false,
            turno: "matutino",
            fecha: new Date().toISOString().slice(0, 10),
            sucursal_id: "",
            listSucursal: [],
            listEgresosDescription: [],
            baseExpend: {
                amount: "",
                description_id: "",
                general_description: "",
                file: null,
            },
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
        };
    },
    async mounted() {
        this.getSucursales();
        await this.getListEgresos();
        this.init();
        this.notice();
    },
    methods: {
        init() {
            const base = Object.assign({}, { ...this.baseExpend });
            if (this.listEgresosDescription.length > 0)
                base.description_id = this.listEgresosDescription[0].id;
            this.listExpend.push(base);
        },
        addExpend() {
            // console.log(this.listExpend.length);
            const base = Object.assign({}, this.baseExpend);
            if (this.listEgresosDescription.length > 0)
                base.description_id = this.listEgresosDescription[0].id;
            this.listExpend.push(base);
            console.log(this.listExpend);
        },
        deleteExpend(id) {
            this.listExpend.splice(id, 1);
        },
        async getSucursales() {
            // listSucursal
            const response = await axios.get(`/api/sucursales`);
            this.response = response.data;
            this.listSucursal = response.data.data;
            this.sucursal_id = this.listSucursal[0].id;
        },
        async getListEgresos() {
            const response = await axios.get(`/api/expenses`);
            this.response = response.data;
            this.listEgresosDescription = response.data.data.sort((a, b) =>
                a.name > b.name ? 1 : -1
            );
        },
        async saveFiles(transactions) {
            for (let i in transactions) {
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
                        expense_id: item.description_id,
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
                    const res = await axios.post("/api/boxcuts/register", data);
                    // console.log({ data });
                    // console.log(response.data);
                    console.log(res);
                    await this.saveFiles(res.data.transactions);

                    toast.fire({
                        icon: "success",
                        title: `Corte de caja registrado!`,
                    });
                    this.clearData();
                }
            } catch (error) {
                console.log(error);
                Swal.fire("Fallido!", "Se produjo un error", "error");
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
                    list += `<li class='list-group-item list-group-item-warning d-flex justify-content-between'><span><strong>${r.payment}</strong> - ${r.sucursal}</span>  <span>$${r.amount}</span></li>`;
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
    },
    components: { FileUpload },
};
</script>
<template>
    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <label for="sucursal" class="form-label">Sucursal</label>
            <select id="sucursal" v-model="sucursal_id" class="form-control">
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
                :id="'list_egresos_' + index"
                class="form-control"
                v-model="item.description_id"
            >
                <option v-for="eg in listEgresosDescription" :value="eg.id">
                    {{ eg.name }}
                </option>
            </select>
        </div>
        <div class="col-md-4">
            <label :for="'description_egreso_' + index" class="form-label"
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
        <button class="btn btn-primary" @click="saveCut">
            <template v-if="saving"
                ><i class="spinner-border spinner-border-sm me-2"></i
                >Guardando...
            </template>
            <template v-else>Guardar</template>
        </button>
    </div>
</template>
