<script>
import SearchFormat from "../partials/SearchFormat.vue";

export default {
    components: { SearchFormat },
    data() {
        return {
            fechaInicial: "",
            fechaFinal: "",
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
    <SearchFormat
        v-model:fecha-inicial="fechaInicial"
        v-model:fecha-final="fechaFinal"
        v-model:sucursal-selected="sucursalSelected"
    />

    <div class="mt-5 mb-3">
        <button class="btn btn-primary" @click="generateReport">Generar</button>
    </div>
</template>
