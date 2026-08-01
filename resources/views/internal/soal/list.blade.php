@extends('internal/layouts/template')
@section('page_title', 'SOAL UJIAN OSCE')

@section('content')
    <div class="container-fluid">
        <div class="col-12">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Daftar Soal Ujian - {{ $periode->nama_periode }}</h4>
                        <div class="d-flex align-items-center gap-2">
                            @can('soal.create')
                                <a href="{{ route('soal.create', ['id_periode' => $periode->id_periode]) }}"
                                    class="btn btn-primary btn-sm shadow-sm">
                                    <i class="fa fa-plus me-2"></i>Tambah Data
                                </a>
                            @endcan
                        </div>
                    </div>
                    <div class="card-body">
                        <table id="responsiveTable" class="display responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th style="min-width: 250px;">Judul Soal</th>
                                    <th>Waktu</th>
                                    <th>Kategori</th>
                                    <th>Laboran</th>
                                    <th>Penulis</th>
                                    @canany(['soal.detail', 'soal.edit', 'soal.delete'])
                                        <th>Aksi</th>
                                    @endcanany
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($soal as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="font-w600 text-black"
                                            style="white-space: normal !important; min-width: 250px;">
                                            {{ $item->judul_tema }}</td>
                                        <td>{{ $item->waktu_tema }} Menit</td>
                                        <td>
                                            @if ($item->kategoriTema)
                                                <span
                                                    class="badge bg-success">{{ $item->kategoriTema->nama_kategori_tema }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->status_laboran == 'ada')
                                                <span class="badge bg-info">Ada</span>
                                            @else
                                                <span class="badge bg-danger">Tidak Ada</span>
                                            @endif
                                        </td>
                                        <td>{{ $item->penulis ?? '-' }}</td>
                                        @canany(['soal.detail', 'soal.edit', 'soal.delete'])
                                            <td class="text-center">
                                                <div class="dropdown">
                                                    <button class="btn btn-link p-0 border-0 bg-transparent text-muted"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <div class="dots-circle rounded-circle d-flex align-items-center justify-content-center"
                                                            style="width: 26px; height: 26px; background: rgba(0, 0, 0, 0.05); color: #64748b; cursor: pointer; margin: 0 auto;">
                                                            <i class="fa fa-ellipsis-v"></i>
                                                        </div>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-end shadow-sm border-0 py-1"
                                                        style="min-width: 120px; z-index: 1050;">
                                                        @can('soal.detail')
                                                            <a class="dropdown-item py-2"
                                                                href="{{ route('soal.show', $item->id_soal) }}">
                                                                <i class="fa fa-eye text-info me-2"></i> Detail
                                                            </a>
                                                        @endcan
                                                        @can('soal.edit')
                                                            <a class="dropdown-item py-2"
                                                                href="{{ route('soal.edit', $item->id_soal) }}">
                                                                <i class="fa fa-pencil text-warning me-2"></i> Edit
                                                            </a>
                                                        @endcan
                                                        <hr class="dropdown-divider my-1">
                                                        @can('soal.delete')
                                                            <form action="{{ route('soal.destroy', $item->id_soal) }}"
                                                                method="POST" class="d-inline m-0">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="dropdown-item text-danger py-2 btn-delete-confirm w-100 text-start"
                                                                    style="border: none; background: none;">
                                                                    <i class="fa fa-trash me-2"></i> Hapus
                                                                </button>
                                                            </form>
                                                        @endcan
                                                    </div>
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
@endsection

@section('styles')
    <link href="{{ asset('assets3/vendor/datatables/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets3/vendor/bootstrap-select/dist/css/bootstrap-select.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets3/vendor/datatables/responsive/responsive.css') }}" rel="stylesheet">
    <link href="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
    <style>
        .card,
        .card-body,
        .dataTables_wrapper,
        .table-responsive,
        table.dataTable {
            overflow: visible !important;
        }
    </style>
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
                text: "Data soal ini akan dihapus secara permanen!",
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
    </script>
@endsection
