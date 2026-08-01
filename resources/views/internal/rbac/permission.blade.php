<div class="col-12">
    <div class="card">
        <div class="card-header border-bottom-0 pb-0">
            <h4 class="card-title text-black font-weight-bold">Kelola Hak Akses (Permission)</h4>
        </div>
        <div class="card-body">
            <form id="permissionForm" action="{{ route('rbac.permission.sync') }}" method="POST">
                @csrf
                
                <!-- Dropdown Pilih Role -->
                <div class="row mb-5">
                    <div class="col-md-6 col-lg-5">
                        <label class="form-label font-weight-bold text-black" style="font-size: 13.5px;">Pilih Role</label>
                        <select id="roleSelect" name="role_id" class="form-control default-select" style="border-radius: 8px;" required>
                            <option value="" disabled selected>-- Pilih Role --</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Grid Permission (Hidden by Default until Role is Selected) -->
                <div id="permissionsGrid" class="d-none">
                    <div class="row">
                        @php
                            // Group permissions by prefix and sort so '*.all' is at the top
                            $groupedPermissions = $permissions->groupBy(function($item) {
                                $parts = explode('.', $item->name);
                                return count($parts) > 1 ? $parts[0] : 'general';
                            })->map(function($items) {
                                return $items->sortBy(function($item) {
                                    return str_ends_with($item->name, '.all') ? 0 : 1;
                                });
                            });
                        @endphp

                        @foreach($groupedPermissions as $group => $items)
                            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                                <div class="permission-group-card p-3 h-100" style="background-color: transparent;">
                                    <h6 class="text-primary font-weight-bold text-uppercase mb-3" style="font-size: 11px; letter-spacing: 0.5px; color: #8b5cf6 !important;">
                                        {{ strtoupper(str_replace('-', ' ', $group)) }}
                                    </h6>
                                    <div class="permission-tree-container">
                                        <div class="tree-line-vertical"></div>
                                        
                                        @php
                                            $allPerm = $items->first(function($item) {
                                                return str_ends_with($item->name, '.all');
                                            });
                                            $subPerms = $items->filter(function($item) {
                                                return !str_ends_with($item->name, '.all');
                                            });
                                        @endphp

                                        <!-- Group All Checkbox -->
                                        <div class="permission-tree-item form-check custom-checkbox">
                                            @if($allPerm)
                                                <input type="checkbox" class="form-check-input permission-checkbox group-all-checkbox" 
                                                    name="permissions[]" value="{{ $allPerm->name }}" id="perm_{{ $allPerm->id }}">
                                                <label class="form-check-label text-black font-weight-bold" style="font-size: 11px; cursor: pointer; padding-left: 5px;" for="perm_{{ $allPerm->id }}">
                                                    {{ $allPerm->name }}
                                                </label>
                                            @else
                                                <input type="checkbox" class="form-check-input group-all-checkbox virtual-all" id="virtual_all_{{ $group }}">
                                                <label class="form-check-label text-black font-weight-bold" style="font-size: 11px; cursor: pointer; padding-left: 5px;" for="virtual_all_{{ $group }}">
                                                    {{ $group }}.all
                                                </label>
                                            @endif
                                        </div>

                                        <!-- Sub Permissions -->
                                        @foreach($subPerms as $item)
                                            <div class="permission-tree-item form-check custom-checkbox">
                                                <input type="checkbox" class="form-check-input permission-checkbox sub-permission-checkbox" 
                                                    name="permissions[]" value="{{ $item->name }}" id="perm_{{ $item->id }}">
                                                <label class="form-check-label text-black" style="font-size: 11px; cursor: pointer; padding-left: 5px;" for="perm_{{ $item->id }}">
                                                    {{ $item->name }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-end mt-4 pt-3 border-top" style="border-color: #f1f5f9 !important;">
                        <button type="submit" class="btn btn-primary btn-sm shadow-sm" style="background-color: #8b5cf6 !important; border-color: #8b5cf6 !important;">
                            <i class="fa fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .permission-tree-container {
        position: relative;
        padding-left: 0;
        margin-left: 5px;
    }
    
    .tree-line-vertical {
        position: absolute;
        left: 10px;
        top: 10px;
        bottom: 10px; /* Berhenti tepat di tengah checkbox terakhir */
        width: 2px;
        background-color: #dee2e6 !important;
        z-index: 1;
    }
    
    .permission-tree-item {
        position: relative;
        margin-left: 28px;
        margin-bottom: 12px !important;
        padding-left: 0;
        display: flex;
        align-items: center;
        min-height: 20px;
    }
    
    .permission-tree-item:last-child {
        margin-bottom: 0 !important;
    }
    
    /* Garis Horizontal Cabang */
    .permission-tree-item::before {
        content: "";
        position: absolute;
        left: -18px;
        top: 10px; /* Garis horizontal sejajar tengah checkbox */
        width: 18px;
        height: 1.5px;
        background-color: #dee2e6 !important;
        z-index: 1;
    }
    
    /* Hapus garis horizontal awal untuk item pertama (induk) */
    .permission-tree-item:first-child::before {
        display: none;
    }
    
    .permission-tree-item .form-check-input {
        margin-left: 0 !important;
        margin-top: 0 !important;
        z-index: 2;
    }

    .permission-tree-item .form-check-label {
        font-size: 11px;
        padding-left: 8px;
        cursor: pointer;
        line-height: 1;
        margin-bottom: 0;
        z-index: 2;
    }
</style>
