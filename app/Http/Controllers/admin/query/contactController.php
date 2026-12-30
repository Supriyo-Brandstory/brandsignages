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
        $download = $request->query('download');

        if ($download === 'xlsx') {
            $xlsxPath = LeadCsvService::generateTabbedXlsx();
            return response()->download($xlsxPath, 'brandsignages_leads_' . now()->format('Y-m-d_His') . '.xlsx', [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])->deleteFileAfterSend(true);
        }

        if ($download === 'csv') {
            $type = in_array($request->query('type'), ['contact', 'career', 'all'], true)
                ? $request->query('type')
                : 'all';
            $csvPath = LeadCsvService::generateFilteredCsv($type);
            return response()->download($csvPath, "brandsignages_{$type}_leads_" . now()->format('Y-m-d_His') . '.csv', [
                'Content-Type' => 'text/csv',
            ])->deleteFileAfterSend(true);
        }

        $path = LeadCsvService::ensureFileExists();

        if ($request->boolean('download')) {
            return response()->download($path, 'all_leads_' . now()->format('Y-m-d_His') . '.csv', [
                'Content-Type' => 'text/csv',
            ]);
        }

        $grouped = LeadCsvService::readGrouped();

        return view('admin.query.leads-csv', [
            'headers' => $grouped['headers'],
            'contactRows' => $grouped['contact'],
            'careerRows' => $grouped['career'],
            'allRows' => $grouped['all'],
        ]);
    }
}
