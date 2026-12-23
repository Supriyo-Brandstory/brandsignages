<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\CareerApplication;
use App\Models\CareerJob;
use App\Models\SEO;
use App\Services\LeadCsvService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;

class CareerFrontendController extends Controller
{
    private const MONDAY_BOARD_ID = '5033026510';
    private const MONDAY_GROUP_ID = 'topics';
    private const MONDAY_API_TOKEN = 'eyJhbGciOiJIUzI1NiJ9.eyJ0aWQiOjczNTYxODA4MSwiYWFpIjoxMSwidWlkIjo3ODE2NDU5OCwiaWFkIjoiMjAyNi0xMi0yM1QwNDo0NzoyNy40MzJaIiwicGVyIjoibWU6d3JpdGUiLCJhY3RpZCI6MzAzMTc0NjksInJnbiI6ImFwc2UyIn0.aJqfDwQJG82XO9gAqkcdjZvtPF2mcOKpjznV1RzXH88';

    public function index()
    {
        $currentRoute = Route::current()->uri();
        $seo = SEO::where('page_url', $currentRoute)->first();
        $jobs = CareerJob::where('status', 'active')
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return view('frontend.careers', compact('seo', 'jobs'));
    }

    public function show(string $slug)
    {
        $job = CareerJob::where('slug', $slug)
            ->where('status', 'active')
            ->firstOrFail();

        $seo = SEO::where('page_url', 'careers/' . $slug)->first();

        return view('frontend.career-detail', compact('job', 'seo'));
    }

    public function submit(Request $request)
    {
        // Honeypot spam check
        if ($request->filled('website_url')) {
            return response()->json([
                'success' => true,
                'message' => 'Your application has been submitted successfully!',
            ]);
        }

        $validator = Validator::make($request->all(), [
            'career_job_id'        => 'nullable|exists:career_jobs,id',
            'full_name'            => 'required|string|max:255',
            'phone_country_code'   => 'required|string|max:10',
            'phone_country_iso'    => 'required|string|max:5',
            'phone'                => 'required|string|max:25',
            'email'                => 'required|email|max:255',
            'gender'               => 'required|in:Male,Female,Other,Prefer not to say',
            'nationality'          => 'nullable|string|max:100',
            'nationality_code'     => 'nullable|string|max:5',
            'resume'               => 'required|file|mimes:doc,pdf,docx,rtf,odt|max:10240',
            'additional_documents' => 'nullable|file|mimes:doc,pdf,docx,rtf,odt,jpg,jpeg,png,webp,zip|max:10240',
            'date_of_birth'        => 'nullable|date|before:today',
            'experience_years'     => 'nullable|integer|min:0|max:60',
            'experience_months'    => 'nullable|integer|min:0|max:11',
            'current_salary'       => 'nullable|integer|min:0',
            'expected_salary'      => 'nullable|integer|min:0',
            'available_to_join_days' => 'nullable|integer|min:0|max:365',
            'current_location'     => 'nullable|string|max:255',
            'experience_details'   => 'nullable|string|max:5000',
            'education_details'    => 'nullable|string|max:5000',
            'skills'               => 'nullable|string|max:5000',
        ], [
            'resume.max' => 'Resume file size must not exceed 10MB.',
            'additional_documents.max' => 'Additional documents file size must not exceed 10MB.',
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $job = $request->filled('career_job_id') ? CareerJob::find($request->career_job_id) : null;

        $resumePath = $request->file('resume')->store('careers/resumes', 'public');
        $additionalPath = null;
        if ($request->hasFile('additional_documents')) {
            $additionalPath = $request->file('additional_documents')->store('careers/documents', 'public');
        }

        $application = CareerApplication::create([
            'career_job_id'             => $job?->id,
            'job_title'                 => $job?->title,
            'full_name'                 => trim($request->full_name),
            'phone_country_code'        => trim($request->phone_country_code),
            'phone_country_iso'         => strtoupper(trim($request->phone_country_iso)),
            'phone'                     => trim($request->phone),
            'email'                     => trim($request->email),
            'gender'                    => $request->gender,
            'nationality'               => $request->nationality ? trim($request->nationality) : null,
            'nationality_code'          => $request->nationality_code ? strtoupper(trim($request->nationality_code)) : null,
            'resume_path'               => $resumePath,
            'additional_documents_path' => $additionalPath,
            'date_of_birth'             => $request->date_of_birth ?: null,
            'experience_years'          => $request->filled('experience_years') ? (int) $request->experience_years : null,
            'experience_months'         => $request->filled('experience_months') ? (int) $request->experience_months : null,
            'current_salary'            => $request->filled('current_salary') ? (int) $request->current_salary : null,
            'expected_salary'           => $request->filled('expected_salary') ? (int) $request->expected_salary : null,
            'available_to_join_days'    => $request->filled('available_to_join_days') ? (int) $request->available_to_join_days : null,
            'current_location'          => $request->current_location ? trim($request->current_location) : null,
            'experience_details'        => $request->experience_details ? trim($request->experience_details) : null,
            'education_details'         => $request->education_details ? trim($request->education_details) : null,
            'skills'                    => $request->skills ? trim($request->skills) : null,
            'monday_sync_status'        => 'pending',
        ]);

        // Sync lead + uploaded files to Monday.com CRM
        $this->syncToMonday($application, $request->file('resume'), $request->file('additional_documents'));

        // Append to combined CSV log
        try {
            LeadCsvService::append([
                'lead_type' => 'Career',
                'name' => $application->full_name,
                'email' => $application->email,
                'phone' => trim($application->phone_country_code . ' ' . $application->phone),
                'position' => $application->job_title ?: 'General Application',
                'experience' => ($application->experience_years ?? 0) . 'y ' . ($application->experience_months ?? 0) . 'm',
                'nationality' => $application->nationality ?: '',
                'message' => $application->experience_details ?: ($application->skills ?: ''),
                'page_url' => $request->headers->get('referer', url('/careers')),
                'monday_status' => $application->monday_sync_status === 'synced' ? 'Synced' : 'Not Synced',
                'monday_item_id' => $application->monday_item_id ?: '',
                'submitted_at' => $application->created_at?->format('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Career CSV append error: ' . $e->getMessage());
        }

        // Send email notification independently so mail failure never blocks CRM lead capture
        try {
            $notifyTo = config('mail.from.address');
            if (!empty($notifyTo) && $notifyTo !== 'hello@example.com') {
                $position = $application->job_title ?: 'General Application';
                $body = "New Career Application Received\n"
                    . "Position: {$position}\n"
                    . "Candidate: {$application->full_name}\n"
                    . "Phone: {$application->phone_country_code} {$application->phone}\n"
                    . "Email: {$application->email}\n"
                    . "Gender: {$application->gender}\n"
                    . "Location: " . ($application->current_location ?: 'N/A') . "\n"
                    . "Monday Item ID: " . ($application->monday_item_id ?: 'N/A');

                $resumeFullPath = storage_path('app/public/' . $application->resume_path);

                Mail::raw($body, function ($message) use ($notifyTo, $application, $position, $resumeFullPath) {
                    $message->to($notifyTo)
                        ->cc(['leads@brandstory.in', 'bala@brandstory.in', 'supriyo@brandstory.in'])
                        ->replyTo($application->email, $application->full_name)
                        ->subject("New Career Application: {$application->full_name} ({$position})");

                    if (file_exists($resumeFullPath)) {
                        $message->attach($resumeFullPath);
                    }
                });
            }
        } catch (\Throwable $e) {
            Log::warning('Career email notification error: ' . $e->getMessage());
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you! Your career application has been submitted successfully.',
            ]);
        }

        return redirect()->back()->with('success', 'Thank you! Your career application has been submitted successfully.');
    }

    /**
     * Create item in Monday.com board and upload Resume & Additional Documents.
     */
    protected function syncToMonday(CareerApplication $application, $resumeFile, $additionalFile = null): void
    {
        try {
            $countryDigits = preg_replace('/\D+/', '', (string) $application->phone_country_code);
            $phoneDigits = preg_replace('/\D+/', '', (string) $application->phone);
            $iso = $application->phone_country_iso ?: 'IN';

            if (strlen($phoneDigits) === 10 && preg_match('/^[6-9]/', $phoneDigits)) {
                $fullPhone = '+91' . $phoneDigits;
                $iso = 'IN';
            } elseif ($countryDigits && str_starts_with($phoneDigits, $countryDigits) && strlen($phoneDigits) > 10) {
                $fullPhone = '+' . $phoneDigits;
            } else {
                $fullPhone = ($countryDigits ? '+' . $countryDigits : '') . $phoneDigits;
            }

            $columnValues = [
                'phone_mm9xppjj' => [
                    'phone' => $fullPhone,
                    'countryShortName' => $iso,
                ],
                'email_mm9x1ww7' => [
                    'email' => $application->email,
                    'text' => $application->email,
                ],
                'dropdown_mm9x48sr' => [
                    'labels' => [$application->gender],
                ],
                'color_mm9x62a3' => [
                    'label' => 'New',
                ],
            ];

            if (!empty($application->nationality) && !empty($application->nationality_code)) {
                $columnValues['country_mm9xyw0g'] = [
                    'countryCode' => $application->nationality_code,
                    'countryName' => $application->nationality,
                ];
            }

            if (!empty($application->date_of_birth)) {
                $columnValues['date_mm9xxqht'] = [
                    'date' => $application->date_of_birth->format('Y-m-d'),
                ];
            }

            if (!is_null($application->experience_years)) {
                $columnValues['numeric_mm9xm3tg'] = (string) $application->experience_years;
            }
            if (!is_null($application->experience_months)) {
                $columnValues['numeric_mm9xhxr9'] = (string) $application->experience_months;
            }
            if (!is_null($application->current_salary)) {
                $columnValues['numeric_mm9x1xqh'] = (string) $application->current_salary;
            }
            if (!is_null($application->expected_salary)) {
                $columnValues['numeric_mm9x7ntz'] = (string) $application->expected_salary;
            }
            if (!is_null($application->available_to_join_days)) {
                $columnValues['numeric_mm9xt2hn'] = (string) $application->available_to_join_days;
            }
            if (!empty($application->current_location)) {
                $columnValues['text_mm9x8b5b'] = $application->current_location;
            }
            if (!empty($application->experience_details)) {
                $expText = $application->job_title
                    ? "Applied For: {$application->job_title}\n\n{$application->experience_details}"
                    : $application->experience_details;
                $columnValues['long_text_mm9x2bmr'] = ['text' => $expText];
            } elseif (!empty($application->job_title)) {
                $columnValues['long_text_mm9x2bmr'] = ['text' => "Applied For: {$application->job_title}"];
            }
            if (!empty($application->education_details)) {
                $columnValues['long_text_mm9x6nfq'] = ['text' => $application->education_details];
            }
            if (!empty($application->skills)) {
                $columnValues['long_text_mm9x3nyx'] = ['text' => $application->skills];
            }

            $mutation = 'mutation ($boardId: ID!, $groupId: String!, $itemName: String!, $columnValues: JSON!) {
                create_item (
                    board_id: $boardId,
                    group_id: $groupId,
                    item_name: $itemName,
                    column_values: $columnValues
                ) {
                    id
                }
            }';

            $postData = json_encode([
                'query' => $mutation,
                'variables' => [
                    'boardId' => self::MONDAY_BOARD_ID,
                    'groupId' => self::MONDAY_GROUP_ID,
                    'itemName' => $application->full_name,
                    'columnValues' => json_encode($columnValues, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                ],
            ]);

            $ch = curl_init('https://api.monday.com/v2');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'API-Version: 2024-10',
                'Authorization: ' . self::MONDAY_API_TOKEN,
            ]);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
            $response = curl_exec($ch);

            if (curl_errno($ch)) {
                Log::error('Monday Career Curl Error: ' . curl_error($ch));
                curl_close($ch);
                $application->update(['monday_sync_status' => 'failed']);
                return;
            }
            curl_close($ch);

            $result = json_decode($response, true);
            if (isset($result['errors']) || empty($result['data']['create_item']['id'])) {
                Log::error('Monday Career Create Item Error: ' . print_r($result, true));
                $application->update(['monday_sync_status' => 'failed']);
                return;
            }

            $itemId = (string) $result['data']['create_item']['id'];
            $application->update([
                'monday_item_id' => $itemId,
                'monday_sync_status' => 'synced',
            ]);

            // Upload Resume to file_mm9xm9bt
            $resumeFullPath = storage_path('app/public/' . $application->resume_path);
            if (file_exists($resumeFullPath)) {
                $this->uploadFileToMondayColumn(
                    $itemId,
                    'file_mm9xm9bt',
                    $resumeFullPath,
                    $resumeFile->getClientOriginalName(),
                    $resumeFile->getMimeType() ?: 'application/octet-stream'
                );
            }

            // Upload Additional Documents to file_mm9xpfbr if provided
            if (!empty($application->additional_documents_path) && $additionalFile) {
                $docFullPath = storage_path('app/public/' . $application->additional_documents_path);
                if (file_exists($docFullPath)) {
                    $this->uploadFileToMondayColumn(
                        $itemId,
                        'file_mm9xpfbr',
                        $docFullPath,
                        $additionalFile->getClientOriginalName(),
                        $additionalFile->getMimeType() ?: 'application/octet-stream'
                    );
                }
            }
        } catch (\Throwable $e) {
            Log::error('Monday Career Sync Exception: ' . $e->getMessage());
            $application->update(['monday_sync_status' => 'failed']);
        }
    }

    /**
     * Upload a file to a Monday.com file column using add_file_to_column.
     */
    protected function uploadFileToMondayColumn(
        string $itemId,
        string $columnId,
        string $filePath,
        string $originalFilename,
        string $mimeType
    ): void {
        $query = 'mutation ($file: File!) { add_file_to_column (item_id: ' . $itemId . ', column_id: "' . $columnId . '", file: $file) { id } }';

        $ch = curl_init('https://api.monday.com/v2/file');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'API-Version: 2024-10',
            'Authorization: ' . self::MONDAY_API_TOKEN,
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, [
            'query' => $query,
            'map' => json_encode(['image' => 'variables.file']),
            'image' => new \CURLFile($filePath, $mimeType, $originalFilename),
        ]);

        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            Log::error("Monday File Upload Curl Error ({$columnId}): " . curl_error($ch));
        } else {
            $decoded = json_decode($response, true);
            if (isset($decoded['errors'])) {
                Log::error("Monday File Upload Error ({$columnId}): " . print_r($decoded['errors'], true));
            }
        }
        curl_close($ch);
    }
}
