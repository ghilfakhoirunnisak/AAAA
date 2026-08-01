@extends('internal/layouts/template')
@section('page_title', 'RUANGAN UJIAN')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Daftar Ruangan Ujian</h4>
                        @can('ruangan.create')
                            <a href="{{ route('ruangan.create') }}" class="btn btn-primary btn-sm shadow-sm">
                                <i class="fa fa-plus me-2"></i>Tambah Data
                            </a>
                        @endcan
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example" class="display min-w850">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Ruangan</th>
                                        <th>Lokasi</th>
                                        <th>Kapasitas</th>
                                        <th>Status</th>
                                        @canany(['ruangan.edit', 'ruangan.delete'])
                                            <th>Aksi</th>
                                        @endcanany
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($ruangan as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->nama_ruangan }}</td>
                                            <td>{{ $item->lokasi }}</td>
                                            <td>{{ $item->kapasitas }} Peserta</td>
                                            <td>
                                                @if ($item->status == 'aktif')
                                                    <span class="badge light badge-success border border-success">
                                                        Aktif
                                                    </span>
                                                @else
                                                    <span class="badge light badge-danger border border-danger">
                                                        Non-Aktif
                                                    </span>
                                                @endif
                                            </td>
                                            @canany(['ruangan.edit', 'ruangan.delete'])
                                                <td>
                                                    <div class="d-flex">
                                                        @can('ruangan.edit')
                                                            <a href="{{ route('ruangan.edit', $item->id_ruangan) }}"
                                                                class="btn btn-warning light sharp me-1"
                                                                style="width: 32px; height: 32px; min-width: 32px; min-height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                                                title="Edit">
                                                                <i class="fa fa-pencil"></i>
                                                            </a>
                                                        @endcan
                                                        @can('ruangan.delete')
                                                            <form action="{{ route('ruangan.destroy', $item->id_ruangan) }}"
                                                                method="POST" class="delete-form">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button"
                                                                    class="btn btn-danger light sharp btn-delete-confirm"
                                                                    style="width: 32px; height: 32px; min-width: 32px; min-height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                                                    title="Hapus">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        @endcan
                                                    </div>
                                                </td>
                                            @endcanany
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <link href="{{ asset('assets3/vendor/datatables/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets3/vendor/bootstrap-select/dist/css/bootstrap-select.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets3/vendor/datatables/responsive/responsive.css') }}" rel="stylesheet">
    <link href="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
@endsection

@section('scripts')
    <script src="{{ asset('assets3/vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets3/vendor/datatables/responsive/responsive.js') }}"></script>
    <script src="{{ asset('assets3/js/plugins-init/datatables.init.js') }}"></script>
    <script src="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.js') }}"></script>

    @if (session('success'))
        <script>
            Swal.fire("Berhasil!", "{{ session('success') }}", "success");
        </script>
    @endif

    @if (session('warning'))
        <script>
            Swal.fire("Perhatian!", "{{ session('warning') }}", "warning");
        </script>
    @endif

    <script>
        $(document).on('click', '.btn-delete-confirm', function(e) {
            e.preventDefault();
            var form = $(this).closest('form');

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data ini akan dihapus secara permanen atau dinonaktifkan!",
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#aaa',
                confirmButtonText: 'Ya, eksekusi!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.value) {
                    form.submit();
                }
            });
        });
    </script>
@endsection
