<?php

return [
    App\Providers\AppServiceProvider::class,
     /*
    Proveedores para Yajra
    Nos va a permitir usar DataTables.
    */
    Yajra\DataTables\DataTablesServiceProvider::class,
	Yajra\DataTables\ButtonsServiceProvider::class,
    Barryvdh\Snappy\ServiceProvider::class,
];

