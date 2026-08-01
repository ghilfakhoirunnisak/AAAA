<div class="col-12">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title text-black font-weight-bold">Daftar Role</h4>
            <a href="{{ route('rbac.role.create') }}" class="btn btn-primary btn-sm shadow-sm"
                style="background-color: #8b5cf6 !important; border-color: #8b5cf6 !important;">
                <i class="fa fa-plus me-1"></i>Tambah Role
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="roleTable" class="display w-100">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($roles as $role)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="text-black font-weight-semibold">{{ $role->name }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <a href="javascript:void(0);"
                                            class="btn btn-primary light btn-xs me-2 d-inline-flex align-items-center btn-kelola-permission"
                                            style="color: #8b5cf6 !important; background-color: #f5f3ff !important; border-color: transparent !important; padding: 5px 10px; font-size: 12px; font-weight: 600; border-radius: 6px;"
                                            data-role-id="{{ $role->id }}"
                                            title="Kelola">
                                            <i class="fa fa-cogs me-1" style="font-size: 13px;"></i> Kelola
                                        </a>

                                        <div class="dropdown">
                                            <button type="button" class="btn btn-secondary light sharp"
                                                data-bs-toggle="dropdown" aria-expanded="false"
                                                style="width: 30px; height: 30px; min-width: 30px; min-height: 30px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%;">
                                                <i class="fa fa-ellipsis-v"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a class="dropdown-item"
                                                    href="{{ route('rbac.role.edit', $role->id) }}">
                                                    <i class="fa fa-pencil text-warning me-2"></i>Edit
                                                </a>
                                                <form action="{{ route('rbac.role.destroy', $role->id) }}"
                                                    method="POST" class="delete-role-form d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button"
                                                        class="dropdown-item btn-delete-role-confirm">
                                                        <i class="fa fa-trash text-danger me-2"></i>Hapus
                                                    </button>
                                                </form>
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
