<?php

namespace App\Services;

use Carbon\Carbon;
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

    public const TYPES = ['contact', 'register', 'career'];

    public static function sanitizeMonth(?string $month): string
    {
        if ($month === 'all') {
            return 'all';
        }
        if (!empty($month) && preg_match('/^\d{4}-\d{2}$/', $month)) {
            return $month;
        }
        return now()->format('Y-m');
    }

    public static function normalizeType(string $rawType): string
    {
        $t = strtolower(trim($rawType));
        if ($t === 'career') {
            return 'career';
        }
        if (in_array($t, ['partner', 'business', 'business lead', 'register'], true)) {
            return 'register';
        }
        return 'contact';
    }

    public static function getCsvPath(string $type = 'contact', ?string $month = null): string
    {
        $resolvedMonth = self::sanitizeMonth($month);
        if ($resolvedMonth === 'all') {
            $resolvedMonth = now()->format('Y-m');
        }
        $resolvedType = in_array($type, self::TYPES, true) ? $type : 'contact';

        return storage_path("app/leads/leads-{$resolvedType}-{$resolvedMonth}.csv");
    }

    protected static function ensureSingleTypedMonthFile(string $type, string $month): string
    {
        $path = storage_path("app/leads/leads-{$type}-{$month}.csv");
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
     * One-time migration: split legacy all_leads.csv / leads-YYYY-MM.csv into
     * leads-contact-YYYY-MM.csv, leads-register-YYYY-MM.csv, and leads-career-YYYY-MM.csv.
     */
    protected static function migrateLegacyFilesIfNeeded(): void
    {
        $markerPath = storage_path('app/leads/.typed_monthly_migrated');
        if (File::exists($markerPath)) {
            return;
        }

        $legacyFiles = [];
        $allLegacy = storage_path('app/leads/all_leads.csv');
        if (File::exists($allLegacy)) {
            $legacyFiles[] = $allLegacy;
        }
        foreach (glob(storage_path('app/leads/leads-[0-9][0-9][0-9][0-9]-[0-9][0-9].csv')) ?: [] as $f) {
            $legacyFiles[] = $f;
        }

        $seenKeys = [];
        foreach ($legacyFiles as $legacyPath) {
            $fp = fopen($legacyPath, 'r');
            if (!$fp) {
                continue;
            }
            fgetcsv($fp); // skip header
            while (($row = fgetcsv($fp)) !== false) {
                if (count(array_filter($row, fn ($v) => trim((string) $v) !== '')) === 0) {
                    continue;
                }
                $dedupKey = implode('|', $row);
                if (isset($seenKeys[$dedupKey])) {
                    continue;
                }
                $seenKeys[$dedupKey] = true;

                $type = self::normalizeType((string) ($row[0] ?? 'contact'));
                $submittedAt = $row[11] ?? '';
                try {
                    $month = !empty($submittedAt) ? Carbon::parse($submittedAt)->format('Y-m') : now()->format('Y-m');
                } catch (\Throwable $e) {
                    $month = now()->format('Y-m');
                }

                $targetPath = self::ensureSingleTypedMonthFile($type, $month);
                $tfp = fopen($targetPath, 'a');
                if ($tfp) {
                    flock($tfp, LOCK_EX);
                    fputcsv($tfp, $row);
                    flock($tfp, LOCK_UN);
                    fclose($tfp);
                }
            }
            fclose($fp);
        }

        File::put($markerPath, now()->toDateTimeString());
    }

    /**
     * Ensure the typed monthly CSV file exists with headers.
     */
    public static function ensureFileExists(string $type = 'contact', ?string $month = null): string
    {
        $dir = storage_path('app/leads');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        self::migrateLegacyFilesIfNeeded();

        $resolvedMonth = self::sanitizeMonth($month);
        if ($resolvedMonth === 'all') {
            $resolvedMonth = now()->format('Y-m');
        }
        $resolvedType = in_array($type, self::TYPES, true) ? $type : 'contact';

        return self::ensureSingleTypedMonthFile($resolvedType, $resolvedMonth);
    }

    /**
     * Ensure all 3 typed CSVs exist for the current month and list all available YYYY-MM months.
     *
     * @return array<int, string>
     */
    public static function getAvailableMonths(): array
    {
        $current = now()->format('Y-m');
        foreach (self::TYPES as $type) {
            self::ensureFileExists($type, $current);
        }

        $files = glob(storage_path('app/leads/leads-*-*.csv')) ?: [];
        $months = [$current];

        foreach ($files as $file) {
            if (preg_match('/leads-(?:contact|register|career)-(\d{4}-\d{2})\.csv$/', basename($file), $m)) {
                $months[] = $m[1];
            }
        }

        $months = array_values(array_unique($months));
        rsort($months);
        return $months;
    }

    /**
     * Append a single lead row to its typed monthly CSV:
     * leads-contact-YYYY-MM.csv, leads-register-YYYY-MM.csv, or leads-career-YYYY-MM.csv.
     */
    public static function append(array $data): void
    {
        $submittedAt = $data['submitted_at'] ?? now()->format('Y-m-d H:i:s');
        try {
            $month = Carbon::parse($submittedAt)->format('Y-m');
        } catch (\Throwable $e) {
            $month = now()->format('Y-m');
        }

        $type = self::normalizeType((string) ($data['lead_type'] ?? 'Contact'));
        $path = self::ensureFileExists($type, $month);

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
            $submittedAt,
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
     * Read rows from a specific typed monthly CSV (or all months for that type).
     *
     * @return array{headers: array<int, string>, rows: array<int, array<int, string>>}
     */
    public static function readTyped(string $type, ?string $month = null): array
    {
        self::migrateLegacyFilesIfNeeded();
        $resolvedType = in_array($type, self::TYPES, true) ? $type : 'contact';
        $resolvedMonth = self::sanitizeMonth($month);

        $files = $resolvedMonth === 'all'
            ? (glob(storage_path("app/leads/leads-{$resolvedType}-*.csv")) ?: [])
            : [self::ensureFileExists($resolvedType, $resolvedMonth)];

        sort($files);
        $headers = self::HEADERS;
        $rows = [];

        foreach ($files as $file) {
            if (!File::exists($file)) {
                continue;
            }
            $fp = fopen($file, 'r');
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
        }

        return [
            'headers' => $headers,
            'rows' => array_reverse($rows),
        ];
    }

    /**
     * Read rows grouped into contact, business (register), career, and all (newest first).
     */
    public static function readGrouped(?string $month = null): array
    {
        $contactData = self::readTyped('contact', $month);
        $registerData = self::readTyped('register', $month);
        $careerData = self::readTyped('career', $month);

        $all = array_merge($contactData['rows'], $registerData['rows'], $careerData['rows']);
        usort($all, fn ($a, $b) => strcmp((string) ($b[11] ?? ''), (string) ($a[11] ?? '')));

        return [
            'headers' => $contactData['headers'],
            'contact' => $contactData['rows'],
            'business' => $registerData['rows'],
            'career' => $careerData['rows'],
            'all' => $all,
        ];
    }

    /**
     * Get per-month file metadata for Contact Us, Business Leads, Career, and All Leads.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function getMonthlySummaries(): array
    {
        $months = self::getAvailableMonths();
        $summaries = [];

        foreach ($months as $month) {
            try {
                $monthLabel = Carbon::createFromFormat('Y-m', $month)->format('F Y');
            } catch (\Throwable $e) {
                $monthLabel = $month;
            }

            $perType = [];
            $totalCount = 0;
            $totalSize = 0;
            $latestMtime = 0;

            foreach (self::TYPES as $type) {
                $path = self::ensureFileExists($type, $month);
                $data = self::readTyped($type, $month);
                $sizeBytes = File::exists($path) ? File::size($path) : 0;
                $mtime = File::exists($path) ? File::lastModified($path) : time();

                $count = count($data['rows']);
                $totalCount += $count;
                $totalSize += $sizeBytes;
                if ($mtime > $latestMtime) {
                    $latestMtime = $mtime;
                }

                $perType[$type] = [
                    'filename' => "leads-{$type}-{$month}.csv",
                    'count' => $count,
                    'size' => $sizeBytes >= 1024 ? round($sizeBytes / 1024, 1) . ' KB' : $sizeBytes . ' B',
                    'updated_at' => Carbon::createFromTimestamp($mtime)->format('d M Y, h:i A'),
                ];
            }

            $summaries[] = [
                'month' => $month,
                'month_label' => $monthLabel,
                'contact' => $perType['contact'],
                'register' => $perType['register'],
                'career' => $perType['career'],
                'all' => [
                    'filename' => "leads-all-{$month}.csv",
                    'count' => $totalCount,
                    'size' => $totalSize >= 1024 ? round($totalSize / 1024, 1) . ' KB' : $totalSize . ' B',
                    'updated_at' => Carbon::createFromTimestamp($latestMtime ?: time())->format('d M Y, h:i A'),
                ],
            ];
        }

        return $summaries;
    }

    /**
     * Generate a temporary filtered CSV file for type = contact|register|business|career|all.
     */
    public static function generateFilteredCsv(string $type = 'all', ?string $month = null): string
    {
        $grouped = self::readGrouped($month);
        $rows = match ($type) {
            'contact' => $grouped['contact'],
            'register', 'business' => $grouped['business'],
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

}
