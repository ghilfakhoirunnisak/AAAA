@extends('internal/layouts/template')
@section('page_title', 'MANAJEMEN RBAC')

@section('content')
    <div class="container-fluid">
        <!-- Card Totals Row -->
        <div class="row mb-4">
            <!-- Card 1: Total Role -->
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-3">
                <div class="card stat-card-rose h-100 shadow-none">
                    <div class="card-body p-4">
                        <div class="icon-circle-rose mb-3">
                            <i class="fa fa-briefcase"></i>
                        </div>
                        <h3 class="fw-bold text-black mb-1" style="line-height: 1.1; font-size: 22px;">{{ $totalRole }}</h3>
                        <div class="fw-bold fs-13 mb-1" style="color: #1e293b;">Total Role</div>
                        <div class="fs-11 text-muted" style="color: #64748b !important;">Peran terdaftar</div>
                    </div>
                </div>
            </div>

            <!-- Card 2: Total Permission -->
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-3">
                <div class="card stat-card-amber h-100 shadow-none">
                    <div class="card-body p-4">
                        <div class="icon-circle-amber mb-3">
                            <i class="fa fa-key"></i>
                        </div>
                        <h3 class="fw-bold text-black mb-1" style="line-height: 1.1; font-size: 22px;">{{ $totalPermission }}</h3>
                        <div class="fw-bold fs-13 mb-1" style="color: #1e293b;">Total Permission</div>
                        <div class="fs-11 text-muted" style="color: #64748b !important;">Hak akses sistem</div>
                    </div>
                </div>
            </div>

            <!-- Card 3: Total User -->
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-3">
                <div class="card stat-card-emerald h-100 shadow-none">
                    <div class="card-body p-4">
                        <div class="icon-circle-emerald mb-3">
                            <i class="fa fa-user"></i>
                        </div>
                        <h3 class="fw-bold text-black mb-1" style="line-height: 1.1; font-size: 22px;">{{ $totalUser }}</h3>
                        <div class="fw-bold fs-13 mb-1" style="color: #1e293b;">Total User</div>
                        <div class="fs-11 text-muted" style="color: #64748b !important;">Pengguna terdaftar</div>
                    </div>
                </div>
            </div>

            <!-- Card 4: Total Assignment -->
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-3">
                <div class="card stat-card-purple h-100 shadow-none">
                    <div class="card-body p-4">
                        <div class="icon-circle-purple mb-3">
                            <i class="fa fa-check-circle"></i>
                        </div>
                        <h3 class="fw-bold text-black mb-1" style="line-height: 1.1; font-size: 22px;">{{ $totalAssignment }}</h3>
                        <div class="fw-bold fs-13 mb-1" style="color: #1e293b;">Total Assignment</div>
                        <div class="fs-11 text-muted" style="color: #64748b !important;">Pengguna ber-role</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs Navigation (Outside Card) -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex flex-wrap gap-2">
                    <div class="prodi-simple-tab active" data-target-tab="kelola-role">
                        Kelola Role
                    </div>
                    <div class="prodi-simple-tab" data-target-tab="kelola-permission">
                        Kelola Permission
                    </div>
                    <div class="prodi-simple-tab" data-target-tab="assign-role">
                        Assign Role ke User
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Content: Kelola Role -->
        <div class="row rbac-tab-content" id="kelola-role-content">
            @include('internal.rbac.role')
        </div>

        <!-- Tab Content: Kelola Permission -->
        <div class="row rbac-tab-content d-none" id="kelola-permission-content">
            @include('internal.rbac.permission')
        </div>

        <!-- Tab Content: Assign Role ke User -->
        <div class="row rbac-tab-content d-none" id="assign-role-content">
            @include('internal.rbac.assignment')
        </div>
    </div>
@endsection

@section('styles')
    <link href="{{ asset('assets3/vendor/datatables/css/jquery.dataTables.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets3/vendor/bootstrap-select/dist/css/bootstrap-select.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets3/vendor/datatables/responsive/responsive.css') }}" rel="stylesheet">
    <link href="{{ asset('assets3/vendor/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet">
    <style>
        .stat-card-rose {
            background-color: #fff1f2 !important;
            border: 1px solid #fecdd3 !important;
            border-radius: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card-rose:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(244, 63, 94, 0.08);
        }
        .icon-circle-rose {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #f43f5e;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .stat-card-amber {
            background-color: #fffbeb !important;
            border: 1px solid #fed7aa !important;
            border-radius: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card-amber:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(245, 158, 11, 0.08);
        }
        .icon-circle-amber {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #f59e0b;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .stat-card-emerald {
            background-color: #f0fdf4 !important;
            border: 1px solid #a7f3d0 !important;
            border-radius: 20px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card-emerald:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(34, 197, 94, 0.08);
        }
        .icon-circle-emerald {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #22c55e;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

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

        /* Simple Clean Tabs */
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
            // Initialize DataTables
            $('#roleTable').DataTable({
                responsive: true,
                language: {
                    paginate: {
                        next: '<i class="fa fa-angle-double-right" aria-hidden="true"></i>',
                        previous: '<i class="fa fa-angle-double-left" aria-hidden="true"></i>'
                    }
                }
            });
            $('#userRoleTable').DataTable({
                responsive: true,
                language: {
                    paginate: {
                        next: '<i class="fa fa-angle-double-right" aria-hidden="true"></i>',
                        previous: '<i class="fa fa-angle-double-left" aria-hidden="true"></i>'
                    }
                }
            });

            // Tab switching handler
            $('.prodi-simple-tab').on('click', function() {
                $('.prodi-simple-tab').removeClass('active');
                $(this).addClass('active');
                
                var targetTab = $(this).data('target-tab');
                
                // Hide all contents
                $('.rbac-tab-content').addClass('d-none');
                
                // Show target content
                $('#' + targetTab + '-content').removeClass('d-none');
                
                // Adjust columns of hidden tables for proper sizing
                $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
            });

            // AJAX to fetch and check permissions when Role is selected
            $('#roleSelect').on('change', function() {
                var roleId = $(this).val();
                if (!roleId) {
                    $('#permissionsGrid').addClass('d-none');
                    return;
                }

                $.ajax({
                    url: '{{ url("/rbac/role") }}/' + roleId + '/permissions',
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        // Uncheck all permissions
                        $('.permission-checkbox').prop('checked', false);

                        // Check the ones assigned to the role
                        response.forEach(function(permName) {
                            $('.permission-checkbox[value="' + permName + '"]').prop('checked', true);
                        });

                        // Show the permissions grid
                        $('#permissionsGrid').removeClass('d-none');
                        
                        // Dynamically evaluate all .group-all-checkbox state on load
                        $('.group-all-checkbox').each(function() {
                            var groupCard = $(this).closest('.permission-group-card');
                            var subCheckboxes = groupCard.find('.sub-permission-checkbox');
                            var totalSub = subCheckboxes.length;
                            var totalCheckedSub = subCheckboxes.filter(':checked').length;
                            if (totalSub > 0 && totalSub === totalCheckedSub) {
                                $(this).prop('checked', true);
                            } else {
                                $(this).prop('checked', false);
                            }
                        });
                    },
                    error: function() {
                        Swal.fire("Gagal!", "Gagal mengambil data hak akses role.", "error");
                    }
                });
            });

            // Trigger check all / uncheck all when a .group-all-checkbox is clicked
            $(document).on('change', '.group-all-checkbox', function() {
                var isChecked = $(this).is(':checked');
                var groupCard = $(this).closest('.permission-group-card');
                groupCard.find('.sub-permission-checkbox').prop('checked', isChecked);
            });

            // Adjust .group-all-checkbox when individual permission checkboxes change
            $(document).on('change', '.sub-permission-checkbox', function() {
                var groupCard = $(this).closest('.permission-group-card');
                var allCheckbox = groupCard.find('.group-all-checkbox');
                if (allCheckbox.length > 0) {
                    if (!$(this).is(':checked')) {
                        allCheckbox.prop('checked', false);
                    } else {
                        var subCheckboxes = groupCard.find('.sub-permission-checkbox');
                        var totalSub = subCheckboxes.length;
                        var totalCheckedSub = subCheckboxes.filter(':checked').length;
                        if (totalSub === totalCheckedSub) {
                            allCheckbox.prop('checked', true);
                        }
                    }
                }
            });

            // Click "Kelola" button to switch to permissions tab and select role
            $(document).on('click', '.btn-kelola-permission', function(e) {
                e.preventDefault();
                var roleId = $(this).data('role-id');
                
                // Switch active tab to "kelola-permission"
                $('.prodi-simple-tab[data-target-tab="kelola-permission"]').click();
                
                // Select role and trigger change event
                $('#roleSelect').val(roleId).change();
            });

            // Populate the Edit Role modal when the Edit button is clicked
            $(document).on('click', '.btn-edit-user-role', function() {
                var userId = $(this).data('user-id');
                var userName = $(this).data('user-name');
                var roleIdsRaw = String($(this).data('role-ids') || '');
                var roleIds = roleIdsRaw.length ? roleIdsRaw.split(',') : [];

                $('#editUserRoleForm').attr('action', '{{ url("/rbac/user") }}/' + userId + '/role');
                $('#editUserRoleName').val(userName);

                var $select = $('#editUserRoleSelect');
                $select.val(roleIds);
                if (typeof $select.selectpicker === 'function') {
                    $select.selectpicker('refresh');
                }
            });

            // Delete confirmation for Role
            $(document).on('click', '.btn-delete-role-confirm', function(e) {
                e.preventDefault();
                var form = $(this).closest('form');
                
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data role ini akan dihapus secara permanen!",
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
