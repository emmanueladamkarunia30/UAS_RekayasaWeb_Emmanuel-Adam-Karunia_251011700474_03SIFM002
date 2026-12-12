<script>
    $(function () {
        $('#{{ $id }}').DataTable({
            pageLength: 5,
            lengthMenu: [5, 10, 25, 50],
            columnDefs: [{ orderable: false, targets: {!! json_encode($nosort) !!} }],
            language: {
                search: 'Search:',
                lengthMenu: 'Show _MENU_ entries',
                info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                infoEmpty: 'Showing 0 to 0 of 0 entries',
                emptyTable: 'Belum ada data.',
                zeroRecords: 'Data tidak ditemukan.',
                paginate: { previous: 'Previous', next: 'Next' }
            }
        });
    });
</script>
