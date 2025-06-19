@extends('layouts.app')

@section('content')
<section class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="main-body">
                <div class="page-wrapper">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="mb-4">Set Kebenaran untuk Peranan: {{ $role->name }}</h5>
                            <form action="{{ route('role.updatePermissions', $role->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Modul</th>
                                            @foreach (config('optionHandler.actions') as $action)
                                                <th class="text-center">{{ strtoupper($action) }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($permissions as $permission)
                                            <tr>
                                                <td>{{ $permission->name }}</td>
                                                @foreach (config('optionHandler.actions') as $actionId => $actionName)
                                                    <td class="text-center">
                                                        @php
                                                            $checked = $existingAccesses->contains(function ($access) use ($permission, $actionId) {
                                                                return $access->permission_id == $permission->id && $access->action_id == $actionId;
                                                            });
                                                        @endphp
                                                        <input type="checkbox" name="permissions[]" 
                                                            value="{{ $permission->id }}|{{ $actionId }}"
                                                            {{ $checked ? 'checked' : '' }}>
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                <button type="submit" class="btn btn-success mt-3">Simpan Kebenaran</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
