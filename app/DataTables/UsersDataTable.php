<?php

namespace App\DataTables;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

// Archivo de clase para DataTable. Aquí agregaremos la columna
// de visualización, los botones y todas las cosas.

class UsersDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<User> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {

        return (new EloquentDataTable($query))
            ->addColumn('action', 'users.action')
            // Para formatear la fecha a dd/mm/aaaa
            //->editColumn('created_at', function ($row) {
            //    return $row->created_at->format('d/m/Y');
            //})
            // Así evito que de error si la fecha es nula
            ->editColumn('created_at', function ($row) {
                return optional($row->created_at)->format('d/m/Y');
            })
            ->editColumn('updated_at', function ($row) {
                return optional($row->created_at)->format('d/m/Y');
            })
            ->setRowId('id')
            ->rawColumns(['action']);
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<User>
     */
    public function query(User $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
                    ->setTableId('users-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    ->orderBy(1)
                    ->selectStyleSingle()
                    ->buttons([
                        Button::make('excel'),
                        Button::make('csv'),
                        Button::make('pdf'),
                        Button::make('print'),
                        // Reemplazo Print por una instancia personalizada
                        /*Button::raw([
                            'extend' => 'print',
                            'text' => 'Imprimir',
                            'title' => 'Listado de usuarios',
                            'autoPrint' => true,
                            'customize' => 'function (win) {
                                $(win.document.body)
                                    .css("font-size", "10pt")
                                    .prepend("<h3 style=\"text-align:center;\">Listado de usuarios</h3>");
                            }',
                        ]),
                        */
                        Button::make('reset'),
                        Button::make('reload')
                    ])

                    ->parameters([
                        'dom' => 'Bfrtip',
                        'buttons' => ['excel', 'csv', 'pdf', 'print', 'reset', 'reload'],
                    ]);

    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::computed('action')
                  ->exportable(false)
                  ->printable(false)
                  ->width(60)
                  ->addClass('text-center'),
            Column::make('id'),
            //Column::make('action'),
            Column::make('name'),
            Column::make('email'),
            Column::make('created_at'),
            Column::make('updated_at'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Users_' . date('YmdHis');
    }
}
