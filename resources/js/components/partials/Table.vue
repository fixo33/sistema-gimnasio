<script>
export default {
    data() {
        return {
            _buttons: [],
        };
    },
    props: {
        columns: Array,
        items: Array,
        editData: Function,
        deleteData: Function,
        actions: { type: Boolean, default: true },
        buttons: { type: Array, default: [] },
    },
    mounted() {
        if (this.actions && !this.buttons.length) {
            this._buttons = [
                {
                    name: "Editar",
                    key: null,
                    id: null,
                    fun: this.editData,
                    icon: "fa fa-pen me-1",
                    class: "btn-primary me-1",
                },
                {
                    name: "Eliminar",
                    key: "id",
                    id: null,
                    fun: this.deleteData,
                    icon: "fa fa-trash me-1",
                    class: "btn-danger",
                },
            ];
        } else this._buttons = this.buttons;
    },
    methods: {
        capitalizeFLetter(value) {
            const string = value;
            return string[0].toUpperCase() + string.slice(1);
        },
    },
};
</script>
<template>
    <table class="table table-striped border table-hover">
        <thead>
            <tr role="row">
                <th v-for="header in columns" :key="header">
                    {{ header.title }}
                </th>
                <th v-if="actions" width="200" class="text-center">Acción</th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="item in items" :key="item">
                <td v-for="h in columns" :key="h">
                    <img
                        :src="item[h.key]"
                        width="50"
                        v-if="h.type == 'image'"
                    />
                    <template v-else>
                        {{
                            typeof h.uppercase !== "undefined" && h.uppercase
                                ? capitalizeFLetter(item[h.key])
                                : item[h.key]
                        }}
                    </template>
                </td>
                <td v-if="actions" class="d-flex justify-content-center">
                    <!-- <button
                        type="button"
                        @click="editData(item)"
                        class="btn btn-sm btn-primary me-1"
                    >
                        <i class="fa fa-pen"></i>Editar
                    </button>
                    <button
                        type="button"
                        @click="deleteData(item.id)"
                        class="btn btn-sm btn-danger"
                    >
                        <i class="fa fa-trash"></i>Eliminar
                    </button> -->
                    <button
                        v-for="bt in _buttons"
                        type="button"
                        @click="bt.fun(bt.key ? item[bt.key] : item)"
                        :class="`btn btn-sm ${bt.class}`"
                    >
                        <i :class="bt.icon"></i>{{ bt.name }}
                    </button>
                </td>
            </tr>
        </tbody>
    </table>
</template>
