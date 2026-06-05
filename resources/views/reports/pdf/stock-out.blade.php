<!DOCTYPE html>
<html>
<head>

    <title>
        Laporan Barang Keluar
    </title>

    <style>

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 8px;
            text-align: left;
        }

        h2 {
            text-align: center;
        }

    </style>

</head>
<body>

<h2>
    Laporan Barang Keluar
</h2>

<table>

    <thead>

        <tr>

            <th>Kode</th>
            <th>Barang</th>
            <th>Jumlah</th>
            <th>Tanggal</th>

        </tr>

    </thead>

    <tbody>

        @foreach($stockOuts as $item)

            <tr>

                <td>
                    {{ $item->transaction_code }}
                </td>

                <td>
                    {{ $item->product->name }}
                </td>

                <td>
                    {{ $item->quantity }}
                </td>

                <td>
                    {{ $item->transaction_date }}
                </td>

            </tr>

        @endforeach

    </tbody>

</table>

</body>
</html>