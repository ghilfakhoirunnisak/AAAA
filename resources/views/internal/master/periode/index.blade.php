@extends('internal/layouts/template')
@section('page_title', 'PERIODE')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Daftar Periode</h4>
                        @can('periode.create')
                            <a href="{{ route('periode.create') }}" class="btn btn-primary btn-sm shadow-sm">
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
                                        <th>Nama Periode</th>
                                        <th>Program Studi</th>
                                        <th>Tahun Akademik</th>
                                        <th>Semester</th>
                                        <th>Tanggal Pendaftaran</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($periode as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->nama_periode }}</td>
                                            <td>{{ $item->programStudi->nama_program_studi }}</td>
                                            <td>{{ $item->tahun_akademik }}</td>
                                            <td>
                                                @if ($item->semester == 'ganjil')
                                                    <span
                                                        class="badge light badge-primary border border-primary">Ganjil</span>
                                                @else
                                                    <span class="badge light badge-info border border-info">Genap</span>
                                                @endif
                                            </td>
                                            <td>
                                                @tglIndo($item->tanggal_mulai) s.d. @tglIndo($item->tanggal_selesai)
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @can('periode.detail')
                                                        <button type="button"
                                                            class="btn btn-info light sharp me-2 btn-detail-trigger"
                                                            style="width: 32px; height: 32px; min-width: 32px; min-height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                                            title="Detail">
                                                            <i class="fa fa-chevron-down text-info"></i>
                                                        </button>
                                                    @endcan

                                                    <div class="dropdown d-inline-block">
                                                        <button type="button" class="btn btn-secondary light sharp"
                                                            data-bs-toggle="dropdown"
                                                            style="width: 32px; height: 32px; min-width: 32px; min-height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"
                                                            title="Aksi">
                                                            <i class="fa fa-ellipsis-v"></i>
                                                        </button>

                                                        <div class="dropdown-menu dropdown-menu-end">
                                                            @can('periode.edit')
                                                                <a class="dropdown-item text-warning font-w600"
                                                                    href="{{ route('periode.edit', $item->id_periode) }}">
                                                                    <i class="fa fa-pencil me-2"></i>Edit
                                                                </a>
                                                            @endcan
                                                            @can('periode.delete')
                                                                <form action="{{ route('periode.destroy', $item->id_periode) }}"
                                                                    method="POST" class="delete-form d-inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="button"
                                                                        class="dropdown-item text-danger font-w600 btn-delete-confirm">
                                                                        <i class="fa fa-trash me-2"></i>Hapus
                                                                    </button>
                                                                </form>
                                                            @endcan

                                                        </div>
                                                    </div>

                                                    <div class="d-none detail-content">
                                                        <div class="p-4 text-start"
                                                            style="background-color: #ebf3fe !important; border-top: 1px solid #dcdcdc; border-bottom: 1px solid #dcdcdc; text-align: left !important;">
                                                            <div class="row">

                                                                <div class="col-md-6 mb-3 mb-md-0 text-start"
                                                                    style="text-align: left !important;">
                                                                    <h6 class="text-primary font-w600 text-start mb-3"
                                                                        style="text-align: left !important;">Informasi
                                                                        Periode Ujian</h6>
                                                                    <table
                                                                        class="table table-sm table-borderless mb-0 bg-transparent">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td style="width: 170px; text-align: left !important; padding: 6px 0;"
                                                                                    class="font-w600 text-black text-start">
                                                                                    Nama Periode</td>
                                                                                <td class="text-start"
                                                                                    style="text-align: left !important; padding: 6px 0;">
                                                                                    : {{ $item->nama_periode }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="font-w600 text-black text-start"
                                                                                    style="text-align: left !important; padding: 6px 0;">
                                                                                    Program Studi</td>
                                                                                <td class="text-start"
                                                                                    style="text-align: left !important; padding: 6px 0;">
                                                                                    :
                                                                                    {{ $item->programStudi->nama_program_studi }}
                                                                                    ({{ $item->programStudi->jenjang }})
                                                                                </td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="font-w600 text-black text-start"
                                                                                    style="text-align: left !important; padding: 6px 0;">
                                                                                    Tahun Akademik / Sem.</td>
                                                                                <td class="text-start"
                                                                                    style="text-align: left !important; padding: 6px 0;">
                                                                                    : {{ $item->tahun_akademik }} /
                                                                                    {{ ucfirst($item->semester) }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="font-w600 text-black text-start"
                                                                                    style="text-align: left !important; padding: 6px 0;">
                                                                                    Masa Pendaftaran</td>
                                                                                <td class="text-start"
                                                                                    style="text-align: left !important; padding: 6px 0;">
                                                                                    : @tglIndo($item->tanggal_mulai) s.d.
                                                                                    @tglIndo($item->tanggal_selesai)</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="font-w600 text-black text-start"
                                                                                    style="text-align: left !important; padding: 6px 0;">
                                                                                    Tata Tertib</td>
                                                                                <td class="text-start"
                                                                                    style="text-align: left !important; padding: 6px 0;">
                                                                                    :
                                                                                    @if ($item->file_tata_tertib)
                                                                                        <a href="{{ asset('storage/' . $item->file_tata_tertib) }}"
                                                                                            target="_blank"
                                                                                            class="btn btn-xs btn-info light">
                                                                                            <i
                                                                                                class="fa fa-file text-primary me-1"></i>Lihat
                                                                                            File
                                                                                        </a>
                                                                                    @else
                                                                                        <span class="text-muted">-</span>
                                                                                    @endif
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>

                                                                <div class="col-md-6 text-start"
                                                                    style="text-align: left !important;">
                                                                    <h6 class="text-primary font-w600 text-start mb-3"
                                                                        style="text-align: left !important;">Syarat
                                                                        Pendaftaran</h6>
                                                                    <table
                                                                        class="table table-bordered table-sm mb-0 bg-white">
                                                                        <thead>
                                                                            <tr style="background-color: #f8fafc;">
                                                                                <th style="width: 50px; text-align: center !important;"
                                                                                    class="text-center py-2">No</th>
                                                                                <th style="text-align: left !important;"
                                                                                    class="text-start py-2">Nama Syarat</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @if ($item->syarat->count() > 0)
                                                                                @foreach ($item->syarat as $sy)
                                                                                    <tr>
                                                                                        <td class="text-center py-2"
                                                                                            style="text-align: center !important;">
                                                                                            {{ $loop->iteration }}</td>
                                                                                        <td class="text-start font-w600 text-black py-2"
                                                                                            style="text-align: left !important;">
                                                                                            {{ $sy->nama_syarat }}</td>
                                                                                    </tr>
                                                                                @endforeach
                                                                            @else
                                                                                <tr>
                                                                                    <td colspan="2"
                                                                                        class="text-center text-muted py-2">
                                                                                        Belum ada syarat pendaftaran yang
                                                                                        dipilih.</td>
                                                                                </tr>
                                                                            @endif
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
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

        $(document).on('click', '.btn-detail-trigger', function() {
            var tr = $(this).closest('tr');
            var table = $('#example').DataTable();
            var row = table.row(tr);
            var icon = $(this).find('i');

            if (row.child.isShown()) {
                row.child.hide();
                tr.removeClass('shown');
                icon.removeClass('fa-chevron-up').addClass('fa-chevron-down');
            } else {
                var html = tr.find('.detail-content').html();
                row.child(html).show();

                // Remove padding from the parent td container of the child row
                tr.next().find('td').first().addClass('p-0').css('padding', '0');

                tr.addClass('shown');
                icon.removeClass('fa-chevron-down').addClass('fa-chevron-up');
            }
        });
    </script>
@endsection
