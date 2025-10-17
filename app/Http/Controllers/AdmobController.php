<?php

// app/Http/Controllers/AdmobController.php
namespace App\Http\Controllers;

use Google_Client;
use Google_Service_AdMob;
use Google_Service_AdMob_GenerateNetworkReportRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\AdmobReport;

class AdmobController extends Controller
{

    public function fetchAndStoreReport()
    {
        // Yaha pe normally tum AdMob API se data laoge
        // For example assume ye data API se aya
        $apiData = [
            [
                'date' => '2025-09-09',
                'impressions' => 1200,
                'clicks' => 45,
                'estimated_earnings' => 15.75,
            ],
            [
                'date' => '2025-09-10',
                'impressions' => 800,
                'clicks' => 30,
                'estimated_earnings' => 10.20,
            ]
        ];

        foreach ($apiData as $row) {
            AdmobReport::updateOrCreate(
                ['report_date' => $row['date']], // unique by date
                [
                    'impressions' => $row['impressions'],
                    'clicks' => $row['clicks'],
                    'estimated_earnings' => $row['estimated_earnings'],
                ]
            );
        }

        return response()->json(['message' => 'Reports stored successfully']);
    }


    public function getReports()
{
    $reports = AdmobReport::orderBy('report_date', 'desc')->get();
    return response()->json($reports);
}


public function showReports()
{
    $reports = AdmobReport::orderBy('report_date', 'desc')->get();

    // Total summary
    $totalImpressions = $reports->sum('impressions');
    $totalClicks = $reports->sum('clicks');
    $totalEarnings = $reports->sum('estimated_earnings');

    return view('admob.reports', compact('reports', 'totalImpressions', 'totalClicks', 'totalEarnings'));
}
}

 
