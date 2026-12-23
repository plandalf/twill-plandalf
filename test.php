<?php

use Plandalf\Twill\Markup;

require 'src/Markup.php';
function verify(bool $ok): void
{
    if (! $ok) {
        throw new RuntimeException('Check failed at '.debug_backtrace()[0]['line']);
    }
}
$settings = require 'config/plandalf.php';
foreach (['plandalf.dev', 'x.plandalf.dev:123', 'x.plandalf.dev.evil', '-x.plandalf.dev', "x.plandalf.dev\n", 'x..plandalf.dev'] as $host) {
    try {
        new Markup(['host' => $host] + $settings);
        verify(false);
    } catch (InvalidArgumentException $e) {
        verify(str_contains($e->getMessage(), 'host'));
    }
}
$m = new Markup($settings);
verify(str_contains($m->script('x"'), 'nonce="x&quot;"'));
foreach (['', '../x', '"', 'https://example.com/', []] as $bad) {
    verify($m->render('buy', ['link' => $bad]) === '');
    verify($m->render('timer', ['timer' => $bad]) === '');
}
$a = ['link' => 'https://example.org/course/?foo=1', 'label' => '<img>', 'css' => 'test" onclick="bad', 'timer' => 'sale'];
$b = $m->render('buy', $a);
foreach (['&lt;img&gt;', 'present="course"', 'apply-promo="sale"', '&quot;', 'mode="live"'] as $expected) {
    verify(str_contains($b, $expected));
}
verify(! str_contains($b, 'background') && ! str_contains($b, 'onclick="'));
foreach (['size', 'frame', 'align', 'mode', 'timer'] as $k) {
    verify($m->render('buy', [$k => '../bad'] + $a) === '');
}
verify(str_contains($m->render('checkout', ['mode' => 'test'] + $a), 'mode="test"'));
verify(! str_contains($m->render('timer', ['frame' => 'bar'] + $a), 'margin'));
echo "Markup checks passed\n";
