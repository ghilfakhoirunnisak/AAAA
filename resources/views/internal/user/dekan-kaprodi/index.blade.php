@extends('internal/layouts/template')
@section('page_title', 'DATA DEKAN & KAPRODI')

@section('content')
    <div class="container-fluid">
        <div class="col-12">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Daftar Dekan & Kaprodi</h4>
                        @can('dekan-kaprodi.sinkron')
                            <button type="button" class="btn btn-success btn-sm shadow-sm">
                                <i class="fa fa-refresh me-1"></i>Sinkronisasi
                            </button>
                        @endcan
                    </div>
                    <div class="card-body">
                        <table id="responsiveTable" class="display responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>Nama Dosen</th>
                                    <th>NIDN</th>
                                    <th>No. HP</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($dosen as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <img class="rounded-circle" width="35" height="35" style="object-fit: cover;"
                                                src="{{ $item->foto ? asset('storage/' . $item->foto) : asset('assets3/images/no-profile.jpg') }}"
                                                alt="Foto Dosen">
                                        </td>
                                        <td>{{ $item->nama_dosen }}</td>
                                        <td>{{ $item->nidn }}</td>
                                        <td>{{ $item->no_hp }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>
                                            @foreach ($item->user->roles ?? [] as $role)
                                                @if (in_array($role->name, ['Dekan', 'Kaprodi']))
                                                    <span class="badge px-2 py-1 me-1"
                                                        style="background-color: #f3e8ff; color: #7c3aed; font-size: 11px; font-weight: 600;">
                                                        {{ $role->name }}
                                                    </span>
                                                @endif
                                            @endforeach
                                        </td>
                                        <td>
                                            <div class="d-flex">
                                                @can('dosen.edit')
                                                    <a href="{{ route('dosen.edit', $item->id_dosen) }}"
                                                        class="btn btn-warning light sharp me-1"
                                                        style="width: 32px; height: 32px; min-width: 32px; min-height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                                        title="Edit">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                @endcan
                                                @can('dosen.delete')
                                                    <form action="{{ route('dosen.destroy', $item->id_dosen) }}"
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
                    text: "Data dosen ini akan dihapus secara permanen!",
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
        });
    </script>
@endsection
