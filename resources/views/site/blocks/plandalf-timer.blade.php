@if (($inEditor ?? false) || \Plandalf\Twill\Script::preview())
    <p>Plandalf Deadline timer</p>
@else
    @php
        $html = app(\Plandalf\Twill\Markup::class)->render('timer', $block->content ?? []);
        if ($html !== '') request()->attributes->set('plandalf.used', true);
    @endphp
    {!! $html !!}
@endif
