@props(['items' => []])

<nav {{ $attributes->class(['mb-3 text-sm text-slate-500']) }} aria-label="Breadcrumb">
    <ol class="flex flex-wrap items-center gap-2">
        @foreach ($items as $item)
            <li class="flex items-center gap-2">
                @if (! $loop->first)
                    <span aria-hidden="true">/</span>
                @endif
                @if (! empty($item['url']) && ! $loop->last)
                    <a href="{{ $item['url'] }}" class="hover:text-violet-600">{{ $item['label'] }}</a>
                @else
                    <span aria-current="page" class="font-medium text-slate-700 dark:text-slate-200">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
