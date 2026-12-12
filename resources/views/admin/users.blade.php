@section('scripts')
<link rel="stylesheet" href="https://cloudflare.com">
<script src="https://cloudflare.com"></script>

<script>
    $(document).ready(function() {
        const token = typeof API_TOKEN !== 'undefined' ? API_TOKEN : '';

        $('#table_user').DataTable({
            ajax: {
                url: '{{ route("list-users") }}',
                dataSrc: "data",
                method: "GET",
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Accept': 'application/json'
                }
            },
            columns: [
                {
                    data: null,
                    render: function(data, type, row, meta) {
                        return meta.row + 1;
                    }
                },
                { data: 'name' },
                { data: 'email' },
                { data: 'phone' },
                { data: 'address' },
                { data: 'role' },
                {
                    data: null,
                    render: function(data, type, row) {
                        return `
                            <button class="btn btn-sm btn-warning btn-edit" data-id="${row.id}">Edit</button>
                            <button class="btn btn-sm btn-danger btn-delete" data-id="${row.id}">Delete</button>
                        `;
                    }
                }
            ],
            initComplete: function(settings, json) {
                if (json && json.message) {
                    toastr.success(json.message);
                }
            },
            error: function(xhr, error, thrown) {
                toastr.error('Gagal memuat data users.');
            }
        });

        // Tambah User
        $('#btnAdd').click(function() {
            $('#userForm')[0].reset();
            $('#id').val('');
            $('#userModalLabel').text('Tambah User');
            $('#userModal').modal('show');
        });

        // Simpan (Tambah / Edit)
        $('#userForm').submit(function(e) {
            e.preventDefault();
            const id = $('#id').val();
            const url = id ? `/api/users/${id}` : '/api/users';
            const method = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                method: method,
                data: $(this).serialize(),
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Accept': 'application/json'
                },
                success: function(response) {
                    $('#userModal').modal('hide');
                    $('#table_user').DataTable().ajax.reload();
                    toastr.success(response.message || 'Data user berhasil disimpan.');
                },
                error: function(xhr, status, error) {
                    toastr.error('Gagal menyimpan data user.');
                }
            });
        });

        // Edit User
        $('#table_user').on('click', '.btn-edit', function() {
            const id = $(this).data('id');
            $.ajax({
                url: `/api/users/${id}`,
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + token,
                    'Accept': 'application/json'
                },
                success: function(response) {
                    const user = response.data;
                    $('#id').val(user.id);
                    $('#name').val(user.name);
                    $('#email').val(user.email);
                    $('#phone').val(user.phone);
                    $('#address').val(user.address);
                    $('#role').val(user.role);
                    $('#userModalLabel').text('Edit User');
                    $('#userModal').modal('show');
                },
                error: function(xhr, status, error) {
                    toastr.error('Gagal memuat data user.');
                }
            });
        });

        // Delete User
        $('#table_user').on('click', '.btn-delete', function() {
            const id = $(this).data('id');
            if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
                $.ajax({
                    url: `/api/users/${id}`,
                    method: 'DELETE',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    },
                    success: function(response) {
                        $('#table_user').DataTable().ajax.reload();
                        toastr.success(response.message || 'Data user berhasil dihapus.');
                    },
                    error: function(xhr, status, error) {
                        toastr.error('Gagal menghapus data user.');
                    }
                });
            }
        });
    });
</script>
@endsection
