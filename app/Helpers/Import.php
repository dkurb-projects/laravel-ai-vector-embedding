<?php

namespace App\Helpers;

use App\Imports\CategoryImport;
use Error;
use Exception;
use Maatwebsite\Excel\Facades\Excel;

class Import {
    public static function categories() {
        try {
            $filePath = resource_path('files/Lynx_Keyword_Enhanced_Services.xlsx');
            Excel::import(new CategoryImport, $filePath);
        } catch(Exception $e) {
            throw new Error($e->getMessage());
        }
    }
}