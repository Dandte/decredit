<div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
    <div>
        <label for="first_name" class="block text-sm font-medium text-gray-700">Nombre *</label>
        <input type="text" name="first_name" id="first_name" value="{{ old('first_name', $client->first_name ?? '') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
        @error('first_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="last_name" class="block text-sm font-medium text-gray-700">Apellidos *</label>
        <input type="text" name="last_name" id="last_name" value="{{ old('last_name', $client->last_name ?? '') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
        @error('last_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="phone" class="block text-sm font-medium text-gray-700">Telefono</label>
        <input type="text" name="phone" id="phone" value="{{ old('phone', $client->phone ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
    </div>
    <div>
        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
        <input type="email" name="email" id="email" value="{{ old('email', $client->email ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
    </div>
    <div>
        <label for="curp" class="block text-sm font-medium text-gray-700">CURP</label>
        <input type="text" name="curp" id="curp" value="{{ old('curp', $client->curp ?? '') }}" maxlength="18" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
    </div>
    <div>
        <label for="ine" class="block text-sm font-medium text-gray-700">INE</label>
        <input type="text" name="ine" id="ine" value="{{ old('ine', $client->ine ?? '') }}" maxlength="20" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
    </div>
    <div>
        <label for="birth_date" class="block text-sm font-medium text-gray-700">Fecha de Nacimiento</label>
        <input type="date" name="birth_date" id="birth_date" value="{{ old('birth_date', isset($client) && $client->birth_date ? $client->birth_date->format('Y-m-d') : '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
    </div>
    <div>
        <label for="monthly_income" class="block text-sm font-medium text-gray-700">Ingreso Mensual</label>
        <input type="number" step="0.01" name="monthly_income" id="monthly_income" value="{{ old('monthly_income', $client->monthly_income ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
    </div>
    @if(auth()->user()->hasAnyRole(['admin', 'administrador_empresa']))
    <div>
        <label for="advisor_id" class="block text-sm font-medium text-gray-700">Asesor</label>
        <select name="advisor_id" id="advisor_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
            <option value="">Seleccionar...</option>
            @foreach($advisors as $advisor)
            <option value="{{ $advisor->id }}" {{ old('advisor_id', $client->advisor_id ?? '') == $advisor->id ? 'selected' : '' }}>{{ $advisor->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="branch_id" class="block text-sm font-medium text-gray-700">Sucursal</label>
        <select name="branch_id" id="branch_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
            <option value="">Seleccionar...</option>
            @foreach($branches as $branch)
            <option value="{{ $branch->id }}" {{ old('branch_id', $client->branch_id ?? '') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
            @endforeach
        </select>
    </div>
    @endif
    <div class="sm:col-span-2">
        <label for="address" class="block text-sm font-medium text-gray-700">Direccion</label>
        <input type="text" name="address" id="address" value="{{ old('address', $client->address ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
    </div>
    <div>
        <label for="city" class="block text-sm font-medium text-gray-700">Ciudad</label>
        <input type="text" name="city" id="city" value="{{ old('city', $client->city ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
    </div>
    <div>
        <label for="state" class="block text-sm font-medium text-gray-700">Estado</label>
        <input type="text" name="state" id="state" value="{{ old('state', $client->state ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
    </div>
</div>
