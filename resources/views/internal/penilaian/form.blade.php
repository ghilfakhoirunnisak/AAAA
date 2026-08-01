@extends('internal/layouts/template')
@section('page_title', 'FORM PENILAIAN')

@section('content')
    <div class="container-fluid">
        @include('internal.penilaian.partials.nilai-form-content')
    </div>
@endsection

@section('styles')
    <style>
        /* These cards are stacked vertically, not side-by-side, so the theme's
           generic .card { height: calc(100% - 30px) } equal-height rule must
           be overridden here or the card balloons to match its tall sibling. */
        .penilaian-card {
            height: auto !important;
        }

        .rubrik-table th,
        .rubrik-table td {
            vertical-align: top;
        }

        .global-performance-option:last-child {
            border-right: none !important;
        }

        .global-performance-option.active {
            background-color: #f5f3ff;
        }

        .global-performance-option.active span {
            color: #7c3aed !important;
        }

        .skor-cell.selected {
            border: 2px solid #16a34a !important;
            background-color: #f0fdf4 !important;
        }
    </style>
@endsection

@section('scripts')
    <script>
        jQuery(document).ready(function() {
            // Click anywhere on a skor cell to select its radio button
            jQuery(document).on('click', '.skor-cell', function(e) {
                if (jQuery(e.target).is('input')) {
                    return;
                }
                jQuery(this).find('.skor-radio').prop('checked', true).trigger('change');
            });

            // Auto-calculate Nilai (skor x bobot) per row and the grand total
            jQuery(document).on('change', '.skor-radio', function() {
                const row = jQuery(this).data('row');
                const skor = parseFloat(jQuery(this).val());
                const bobot = parseFloat(jQuery(this).data('bobot'));
                const nilai = skor * bobot;

                jQuery('.nilai-col[data-row="' + row + '"]').text(nilai);

                // Highlight the selected skor cell with a green border
                jQuery('.skor-cell[data-row="' + row + '"]').removeClass('selected');
                jQuery(this).closest('.skor-cell').addClass('selected');

                let total = 0;
                jQuery('.nilai-col').each(function() {
                    total += parseFloat(jQuery(this).text()) || 0;
                });
                jQuery('#totalNilai').text(total);
            });

            // Global Performance segmented control highlight
            jQuery(document).on('change', '.global-performance-radio', function() {
                jQuery('.global-performance-option').removeClass('active');
                jQuery(this).closest('.global-performance-option').addClass('active');
            });

            // Catatan Umum character counter
            jQuery('#catatanUmum').on('input', function() {
                jQuery('#catatanCount').text(this.value.length);
            });
        });
    </script>
@endsection
