const protectFormula = (value) => /^\s*[=+\-@]/.test(value) ? "'" + value : value;
const csvField = (value) => '"' + protectFormula(value).replaceAll('"', '""') + '"';
const xml = (value) => value.replace(/[\u0000-\u0008\u000B\u000C\u000E-\u001F]/g, '')
    .replaceAll('&', '&amp;').replaceAll('<', '&lt;').replaceAll('>', '&gt;');

function download(content, type, name) {
    const url = URL.createObjectURL(new Blob([content], { type }));
    const link = document.createElement('a');
    link.href = url;
    link.download = name;
    link.click();
    window.setTimeout(() => URL.revokeObjectURL(url), 1000);
}

async function exportExcel(rows) {
    const { strToU8, zipSync } = await import('fflate');
    const worksheet = rows.map((row) => '<row>' + row.map((value) =>
        '<c t="inlineStr"><is><t xml:space="preserve">' + xml(value) + '</t></is></c>',
    ).join('') + '</row>').join('');

    const entries = {
        '[Content_Types].xml': '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>',
        '_rels/.rels': '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>',
        'xl/workbook.xml': '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Export" sheetId="1" r:id="rId1"/></sheets></workbook>',
        'xl/_rels/workbook.xml.rels': '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/></Relationships>',
        'xl/worksheets/sheet1.xml': '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>' + worksheet + '</sheetData></worksheet>',
    };
    return zipSync(Object.fromEntries(Object.entries(entries).map(([name, value]) => [name, strToU8(value)])));
}

function printRows(rows, title) {
    const preview = window.open('', '_blank');
    if (!preview) throw new Error('Print window blocked');
    preview.opener = null;

    const doc = preview.document;
    doc.documentElement.lang = 'fr';
    doc.title = title;

    const style = doc.createElement('style');
    style.textContent = 'body{font:14px system-ui;margin:2rem;color:#0f172a}table{width:100%;border-collapse:collapse}th,td{border:1px solid #cbd5e1;padding:.5rem;text-align:left}th{background:#f1f5f9}@media print{body{margin:0}}';
    doc.head.append(style);
    const heading = doc.createElement('h1');
    heading.textContent = title;
    const table = doc.createElement('table');
    const header = table.createTHead().insertRow();
    for (const value of rows[0]) {
        const cell = doc.createElement('th');
        cell.scope = 'col';
        cell.textContent = value;
        header.append(cell);
    }
    const body = table.createTBody();
    for (const row of rows.slice(1)) {
        const element = body.insertRow();
        for (const value of row) element.insertCell().textContent = value;
    }
    doc.body.append(heading, table);
    preview.focus();
    preview.print();
}

export async function exportRows(format, rows, title) {
    if (format === 'copy') {
        await navigator.clipboard.writeText(rows.map((row) => row.map(protectFormula).join('\t')).join('\n'));
        return 'Tableau copié.';
    }
    if (format === 'print') {
        printRows(rows, title);
        return '';
    }

    const name = title.toLocaleLowerCase('fr').replace(/[^\p{L}\p{N}]+/gu, '-').replace(/^-|-$/g, '') || 'export';
    if (format === 'csv') {
        const content = '\uFEFF' + rows.map((row) => row.map(csvField).join(';')).join('\r\n');
        download(content, 'text/csv;charset=utf-8', name + '.csv');
    } else {
        download(await exportExcel(rows), 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', name + '.xlsx');
    }
    return 'Export téléchargé.';
}
