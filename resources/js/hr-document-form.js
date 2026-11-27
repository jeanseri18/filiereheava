export default function hrDocumentForm() {
    return {
        subcategories: [],
        selected: '',
        loading: false,
        categoryError: '',
        request: null,
        fileUrl: '',
        fileName: '',
        canPreview: false,

        init() {
            this.load(this.$refs.category.value, this.$root.dataset.subcategory);
        },

        async load(category, selected = '') {
            this.request?.abort();
            this.subcategories = [];
            this.selected = '';
            this.categoryError = '';
            this.loading = Boolean(category);
            if (!category) return;

            const request = new AbortController();
            this.request = request;
            try {
                const response = await fetch(this.$root.dataset.categoryUrl + '/' + encodeURIComponent(category), {
                    headers: { Accept: 'application/json' },
                    signal: request.signal,
                });
                if (!response.ok) throw new Error('Unable to load subcategories');

                const categories = await response.json();
                if (this.request !== request || request.signal.aborted) return;
                this.subcategories = categories;
                await this.$nextTick();
                if (this.request === request && !request.signal.aborted) this.selected = String(selected || '');
            } catch {
                if (!request.signal.aborted) this.categoryError = 'Impossible de charger les sous-catégories. Réessayez en changeant de catégorie.';
            } finally {
                if (this.request === request && !request.signal.aborted) this.loading = false;
            }
        },

        selectFile(file) {
            if (this.fileUrl) URL.revokeObjectURL(this.fileUrl);
            this.fileName = file?.name ?? '';
            this.fileUrl = file ? URL.createObjectURL(file) : '';
            this.canPreview = /^(image\/(png|jpeg|gif|webp)|application\/pdf)$/.test(file?.type ?? '');
        },

        destroy() {
            this.request?.abort();
            if (this.fileUrl) URL.revokeObjectURL(this.fileUrl);
        },
    };
}
