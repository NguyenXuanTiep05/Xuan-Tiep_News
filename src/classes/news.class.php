<?php

class News {
    public function getFeed(string $feed): array {
        $feeds = [
            "world-politics" => "https://feeds.bbci.co.uk/news/world/rss.xml",
            "world-economics" => "https://feeds.bbci.co.uk/news/business/rss.xml?edition=int",
            "cz-politics" => "https://ct24.ceskatelevize.cz/rss/domaci",
            "cz-economics" => "https://ct24.ceskatelevize.cz/rss/ekonomika",
            "world-tech" => "https://www.techmeme.com/feed.xml",
        ];

        $urls = $feeds;
        if ($feed !== "") {
            if (!isset($feeds[$feed])) {
                throw new InvalidArgumentException("This is not a valid feed.");
            }
            $urls = [$feed => $feeds[$feed]];
        }

        $context = stream_context_create(["http" => ["header" => "User-Agent: xuan-tiep-news"]]);

        $results = [];
        foreach ($urls as $name => $url) {
            $xml = @file_get_contents($url, false, $context);
            if ($xml === false) {
                throw new RuntimeException("Feed is unavailable.");
            }

            $rss = simplexml_load_string($xml);
            foreach ($rss->channel->item as $item) {
                $description = html_entity_decode((string)$item->description, ENT_QUOTES | ENT_HTML5, "UTF-8");
                if ($name === "world-tech") {
                    $description = "";
                }

                $results[$name][] = [
                    "title" => (string)$item->title,
                    "description" => $description,
                    "link" => (string)$item->link,
                    "publishedAt" => date(DATE_ATOM, strtotime((string)$item->pubDate)),
                ];
            }
        }

        foreach ($results as $name => $items) {
            usort($items, function ($a, $b) {
                return strtotime($b["publishedAt"]) <=> strtotime($a["publishedAt"]);
            });
            $results[$name] = $items;
        }
        return $results;
    }
}