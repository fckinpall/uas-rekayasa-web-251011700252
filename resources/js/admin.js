import $ from 'jquery';
import * as bootstrap from 'bootstrap';
import 'datatables.net-bs5';
import 'datatables.net-bs5/css/dataTables.bootstrap5.min.css';

window.$ = window.jQuery = $;
window.bootstrap = bootstrap;

$(function () {
    const table = $('#perabotTable');
    if (table.length && $.fn.DataTable) {
        table.DataTable({
            pageLength: 10,
            order: [[1, 'asc']],
            columnDefs: [
                { orderable: false, targets: [0, 2, -1] },
            ],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                paginate: {
                    first: 'Awal',
                    last: 'Akhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya',
                },
                emptyTable: 'Belum ada data perabot.',
            },
        });
    }
});