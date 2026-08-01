@extends('internal/layouts/template')
@section('page_title', 'DETAIL PENDAFTARAN')

@section('content')
    @include('internal.pendaftaran.partials.detail-content')
@endsection

@section('styles')
    <link href="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
    <style>
        .berkas-row {
            transition: all 0.2s ease;
        }

        .berkas-row:hover {
            border-color: #cbd5e1 !important;
            background-color: #fafbfd !important;
        }

        .btn-preview-purple {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1.5px solid #0b57d0;
            color: #0b57d0;
            background-color: transparent;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .btn-preview-purple:hover {
            background-color: #0b57d0;
            color: #ffffff !important;
            box-shadow: 0 4px 8px rgba(11, 87, 208, 0.15);
        }
    </style>
@endsection

@section('scripts')
    <script src="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script>
        $(document).on('click', '.btn-cancel-pendaftaran', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Batalkan Pendaftaran?',
                text: "Apakah Anda yakin ingin membatalkan pendaftaran ujian OSCE ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#aaa',
                confirmButtonText: 'Ya, Batalkan!',
                cancelButtonText: 'Kembali'
            }).then((result) => {
                if (result.value) {
                    $('#cancelForm').submit();
                }
            });
        });
    </script>
@endsection
