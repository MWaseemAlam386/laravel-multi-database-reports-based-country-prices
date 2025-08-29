<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class CompanyController extends Controller
{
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
        if ($database == 'mysql_sg') {
            $company = DB::connection('mysql_sg')->table('companies')->find($id);
            $reports = DB::connection('mysql_sg')->table('reports')->get();
        } elseif ($database == 'mysql_mx') {
            $company = DB::connection('mysql_mx')->table('companies')->find($id);
            $state_id = $company->state_id;
            $reports = DB::connection('mysql_mx')
                ->table('reports')
                ->join('report_state', 'reports.id', '=', 'report_state.report_id')
                ->where('report_state.state_id', '=', $state_id)  // Only reports for the company's state
                ->select('reports.id', 'reports.name', 'report_state.amount as amount')
                ->get();
        }
        return view('companies.show', compact('company', 'reports', 'database'));
    }
    
    
}
