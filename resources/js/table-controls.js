import { exportRows } from './table-export.js';

const collator = new Intl.Collator('fr', { numeric: true, sensitivity: 'base' });
const cellText = (cell) => (cell?.textContent ?? '').trim().replace(/\s+/g, ' ');
const searchable = (text) => text.toLocaleLowerCase('fr').normalize('NFD').replace(/\p{Diacritic}/gu, '');

export default function tableControls() {
    return {
        query: '',
        page: 1,
        pageSize: 10,
        rows: [],
        columns: [],
        sortColumn: -1,
        descending: false,
        feedback: '',
        emptyCell: null,

        init() {
            const table = this.$refs.tableWrap.querySelector('table');
            const header = table.tHead.rows[0];
            const body = table.tBodies[0];
            this.pageSize = Number(this.$el.dataset.pageSize);
            this.rows = Array.from(body.rows).filter((row) => row.cells.length === header.cells.length);

            this.columns = Array.from(header.cells).map((cell, index) => {
                const label = cellText(cell) || 'Colonne ' + (index + 1);
                const isAction = /^(actions?|options)$/i.test(label);
                if (!isAction) {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'cursor-pointer text-left hover:underline focus-visible:outline-white';
                    button.textContent = label;
                    button.addEventListener('click', () => {
                        this.descending = this.sortColumn === index && !this.descending;
                        this.sortColumn = index;
                        this.page = 1;
                    });
                    cell.replaceChildren(button);
                }
                cell.scope = 'col';
                return { cell, label, isAction, visible: true };
            });

            const previousEmpty = Array.from(body.rows).find((row) => !this.rows.includes(row));
            this.emptyCell = previousEmpty?.cells[0] ?? body.insertRow().insertCell();
            this.emptyCell.classList.add('text-center', 'text-slate-500');
            this.$watch('query', () => this.refresh());
            this.$watch('page', () => this.refresh());
            this.$watch('sortColumn', () => this.refresh());
            this.$watch('descending', () => this.refresh());
            this.$watch('columns', () => this.refresh());
            this.refresh();
        },

        get visibleColumns() {
            return this.columns.filter((column) => column.visible).length;
        },

        get visibleRows() {
            const query = searchable(this.query.trim());
            const rows = this.rows.filter((row) => !query || Array.from(row.cells).some((cell, index) =>
                this.columns[index].visible && !this.columns[index].isAction && searchable(cellText(cell)).includes(query),
            ));
            if (this.sortColumn < 0) return rows;

            return rows.sort((left, right) => {
                const result = collator.compare(cellText(left.cells[this.sortColumn]), cellText(right.cells[this.sortColumn]));
                return this.descending ? -result : result;
            });
        },

        get lastPage() {
            return this.pageSize ? Math.max(1, Math.ceil(this.visibleRows.length / this.pageSize)) : 1;
        },

        get summary() {
            const count = this.visibleRows.length;
            if (!count) return 'Aucun résultat';
            if (!this.pageSize) return count + (count === 1 ? ' résultat affiché' : ' résultats affichés');

            const first = (this.page - 1) * this.pageSize + 1;
            const last = Math.min(first + this.pageSize - 1, count);
            return first + '–' + last + ' sur ' + count;
        },

        refresh() {
            if (this.page > this.lastPage) this.page = this.lastPage;

            const rows = this.visibleRows;
            const offset = this.pageSize * (this.page - 1);
            const pageRows = this.pageSize ? rows.slice(offset, offset + this.pageSize) : rows;
            for (const [index, column] of this.columns.entries()) {
                column.cell.hidden = !column.visible;
                column.cell.setAttribute('aria-sort', index === this.sortColumn
                    ? this.descending ? 'descending' : 'ascending'
                    : 'none');
            }
            for (const row of this.rows) {
                row.hidden = true;
                for (const [index, cell] of Array.from(row.cells).entries()) {
                    cell.hidden = !this.columns[index].visible;
                }
            }
            for (const row of pageRows) {
                row.hidden = false;
                this.emptyCell.parentElement.before(row);
            }
            this.emptyCell.colSpan = this.visibleColumns;
            this.emptyCell.textContent = this.query.trim() ? 'Aucun résultat pour cette recherche.' : 'Aucun élément à afficher.';
            this.emptyCell.parentElement.hidden = rows.length > 0;
        },

        async exportTable(format) {
            const fields = this.columns.map((column, index) => ({ ...column, index }))
                .filter((column) => column.visible && !column.isAction);
            if (!fields.length || !this.visibleRows.length) {
                this.feedback = 'Aucune donnée à exporter.';
                return;
            }

            const rows = [
                fields.map((column) => column.label),
                ...this.visibleRows.map((row) => fields.map((column) => cellText(row.cells[column.index]))),
            ];
            try {
                this.feedback = await exportRows(format, rows, document.querySelector('main h1, main h2')?.textContent.trim() || 'Archivage FPH-CI');
            } catch {
                this.feedback = 'L’export a échoué. Réessayez ou choisissez un autre format.';
            }
        },
    };
}
