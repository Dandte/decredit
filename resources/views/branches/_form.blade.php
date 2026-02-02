<div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label for="company_id" class="block text-sm font-medium text-gray-700">Empresa *</label>
        <select name="company_id" id="company_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
            @foreach($companies as $company)
            <option value="{{ $company->id }}" {{ old('company_id', $branch->company_id ?? '') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
            @endforeach
        </select>
        @error('company_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div class="sm:col-span-2">
        <label for="name" class="block text-sm font-medium text-gray-700">Nombre *</label>
        <input type="text" name="name" id="name" value="{{ old('name', $branch->name ?? '') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="phone" class="block text-sm font-medium text-gray-700">Telefono</label>
        <input type="text" name="phone" id="phone" value="{{ old('phone', $branch->phone ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
    </div>
    <div>
        <label for="city" class="block text-sm font-medium text-gray-700">Ciudad</label>
        <input type="text" name="city" id="city" value="{{ old('city', $branch->city ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
    </div>
    <div>
        <label for="state" class="block text-sm font-medium text-gray-700">Estado</label>
        <input type="text" name="state" id="state" value="{{ old('state', $branch->state ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
    </div>
    <div>
        <label for="zip_code" class="block text-sm font-medium text-gray-700">Codigo Postal</label>
        <input type="text" name="zip_code" id="zip_code" value="{{ old('zip_code', $branch->zip_code ?? '') }}" maxlength="10" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
    </div>
    <div class="sm:col-span-2">
        <label for="address" class="block text-sm font-medium text-gray-700">Direccion</label>
        <input type="text" name="address" id="address" value="{{ old('address', $branch->address ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
    </div>
</div>
