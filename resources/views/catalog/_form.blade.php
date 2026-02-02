@php $product = $product ?? $catalogProduct ?? null; @endphp
<div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
    @if(auth()->user()->hasRole('admin'))
    <div class="sm:col-span-2">
        <label for="company_id" class="block text-sm font-medium text-gray-700">Empresa *</label>
        <select name="company_id" id="company_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
            @foreach($companies as $company)
            <option value="{{ $company->id }}" {{ old('company_id', $product->company_id ?? '') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
            @endforeach
        </select>
        @error('company_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    @else
    <input type="hidden" name="company_id" value="{{ auth()->user()->company_id }}">
    @endif
    <div>
        <label for="product_category_id" class="block text-sm font-medium text-gray-700">Categoria</label>
        <select name="product_category_id" id="product_category_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
            <option value="">Sin categoria</option>
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ old('product_category_id', $product->product_category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        @error('product_category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="brand_id" class="block text-sm font-medium text-gray-700">Marca</label>
        <select name="brand_id" id="brand_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
            <option value="">Sin marca</option>
            @foreach($brands as $brand)
            <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id ?? '') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
            @endforeach
        </select>
        @error('brand_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="cost_price" class="block text-sm font-medium text-gray-700">Precio de Compra</label>
        <div class="relative mt-1">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                <span class="text-gray-500 sm:text-sm">$</span>
            </div>
            <input type="number" name="cost_price" id="cost_price" value="{{ old('cost_price', $product->cost_price ?? '') }}" step="0.01" min="0" placeholder="0.00" class="block w-full rounded-md border-gray-300 pl-7 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
        </div>
        @error('cost_price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="sale_price" class="block text-sm font-medium text-gray-700">Precio de Venta *</label>
        <div class="relative mt-1">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                <span class="text-gray-500 sm:text-sm">$</span>
            </div>
            <input type="number" name="sale_price" id="sale_price" value="{{ old('sale_price', $product->sale_price ?? '') }}" required step="0.01" min="0" placeholder="0.00" class="block w-full rounded-md border-gray-300 pl-7 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
        </div>
        @error('sale_price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div class="sm:col-span-2">
        <label for="name" class="block text-sm font-medium text-gray-700">Nombre del Celular *</label>
        <input type="text" name="name" id="name" value="{{ old('name', $product->name ?? '') }}" required placeholder="Ej: Samsung Galaxy A15" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="model" class="block text-sm font-medium text-gray-700">Modelo *</label>
        <input type="text" name="model" id="model" value="{{ old('model', $product->model ?? '') }}" required placeholder="Ej: SM-A156B" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
        @error('model') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="code" class="block text-sm font-medium text-gray-700">Codigo *</label>
        <input type="text" name="code" id="code" value="{{ old('code', $product->code ?? '') }}" required placeholder="Ej: SAM-A15" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
        @error('code') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="security_level" class="block text-sm font-medium text-gray-700">Nivel de Seguridad *</label>
        <select name="security_level" id="security_level" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
            <option value="">Seleccionar...</option>
            <option value="bajo" {{ old('security_level', $product->security_level ?? '') === 'bajo' ? 'selected' : '' }}>Bajo</option>
            <option value="medio" {{ old('security_level', $product->security_level ?? '') === 'medio' ? 'selected' : '' }}>Medio</option>
            <option value="alto" {{ old('security_level', $product->security_level ?? '') === 'alto' ? 'selected' : '' }}>Alto</option>
        </select>
        @error('security_level') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>
