@extends('internal/layouts/template')
@section('page_title', 'DATA ALAT')

@section('content')
    <div class="container-fluid">
        <!-- row -->
        <div class="row">
            <!-- Card Total Alat -->
            <div class="col-xl-4 col-xxl-4 col-lg-4 col-sm-6">
                <div class="widget-stat card">
                    <div class="card-body p-4">
                        <div class="media ai-icon">
                            <span class="me-3 bgl-primary text-primary">
                                <i class="fa fa-wrench" style="font-size: 24px;"></i>
                            </span>
                            <div class="media-body">
                                <p class="mb-1">Total Alat</p>
                                <h4 class="mb-0">{{ $totalAlat }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Total Alat Habis Pakai -->
            <div class="col-xl-4 col-xxl-4 col-lg-4 col-sm-6">
                <div class="widget-stat card">
                    <div class="card-body p-4">
                        <div class="media ai-icon">
                            <span class="me-3 bgl-warning text-warning">
                                <i class="fa fa-recycle" style="font-size: 24px;"></i>
                            </span>
                            <div class="media-body">
                                <p class="mb-1">Alat Habis Pakai</p>
                                <h4 class="mb-0">{{ $totalHabisPakai }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Total Alat Non Habis Pakai -->
            <div class="col-xl-4 col-xxl-4 col-lg-4 col-sm-6">
                <div class="widget-stat card">
                    <div class="card-body p-4">
                        <div class="media ai-icon">
                            <span class="me-3 bgl-info text-info">
                                <i class="fa fa-cube" style="font-size: 24px;"></i>
                            </span>
                            <div class="media-body">
                                <p class="mb-1">Alat Non-Habis Pakai</p>
                                <h4 class="mb-0">{{ $totalNonHabisPakai }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Daftar Peralatan</h4>
                        @can('alat.create')
                            <a href="{{ route('alat.create') }}" class="btn btn-primary btn-sm shadow-sm">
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
                                        <th>Kode Alat</th>
                                        <th>Nama Alat</th>
                                        <th>Jenis Alat</th>
                                        <th>Satuan</th>
                                        <th>Deskripsi</th>
                                        @canany(['alat.edit', 'alat.delete'])
                                            <th>Aksi</th>
                                        @endcanany
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($alat as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td><code>{{ $item->kode_alat ?? '-' }}</code></td>
                                            <td>{{ $item->nama_alat }}</td>
                                            <td>
                                                @if ($item->jenis_alat == 'habis_pakai')
                                                    <span class="badge light badge-warning border border-warning">
                                                        Habis Pakai
                                                    </span>
                                                @else
                                                    <span class="badge light badge-info border border-info">
                                                        Non-Habis Pakai
                                                    </span>
                                                @endif
                                            </td>
                                            <td>{{ $item->satuan }}</td>
                                            <td>{{ $item->deskripsi ?? '-' }}</td>
                                            @canany(['alat.edit', 'alat.delete'])
                                                <td>
                                                    <div class="d-flex">
                                                        @can('alat.edit')
                                                            <a href="{{ route('alat.edit', $item->id_alat) }}"
                                                                class="btn btn-warning light sharp me-1"
                                                                style="width: 32px; height: 32px; min-width: 32px; min-height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                                                title="Edit">
                                                                <i class="fa fa-pencil"></i>
                                                            </a>
                                                        @endcan
                                                        @can('alat.delete')
                                                            <form action="{{ route('alat.destroy', $item->id_alat) }}"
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
                text: "Data ini akan dihapus secara permanen!",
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
