@extends('eksternal.layout')

@section('page_title', ($viewOnly ? 'Lihat Nilai' : 'Form Penilaian') . ' - E-OSCE UNUJA')

@section('styles')
    <style>
        .font-weight-bold {
            font-weight: 700 !important;
        }

        .font-weight-semibold {
            font-weight: 600 !important;
        }

        .font-w700 {
            font-weight: 700 !important;
        }

        .penilaian-card {
            height: auto !important;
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

@section('content')
    <div class="mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ url('eksternal') }}" class="text-decoration-none text-muted small">
                        Dashboard
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('eksternal.penilaian') }}" class="text-decoration-none text-muted small">
                        Penilaian
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ $backUrl }}" class="text-decoration-none text-muted small">
                        Detail
                    </a>
                </li>
                <li class="breadcrumb-item active text-primary fw-semibold small" aria-current="page">
                    {{ $viewOnly ? 'LIHAT NILAI' : 'FORM PENILAIAN' }}
                </li>
            </ol>
        </nav>
    </div>

    @include('internal.penilaian.partials.nilai-form-content')
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Click anywhere on a skor cell to select its radio button
            document.addEventListener('click', function(e) {
                const cell = e.target.closest('.skor-cell');
                if (!cell || e.target.tagName === 'INPUT') return;

                const radio = cell.querySelector('.skor-radio');
                if (radio) {
                    radio.checked = true;
                    radio.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });

            // Auto-calculate Nilai (skor x bobot) per row and the grand total
            document.addEventListener('change', function(e) {
                if (!e.target.classList.contains('skor-radio')) return;

                const row = e.target.dataset.row;
                const skor = parseFloat(e.target.value);
                const bobot = parseFloat(e.target.dataset.bobot);
                const nilai = skor * bobot;

                document.querySelectorAll('.nilai-col[data-row="' + row + '"]').forEach(function(el) {
                    el.textContent = nilai;
                });

                // Highlight the selected skor cell with a green border
                document.querySelectorAll('.skor-cell[data-row="' + row + '"]').forEach(function(cell) {
                    cell.classList.remove('selected');
                });
                e.target.closest('.skor-cell')?.classList.add('selected');

                let total = 0;
                document.querySelectorAll('.nilai-col').forEach(function(el) {
                    total += parseFloat(el.textContent) || 0;
                });
                const totalEl = document.getElementById('totalNilai');
                if (totalEl) totalEl.textContent = total;
            });

            // Global Performance segmented control highlight
            document.addEventListener('change', function(e) {
                if (!e.target.classList.contains('global-performance-radio')) return;

                document.querySelectorAll('.global-performance-option').forEach(function(opt) {
                    opt.classList.remove('active');
                });
                e.target.closest('.global-performance-option')?.classList.add('active');
            });

            // Catatan Umum character counter
            const catatanUmum = document.getElementById('catatanUmum');
            const catatanCount = document.getElementById('catatanCount');
            if (catatanUmum && catatanCount) {
                catatanUmum.addEventListener('input', function() {
                    catatanCount.textContent = this.value.length;
                });
            }
        });
    </script>
@endsection
