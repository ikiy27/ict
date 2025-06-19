<!DOCTYPE html>
<html>
<head>
    <title>Laporan Berdasarkan Lokasi</title>
    <style>
        /* Add any custom styles here */
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 4px;
            text-align: left;
        }
        th {
            background-color: #DAF7A6;
        }
    </style>
</head>
<body>
    <<table class="table">
        <thead>
            <tr>
                <th>No.</th>
                <th>Asset</th>
                <th>Serial No.</th>
                <th>Location</th>
                <th>Supplier</th>
                <th>Brand</th>
                <th>Holder</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($asets as $index => $aset)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $aset->Asset }}</td>
                    <td>{{ $aset->Serial }}</td>
                    <td>{{ $aset->Location }}</td>
                    <td>{{ $aset->Supplier }}</td>
                    <td>{{ $aset->Brand }}</td>
                    <td>{{ $aset->Holder }}</td>
                    <td>{{ $aset->Date }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
