export default function profilePhoto() {
    return {
        preview: '',
        error: '',
        saving: false,

        select(input) {
            const [file] = input.files;
            this.clearPreview();
            this.error = '';

            if (!file) return;

            if (file.size > 2 * 1024 * 1024) {
                this.error = 'La photo doit peser au maximum 2 Mo.';
                input.value = '';
                return;
            }

            this.preview = URL.createObjectURL(file);
            this.$nextTick(() => this.$refs.save.focus());
        },

        reset() {
            this.$refs.input.value = '';
            this.clearPreview();
            this.error = '';
            this.$nextTick(() => this.$refs.input.focus());
        },

        clearPreview() {
            if (this.preview) URL.revokeObjectURL(this.preview);
            this.preview = '';
        },

        destroy() {
            this.clearPreview();
        },
    };
}
