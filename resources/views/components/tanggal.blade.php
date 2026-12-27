@props(['value', 'short' => false])

<span {{ $attributes }}>{{ \Illuminate\Support\Carbon::parse($value)->locale('id')->translatedFormat($short ? 'd M Y' : 'd F Y') }}</span>
