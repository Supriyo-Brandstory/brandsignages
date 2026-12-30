<?php

namespace App\Http\Controllers\admin\query;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Services\LeadCsvService;
use Illuminate\Http\Request;

class contactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Contact::query();
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'LIKE', "%{$search}%")
                    ->orWhere('last_name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('phone_number', 'LIKE', "%{$search}%")
                    ->orWhere('location', 'LIKE', "%{$search}%")
                    ->orWhere('message', 'LIKE', "%{$search}%");
            });
        }

        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100, 250, 500], true)) {
            $perPage = 10;
        }
        $contacts = $query->orderBy('id', 'desc')->paginate($perPage)->withQueryString();
        return view('admin.query.contacts', compact('contacts', 'perPage'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $contact = Contact::findOrFail($id);
    
        return response()->json([
            'first_name' => $contact->first_name,
            'last_name' => $contact->last_name,
            'email' => $contact->email,
            'phone_number' => $contact->phone_number,
            'message' => $contact->message,
            'received_at' => $contact->created_at->isoFormat('Do MMMM YYYY, h:mm A'),
        ]);
    }
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();
        return redirect()->back()->with('msg', 'Contact deleted successfully!');
    }

    /**
     * Display combined Contact & Career leads CSV in browser, or download when ?download=1.
     */
    public function exportCsv(Request $request)
    {
        $month = LeadCsvService::sanitizeMonth($request->query('month'));
        $download = $request->query('download');
        $fileSuffix = $month === 'all' ? 'all_months' : $month;

        if ($download === 'csv') {
            $type = in_array($request->query('type'), ['contact', 'register', 'business', 'career', 'all'], true)
                ? $request->query('type')
                : 'all';
            $csvNameType = $type === 'business' ? 'register' : $type;
            $csvPath = LeadCsvService::generateFilteredCsv($type, $month);
            return response()->download($csvPath, "leads-{$csvNameType}-{$fileSuffix}.csv", [
                'Content-Type' => 'text/csv',
            ])->deleteFileAfterSend(true);
        }

        if ($request->boolean('preview')) {
            $type = in_array($request->query('type'), ['contact', 'register', 'career'], true)
                ? $request->query('type')
                : 'contact';
            $data = LeadCsvService::readTyped($type, $month);
            return response()->json([
                'filename' => "leads-{$type}-{$fileSuffix}.csv",
                'headers' => $data['headers'],
                'rows' => $data['rows'],
            ]);
        }

        $path = LeadCsvService::ensureFileExists('contact', $month);

        if ($request->boolean('download')) {
            return response()->download($path, "leads-{$fileSuffix}.csv", [
                'Content-Type' => 'text/csv',
            ]);
        }

        $monthlyFiles = LeadCsvService::getMonthlySummaries();

        return view('admin.query.leads-csv', [
            'monthlyFiles' => $monthlyFiles,
        ]);
    }
}
