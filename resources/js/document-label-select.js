export default function documentLabelSelect(options, initialValue, storeUrl) {
    return {
        options,
        value: String(initialValue ?? ''),
        open: false,
        query: '',
        adding: false,
        name: '',
        saving: false,
        error: '',
        storeUrl,

        get selection() {
            return this.options.find(option => String(option.id) === this.value);
        },

        get matches() {
            const query = this.query.trim().toLocaleLowerCase('fr');
            return this.options.filter(option => option.name.toLocaleLowerCase('fr').includes(query));
        },

        toggle() {
            if (this.open) {
                this.close();
                return;
            }

            this.query = '';
            this.open = true;
            this.$nextTick(() => this.$refs.search.focus());
        },

        close(focus = false) {
            this.open = false;
            this.adding = false;
            this.error = '';
            if (focus) this.$refs.trigger.focus();
        },

        select(value) {
            this.value = String(value);
            this.close(true);
        },

        startAdd() {
            this.name = this.query.trim();
            this.error = '';
            this.adding = true;
            this.$nextTick(() => this.$refs.newName.focus());
        },

        async createValue() {
            if (!this.storeUrl || this.saving) return;
            const name = this.name.trim();
            if (!name) {
                this.error = 'Saisissez une valeur.';
                return;
            }

            this.saving = true;
            this.error = '';
            try {
                const response = await fetch(this.storeUrl, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ name }),
                });
                const payload = await response.json();
                if (!response.ok) {
                    this.error = payload.errors?.name?.[0] ?? 'Impossible d’ajouter cette valeur.';
                    return;
                }

                this.options.push(payload);
                this.select(payload.id);
            } catch {
                this.error = 'Impossible d’ajouter cette valeur. Réessayez.';
            } finally {
                this.saving = false;
            }
        },
    };
}
