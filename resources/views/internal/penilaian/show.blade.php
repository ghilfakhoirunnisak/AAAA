@extends('internal/layouts/template')
@section('page_title', 'PENILAIAN OSCE')

@section('styles')
<style>
    .export-dropdown .dropdown-toggle {
        border-radius: 8px;
        padding: 8px 18px;
        font-weight: 600;
        font-size: 13px;
        background-color: #0b57d0;
        border-color: #0b57d0;
        color: #fff;
    }
    .export-dropdown .dropdown-toggle::after {
        margin-left: 8px;
    }
    .export-dropdown .dropdown-menu {
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 16px rgba(0,0,0,0.06);
        padding: 6px;
        min-width: 200px;
    }
    .export-dropdown .dropdown-item {
        border-radius: 8px;
        padding: 8px 14px;
        font-size: 13px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .export-dropdown .dropdown-item:hover {
        background-color: #f0f4fd;
    }
    .export-dropdown .dropdown-item i {
        width: 18px;
        text-align: center;
        color: #0b57d0;
    }
</style>
@endsection

@section('content')
    <div class="container-fluid">
        @php $emptyMessage = 'Tidak ada station yang menunggu penilaian untuk periode ini.'; @endphp

        @include('internal.penilaian.partials.station-groups')
    </div>
@endsection

@section('scripts')
    <script>
        jQuery(document).ready(function() {
            const $cardsView = jQuery('#cardsView');
            const $panels = jQuery('.mahasiswa-panel');

            function showPanel(panelKey) {
                const $target = jQuery('.mahasiswa-panel[data-panel="' + panelKey + '"]');
                if (!$target.length) {
                    return false;
                }
                $cardsView.addClass('d-none');
                $panels.addClass('d-none');
                $target.removeClass('d-none');
                jQuery('html, body').animate({
                    scrollTop: 0
                }, 200);
                return true;
            }

            function showCards() {
                $panels.addClass('d-none');
                $cardsView.removeClass('d-none');
            }

            // Click "Nilai Ujian" on a card -> reveal its student list, no page reload
            jQuery(document).on('click', '.btn-nilai-ujian', function() {
                showPanel(jQuery(this).data('panel'));
            });

            // Click "Kembali" inside a student list panel -> return to the cards grid
            jQuery(document).on('click', '.btn-back-to-cards', function() {
                showCards();
            });

            // Reopen the right panel after a presensi/unlock/nilai action redirects back here
            const urlParams = new URLSearchParams(window.location.search);
            const panelFromUrl = urlParams.get('panel');
            if (panelFromUrl) {
                showPanel(panelFromUrl);
            }

            // Populate the Presensi modal when the Presensi button is clicked
            jQuery(document).on('click', '.btn-presensi', function() {
                const idJadwal = jQuery(this).data('id-jadwal');
                const namaMahasiswa = jQuery(this).data('nama-mahasiswa');
                const statusPresensi = jQuery(this).data('status-presensi');
                const panelKey = jQuery(this).data('panel-key');
                const sourceMode = jQuery(this).data('source-mode') || 'show';

                let action = '{{ url("/penilaian/jadwal") }}/' + idJadwal + '/presensi';
                if (panelKey) {
                    action += '?panel=' + panelKey + '&from=' + sourceMode;
                }
                jQuery('#presensiForm').attr('action', action);
                jQuery('#presensiMahasiswaName').val(namaMahasiswa);

                jQuery('#presensiForm input[name="status_presensi"]').prop('checked', false);
                if (statusPresensi) {
                    jQuery('#presensiForm input[name="status_presensi"][value="' + statusPresensi + '"]').prop('checked', true);
                }
            });

            // Per-panel search filter (scoped to the panel the input lives in)
            jQuery(document).on('keyup', '.search-mahasiswa-input', function() {
                const query = this.value.toLowerCase();
                const $table = jQuery(this).closest('.mahasiswa-panel').find('.mahasiswa-table');
                $table.find('tbody tr').each(function() {
                    const nim = jQuery(this).find('.nim-col').text().toLowerCase();
                    const nama = jQuery(this).find('.nama-col').text().toLowerCase();
                    jQuery(this).toggle(nim.includes(query) || nama.includes(query));
                });
            });
        });
    </script>
@endsection
