@php $cat = $cat ?? $category ?? null; @endphp
<div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
    @if(auth()->user()->hasRole('admin'))
    <div class="sm:col-span-2">
        <label for="company_id" class="block text-sm font-medium text-gray-700">Empresa *</label>
        <select name="company_id" id="company_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
            @foreach($companies as $company)
            <option value="{{ $company->id }}" {{ old('company_id', $cat->company_id ?? '') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
            @endforeach
        </select>
        @error('company_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    @else
    <input type="hidden" name="company_id" value="{{ auth()->user()->company_id }}">
    @endif
    <div class="sm:col-span-2">
        <label for="name" class="block text-sm font-medium text-gray-700">Nombre de la Categoria *</label>
        <input type="text" name="name" id="name" value="{{ old('name', $cat->name ?? '') }}" required placeholder="Ej: Gama Baja, Gama Media, Gama Alta" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div class="sm:col-span-2">
        <label for="description" class="block text-sm font-medium text-gray-700">Descripcion</label>
        <textarea name="description" id="description" rows="3" placeholder="Descripcion opcional de la categoria" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">{{ old('description', $cat->description ?? '') }}</textarea>
        @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>
