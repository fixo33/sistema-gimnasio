<script>
import EditorPrimary from "../partials/EditorPrimary.vue";
export default {
    components: {
        EditorPrimary,
    },
    mounted() {
        this.getSucursales();
        this.getPaymentList();
        this.$watch(
            () => this.$refs.ecm.action,
            (val) => (val === "create" ? this.setSelects() : false)
        );
    },
    data() {
        return {
            paymentRecord: {
                id: null,
                payment_list_id: null,
                day: 1,
                amount: 0,
                sucursal_id: null,
            },
            paymentRecords: [],
            paymentList: [],
            sucursales: [],
            cols: [
                { title: "#", key: "id" },
                { title: "Pago Fijo", key: "payment_name" },
                { title: "Monto", key: "amount" },
                { title: "Día del mes", key: "day" },
                { title: "Sucursal", key: "sucursal_name" },
            ],
            formCols: [
                {
                    name: "day",
                    title: "Día del mes(1 - 31)",
                    type: "number",
                },
                {
                    name: "amount",
                    title: "Monto",
                    type: "number",
                },
            ],
        };
    },
    methods: {
        async getSucursales() {
            const response = await axios.get(`/api/sucursales`);
            const { data } = response.data;
            this.sucursales = data;
        },
        async getPaymentList() {
            const response = await axios.get(`/api/payment-list`);
            const { data } = response.data;
            this.paymentList = data.filter((e) => e.type == "fijo");
        },
        setSelects() {
            this.paymentRecord.payment_list_id =
                this.paymentList[0]?.id || null;
            this.paymentRecord.sucursal_id = this.sucursales[0]?.id || null;
        },
    },
    watch: {
        "paymentRecord.payment_list_id"(newValue) {
            this.$refs.ecm.item.payment_list_id = newValue;
        },
        "paymentRecord.sucursal_id"(newValue) {
            this.$refs.ecm.item.sucursal_id = newValue;
        },
        "paymentRecord.day"(newValue, oldValue) {
            const numberDay = parseInt(newValue);
            this.paymentRecord.day =
                (!numberDay && numberDay !== 0) ||
                (numberDay > 0 && numberDay < 32)
                    ? numberDay
                    : oldValue;
        },
    },
};
</script>
<template>
    <EditorPrimary
        :columns="cols"
        v-model:_item="paymentRecord"
        v-model:_items="paymentRecords"
        :formColumns="formCols"
        :title="'Registro de Pagos'"
        :dbtable="'payment-record'"
        :methodUpdate="'put'"
        ref="ecm"
    >
        <template #formend>
            <div class="mb-3">
                <label for="list" class="form-label">Pago Fijo</label>
                <select
                    id="list"
                    v-model="paymentRecord.payment_list_id"
                    class="form-control"
                    required
                >
                    <template v-for="opt in paymentList" :key="opt.id">
                        <option :value="opt.id">
                            {{ opt.name }}
                        </option>
                    </template>
                </select>
            </div>
            <div class="mb-3">
                <label for="list" class="form-label">Surcursal</label>
                <select
                    id="list"
                    v-model="paymentRecord.sucursal_id"
                    class="form-control"
                    required
                >
                    <template v-for="opt in sucursales" :key="opt.id">
                        <option :value="opt.id">
                            {{ opt.name }}
                        </option>
                    </template>
                </select>
            </div>
        </template>
    </EditorPrimary>
</template>
