<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CampOperationsService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(protected CampOperationsService $operations) {}

    public function index(Request $request): View
    {
        $period = $request->input('period', 'this_month');
        $reportType = $request->input('type', 'all');
        $search = $request->input('q');

        $report = $this->operations->getFinancialReport($period, $reportType, $search);

        return view('admin.reports.index', [
            'period' => $period,
            'reportType' => $reportType,
            'search' => $search,
            'rows' => $report['rows'],
            'summary' => $report['summary'],
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $period = $request->input('period', 'this_month');
        $reportType = $request->input('type', 'all');
        $search = $request->input('q');

        $report = $this->operations->getFinancialReport($period, $reportType, $search);
        $rows = $report['rows'];

        $filename = "laporan-finansial-campease-{$period}.csv";

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($rows, $report) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, [
                'Tanggal',
                'Kode Ref',
                'Kategori Laporan',
                'Keterangan',
                'Jumlah Biaya (Rp)',
            ]);

            foreach ($rows as $row) {
                fputcsv($file, [
                    $row['date'],
                    $row['code'],
                    $row['category'],
                    $row['description'],
                    $row['amount'],
                ]);
            }

            fputcsv($file, []);
            fputcsv($file, ['Total Pendapatan Kotor', '', '', '', $report['summary']['gross_total']]);
            fputcsv($file, ['Pendapatan Glamping', '', '', '', $report['summary']['glamping_total']]);
            fputcsv($file, ['Pendapatan Sewa Alat', '', '', '', $report['summary']['rental_total']]);
            fputcsv($file, ['Penerimaan Denda', '', '', '', $report['summary']['fine_total']]);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
