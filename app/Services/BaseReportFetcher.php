<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

abstract class BaseReportFetcher implements ReportFetcherInterface
{
    protected $database;

    public function __construct($database)
    {
        $this->database = $database;
    }

    // A shared method to get the database connection
    protected function getDatabaseConnection()
    {
        return DB::connection($this->database);
    }


}
