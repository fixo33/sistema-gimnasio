<script>
import EditorPrimary from "../partials/EditorPrimary.vue";
export default {
    components: {
        EditorPrimary,
    },
    data() {
        return {
            expense: { id: "", name: "" },
            expenses: [],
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
        v-model:_item="expense"
        v-model:_items="expenses"
        :title="'Expense'"
        :dbtable="'expenses'"
        :methodUpdate="'put'"
    ></EditorPrimary>
</template>
