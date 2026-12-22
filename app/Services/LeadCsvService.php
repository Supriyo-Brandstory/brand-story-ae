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
}
