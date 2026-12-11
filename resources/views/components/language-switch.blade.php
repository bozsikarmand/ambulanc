<div {{ $attributes->merge(['class' => 'text-sm text-gray-600']) }}>
    @foreach (config('app.available_locales', []) as $code => $label)
        @if ($code === app()->getLocale())
            <span class="font-semibold" aria-current="true">{{ $label }}</span>
        @else
            <a href="{{ route('locale.switch', $code) }}" class="underline hover:text-gray-900" hreflang="{{ $code }}" lang="{{ $code }}">{{ $label }}</a>
        @endif
        @if (! $loop->last)
            <span aria-hidden="true">·</span>
        @endif
    @endforeach
</div>
