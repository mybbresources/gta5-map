<?php
define('IN_MYBB', 1);
$plugins = new class {
    public function add_hook($hook, $function)
    {
    }
};
require __DIR__.'/../inc/plugins/gtafivesecrets.php';

function render($url)
{
    return gtafivesecrets_run(gtafivesecrets_collect('[map]'.$url.'[/map]'));
}

function check($name, $passed)
{
    echo ($passed ? 'ok   ' : 'FAIL ').$name."\n";
    if (!$passed) {
        exit(1);
    }
}

check('supported link', strpos(render('https://gtamap.net/map/gtav?city=ls&group=hidden_packages'), '<iframe src="https://gtamap.net/map/gtav?embed=1&amp;') === 0);
check('unknown parameter dropped', strpos(render('https://gtamap.net/map/gtav?evil=1'), 'evil') === false);
check('old link', strpos(render('http://www.gta5secrets.com/map/?x=1'), 'has closed') !== false);
foreach ([
    'https://gtamap.net.example.com/map/gtav',
    'https://gtamap.net@example.com/map/gtav',
    'https://gtamap.net:81/map/gtav',
    'https://gtamap.net/other/page',
    'https://gtamap.net/map/gtav" onload="alert(1)',
    'javascript:alert(1)//gtamap.net/map/gtav',
] as $url) {
    check('left alone: '.$url, render($url) === '[map]'.$url.'[/map]');
}

$typed = '[gtafivesecrets='.bin2hex('javascript:alert(1)').']';
check('typed token left alone', gtafivesecrets_run($typed) === $typed);
check('odd token left alone', gtafivesecrets_run('[gtafivesecrets=abc]') === '[gtafivesecrets=abc]');

$parser = (object) ['options' => ['allow_mycode' => 0]];
check('MyCode disabled', strpos(render('https://gtamap.net/map/gtav'), '[map]') === 0);
