<script>
import EditorPrimary from "../partials/EditorPrimary.vue";
export default {
    components: {
        EditorPrimary,
    },
    mounted() {},
    data() {
        return {
            payment: { id: "", name: "", type: "" },
            payments: [],
            types: [
                { id: "fijo", name: "Fijo" },
                { id: "variable", name: "Variable" },
            ],
            cols: [
                { title: "#", key: "id" },
                { title: "Descripción", key: "name" },
                { title: "Tipo", key: "type", uppercase: true },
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
        v-model:_item="payment"
        v-model:_items="payments"
        :title="'Lista de Pagos'"
        :dbtable="'payment-list'"
        :methodUpdate="'put'"
        ref="editorComponent"
    >
        <template #formend>
            <div class="mb-3">
                <label for="type" class="form-label">Seleccionar Tipo</label>
                <select
                    id="type"
                    v-model="payment.type"
                    class="form-control"
                    required
                >
                    <template v-for="opt in types" :key="opt.id">
                        <option :value="opt.id">
                            {{ opt.name }}
                        </option>
                    </template>
                </select>
            </div>
        </template>
    </EditorPrimary>
</template>
