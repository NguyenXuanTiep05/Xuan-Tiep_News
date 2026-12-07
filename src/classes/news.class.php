<?php

class News {
    public function getFeed(string $feed): array {
        $feeds = [
            "cz-politics" => "https://ct24.ceskatelevize.cz/rss/domaci",
            "cz-economics" => "https://ct24.ceskatelevize.cz/rss/ekonomika",
            "world-politics" => "https://feeds.bbci.co.uk/news/world/rss.xml",
            "world-economics" => "https://feeds.bbci.co.uk/news/business/rss.xml?edition=int",
            "world-tech" => "https://hnrss.org/frontpage?points=100",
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
                $results[$name][] = [
                    "title" => (string)$item->title,
                    "description" => (string)$item->description,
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