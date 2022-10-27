<script>
import Multiselect from "vue-multiselect";

export default {
    components: { Multiselect },
    data() {
        return {
            fechaInicial: "",
            fechaFinal: new Date().toISOString().slice(0, 10),
            sucursalSelected: null,
            optionsSucursal: [],
        };
    },
    async mounted() {
        this.getSucursales();
        const d = new Date();
        d.setDate(d.getDate() - 30);
        this.fechaInicial = d.toISOString().slice(0, 10);
    },
    methods: {
        async getSucursales() {
            const response = await axios.get(`/api/sucursales`);
            this.response = response.data;
            this.optionsSucursal = response.data.sucursales;
        },
        async generateReport() {
            if (!this.sucursalSelected || this.sucursalSelected.length === 0) {
                toast.fire({
                    icon: "error",
                    title: "Debe seleccionar al menos una sucursal",
                });
                return;
            }
            // const formData = new FormData();
            // formData.append("fecha_inicial", this.fechaInicial);
            // formData.append("fecha_final", this.fechaFinal);
            // formData.append(
            //     "sucursales",
            //     this.sucursalSelected.map((e) => e.id)
            // );

            const sucursales = this.sucursalSelected.map((e) => e.id).join(",");

            window.location = `report/download?fecha_inicial=${this.fechaInicial}&fecha_final=${this.fechaFinal}&sucursales=${sucursales}`;
            // try {
            //     const response = await axios.get(
            //         `report/download?fecha_inicial=${this.fechaInicial}&fecha_final=${this.fechaFinal}&sucursales=${sucursales}`
            //     );
            //     console.log(response.data);
            // } catch (error) {
            //     console.log(error);
            // }
        },
    },
};
</script>
<template>
    <div class="mb-3">
        <h2>Generar reporte</h2>
    </div>
    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <label for="fecha_inicial" class="form-label">Fecha inicial</label>
            <input
                id="fecha_inicial"
                type="date"
                class="form-control"
                v-model="fechaInicial"
                required
            />
        </div>
        <div class="col-md-4">
            <label for="fecha_final" class="form-label">Fecha final</label>
            <input
                id="fecha_final"
                type="date"
                class="form-control"
                v-model="fechaFinal"
                required
            />
        </div>
        <div class="col-md-4">
            <label class="typo__label">Seleccionar sucursales</label>
            <Multiselect
                v-model="sucursalSelected"
                :options="optionsSucursal"
                :multiple="true"
                track-by="name"
                label="name"
                placeholder="Elegir al menos una"
                required
            ></Multiselect>
        </div>
    </div>
    <div class="mt-5 mb-3">
        <button class="btn btn-primary" @click="generateReport">Generar</button>
    </div>
</template>
