<script>
import EditorPrimary from "../partials/EditorPrimary.vue";
export default {
    components: {
        EditorPrimary,
    },
    data() {
        return {
            sucursal: { id: "", name: "" },
            sucursales: [],
            cols: [
                { title: "#", key: "id" },
                { title: "Descripción", key: "name" },
            ],
            formCols: [
                {
                    name: "name",
                    title: "Descripción",
                    type: "text",
                },
            ],
        };
    },
};
</script>
<template>
    <EditorPrimary
        :columns="cols"
        :formColumns="formCols"
        v-model:_item="sucursal"
        v-model:_items="sucursales"
        :title="'Sucursales'"
        :dbtable="'sucursales'"
        :methodUpdate="'put'"
    ></EditorPrimary>
</template>
