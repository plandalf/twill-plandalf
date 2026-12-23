@if (($inEditor ?? false) || \Plandalf\Twill\Script::preview())
    <p>Plandalf inline Checkout</p>
@else
    @php
        $html = app(\Plandalf\Twill\Markup::class)->render('checkout', $block->content ?? []);
        if ($html !== '') request()->attributes->set('plandalf.used', true);
    @endphp
    {!! $html !!}
@endif
