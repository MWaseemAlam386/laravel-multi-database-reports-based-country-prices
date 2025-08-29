<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class MXReportFetcher extends BaseReportFetcher
{
    public function __construct()
    {
        parent::__construct('mysql_mx');  // Set connection to MX database
    }

    public function getReports(int $companyId)
    {
        $stateId = $this->getDatabaseConnection()
            ->table('companies')
            ->where('id', $companyId)
            ->value('state_id');
        
        return $this->getDatabaseConnection()
            ->table('reports')
            ->join('report_state', 'reports.id', '=', 'report_state.report_id')
            ->where('report_state.state_id', $stateId)
            ->select('reports.id', 'reports.name', 'report_state.amount as amount')
            ->get();
    }

    public function getReportPrice(int $reportId)
    {
        return $this->getDatabaseConnection()
            ->table('report_state')
            ->where('report_id', $reportId)
            ->value('amount');
    }

    public function getReportById(int $reportId)
    {
        return $this->getDatabaseConnection()
            ->table('reports')
            ->join('report_state', 'reports.id', '=', 'report_state.report_id')
            ->where('reports.id', $reportId)
            ->select('reports.id', 'reports.name', 'report_state.amount as amount')
            ->first();
    }
}
