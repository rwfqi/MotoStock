<?php

namespace App\Http\Controllers;

use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\Http\Request;
use App\Exports\StockInExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StockOutExport;
use Barryvdh\DomPDF\Facade\Pdf;


class ReportController extends Controller
{
    public function stockIn(Request $request)
    {
        $query = StockIn::with([
            'product',
            'user'
        ]);

        if ($request->start_date)
        {
            $query->whereDate(
                'transaction_date',
                '>=',
                $request->start_date
            );
        }

        if ($request->end_date)
        {
            $query->whereDate(
                'transaction_date',
                '<=',
                $request->end_date
            );
        }

        $stockIns = $query
            ->latest()
            ->paginate(15);

        return view(
            'reports.stock-in',
            compact('stockIns')
        );
    }

    public function stockOut(Request $request)
    {
        $query = StockOut::with([
            'product',
            'user'
        ]);

        if ($request->start_date)
        {
            $query->whereDate(
                'transaction_date',
                '>=',
                $request->start_date
            );
        }

        if ($request->end_date)
        {
            $query->whereDate(
                'transaction_date',
                '<=',
                $request->end_date
            );
        }

        $stockOuts = $query
            ->latest()
            ->paginate(15);

        return view(
            'reports.stock-out',
            compact('stockOuts')
        );
    }
    public function exportStockIn()
    {
        return Excel::download(
            new StockInExport,
            'laporan_barang_masuk.xlsx'
        );
    }
    public function exportStockOut()
    {
        return Excel::download(
            new StockOutExport,
            'laporan_barang_keluar.xlsx'
        );
    }
    public function exportStockInPdf(Request $request)
    {
     
        $query = StockIn::with('product');

        if ($request->start_date) {

            $query->whereDate(
                'transaction_date',
                '>=',
                $request->start_date
            );

        }

        if ($request->end_date) {

            $query->whereDate(
                'transaction_date',
                '<=',
                $request->end_date
            );

        }

        $stockIns = $query->get();

        $pdf = Pdf::loadView(
            'reports.pdf.stock-in',
            compact('stockIns')
        );

        return $pdf->download(
            'laporan_barang_masuk.pdf'
        );
    }
    public function exportStockOutPdf(Request $request)
        {
            $query = StockOut::with('product');

            if ($request->start_date) {
                $query->whereDate(
                    'transaction_date',
                    '>=',
                    $request->start_date
                );
            }

            if ($request->end_date) {
                $query->whereDate(
                    'transaction_date',
                    '<=',
                    $request->end_date
                );
            }

            $stockOuts = $query->get();

            $pdf = Pdf::loadView(
                'reports.pdf.stock-out',
                compact('stockOuts')
            );

            return $pdf->download(
                'laporan_barang_keluar.pdf'
            );
        }
    public function printStockIn(Request $request)
    {
       $query = StockIn::with('product');

        if ($request->start_date) {

            $query->whereDate(
                'transaction_date',
                '>=',
                $request->start_date
            );

        }

        if ($request->end_date) {

            $query->whereDate(
                'transaction_date',
                '<=',
                $request->end_date
            );

        }

    $stockIns = $query->get();

        return view(
            'reports.print.stock-in',
            compact('stockIns')
        );
    }
    public function printStockOut(Request $request)
    {
        $query = StockOut::with('product');

        if ($request->start_date) {
            $query->whereDate(
                'transaction_date',
                '>=',
                $request->start_date
            );
        }

        if ($request->end_date) {
            $query->whereDate(
                'transaction_date',
                '<=',
                $request->end_date
            );
        }

        $stockOuts = $query->get();

        return view(
            'reports.print.stock-out',
            compact('stockOuts')
        );
    }
}