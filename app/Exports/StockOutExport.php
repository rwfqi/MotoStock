<?php

namespace App\Exports;

use App\Models\StockOut;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StockOutExport implements
    FromCollection,
    WithHeadings
{
    public function collection()
    {
        return StockOut::with('product')
            ->get()
            ->map(function ($item) {

                return [

                    $item->transaction_code,

                    $item->product->name,

                    $item->quantity,

                    $item->transaction_date

                ];
            });
    }

    public function headings(): array
    {
        return [

            'Kode Transaksi',

            'Nama Barang',

            'Jumlah',

            'Tanggal'

        ];
    }
}