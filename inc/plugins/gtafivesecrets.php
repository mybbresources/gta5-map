<?php
/**
 * GTA 5 Map for MyBB
 * Shows interactive GTA 5 and GTA Online maps in posts: [map]https://gtamap.net/map/gtav?city=ls&group=hidden_packages[/map]
 */
if (!defined('IN_MYBB')) {
    exit;
}

// The address is set aside first, so smilies and search highlighting cannot change it.
$plugins->add_hook('parse_message_htmlsanitized', 'gtafivesecrets_collect');
$plugins->add_hook('parse_message', 'gtafivesecrets_run');

function gtafivesecrets_info()
{
    return [
        'name'          => 'GTA 5 Map',
        'description'   => 'Shows interactive GTA 5 and GTA Online maps in posts with the [map] tag. Maps by GTAMap.net.',
        'website'       => 'https://github.com/mybbresources/gta5-map',
        'author'        => 'Mark Topper',
        'authorsite'    => 'https://github.com/mybbresources',
        'version'       => '2.0',
        'codename'      => 'gtafivesecrets',
        'compatibility' => '18*',
    ];
}

function gtafivesecrets_activate()
{
}

function gtafivesecrets_deactivate()
{
}

/**
 * Check a map address and return its safe parts, or null when it is not a supported map.
 */
function gtafivesecrets_parse($url)
{
    $maps = ['gtav' => 'GTA 5 map', 'gtao' => 'GTA Online map'];
    $keys = ['city', 'layer', 'group', 'groups', 'marker', 'x', 'y', 'pin', 'pins', 'ptitle'];

    $parts = parse_url($url);
    if (!$parts || !isset($parts['scheme'], $parts['host']) || isset($parts['user']) || isset($parts['port'])
        || !in_array(strtolower($parts['scheme']), ['http', 'https'], true)
        || !in_array(strtolower($parts['host']), ['gtamap.net', 'www.gtamap.net'], true)) {
        return null;
    }

    parse_str(isset($parts['query']) ? $parts['query'] : '', $given);
    $path = trim(isset($parts['path']) ? $parts['path'] : '', '/');

    if (!preg_match('#^map/([a-z]+)$#', $path, $match) || !isset($maps[$match[1]])) {
        return null;
    }
    $map = $match[1];

    $query = [];
    foreach ($keys as $key) {
        if (isset($given[$key]) && is_string($given[$key]) && $given[$key] !== '') {
            $query[$key] = $given[$key];
        }
    }

    return ['title' => $maps[$map], 'page' => 'https://gtamap.net/map/'.$map, 'query' => $query];
}

/**
 * Posts written for version 1 point to gta5secrets.com, which no longer exists.
 */
function gtafivesecrets_is_old($url)
{
    return (bool) preg_match('#^http://(www\.)?gta5secrets\.com(?:[/?\#]|$)#i', $url);
}

/**
 * Swap each supported address for a token that the rest of MyBB's parser leaves alone.
 */
function gtafivesecrets_collect($message)
{
    global $parser;

    if (is_object($parser) && isset($parser->options) && is_array($parser->options) && empty($parser->options['allow_mycode'])) {
        return $message;
    }

    return preg_replace_callback('#\[map\]\s*(https?://[^\s"\'<>\[\]]{1,2000})\s*\[/map\]#i', function ($match) {
        $url = html_entity_decode($match[1], ENT_QUOTES, 'UTF-8');

        return gtafivesecrets_parse($url) || gtafivesecrets_is_old($url) ? '[gtafivesecrets='.bin2hex($url).']' : $match[0];
    }, $message);
}

/**
 * Show the map for each token. A member can type a token by hand, so its address is checked again.
 */
function gtafivesecrets_run($message)
{
    return preg_replace_callback('#\[gtafivesecrets=([0-9a-f]+)\]#', function ($match) {
        $url = strlen($match[1]) % 2 ? '' : hex2bin($match[1]);
        if (gtafivesecrets_is_old($url)) {
            return '<span class="smalltext">This map marker was on gta5secrets.com, which has closed.'
                .' <a href="https://gtamap.net/map/gtav" target="_blank" rel="noopener nofollow">Open the GTA 5 map</a></span>';
        }

        $map = gtafivesecrets_parse($url);
        if (!$map) {
            return $match[0];
        }

        $page = $map['page'].($map['query'] ? '?'.http_build_query($map['query'], '', '&', PHP_QUERY_RFC3986) : '');
        $frame = $map['page'].'?'.http_build_query(['embed' => '1'] + $map['query'], '', '&', PHP_QUERY_RFC3986);

        return '<iframe src="'.htmlspecialchars($frame, ENT_QUOTES, 'UTF-8').'" title="'.$map['title'].'" loading="lazy" allowfullscreen="allowfullscreen"'
            .' sandbox="allow-scripts allow-same-origin allow-popups allow-popups-to-escape-sandbox" referrerpolicy="no-referrer"'
            .' style="width: 100%; height: 500px; border: 0;"></iframe>'
            .'<span class="smalltext"><a href="'.htmlspecialchars($page, ENT_QUOTES, 'UTF-8').'" target="_blank" rel="noopener nofollow">'.$map['title'].'</a>'
            .' by <a href="https://gtamap.net/" target="_blank" rel="noopener nofollow">GTAMap.net</a></span>';
    }, $message);
}
