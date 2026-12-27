@props(['eyebrow' => null, 'title', 'description' => null])

<section class="bg-light-primary text-light-on-primary py-section-sm md:py-gutter-xl">
    <div class="max-w-5xl mx-auto px-gutter-md lg:px-gutter-lg flex flex-col gap-gutter-sm">
        @if ($eyebrow)
            <span class="inline-flex w-fit items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-light-primary-container text-accent font-body text-label-md">
                {{ $eyebrow }}
            </span>
        @endif
        <h1 class="font-display text-display-lg-mobile md:text-display-lg text-light-on-primary text-balance">
            {{ $title }}
        </h1>
        @if ($description)
            <p class="font-body text-body-md md:text-body-lg text-light-on-primary-container max-w-prose">
                {{ $description }}
            </p>
        @endif
    </div>
</section>
