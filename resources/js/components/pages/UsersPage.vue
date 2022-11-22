<script>
import EditorPrimary from "../partials/EditorPrimary.vue";
export default {
    components: {
        EditorPrimary,
    },
    mounted() {
        this.$watch(
            () => this.$refs.editorComponent.action,
            (val) => {
                if (val === "create") this.user.type = "member";
            }
        );
    },
    data() {
        return {
            user: { id: "", name: "", email: "", password: "", type: "" },
            types: [
                { key: "member", name: "Miembro" },
                { key: "admin", name: "Administrador" },
            ],
            users: [],
            cols: [
                { title: "#", key: "id" },
                { title: "Nombre", key: "name" },
                { title: "Email", key: "email" },
                { title: "Tipo", key: "type" },
            ],
            formCols: [
                {
                    name: "name",
                    title: "Nombre",
                    type: "text",
                },
                {
                    name: "email",
                    title: "Email",
                    type: "text",
                },
            ],
        };
    },
    methods: {
        generatePass() {
            const password =
                Math.random().toString(36).slice(2) +
                Math.random().toString(36).toUpperCase().slice(2);
            this.user.password = password;
        },
    },
};
</script>
<template>
    <EditorPrimary
        :columns="cols"
        :formColumns="formCols"
        v-model:_item="user"
        v-model:_items="users"
        :title="'User'"
        :dbtable="'users'"
        :methodUpdate="'put'"
        ref="editorComponent"
    >
        <template #formend>
            <div class="mb-3">
                <label for="password" class="form-label">{{
                    $refs.editorComponent.action === "create"
                        ? "Contraseña"
                        : "Nueva Contraseña"
                }}</label>
                <div class="row g-3">
                    <div class="col-md-10">
                        <input
                            id="password"
                            type="text"
                            class="form-control"
                            v-model="user.password"
                        />
                    </div>
                    <div class="col-md-2">
                        <button
                            class="btn btn-sm btn-info text-white"
                            type="button"
                            @click="generatePass"
                        >
                            Generar Contraseña
                        </button>
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label for="type" class="form-label">Seleccionar Rol</label>
                <select id="type" class="form-control" v-model="user.type">
                    <template v-for="opt in this.types" :key="opt">
                        <option :value="opt.key">
                            {{ opt.name }}
                        </option>
                    </template>
                </select>
            </div>
        </template>
    </EditorPrimary>
</template>
