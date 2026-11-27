export default function documentFilters(options, filters, labelCounts, totals) {
    return {
        options,
        labelCounts,
        totals,
        selected: Object.fromEntries(Object.keys(options).map(category => [category, (filters[category] ?? []).map(String)])),
        pending: null,
        loading: false,
        error: '',

        get active() {
            return Object.entries(this.selected).flatMap(([category, ids]) => ids.map(id => ({
                key: category + '-' + id,
                category,
                id,
                name: this.options[category].find(option => String(option.id) === id)?.name ?? id,
            })));
        },

        remove(filter) {
            this.selected[filter.category] = this.selected[filter.category].filter(id => id !== filter.id);
            this.apply();
        },

        async apply() {
            const { form, results, tabs } = this.$refs;
            const params = new URLSearchParams();
            const search = form.elements.namedItem('search').value.trim();
            if (search) params.set('search', search);

            for (const [category, values] of Object.entries(this.selected)) {
                for (const id of values) params.append(`labels[${category}][]`, id);
            }

            const url = new URL(form.action);
            url.search = params.toString();
            this.pending?.abort();
            const pending = new AbortController();
            this.pending = pending;
            this.loading = true;
            this.error = '';

            try {
                const response = await fetch(url, {
                    signal: pending.signal,
                    headers: { 'X-Document-Results': '1', Accept: 'application/json' },
                });
                if (response.redirected || response.status === 401) {
                    window.location.assign(url);
                    return;
                }
                if (!response.ok) throw new Error('Unable to load documents');

                const { html, labelCounts, totals } = await response.json();
                if (pending.signal.aborted) return;

                results.innerHTML = html;
                this.labelCounts = labelCounts;
                this.totals = totals;
                window.history.replaceState(window.history.state, '', url);
                for (const tab of tabs.querySelectorAll('a')) {
                    const link = new URL(tab.href);
                    link.search = url.search;
                    tab.href = link.href;
                }
            } catch {
                if (!pending.signal.aborted) this.error = 'Impossible d’actualiser les résultats. Réessaie avec Rechercher.';
            } finally {
                if (this.pending === pending) this.loading = false;
            }
        },
    };
}
