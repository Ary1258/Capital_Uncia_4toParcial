@if ($errors->any())
    <div role="alert" class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 shadow-sm">
        <p id="errores-formulario" class="font-semibold">Revisa los siguientes campos:</p>
        <ul aria-labelledby="errores-formulario" class="mt-2 list-disc space-y-1 pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
