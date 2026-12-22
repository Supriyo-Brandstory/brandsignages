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
     * Read all rows from the combined CSV for browser display.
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
}
