@extends('internal/layouts/template')
@section('page_title', 'MAHASISWA')

@section('content')
    <div class="container-fluid">
        <!-- Card Totals Row -->
        <div class="row mb-4">
            <!-- Card 1: Total Mahasiswa -->
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-3">
                <div class="card stat-card-purple h-100 shadow-none">
                    <div class="card-body p-4">
                        <div class="icon-circle-purple mb-3">
                            <i class="fa fa-users"></i>
                        </div>
                        <h3 class="fw-bold text-black mb-1" style="line-height: 1.1; font-size: 22px;">{{ $totalMahasiswa }}</h3>
                        <div class="fw-bold fs-13 mb-1" style="color: #1e293b;">Total Mahasiswa</div>
                        <div class="fs-11 text-muted" style="color: #64748b !important;">Mahasiswa terdaftar</div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Total Program Studi -->
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-3">
                <div class="card stat-card-blue h-100 shadow-none">
                    <div class="card-body p-4">
                        <div class="icon-circle-blue mb-3">
                            <i class="fa fa-book"></i>
                        </div>
                        <h3 class="fw-bold text-black mb-1" style="line-height: 1.1; font-size: 22px;">{{ $totalProdi }}</h3>
                        <div class="fw-bold fs-13 mb-1" style="color: #1e293b;">Total Program Studi</div>
                        <div class="fs-11 text-muted" style="color: #64748b !important;">Program studi aktif</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs: Program Studi Filter -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex flex-wrap gap-2">
                    <div class="prodi-simple-tab active" data-prodi-name="">
                        All ({{ $totalMahasiswa }})
                    </div>
                    @foreach($programStudis as $prodi)
                        <div class="prodi-simple-tab" data-prodi-name="{{ $prodi->nama_program_studi }}">
                            {{ $prodi->nama_program_studi }} ({{ $prodi->mahasiswa_count }})
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Table Row -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-none border" style="border-radius: 16px;">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Daftar Mahasiswa</h4>
                        <div>
                            @can('mahasiswa.sinkron')
                                <button type="button" class="btn btn-success btn-sm shadow-sm me-1">
                                    <i class="fa fa-refresh me-1"></i>Sinkronisasi
                                </button>
                            @endcan
                            <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary btn-sm shadow-sm me-1">
                                <i class="fa fa-plus me-1"></i>Tambah Data
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table id="responsiveTable" class="display responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Foto</th>
                                    <th>NIM</th>
                                    <th>Nama Mahasiswa</th>
                                    <th>Program Studi</th>
                                    <th>Telp</th>
                                    <th>Email</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($mahasiswa as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <img class="rounded-circle" width="35" height="35" style="object-fit: cover;" 
                                                src="{{ $item->foto ? asset('storage/' . $item->foto) : asset('assets3/images/no-profile.jpg') }}"
                                                alt="Foto Mahasiswa">
                                        </td>
                                        <td>{{ $item->nim }}</td>
                                        <td>{{ $item->nama_mahasiswa }}</td>
                                        <td>{{ $item->programStudi->nama_program_studi ?? '-' }}</td>
                                        <td>{{ $item->no_hp }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>
                                            <div class="d-flex">
                                                <a href="{{ route('mahasiswa.edit', $item->id_mahasiswa) }}"
                                                    class="btn btn-warning light sharp me-1"
                                                    style="width: 32px; height: 32px; min-width: 32px; min-height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                                    title="Edit">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                <form action="{{ route('mahasiswa.destroy', $item->id_mahasiswa) }}" method="POST" class="delete-form">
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
    <style>
        .stat-card-purple {
            background-color: #faf5ff !important;
            border: 1px solid #e9d5ff !important;
            border-radius: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card-purple:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(168, 85, 247, 0.08);
        }
        .icon-circle-purple {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #a855f7;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .stat-card-blue {
            background-color: #eff6ff !important;
            border: 1px solid #bfdbfe !important;
            border-radius: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card-blue:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(59, 130, 246, 0.08);
        }
        .icon-circle-blue {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #3b82f6;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        /* Simple Clean B&W Tabs */
        .prodi-simple-tab {
            display: inline-flex;
            align-items: center;
            padding: 8px 16px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background-color: #ffffff;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease-in-out;
        }
        .prodi-simple-tab:hover {
            border-color: #94a3b8;
            background-color: #f8fafc;
            color: #0f172a;
        }
        .prodi-simple-tab.active {
            background-color: #8b5cf6 !important;
            border-color: #8b5cf6 !important;
            color: #ffffff !important;
            box-shadow: 0 4px 10px rgba(139, 92, 246, 0.15);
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

    @if (session('error'))
        <script>
            Swal.fire("Gagal!", "{{ session('error') }}", "error");
        </script>
    @endif

    <script>
        $(document).ready(function() {
            // Filter tab click handler
            $('.prodi-simple-tab').on('click', function() {
                $('.prodi-simple-tab').removeClass('active');
                $(this).addClass('active');
                
                var prodiName = $(this).data('prodi-name');
                var table = $('#responsiveTable').DataTable();
                
                if (prodiName === "") {
                    table.column(4).search('').draw();
                } else {
                    // Filter exactly matching the selected Program Studi (regex)
                    table.column(4).search('^' + prodiName + '$', true, false).draw();
                }
            });

            // Delete confirmation
            $(document).on('click', '.btn-delete-confirm', function(e) {
                e.preventDefault();
                var form = $(this).closest('form');
                
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data mahasiswa ini akan dihapus secara permanen!",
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
        });
    </script>
@endsection
