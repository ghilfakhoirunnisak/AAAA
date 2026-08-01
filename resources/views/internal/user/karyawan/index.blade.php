@extends('internal/layouts/template')
@section('page_title', 'DATA KARYAWAN')

@section('content')
    <div class="container-fluid">
        <div class="col-12">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Daftar Karyawan</h4>
                        <div class="d-flex" style="gap: 8px;">
                            @can('karyawan.sinkron')
                                <form id="sync-form" action="{{ route('karyawan.sync') }}" method="POST" style="display: none;">
                                    @csrf
                                </form>
                                <button type="button" id="btn-sync" class="btn btn-success btn-sm shadow-sm">
                                    <i class="fa fa-refresh me-1"></i>Sinkronisasi
                                </button>
                            @endcan
                            <a href="{{ route('karyawan.create') }}" class="btn btn-primary btn-sm shadow-sm">
                                <i class="fa fa-plus me-1"></i>Tambah Data
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table id="responsiveTable" class="display responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NIK</th>
                                    <th>Foto</th>
                                    <th>Nama Karyawan</th>
                                    <th>No. HP</th>
                                    <th>Email</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($karyawan as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->nik }}</td>
                                        <td>
                                            <img class="rounded-circle" width="35" height="35" style="object-fit: cover;"
                                                src="{{ $item->foto ? asset('storage/' . $item->foto) : asset('assets3/images/no-profile.jpg') }}"
                                                alt="Foto Karyawan">
                                        </td>
                                        <td>{{ $item->nama_karyawan }}</td>
                                        <td>{{ $item->no_hp }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>
                                            <div class="d-flex">
                                                <a href="{{ route('karyawan.edit', $item->id_karyawan) }}"
                                                    class="btn btn-warning light sharp me-1"
                                                    style="width: 32px; height: 32px; min-width: 32px; min-height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                                    title="Edit">
                                                    <i class="fa fa-pencil"></i>
                                                </a>

                                                <form action="{{ route('karyawan.destroy', $item->id_karyawan) }}" method="POST" class="delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger light sharp btn-delete-confirm"
                                                        style="width: 32px; height: 32px; min-width: 32px; min-height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                                        title="Hapus">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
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

    @if (session('error'))
        <script>
            Swal.fire("Gagal!", "{{ session('error') }}", "error");
        </script>
    @endif

    <script>
        $(document).ready(function() {
            $(document).on('click', '.btn-delete-confirm', function(e) {
                e.preventDefault();
                var form = $(this).closest('form');

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data karyawan ini akan dihapus secara permanen!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#aaa',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.value) {
                        form.submit();
                    }
                });
            });

            $(document).on('click', '#btn-sync', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Sinkronisasi Data?',
                    text: "Data karyawan akan disinkronkan dengan data dari SSO.",
                    type: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#aaa',
                    confirmButtonText: 'Ya, Sinkronkan!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.value) {
                        Swal.fire({
                            title: 'Mohon Tunggu',
                            text: 'Sedang mensinkronkan data dari SSO...',
                            allowOutsideClick: false,
                            showConfirmButton: false,
                            onBeforeOpen: () => {
                                Swal.showLoading();
                            }
                        });
                        $('#sync-form').submit();
                    }
                });
            });
        });
    </script>
@endsection
