# ProxySearch

> **This project has ended.** ProxySearch has been running since 2022, and over those years the
> search engines it relied on stopped answering it one by one, until Bing was the only one left that
> would return any results at all. On November 30, 2026, testing showed that even Bing's answers had
> become useless: it often responded to a whole question by returning pages about just one of its
> words, while the same search in an ordinary browser gave good results. I believe this is most
> likely deliberate on Bing's part. Since Bing was the last chance to keep a working proxy search
> engine, I have decided to end the project. The website at proxysearch.org has been taken offline,
> the code is no longer maintained, and it stays here for reference under its license.

## Why it ended

One everyday question shows the problem. Asked through ProxySearch, "why have my chickens stopped
laying eggs" returned dictionary entries for the word "why". Typed into Bing in an ordinary browser,
the same question returned pages about chickens and egg laying.
The difference followed the way the requests were made, not the address they came from, so moving
the site to another server would not have helped.

## What it was

ProxySearch was a privacy-respecting search page that worked without JavaScript. You searched on
ProxySearch, ProxySearch asked the search engine on your behalf, and you got the results back
without the search engine's tracking, ads or cookies in your browser. The rest of this README
describes the code as it was at the end.

The project started as a fork of [Ahwxorg/LibreY](https://github.com/Ahwxorg/LibreY), and full
credit goes to that project and its contributors for the foundation. It has since been rewritten
and redesigned so thoroughly that little of the original code is left, and it no longer follows
upstream LibreY.

## What it searches

Web search uses **Bing**, and only Bing. Alongside the results, ProxySearch can show small
instant answers:

- a Wikipedia summary,
- the current weather,
- currency conversion (for example, "10 usd to eur"),
- word definitions (for example, "define chicken"),
- your IP address and browser user agent ("my ip", "user agent"), and
- whether you are connected through Tor ("tor").

There are also two other tabs. **Torrents** searches The Pirate Bay, Rutor and Nyaa, and **Maps**
searches OpenStreetMap. A query that starts or ends with a DuckDuckGo-style "bang" such as `!w`
sends you straight to that site's own search; the list of bangs is stored with ProxySearch, so
DuckDuckGo is never contacted.

## Why only Bing

Earlier versions picked a search engine at random for each search so that no single engine
received every request. That only works while the engines answer, and by November 2026 only
Bing still did. The others were tested from the hosting server and from two different home
internet connections, with ordinary searches and the exact requests this code sends, and the
results were the same from every address:

- **DuckDuckGo** answers every automated search with its robot check.
- **Yahoo** returns an empty error page or closes the connection.
- **Google** has required JavaScript for all searches since January 2025, so a page like this one
  receives no results at all.
- **Brave, Startpage, Mojeek, Ecosia and Qwant** also blocked the hosting server in earlier tests.

Because the result was the same from home addresses as from the server, the block depends on
how the request looks rather than where it comes from. Getting past it would mean disguising
the requests as a real browser, which is a race against the search engines that this project
does not take part in. DuckDuckGo and Yahoo were therefore removed completely rather than left
in place to fail.

It is also worth knowing that most of what DuckDuckGo and Yahoo show comes from Bing under a
licensing agreement, so the random choice was mostly a choice between different routes to the
same results.

If Bing starts refusing automated searches too, web search will show "An error occurred while
fetching results." until it allows them again.

## Other changes from upstream

- **Single-page results.** Bing ignores its page option for these requests and returns the same
  ten results for every page, so the page buttons were removed.
- **No settings that cannot work.** The settings for a preferred engine, the number of results
  per page and the search language were removed, because Bing returns ten results in its own
  choice of language whatever is asked. Settings keeps the switch that hides instant answers and
  the privacy-friendly front ends, which replace links to sites such as Reddit or Imgur with links
  to a front end of your choice.
- **Image and video search were removed.** Every provider defends those results more strictly
  than web search. Video ran on Invidious, which YouTube now blocks from data-center addresses,
  and every image source tested either blocked the server or returned images unrelated to the
  search.
- **The Tor (.onion) search tab and four torrent sources were removed.** Ahmia now sends every
  automated search back to its front page, and 1337x, TorrentGalaxy, YTS and Sukebei no longer
  return results.
- **No fallback to other LibreY or LibreX servers.** Upstream retries a failed search on another
  public server, which sends the visitor's search words to a server outside this project's
  control. ProxySearch does not do that; a failed search simply fails.
- **SafeSearch is always on** and cannot be turned off. Several engines in the old code also used
  SafeSearch values that did not exist for that engine, so the setting may never have worked on
  them.
- **Search words are always shown as plain text.** In older versions, the search words and a few
  other values were placed into the page as code, so a shared link could run someone else's
  script.

## Design

The site once offered about nineteen hand-picked color themes and a switch to choose between
them. It now has two, dark and light, and follows the visitor's system setting automatically.
Every page was rebuilt with Tailwind CSS v4 for phones first, and the stylesheet is compiled into
the site rather than loaded from another server.

## Maintenance

The site was first built in 2022 and then left untouched for a couple of years. In its final
months it was maintained with [Claude Code](https://claude.com/claude-code), which did the bug
fixes, redesigns and deploys. Maintenance ended with the project in November 2026.

## License

AGPL-3.0, the same as upstream. See [LICENSE](LICENSE).
