<div class="col-12">
    <div class="card">
        <div class="card-header border-bottom-0 pb-0">
            <h4 class="card-title text-black font-weight-bold">Daftar Penugasan Role Pengguna</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="userRoleTable" class="display w-100">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pengguna</th>
                            <th>Email</th>
                            <th>Peran (Role)</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if($user->roles->isEmpty())
                                        <span class="badge badge-danger">Tidak ada role</span>
                                    @else
                                        @foreach($user->roles as $role)
                                            <span class="badge badge-success" style="background-color: #22c55e !important; border-color: #22c55e !important;">{{ $role->name }}</span>
                                        @endforeach
                                    @endif
                                </td>
                                <td>
                                    @if($user->email === 'superadmin@gmail.com')
                                        <span class="text-muted" style="font-size: 12px;">Tidak dapat diubah</span>
                                    @else
                                        <button type="button" class="btn btn-primary btn-sm btn-edit-user-role" data-bs-toggle="modal" data-bs-target="#editUserRoleModal" data-user-id="{{ $user->id }}" data-user-name="{{ $user->name }}" data-role-ids="{{ $user->roles->pluck('id')->implode(',') }}" style="background-color: #8b5cf6 !important; border-color: #8b5cf6 !important; border-radius: 8px; font-weight: 600;">
                                            <i class="fa fa-edit me-1"></i>Edit
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Edit Role Pengguna (shared, populated via JS on Edit click) -->
<div class="modal fade" id="editUserRoleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 12px;">
            <form id="editUserRoleForm" method="POST" action="{{ url('/rbac/user') }}">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title text-black font-weight-bold">Edit Role Pengguna</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold text-black" style="font-size: 13px;">Nama Pengguna</label>
                        <input type="text" class="form-control" id="editUserRoleName" readonly style="background-color: #f8fafc;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold text-black" style="font-size: 13px;">Pilih Role</label>
                        <select name="role_ids[]" id="editUserRoleSelect" class="form-control default-select" multiple
                            data-actions-box="true" data-selected-text-format="count > 2"
                            title="-- Tidak Ada Role --" style="border-radius: 8px;">
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm shadow-sm" style="background-color: #8b5cf6 !important; border-color: #8b5cf6 !important;">
                        <i class="fa fa-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
