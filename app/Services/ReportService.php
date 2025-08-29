<?php

namespace App\Services;

class ReportService
{
    protected $reportFetcher;

    public function __construct(ReportFetcherInterface $reportFetcher)
    {
        $this->reportFetcher = $reportFetcher;
    }

    public function getReports(int $companyId)
    {
        return $this->reportFetcher->getReports($companyId);
    }

    public function getReportPrice(int $reportId)
    {
        return $this->reportFetcher->getReportPrice($reportId);
    }

    public function getReportById($database, $reportId)
    {
        // Dynamically resolve the report fetcher for the given database
        $reportFetcher = $this->resolveFetcher($database);
    
        // Get the report from the respective database
        return $reportFetcher->getReportById($reportId);
    }

    protected function resolveFetcher($database)
    {
        // Logic to resolve the correct fetcher based on the database
        if ($database == 'mysql_sg') {
            return new SGReportFetcher(); // SG-specific logic
        } elseif ($database == 'mysql_mx') {
            return new MXReportFetcher(); // MX-specific logic
        }

        // Default to SG if no match
        return new SGReportFetcher();
    }

}
