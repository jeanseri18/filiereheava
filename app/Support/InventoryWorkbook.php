<?php

namespace App\Support;

use Generator;
use InvalidArgumentException;
use SimpleXMLElement;
use ZipArchive;

class InventoryWorkbook
{
    private const NAMESPACE = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';

    private const MAX_XML_BYTES = 5_000_000;

    private const HEADERS = [
        'A' => 'SECTEUR', 'B' => 'CATEGORIE', 'C' => 'SOUS CATEGORIE', 'D' => 'DESIGNATION NORMALISEE',
        'E' => 'QUANTITE', 'F' => 'ETAT', 'G' => 'RESPONSABLE', 'H' => 'MARQUE MODELE',
        'I' => 'NSERIE', 'J' => 'IMMATRICULATION', 'K' => 'OBSERVATIONS', 'L' => 'CODE SECTEUR',
        'M' => 'CODE MAT', 'N' => 'CODIFICATION',
    ];

    public function rows(string $path): Generator
    {
        if (! class_exists(ZipArchive::class) || ! function_exists('simplexml_load_string')) {
            throw new InvalidArgumentException('L’import XLSX nécessite les extensions PHP Zip et SimpleXML.');
        }

        $zip = new ZipArchive;
        if ($zip->open($path, ZipArchive::RDONLY) !== true) {
            throw new InvalidArgumentException('Le fichier XLSX est illisible.');
        }

        try {
            $shared = $this->xml($zip, 'xl/sharedStrings.xml');
            $strings = [];
            foreach ($shared?->si ?? [] as $item) {
                $strings[] = $this->text($item);
            }

            $inspected = 0;
            for ($index = 0; $index < min($zip->numFiles, 500) && $inspected < 10; $index++) {
                $part = $zip->getNameIndex($index);
                if (! preg_match('~^xl/worksheets/sheet[0-9]+\.xml$~', $part)) {
                    continue;
                }
                $inspected++;
                $sheet = $this->xml($zip, $part);
                $foundHeader = false;

                foreach ($sheet->sheetData->row ?? [] as $row) {
                    $line = (int) $row->attributes()['r'];
                    $cells = $this->cells($row, $strings);
                    if (! $foundHeader) {
                        $headers = array_map(InventoryReference::normalize(...), $cells);
                        if (in_array($headers['I'] ?? null, ['N SERIE', 'NUMERO DE SERIE'], true)) {
                            $headers['I'] = 'NSERIE';
                        }
                        $foundHeader = ! array_diff_assoc(self::HEADERS, $headers);
                        if (! $foundHeader && $line >= 20) {
                            break;
                        }

                        continue;
                    }

                    yield $line => $cells;
                }

                if ($foundHeader) {
                    return;
                }
            }
        } finally {
            $zip->close();
        }

        throw new InvalidArgumentException('La feuille d’inventaire est introuvable. Utilise les colonnes du modèle, de Secteur à Codification.');
    }

    private function xml(ZipArchive $zip, string $part): ?SimpleXMLElement
    {
        $info = $zip->statName($part);
        if ($info === false) {
            return null;
        }

        $content = $info['size'] <= self::MAX_XML_BYTES ? $zip->getFromName($part, self::MAX_XML_BYTES + 1) : false;
        if ($content === false || str_contains($content, "\0") || str_contains($content, '<!DOCTYPE')) {
            throw new InvalidArgumentException('Le contenu du classeur dépasse la taille autorisée ou son format est invalide.');
        }

        $xml = @simplexml_load_string($content, SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOCDATA);
        if ($xml === false || ! in_array(self::NAMESPACE, $xml->getDocNamespaces(), true)) {
            throw new InvalidArgumentException('Le classeur XLSX contient une feuille illisible.');
        }

        return $xml->children(self::NAMESPACE);
    }

    private function cells(SimpleXMLElement $row, array $strings): array
    {
        $cells = [];
        foreach ($row->c as $cell) {
            $attributes = $cell->attributes();
            $reference = (string) $attributes['r'];
            $column = rtrim($reference, '0123456789');
            if (! isset(self::HEADERS[$column])) {
                continue;
            }

            $value = match ((string) $attributes['t']) {
                's' => $strings[(int) $cell->v] ?? '',
                'inlineStr' => $this->text($cell->is),
                'e' => '',
                default => (string) $cell->v,
            };
            $value = trim($value);
            if ($value !== '') {
                $cells[$column] = $value;
            }
        }

        return $cells;
    }

    private function text(SimpleXMLElement $element): string
    {
        $text = (string) $element->t;
        foreach ($element->r as $run) {
            $text .= (string) $run->t;
        }

        return $text;
    }
}
