<div class="grid grid-cols-1 gap-6">
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Nombre del Rol *</label>
        <input type="text" name="name" id="name" value="{{ old('name', $role->name ?? '') }}" required placeholder="Ej: supervisor, cobrador, cajero" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    @if(isset($permissions) && $permissions->count() > 0)
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-3">Permisos</label>
        <div class="rounded-lg border border-gray-200 p-4 max-h-64 overflow-y-auto">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                @foreach($permissions as $permission)
                <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer hover:text-gray-900">
                    <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                        {{ in_array($permission->id, old('permissions', $rolePermissions ?? [])) ? 'checked' : '' }}
                        class="rounded border-gray-300 text-emerald-600 shadow-sm focus:ring-emerald-500">
                    <span>{{ ucfirst(str_replace(['.', '_', '-'], ' ', $permission->name)) }}</span>
                </label>
                @endforeach
            </div>
        </div>
        <p class="mt-1 text-xs text-gray-400">Selecciona los permisos que tendra este rol.</p>
    </div>
    @else
    <div class="rounded-lg border border-dashed border-gray-300 p-6 text-center">
        <svg class="mx-auto h-8 w-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
        <p class="mt-2 text-sm text-gray-500">No hay permisos creados aun.</p>
        <a href="{{ route('admin.permissions.create') }}" class="mt-1 text-sm font-medium text-emerald-600 hover:text-emerald-900">Crear permisos</a>
    </div>
    @endif
</div>
