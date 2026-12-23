@if (($inEditor ?? false) || \Plandalf\Twill\Script::preview())
    <p>Plandalf Buy button</p>
@else
    @php
        $html = app(\Plandalf\Twill\Markup::class)->render('buy', $block->content ?? []);
        if ($html !== '') request()->attributes->set('plandalf.used', true);
    @endphp
    {!! $html !!}
@endif
