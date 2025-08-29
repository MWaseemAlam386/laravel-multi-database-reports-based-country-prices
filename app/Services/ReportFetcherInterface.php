<?php

namespace App\Services;

interface ReportFetcherInterface
{
    public function getReports(int $companyId);

    public function getReportPrice(int $reportId);

    public function getReportById(int $reportId);
}
