<!DOCTYPE html>
<html lang="en">

<head>
    <title>{{ $file_name }}</title>
</head>
<style>
    /*-------------------------------*/
    .lds-facebook {
        display: inline-block;
        position: absolute;
        z-index: 1;
        left: 50%;
        top: 50%;
        width: 80px;
        height: 80px;
    }

    th {
        text-transform: uppercase;
    }

    .lds-facebook div {
        display: inline-block;
        position: absolute;
        left: 8px;
        width: 16px;
        background: #3691ED;
        animation: lds-facebook 0.5s cubic-bezier(0, 0.5, 0.5, 1) infinite;
    }

    .lds-facebook div:nth-child(1) {
        left: 8px;
        animation-delay: -0.24s;
    }

    .lds-facebook div:nth-child(2) {
        left: 32px;
        animation-delay: -0.12s;
    }

    .lds-facebook div:nth-child(3) {
        left: 56px;
        animation-delay: 0;
    }

    @keyframes lds-facebook {
        0% {
            top: 8px;
            height: 64px;
        }

        50%,
        100% {
            top: 24px;
            height: 32px;
        }
    }
</style>
<link href="{{ url ('asset/css/bootstrap.min.css') }}" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.3.1/js/dataTables.min.js"></script>
<link href="https://cdn.datatables.net/2.3.1/css/dataTables.dataTables.min.css" rel="stylesheet">

<script src="https://cdn.datatables.net/buttons/3.2.3/js/dataTables.buttons.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.3/js/buttons.dataTables.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.3/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/3.2.3/js/buttons.print.min.js"></script>
<!-- {{ date_default_timezone_set("Asia/Jakarta"); }} -->
<body>
<div style="overflow-x:auto;">
    <h3 id='judul'>{{ $stitle }}</h3>
    <table style='border-left: 5px solid red;'>
        <tr>
            <td>Periode</td>
            <td>:</td>
            <td>{{ @$get_emp->joindt.' - '.@$get_emp->resigndt }}</td>
        </tr>
        <tr>
            <td>Divisi</td>
            <td>:</td>
            <td>{{ @$get_emp->subdept }}</td>
        </tr>
        <tr>
            <td>Cabang</td>
            <td>:</td>
            <td>{{ @$get_emp->branch }}</td>
        </tr>
    </table>
    <br>
    <div id='loader' class='lds-facebook'>
        <div></div>
        <div></div>
        <div></div>
    </div>
    <table class='display table table-bordered' id='table-export'>
        <thead>
            <tr style='white-space: nowrap;'>
                <?php foreach ($kolom as $rk) {
                    echo '<th>' . $rk . '</th>';
                } ?>
            </tr>
        </thead>
        <tbody>
            <tr style='white-space: nowrap;'>
                <?php
                foreach ($baris[0] as $value) {
                    if ((!isset($value)) || ($value == "")) {
                        echo "<td></td>";
                    } else {
                        $value = @str_replace('\r', '', $value);
                        $value = @str_replace('\t', '', $value);
                        $value = @str_replace('\n', '', $value);
                        $value = @str_replace('\s', '', $value);
                        $value = @str_replace('"', '', $value);
                        echo "<td>" . $value . "</td>";
                    }
                }
                ?>
            </tr>
        </tbody>
    </table>

</div>

<script>
    $('#loader').remove();
    $(document).ready(function() {
        $('#table-export').DataTable({
            responsive: true,
            paging: false,
            buttons: [
                'copy', 'excel', 'csv', 'pdf'
            ],
            layout: {
                topStart: 'buttons'
            }
        });
    });
</script>
</body>
</html>