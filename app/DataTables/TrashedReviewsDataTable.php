<?php

namespace App\DataTables;

use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class TrashedReviewsDataTable extends DataTable
{
    public function dataTable($query)
    {
        return datatables()
            ->query($query)
            ->editColumn('images', function ($row) {
                if (!$row->images) return '-';
                $paths = explode(',', $row->images);
                $html = '';
                foreach ($paths as $path) {
                    $url = asset('storage/review_media/' . basename($path));
                    $html .= "<a href='{$url}' target='_blank'><img src='{$url}' width='60' class='img-thumbnail me-1 mb-1' /></a>";
                }
                return $html;
            })
            ->addColumn('action', function ($row) {
                if ($row->deleted_at) {
                    return '
                        <form method="POST" action="' . route('reviews.restore', $row->review_id) . '" style="display:inline-block;">
                            ' . csrf_field() . '
                            <button type="submit" class="btn btn-sm btn-warning">Restore</button>
                        </form>
                    ';
                }
                return '';
            })
            ->rawColumns(['action', 'images'])
            ->setRowId('review_id');
    }

    public function query()
    {
        $reviews = DB::table('reviews as r')
            ->leftJoin('customer as c', 'r.customer_id', '=', 'c.customer_id')
            ->leftJoin('item as i', 'r.item_id', '=', 'i.item_id')
            ->leftJoin('review_images as ri', 'r.review_id', '=', 'ri.review_id')
            ->whereNotNull('r.deleted_at')
            ->select(
                'r.review_id',
                'r.orderinfo_id',
                'r.customer_id',
                'r.item_id',
                'r.rating',
                'r.review_text',
                'r.deleted_at',
                DB::raw('GROUP_CONCAT(ri.image_path) as images'),
                DB::raw("CONCAT(c.fname, ' ', c.lname) as customer"),
                'i.item_name as item'
            )
            ->groupBy(
                'r.review_id',
                'r.orderinfo_id',
                'r.customer_id',
                'r.item_id',
                'r.rating',
                'r.review_text',
                'r.deleted_at',
                'c.fname',
                'c.lname',
                'i.item_name'
            );
        return $reviews;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('trashed-reviews-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom(
                "<'row mb-3'<'col-md-6 d-flex align-items-center gap-2'B><'col-md-6 text-end'f>>" .
                "rt" .
                "<'row mt-3'<'col-md-6'i><'col-md-6 text-end'p>>"
            )
            ->orderBy(1)
            ->parameters([
                'buttons' =>  ['export', 'print', 'reset', 'reload', 'pdf', 'excel'],
                'language' => [
                    'search' => '_INPUT_',
                    'searchPlaceholder' => 'Search reviews...',
                    'paginate' => [
                        'previous' => '&laquo;',
                        'next' => '&raquo;',
                    ],
                ],
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(120)
                ->addClass('text-center')
                ->title(value: 'Actions'),
            Column::make('review_id')->title('Review ID'),
            Column::make('orderinfo_id')->title('Order ID'),
            Column::make('customer')->title('Customer Name'),
            Column::make('item')->title('Item Name'),
            Column::make('rating')->title('Rating'),
            Column::make('review_text')->title('Review Text'),
            Column::make('images')->title('Media Files'),
        ];
    }

    protected function filename(): string
    {
        return 'Trashed_Reviews_' . date('YmdHis');
    }
}
