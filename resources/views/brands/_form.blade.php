@php $b = $b ?? $brand ?? null; @endphp
<div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
    @if(auth()->user()->hasRole('admin'))
    <div class="sm:col-span-2">
        <label for="company_id" class="block text-sm font-medium text-gray-700">Empresa *</label>
        <select name="company_id" id="company_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
            @foreach($companies as $company)
            <option value="{{ $company->id }}" {{ old('company_id', $b->company_id ?? '') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
            @endforeach
        </select>
        @error('company_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    @else
    <input type="hidden" name="company_id" value="{{ auth()->user()->company_id }}">
    @endif
    <div class="sm:col-span-2">
        <label for="name" class="block text-sm font-medium text-gray-700">Nombre *</label>
        <input type="text" name="name" id="name" value="{{ old('name', $b->name ?? '') }}" required maxlength="100" placeholder="Ej: Samsung, Xiaomi, Motorola" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div class="sm:col-span-2">
        <label for="enrollment_instructions" class="block text-sm font-medium text-gray-700">Instrucciones de Enrolamiento</label>
        <textarea name="enrollment_instructions" id="enrollment_instructions" rows="6" placeholder="Instrucciones que se mostraran al asesor durante el enrolamiento del dispositivo..." class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:text-sm">{{ old('enrollment_instructions', $b->enrollment_instructions ?? '') }}</textarea>
        @error('enrollment_instructions') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div class="sm:col-span-2">
        <label for="enrollment_image" class="block text-sm font-medium text-gray-700">Imagen / QR de Enrolamiento</label>
        <p class="text-xs text-gray-500 mb-2">Sube una imagen o codigo QR que se mostrara al asesor durante el enrolamiento. Max 2MB.</p>
        @if(($b->enrollment_image ?? null))
        <div class="mb-3 flex items-start gap-4">
            <img src="{{ Storage::url($b->enrollment_image) }}" alt="Imagen de enrolamiento" class="h-32 w-auto rounded-lg border border-gray-200 object-contain bg-gray-50">
            <label class="flex items-center gap-2 text-sm text-red-600 cursor-pointer">
                <input type="checkbox" name="remove_image" value="1" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                Eliminar imagen
            </label>
        </div>
        @endif
        <input type="file" name="enrollment_image" id="enrollment_image" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
        @error('enrollment_image') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>
