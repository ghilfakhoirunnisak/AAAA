@extends('internal/layouts/template')
@section('page_title', 'PENGUJI EKSTERNAL')

@section('content')
    <div class="container-fluid">
        <div class="col-12">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Daftar Penguji Eksternal</h4>
                        @can('penguji-eksternal.create')
                            <a href="{{ route('penguji-eksternal.create') }}" class="btn btn-primary btn-sm shadow-sm">
                                <i class="fa fa-plus me-2"></i>Tambah Data
                            </a>
                        @endcan
                    </div>
                    <div class="card-body">
                        <table id="responsiveTable" class="display responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>Nama Penguji</th>
                                    <th>Instansi</th>
                                    <th>Telp</th>
                                    <th>Email</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pengujiEksternal as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <img class="rounded-circle" width="35" height="35"
                                                style="object-fit: cover;"
                                                src="{{ $item->foto ? asset('storage/' . $item->foto) : asset('assets3/images/no-profile.jpg') }}"
                                                alt="Foto Penguji">
                                        </td>
                                        <td>{{ $item->nama_penguji_eksternal }}</td>
                                        <td>{{ $item->instansi }}</td>
                                        <td>{{ $item->no_hp }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>
                                            <div class="d-flex">
                                                @can('penguji-eksternal.edit')
                                                    <a href="{{ route('penguji-eksternal.edit', $item->id_penguji_eksternal) }}"
                                                        class="btn btn-warning light sharp me-1"
                                                        style="width: 32px; height: 32px; min-width: 32px; min-height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                                        title="Edit">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                @endcan
                                                @can('penguji-eksternal.delete')
                                                    <form
                                                        action="{{ route('penguji-eksternal.destroy', $item->id_penguji_eksternal) }}"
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
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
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
