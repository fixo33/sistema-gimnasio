<script>
import CustomTable from "./Table.vue";
import CustomForm from "./CustomForm.vue";

export default {
    components: {
        CustomTable,
        CustomForm,
    },
    mounted() {
        this.getItems();
    },
    props: {
        columns: Array,
        formColumns: Array,
        _item: Object,
        _items: Array,
        title: String,
        dbtable: String,
        editData: Function,
        deleteData: Function,
        methodUpdate: { type: String, default: "post" },
    },
    emits: ["update:_item", "update:_items"],
    data() {
        return {
            action: "get",
            textAction: "Crear",
            item: this._item,
            newItem: this._item,
            items: this._items,
            cols: this.columns,
            formCols: this.formColumns,
            response: {},
        };
    },
    methods: {
        async getItems() {
            const response = await axios.get(`/api/${this.dbtable}`);
            this.response = response.data;
            // this.items = response.data[this.dbtable];
            this.$emit("update:_items", response.data.data);
        },
        async editItem(obj) {
            this.action = "edit";
            Object.assign(this.item, obj);
            if (typeof this.item.image !== "undefined") this.item.image = null;
            if (typeof this.item.cv !== "undefined") this.item.cv = null;
            if (typeof this.item.icon !== "undefined") this.item.icon = null;
            this.$emit("update:_item", this.item);
        },
        async saveItem() {
            const formData = new FormData();
            const payload = {};

            for (const mykey of Object.keys(this._item)) {
                if (
                    this._item[mykey] &&
                    !["id", "user_id", "created_at", "updated_at"].includes(
                        mykey
                    )
                ) {
                    formData.append(mykey, this._item[mykey]);
                    payload[mykey] = this._item[mykey];
                }
            }

            let msg, response;
            try {
                if (this.action == "create") {
                    response = await axios.post(
                        `/api/${this.dbtable}`,
                        formData
                    );
                    msg = "created";
                } else if (this.action == "edit") {
                    const headers = {
                        headers: { "Content-Type": "multipart/form-data" },
                    };
                    if (this.methodUpdate == "post") {
                        response = await axios.post(
                            `/api/${this.dbtable}/update/${this._item.id}`,
                            formData,
                            headers
                        );
                    } else {
                        response = await axios.put(
                            `/api/${this.dbtable}/${this._item.id}`,
                            payload
                        );
                    }
                    msg = "updated";
                }

                for (const mykey of Object.keys(this._item)) {
                    this.item[mykey] = null;
                }
                this.$emit("update:_item", this.item);

                await this.getItems();
                this.action = "get";

                toast.fire({
                    icon: "success",
                    title: `${this.title} ${msg} successfully`,
                });
            } catch (err) {
                console.log("error", err);

                Swal.fire(
                    "Failed!",
                    err?.response?.data?.message || "There was something wrong",
                    "error"
                );
            }
        },
        async deleteItem(id) {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!",
            })
                .then(async (result) => {
                    if (result.value) {
                        await axios.delete(`/api/${this.dbtable}/${id}`);
                        this.getItems();
                        Swal.fire(
                            "Deleted!",
                            "Your file has been deleted.",
                            "success"
                        );
                    }
                })
                .catch(() => {
                    Swal.fire("Failed!", "There was something wrong", "error");
                });
        },
        changeAction() {
            for (const mykey of Object.keys(this._item)) {
                this.item[mykey] = null;
            }
            this.$emit("update:_item", this.item);
            this.action = this.action == "get" ? "create" : "get";
        },
    },
    watch: {
        action(newValue) {
            this.textAction = newValue == "get" ? "Crear" : "Regresar";
        },
        _item(newValue) {
            Object.assign(this.item, newValue);
            this.$emit("update:_item", newValue);
        },
    },
};
</script>
<template>
    <div class="row mb-3">
        <div class="ms-auto">
            <button @click="changeAction" class="btn btn-primary">
                {{ textAction }}
            </button>
        </div>
    </div>
    <CustomTable
        v-if="action == 'get'"
        :columns="cols"
        :items="_items"
        :editData="editItem"
        :deleteData="deleteItem"
    />
    <CustomForm
        v-if="action == 'create' || action == 'edit'"
        v-model="_item"
        :columns="formCols"
        :saveData="saveItem"
    >
        <template #start>
            <slot name="formstart"></slot>
        </template>

        <template #end>
            <slot name="formend"></slot>
        </template>
    </CustomForm>
    <slot></slot>
</template>
