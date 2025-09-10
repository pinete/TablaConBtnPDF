{{--<!DOCTYPE html>
<html>
<head>
    <title>Laravel Yajra Datatables Export to Excel Button Example - ItSolutionStuff.com</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.0.3/css/buttons.dataTables.min.css">

    <link href="https://cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
    <script src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.0.3/js/dataTables.buttons.min.js"></script>

    <!-- Exportación a Excel -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.0.3/js/buttons.html5.min.js"></script>

    <!-- Exportación a PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>

    <!-- Botón de impresión -->
    <script src="https://cdn.datatables.net/buttons/1.0.3/js/buttons.print.min.js"></script>

    <script src="/vendor/datatables/buttons.server-side.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

</head>
<body>
    <div class="container">
        <h1>Laravel Yajra Datatables Export to Excel Button Example - ItSolutionStuff.com</h1>
        {!! $dataTable->table() !!}
    </div>
</body>
{!! $dataTable->scripts() !!}

</html>
--}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Exportación de usuarios - Laravel Yajra DataTables</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap y estilos de DataTables -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css">
    {{--<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.0.3/css/buttons.dataTables.min.css"> --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Listado de usuarios con exportación</h2>
        {!! $dataTable->table(['class' => 'table table-bordered'],true) !!}
    </div>

    <!-- jQuery y Bootstrap -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>

    <!-- DataTables y extensiones -->
    <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.0.3/js/dataTables.buttons.min.js"></script>

    <!-- Botones de exportación -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    {{--<script src="https://cdn.datatables.net/buttons/1.0.3/js/buttons.html5.min.js"></script>--}}
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    {{--<script src="https://cdn.datatables.net/buttons/1.0.3/js/buttons.print.min.js"></script> --}}
     <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

    <!-- Script del servidor -->
    <script src="/vendor/datatables/buttons.server-side.js"></script>

    {!! $dataTable->scripts() !!}

    {{-- Script para controlar el botón de imprimir y evitar que salgan los botones de las lineas  --}}
    <script>
    $(document).ready(function() {
        let table = $('#users-table').DataTable();

        table.button('.buttons-print').action(function (e, dt, node, config) {
            // Clonar la tabla
            let tableClone = $('#users-table').clone();

            // Eliminar la columna de acciones (suponiendo que es la primera)
            tableClone.find('thead th:first-child').remove();
            tableClone.find('tbody td:first-child').remove();

            // Crear la ventana de impresión
            let printWindow = window.open('', '', 'height=600,width=800');
            printWindow.document.write('<html><head><title>Listado de usuarios</title>');
            printWindow.document.write('<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">');
            printWindow.document.write('<style>');
            printWindow.document.write('body{font-family:Arial; font-size:12pt;}');
            printWindow.document.write('table{width:100%; border-collapse:collapse;}');
            printWindow.document.write('th, td{border:1px solid #ccc; padding:8px;}');
            printWindow.document.write('</style>');
            printWindow.document.write('</head><body>');
            printWindow.document.write('<h2>Listado de usuarios – ' + new Date().toLocaleDateString() + '</h2>');
            printWindow.document.write(tableClone.wrap('<div>').parent().html());
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            printWindow.focus();

            setTimeout(function() {
                printWindow.print();
                printWindow.close();
            }, 500);
        });
    });
    </script>
</body>
</html>

