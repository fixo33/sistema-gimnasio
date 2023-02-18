<script>
import axios from "axios";
import Multiselect from "vue-multiselect";
export default {
    components: { Multiselect },
    data() {
        return {
            optionsSucursal: [],
            optionsExpense: [],
        };
    },
    props: {
        "fecha-inicial": String,
        "fecha-final": String,
        "sucursal-selected": Array,
        "egreso-selected": Array,
        reqsuc: { type: Boolean, default: true },
    },

    emits: [
        "update:fecha-inicial",
        "update:fecha-final",
        "update:sucursal-selected",
        "update:egreso-selected",
    ],
    async mounted() {
        const d = new Date();
        d.setDate(d.getDate() - 30);
        // this.fechaInicial = d.toISOString().slice(0, 10);
        this.$emit("update:fecha-inicial", d.toISOString().slice(0, 10));
        this.$emit("update:fecha-final", new Date().toISOString().slice(0, 10));
        this.getSucursales();
        this.getEgresos();
    },
    methods: {
        async getSucursales() {
            const response = await axios.get(`/api/sucursales`);
            // this.response = response.data;
            this.optionsSucursal = response.data.data;
        },
        async getEgresos() {
            const response = await axios.get(`/api/expenses`);
            // this.response = response.data;
            this.optionsExpense = response.data.data;
        },
    },
    computed: {
        dateinit: {
            get() {
                return this.fechaInicial;
            },
            set(val) {
                this.$emit("update:fecha-inicial", val);
            },
        },
        datend: {
            get() {
                return this.fechaFinal;
            },
            set(val) {
                this.$emit("update:fecha-final", val);
            },
        },
        scselected: {
            get() {
                return this.sucursalSelected;
            },
            set(val) {
                this.$emit("update:sucursal-selected", val);
            },
        },
        egselected: {
            get() {
                return this.egresoSelected;
            },
            set(val) {
                this.$emit("update:egreso-selected", val);
            },
        },
    },
};
</script>
<template>
    <div class="row g-3 mb-5">
        <div class="col-md-2">
            <label for="fecha_inicial" class="form-label">Fecha inicial</label>
            <input
                id="fecha_inicial"
                type="date"
                class="form-control"
                v-model="dateinit"
                required
            />
        </div>
        <div class="col-md-2">
            <label for="fecha_final" class="form-label">Fecha final</label>
            <input
                id="fecha_final"
                type="date"
                class="form-control"
                v-model="datend"
                required
            />
        </div>
        <div class="col-md-4">
            <label class="typo__label">Seleccionar sucursales</label>
            <Multiselect
                v-model="scselected"
                :options="optionsSucursal"
                :multiple="true"
                track-by="name"
                label="name"
                placeholder="Elegir al menos una"
                :show-labels="false"
                required
            ></Multiselect>
        </div>
        <div class="col-md-4">
            <label class="typo__label">Seleccionar egresos</label>
            <Multiselect
                v-model="egselected"
                :options="optionsExpense"
                :multiple="true"
                track-by="name"
                label="name"
                placeholder="Elegir egreso(s)"
                :show-labels="false"
            ></Multiselect>
        </div>
    </div>
</template>
