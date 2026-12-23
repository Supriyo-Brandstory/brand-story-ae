<?php

namespace App\Services;

class LeadCsvService
{
    private const HEADERS = [
        'Lead Type',
        'Name',
        'Email',
        'Phone',
        'Company / Position',
        'Services / Experience',
        'Budget / Nationality',
        'Message / Details',
        'Page URL',
        'Monday CRM Status',
        'Monday CRM Item ID',
        'Submitted At',
    ];

    public static function getFilePath(): string
    {
        return __DIR__ . '/../../storage/leads/all_leads.csv';
    }

    public static function appendLead(array $lead): void
    {
        $filePath = self::getFilePath();
        $dir = dirname($filePath);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        $isNew = !file_exists($filePath) || filesize($filePath) === 0;
        $fp = @fopen($filePath, 'a');
        if (!$fp) {
            error_log('LeadCsvService: Unable to open ' . $filePath);
            return;
        }

        if (flock($fp, LOCK_EX)) {
            if ($isNew) {
                fputcsv($fp, self::HEADERS, ',', '"', '\\');
            }

            $mondayId = trim((string)($lead['monday_item_id'] ?? ''));
            $row = [
                (string)($lead['lead_type'] ?? 'Contact'),
                (string)($lead['name'] ?? ''),
                (string)($lead['email'] ?? ''),
                (string)($lead['phone'] ?? ''),
                (string)($lead['company_or_position'] ?? ''),
                (string)($lead['services_or_experience'] ?? ''),
                (string)($lead['budget_or_nationality'] ?? ''),
                (string)($lead['message'] ?? ''),
                (string)($lead['page_url'] ?? ''),
                $mondayId !== '' ? 'Synced' : 'Not Synced',
                $mondayId,
                (string)($lead['submitted_at'] ?? date('Y-m-d H:i:s')),
            ];

            fputcsv($fp, $row, ',', '"', '\\');
            flock($fp, LOCK_UN);
        }

        fclose($fp);
    }

    public static function readAll(): array
    {
        $filePath = self::getFilePath();
        if (!file_exists($filePath) || filesize($filePath) === 0) {
            return [
                'headers' => self::HEADERS,
                'rows' => [],
            ];
        }

        $fp = @fopen($filePath, 'r');
        if (!$fp) {
            return [
                'headers' => self::HEADERS,
                'rows' => [],
            ];
        }

        $headers = fgetcsv($fp, 0, ',', '"', '\\') ?: self::HEADERS;
        $rows = [];
        while (($data = fgetcsv($fp, 0, ',', '"', '\\')) !== false) {
            if ($data !== [null]) {
                $rows[] = $data;
            }
        }
        fclose($fp);

        return [
            'headers' => $headers,
            'rows' => array_reverse($rows), // newest first
        ];
    }

    public static function readGrouped(): array
    {
        $all = self::readAll();
        $contactRows = [];
        $careerRows = [];

        foreach ($all['rows'] as $row) {
            $type = strtolower(trim((string)($row[0] ?? '')));
            if ($type === 'career') {
                $careerRows[] = $row;
            } else {
                $contactRows[] = $row;
            }
        }

        return [
            'headers' => $all['headers'],
            'all' => $all['rows'],
            'contact' => $contactRows,
            'career' => $careerRows,
        ];
    }

    public static function generateTabbedXlsx(): ?string
    {
        if (!class_exists(\ZipArchive::class)) {
            return null;
        }

        $grouped = self::readGrouped();
        $headers = $grouped['headers'];
        $contactData = array_merge([$headers], $grouped['contact']);
        $careerData = array_merge([$headers], $grouped['career']);

        $tmpFile = tempnam(sys_get_temp_dir(), 'leads_xlsx_');
        if (!$tmpFile) {
            return null;
        }

        $zip = new \ZipArchive();
        if ($zip->open($tmpFile, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            @unlink($tmpFile);
            return null;
        }

        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
  <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
  <Override PartName="/xl/worksheets/sheet2.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
  <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
</Types>');

        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>');

        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet2.xml"/>
  <Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>');

        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <sheets>
    <sheet name="Contact Us" sheetId="1" r:id="rId1"/>
    <sheet name="Career" sheetId="2" r:id="rId2"/>
  </sheets>
</workbook>');

        $zip->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <fonts count="2">
    <font><sz val="11"/><name val="Calibri"/></font>
    <font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>
  </fonts>
  <fills count="3">
    <fill><patternFill patternType="none"/></fill>
    <fill><patternFill patternType="gray125"/></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FF1F2937"/></patternFill></fill>
  </fills>
  <borders count="1">
    <border><left/><right/><top/><bottom/><diagonal/></border>
  </borders>
  <cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>
  <cellXfs count="2">
    <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>
    <xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>
  </cellXfs>
</styleSheet>');

        $zip->addFromString('xl/worksheets/sheet1.xml', self::buildWorksheetXml($contactData));
        $zip->addFromString('xl/worksheets/sheet2.xml', self::buildWorksheetXml($careerData));

        $zip->close();
        return $tmpFile;
    }

    private static function buildWorksheetXml(array $rows): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>' . "\n";
        $xml .= '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';
        $xml .= '<sheetData>';

        foreach ($rows as $rowIdx => $row) {
            $rNum = $rowIdx + 1;
            $styleAttr = ($rowIdx === 0) ? ' s="1"' : '';
            $xml .= '<row r="' . $rNum . '">';
            foreach (array_values($row) as $colIdx => $value) {
                $colLetter = self::colIndexToLetter($colIdx);
                $cleanVal = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', (string)$value);
                $escaped = htmlspecialchars($cleanVal, ENT_XML1 | ENT_QUOTES, 'UTF-8');
                $xml .= '<c r="' . $colLetter . $rNum . '" t="inlineStr"' . $styleAttr . '><is><t xml:space="preserve">' . $escaped . '</t></is></c>';
            }
            $xml .= '</row>';
        }

        $xml .= '</sheetData></worksheet>';
        return $xml;
    }

    private static function colIndexToLetter(int $index): string
    {
        $letter = '';
        while ($index >= 0) {
            $letter = chr(65 + ($index % 26)) . $letter;
            $index = intdiv($index, 26) - 1;
        }
        return $letter;
    }
}
