@extends('internal/layouts/template')
@section('page_title', 'EDIT ROLE')

@section('content')
    <div class="container-fluid">
        <form action="{{ route('rbac.role.update', $role->id) }}" method="POST" class="needs-validation form-valide-with-icon" novalidate>
            @csrf
            @method('PUT')

            <div class="row justify-content-center">
                <div class="col-xl-6 col-lg-8">
                    <div class="card shadow-none border" style="border-radius: 16px;">
                        <div class="card-header">
                            <h4 class="card-title text-black font-weight-bold">Edit Role</h4>
                        </div>
                        <div class="card-body">
                            <div class="basic-form">
                                <div class="mb-3 vertical-radius">
                                    <label class="text-label form-label required" for="name">Nama Role</label>
                                    <div class="input-group">
                                        <span class="input-group-text search_icon"><i class="fa fa-briefcase text-primary" style="color: #8b5cf6 !important;"></i></span>
                                        <input type="text"
                                            class="form-control br-style @error('name') is-invalid @enderror"
                                            id="name" name="name" placeholder="Masukkan nama role" value="{{ old('name', $role->name) }}"
                                            required>
                                        @error('name')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @else
                                            <div class="invalid-feedback">Nama role wajib diisi.</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4">
                                <a href="{{ route('rbac.index') }}" class="btn btn-secondary light btn-sm">Batal</a>
                                <button type="submit" class="btn btn-primary btn-sm shadow-sm" style="background-color: #8b5cf6 !important; border-color: #8b5cf6 !important;">
                                    <i class="fa fa-save me-1"></i>Perbarui
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@section('styles')
    <link href="{{ asset('assets3/vendor/bootstrap-select/dist/css/bootstrap-select.min.css') }}" rel="stylesheet">
    <style>
        .required::after {
            content: " *";
            color: red;
            font-weight: bold;
        }
        .form-label {
            font-size: 13.5px;
            color: #1e293b;
            margin-bottom: 6px;
        }
        .br-style {
            border-top-right-radius: 8px !important;
            border-bottom-right-radius: 8px !important;
            border-left: 0 !important;
            font-size: 13.5px;
            color: #000000;
        }
        .input-group-text {
            border-top-left-radius: 8px !important;
            border-bottom-left-radius: 8px !important;
            background-color: #f8fafc;
            border-color: #e2e8f0;
            padding: 8px 16px;
        }
        .form-control:focus {
            border-color: #8b5cf6;
            box-shadow: 0 0 0 0.2rem rgba(139, 92, 246, 0.15);
        }
    </style>
@endsection

@section('scripts')
    <script>
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();
    </script>
@endsection
