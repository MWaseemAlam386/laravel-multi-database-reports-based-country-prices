<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class SGReportFetcher extends BaseReportFetcher
{
    public function __construct()
    {
        parent::__construct('mysql_sg');  // Set connection to SG database
    }

    public function getReports(int $companyId)
    {
        return $this->getDatabaseConnection()
            ->table('reports')
            ->get();
    }

    public function getReportPrice(int $reportId)
    {
        return $this->getDatabaseConnection()
            ->table('reports')
            ->where('id', $reportId)
            ->value('amount');
    }

    public function getReportById(int $reportId)
    {
        return $this->getDatabaseConnection()->table('reports')->find($reportId);
    }
}
