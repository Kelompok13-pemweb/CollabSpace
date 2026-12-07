@props(['field'])
@error($field)<p role="alert" {{ $attributes->class('field-error mt-1.5 flex items-start gap-1.5 text-sm text-rose-600 dark:text-rose-400') }}><span aria-hidden="true" class="font-bold">!</span><span>{{ $message }}</span></p>@enderror
