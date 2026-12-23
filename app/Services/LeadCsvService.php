<?php

namespace App\Services;

use Illuminate\Support\Facades\File;

class LeadCsvService
{
    public const HEADERS = [
        'Lead Type',
        'Name',
        'Email',
        'Phone',
        'Program / Position',
        'Experience',
        'Nationality',
        'Message / Cover Letter',
        'Page URL',
        'Monday CRM Status',
        'Monday CRM Item ID',
        'Submitted At',
    ];

    public static function getCsvPath(): string
    {
        return storage_path('app/leads/all_leads.csv');
    }

    /**
     * Ensure the combined CSV file and its directory exist with headers.
     */
    public static function ensureFileExists(): string
    {
        $path = self::getCsvPath();
        $dir = dirname($path);

        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        if (!File::exists($path) || filesize($path) === 0) {
            $fp = fopen($path, 'w');
            if ($fp) {
                flock($fp, LOCK_EX);
                fputcsv($fp, self::HEADERS);
                flock($fp, LOCK_UN);
                fclose($fp);
            }
        }

        return $path;
    }

    /**
     * Append a single lead row (Contact or Career) to the combined CSV.
     */
    public static function append(array $data): void
    {
        $path = self::ensureFileExists();

        $row = [
            $data['lead_type'] ?? 'Contact',
            $data['name'] ?? '',
            $data['email'] ?? '',
            $data['phone'] ?? '',
            $data['position'] ?? '',
            $data['experience'] ?? '',
            $data['nationality'] ?? '',
            $data['message'] ?? '',
            $data['page_url'] ?? '',
            $data['monday_status'] ?? 'Not Synced',
            $data['monday_item_id'] ?? '',
            $data['submitted_at'] ?? now()->format('Y-m-d H:i:s'),
        ];

        $fp = fopen($path, 'a');
        if ($fp) {
            flock($fp, LOCK_EX);
            fputcsv($fp, $row);
            flock($fp, LOCK_UN);
            fclose($fp);
        }
    }

    /**
     * Read all rows from the combined CSV for browser display (newest first).
     *
     * @return array{headers: array<int, string>, rows: array<int, array<int, string>>}
     */
    public static function readAll(): array
    {
        $path = self::ensureFileExists();
        $headers = self::HEADERS;
        $rows = [];

        $fp = fopen($path, 'r');
        if ($fp) {
            $first = fgetcsv($fp);
            if (is_array($first) && !empty($first)) {
                $headers = $first;
            }
            while (($line = fgetcsv($fp)) !== false) {
                if (count(array_filter($line, fn ($v) => trim((string) $v) !== '')) === 0) {
                    continue;
                }
                $rows[] = $line;
            }
            fclose($fp);
        }

        return [
            'headers' => $headers,
            'rows' => array_reverse($rows),
        ];
    }

    /**
     * Read rows grouped into contact, career, and all (newest first).
     *
     * @return array{headers: array<int, string>, contact: array<int, array<int, string>>, career: array<int, array<int, string>>, all: array<int, array<int, string>>}
     */
    public static function readGrouped(): array
    {
        $data = self::readAll();
        $contact = [];
        $career = [];

        foreach ($data['rows'] as $row) {
            $type = strtolower(trim((string) ($row[0] ?? '')));
            if ($type === 'career') {
                $career[] = $row;
            } else {
                $contact[] = $row;
            }
        }

        return [
            'headers' => $data['headers'],
            'contact' => $contact,
            'career' => $career,
            'all' => $data['rows'],
        ];
    }

    /**
     * Generate a temporary filtered CSV file for type = contact|career|all.
     */
    public static function generateFilteredCsv(string $type = 'all'): string
    {
        $grouped = self::readGrouped();
        $rows = match ($type) {
            'contact' => $grouped['contact'],
            'career' => $grouped['career'],
            default => $grouped['all'],
        };

        $tmpPath = storage_path('app/leads/export_' . $type . '_' . uniqid() . '.csv');
        $fp = fopen($tmpPath, 'w');
        if ($fp) {
            fputcsv($fp, $grouped['headers']);
            foreach ($rows as $row) {
                fputcsv($fp, $row);
            }
            fclose($fp);
        }

        return $tmpPath;
    }

    /**
     * Generate a multi-tab .xlsx workbook with Sheet 1 = "Contact Us" and Sheet 2 = "Career"
     * using PHP ZipArchive (no external composer dependency).
     */
    public static function generateTabbedXlsx(): string
    {
        $grouped = self::readGrouped();
        $headers = $grouped['headers'];

        $contactRows = array_merge([$headers], $grouped['contact']);
        $careerRows = array_merge([$headers], $grouped['career']);

        $xlsxPath = storage_path('app/leads/leads_sheet_' . uniqid() . '.xlsx');
        $dir = dirname($xlsxPath);
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $zip = new \ZipArchive();
        if ($zip->open($xlsxPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Unable to create XLSX archive.');
        }

        $contentTypes = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';

        $rootRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>'
            . '<sheet name="Contact Us" sheetId="1" r:id="rId1"/>'
            . '<sheet name="Career" sheetId="2" r:id="rId2"/>'
            . '</sheets>'
            . '</workbook>';

        $workbookRels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="3">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFE43D12"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="2">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
            . '</cellXfs>'
            . '</styleSheet>';

        $zip->addFromString('[Content_Types].xml', $contentTypes);
        $zip->addFromString('_rels/.rels', $rootRels);
        $zip->addFromString('xl/workbook.xml', $workbook);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRels);
        $zip->addFromString('xl/styles.xml', $styles);
        $zip->addFromString('xl/worksheets/sheet1.xml', self::buildWorksheetXml($contactRows));
        $zip->addFromString('xl/worksheets/sheet2.xml', self::buildWorksheetXml($careerRows));
        $zip->close();

        return $xlsxPath;
    }

    /**
     * Build OOXML worksheet XML with inline strings and styled header row.
     */
    protected static function buildWorksheetXml(array $rows): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetData>';

        foreach ($rows as $rIdx => $row) {
            $rowNumber = $rIdx + 1;
            $styleAttr = $rIdx === 0 ? ' s="1"' : '';
            $xml .= '<row r="' . $rowNumber . '">';

            foreach ($row as $cIdx => $cellVal) {
                $colLetter = self::columnIndexToLetter($cIdx);
                $cellRef = $colLetter . $rowNumber;
                $escaped = htmlspecialchars((string) $cellVal, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                // Strip ASCII control characters invalid in XML 1.0
                $escaped = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $escaped);

                $xml .= '<c r="' . $cellRef . '" t="inlineStr"' . $styleAttr . '>'
                    . '<is><t>' . $escaped . '</t></is>'
                    . '</c>';
            }

            $xml .= '</row>';
        }

        $xml .= '</sheetData></worksheet>';
        return $xml;
    }

    protected static function columnIndexToLetter(int $index): string
    {
        $letter = '';
        while ($index >= 0) {
            $letter = chr(($index % 26) + 65) . $letter;
            $index = intdiv($index, 26) - 1;
        }
        return $letter;
    }
}
