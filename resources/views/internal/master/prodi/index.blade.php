@extends('internal/layouts/template')
@section('page_title', 'PROGRAM STUDI')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Daftar Program Studi</h4>
                        <div class="d-flex" style="gap: 8px;">
                            @can('prodi.sinkron')
                                <button type="button" class="btn btn-success btn-sm shadow-sm">
                                    <i class="fa fa-refresh me-1"></i>Sinkronisasi
                                </button>
                            @endcan
                            <a href="" class="btn btn-primary btn-sm shadow-sm">
                                <i class="fa fa-plus me-2"></i>Tambah Data
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table id="responsiveTable" class="display responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Program Studi</th>
                                    <th>Nama Program Studi</th>
                                    <th>Jenjang</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($programStudi as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->kode_program_studi }}</td>
                                        <td>{{ $item->nama_program_studi }}</td>
                                        <td>{{ $item->jenjang }}</td>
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
                                        <td>
                                            <div class="d-flex">
                                                <a href=""
                                                    class="btn btn-warning light sharp me-1"
                                                    style="width: 32px; height: 32px; min-width: 32px; min-height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                                    title="Edit">
                                                    <i class="fa fa-pencil"></i>
                                                </a>

                                                <form action="" method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="btn btn-danger light sharp"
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
@endsection

@section('scripts')
    <script src="{{ asset('assets3/vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets3/vendor/datatables/responsive/responsive.js') }}"></script>
    <script src="{{ asset('assets3/js/plugins-init/datatables.init.js') }}"></script>
@endsection
