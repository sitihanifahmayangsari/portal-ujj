@props(['blocks' => []])

<div class="flex flex-col gap-gutter-md max-w-prose font-body text-body-md md:text-body-lg text-light-on-surface text-pretty">
    @foreach ($blocks as $block)
        @if ($block['type'] === 'h2')
            <h2 class="font-headline text-headline-sm text-light-primary pt-gutter-sm">{{ $block['text'] }}</h2>
        @elseif ($block['type'] === 'quote')
            <blockquote class="bg-light-surface-container-low border-l-4 border-accent p-gutter-lg rounded-r-lg font-body text-body-md md:text-body-lg text-light-primary">
                {{ $block['text'] }}
            </blockquote>
        @else
            <p>{{ $block['text'] }}</p>
        @endif
    @endforeach
</div>
