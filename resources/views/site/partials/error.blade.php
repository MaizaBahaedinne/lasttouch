@if ($errors->has($f) || $errors->has("$f.*"))
    <p id="{{ $f }}-error" class="mt-2 font-semibold text-[#ffb59a]">{{ $errors->first($f) ?: $errors->first("$f.*") }}</p>
@endif
