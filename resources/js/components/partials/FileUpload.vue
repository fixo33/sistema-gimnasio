<script>
export default {
    props: { loading: { tye: String, default: false }, modelValue: Object },
    emits: ["update:modelValue"],
    data() {
        return {
            filePreview: null,
            selectedFile: null,
        };
    },
    mounted() {
        this.selectedFile = this.modelValue;
    },
    methods: {
        addFile(e) {
            e.preventDefault();
            this.$refs.fileInput.click();
        },
        deleteFile(e) {
            e.preventDefault();
            this.$refs.fileInput.value = "";
            this.selectedFile = null;
            this.$emit("update:modelValue", this.selectedFile);
        },
        onFileChanged(e) {
            const appFile = e.target.files;
            if (
                appFile &&
                appFile[0] /*&& appFile[0].type.includes("image")*/
            ) {
                this.selectedFile = appFile[0];
                console.log(this.selectedFile.type);
                console.log(this.selectedFile);
                /*const reader = new FileReader();
                reader.onload = (i) => {
                    this.filePreview = i.target.result;
                };
                reader.readAsDataURL(this.selectedFile);*/
                // this.$emit("fileInput", this.selectedFile);
                this.$emit("update:modelValue", this.selectedFile);
            } else {
                console.log("Archivo no valido");
            }
        },
    },
};
</script>
<template>
    <div>
        <button
            class="btn btn-primary"
            data-bs-toggle="tooltip"
            data-bs-placement="top"
            title="Adjuntar Imagen/Pdf"
            v-if="!selectedFile"
            @click="addFile"
            type="button"
        >
            <i class="fa-solid fa-file-circle-plus"></i>
        </button>
        <button
            class="btn btn-danger"
            data-bs-toggle="tooltip"
            data-bs-placement="top"
            title="Desadjuntar Imagen/Pdf"
            v-else
            @click="deleteFile"
            type="button"
        >
            <i class="fa-solid fa-file-circle-minus"></i>
        </button>

        <input
            type="file"
            class="d-none"
            ref="fileInput"
            @change="onFileChanged"
        />
    </div>
</template>
