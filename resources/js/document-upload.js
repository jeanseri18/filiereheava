export default function documentUpload(limit) {
    return {
        files: [],
        error: '',
        canAccumulate: typeof DataTransfer === 'function',

        select(input) {
            const selected = Array.from(input.files);
            this.updateFiles(input, this.canAccumulate ? [...this.files, ...selected] : selected);
        },

        remove(index) {
            this.updateFiles(this.$refs.input, this.files.filter((_, position) => position !== index));
        },

        updateFiles(input, files) {
            if (this.canAccumulate) {
                const transfer = new DataTransfer();
                for (const file of files) transfer.items.add(file);
                input.files = transfer.files;
            }

            this.files = files;
            this.error = files.length > limit ? `Tu peux envoyer jusqu’à ${limit} fichiers à la fois.` : '';
            input.setCustomValidity(this.error);
        },
    };
}
