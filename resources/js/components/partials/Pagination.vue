<script>
export default {
    props: {
        data: Object,
        pagination: Function,
    },
    methods: {
        formatLabel(lbl) {
            let result = lbl;
            if (lbl.includes("Anterior")) result = "<hr/>";
            else if (lbl.includes("Siguiente")) result = ">";

            return result;
        },
        changePage(item) {
            if (item.url) {
                let numpage = item.url.split("page=");
                this.pagination(numpage[1]);
            }
        },
    },
};
</script>
<template>
    <nav aria-label="page navigation">
        <ul class="pagination">
            <template v-for="link in data.links">
                <li
                    class="page-item"
                    :class="{
                        active: data.current_page == parseInt(link.label),
                        disabled: !link.url,
                    }"
                >
                    <a
                        class="page-link"
                        href="#"
                        v-html="link.label"
                        @click.prevent="changePage(link)"
                    ></a>
                </li>
            </template>
        </ul>
    </nav>
</template>
