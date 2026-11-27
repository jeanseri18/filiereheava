const normalizeName = (name) => name.toLocaleLowerCase('fr').normalize('NFD').replace(/\p{Diacritic}/gu, '').trim();

export default function groupMemberPicker() {
    return {
        options: [],
        selectedId: '',
        query: '',
        open: false,
        activeIndex: -1,
        ready: false,

        init() {
            const select = this.$el.querySelector('select[name="id_user"]');
            this.options = Array.from(select.options).filter(option => option.value).map(option => ({
                id: option.value,
                name: option.textContent.trim(),
                searchName: normalizeName(option.textContent),
            }));
            this.selectedId = select.value;
            this.query = this.options.find(option => option.id === this.selectedId)?.name ?? '';
            this.ready = true;
        },

        get matches() {
            const terms = this.selectedId ? [] : normalizeName(this.query).split(/\s+/).filter(Boolean);
            return this.options.filter(option => terms.every(term => option.searchName.includes(term)));
        },

        get activeOption() {
            return this.open ? this.matches[this.activeIndex] : null;
        },

        show() {
            if (this.open) return;

            const selectedIndex = this.matches.findIndex(option => option.id === this.selectedId);
            this.open = true;
            this.activeIndex = Math.max(selectedIndex, 0);
        },

        change(query) {
            this.selectedId = '';
            this.query = query;
            this.activeIndex = 0;
            this.open = true;
            this.$refs.options.scrollTop = 0;
        },

        close() {
            this.open = false;
            this.activeIndex = -1;
        },

        move(direction) {
            if (!this.open) {
                this.show();
                return;
            }

            this.activeIndex = Math.max(0, Math.min(this.activeIndex + direction, this.matches.length - 1));
            const option = this.activeOption;
            if (option) {
                this.$nextTick(() => document.getElementById('member-option-' + option.id)?.scrollIntoView({ block: 'nearest' }));
            }
        },

        choose(option) {
            if (!option) return;

            this.selectedId = option.id;
            this.query = option.name;
            this.$refs.search.focus();
            this.close();
        },

        clear() {
            this.change('');
            this.$refs.search.focus();
        },
    };
}
