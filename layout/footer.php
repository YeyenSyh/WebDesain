</div> 

<!-- jQuery (WAJIB untuk DataTables) -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- Bootstrap & Mazer -->
<script src="/peminjaman_alat/assets/compiled/js/bootstrap.js"></script>
<script src="/peminjaman_alat/assets/compiled/js/app.js"></script>

<!-- Inisialisasi DataTables -->
<script>
$(document).ready(function () {
    $('#table1').DataTable({
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            zeroRecords: "Data tidak ditemukan",
            paginate: {
                next: "›",
                previous: "‹"
            }
        }
    });
});
</script>

</body>
</html>
