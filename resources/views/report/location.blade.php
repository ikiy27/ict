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
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #DAF7A6;
        }
    </style>
</head>
<body>
    <table class="table">
        <tr>
            <th>No.</th>
            <th>Asset</th>
            <th>Serial No.</th>
            <th>Location</th>
            <th style="width:100px">Date</th>
        <tr>
        @foreach($asets as $index => $val)
        <tr>
            <td>{{$index + 1}}</td>
            <td>{{$val->Asset}}</td>
            <td>{{$val->Serial}}</td>
            <td>{{$val->Location}}</td>
            <td>{{$val->Date}}</td>
        </tr>
        @endforeach


    </table>
</body>
</html>
