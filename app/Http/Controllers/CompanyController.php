<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Services\ReportService;

class CompanyController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Search for companies across multiple databases dynamically.
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */

    public function search(Request $request)
    {
        $query = preg_replace('/\s+/', ' ', $request->input('query'));
        $query = trim($query);
        $lowerQuery = strtolower($query);
    
        $databases = ['mysql_sg', 'mysql_mx'];
        $results = collect();
        $perPage = 10;
    
        foreach ($databases as $database) {
            $columns = DB::connection($database)->getSchemaBuilder()->getColumnListing('companies');    
            $queryBuilder = DB::connection($database)->table('companies');    
            if (in_array('name', $columns)) {
                $queryBuilder->where(DB::raw('LOWER(name)'), 'like', '%' . $lowerQuery . '%');
            }
            if (in_array('registration_number', $columns)) {
                $queryBuilder->orWhere(DB::raw('LOWER(registration_number)'), 'like', '%' . $lowerQuery . '%');
            }    
            $companies = $queryBuilder->paginate($perPage);    
            $companies->getCollection()->each(function($company) use ($database) {
                $company->connection = $database;
            });
            $results = $results->merge($companies->getCollection());
        }
        return view('companies.search_results', compact('results','companies'));
    }

    /**
     * Show company details for a specific company.
     *
     * @param int $id
     * @param string $database
     * @return \Illuminate\View\View
     */
    public function show($database, $id)
    {
        // Fetch the company based on the database (SG or MX)
        $company = DB::connection($database)->table('companies')->find($id);

        // Fetch reports using the service
        $reports = $this->reportService->getReports($id);
        return view('companies.show', compact('company', 'reports', 'database'));
    }    
    
}
