import $ from 'jquery';
import DataTable from 'datatables.net-bs5';
import './dashboard';
import Swal from 'sweetalert2';

window.$ = window.jQuery = $;
window.Swal = Swal;

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.datatable').forEach((table) => {
        new DataTable(table, {
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            language: {
                lengthMenu: 'Tampilkan _MENU_ data per halaman',
                search: 'Cari:',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data',
                zeroRecords: 'Data tidak ditemukan',
                paginate: {
                    first: 'Pertama',
                    last: 'Terakhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            }
        });
    });
});
