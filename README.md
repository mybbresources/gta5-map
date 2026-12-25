# GTA 5 Map for MyBB

Shows interactive GTA 5 and GTA Online maps in [MyBB](https://mybb.com) 1.8 posts.

```
[map]https://gtamap.net/map/gtav?city=ls&group=hidden_packages[/map]
```

Open the map on [GTAMap.net](https://gtamap.net/), select a marker and copy its link, or copy the address of the page. Then put the link between `[map]` and `[/map]`.

In narrow posts and on phones, GTAMap.net opens its search panel first. Choose **View map** to see the map and the linked marker.

Both `gtamap.net/map/gtav` and `gtamap.net/map/gtao` (GTA Online) addresses work.

## Install

1. Upload the `inc` folder to your MyBB root.
2. Activate **GTA 5 Map** under Configuration → Plugins.

## Upgrading from version 1

Replace the plugin file. No settings or templates change. Version 1 used gta5secrets.com, which has closed, so its markers cannot be recovered. Old posts show a short note with a link to the new map instead.

## Good to know

- The map is loaded from gtamap.net in the reader's browser. That site sees the reader's IP address and uses Google Analytics, so mention it in your privacy policy if you need to.
- If the site is unavailable, the post shows an empty frame with a link below it.
- Only GTA 5 and GTA Online links from gtamap.net are shown as maps. Other `[map]` tags are left alone, so it works alongside our other map plugins.

Run the tests with `php tests/links.php`.

## Credits

Maps by [GTAMap.net](https://gtamap.net/). Not affiliated with Rockstar Games or Take-Two Interactive.

## License

[MIT](LICENSE)

[![advertisement](https://ads.servead.net/i/ba808fa0-070e-4a00-8d5b-385b6271d522.svg)](https://ads.servead.net/c/ba808fa0-070e-4a00-8d5b-385b6271d522)
