<x-dynamic-component :component="$getFieldWrapperView()" :id="$getId()" :label="$getLabel()" :label-sr-only="$isLabelHidden()" :helper-text="$getHelperText()"
    :hint="$getHint()" :hint-action="$getHintAction()" :hint-color="$getHintColor()" :hint-icon="$getHintIcon()" :required="$isRequired()" :state-path="$getStatePath()">
    <div x-data="{ state: $wire.entangle('{{ $getStatePath() }}').defer }">
        @if (str_contains($getState(), 'youtube.com'))
            <iframe width="100%" height="500" src="{{ $getState() }}" frameborder="0" allowfullscreen></iframe>
        @elseif (str_contains($getState(), 'facebook.com'))
            {{-- <iframe width="100%" height="500" src="{{ $getState() }}" frameborder="0" allowfullscreen></iframe> --}}
            <iframe src="https://www.facebook.com/plugins/video.php?href={{ $getState() }}" width="267" height="476"
                style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowfullscreen="true"
                allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share"
                allowFullScreen="true"></iframe>
        @elseif (str_contains($getState(), 'instagram.com'))
            <iframe width="100%" height="500" src="{{ $getState() }}" frameborder="0" allowfullscreen></iframe>
        @endif
    </div>
</x-dynamic-component>
