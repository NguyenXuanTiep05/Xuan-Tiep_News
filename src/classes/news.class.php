<?php

class News {
    public function getFeed(string $feed): array {
        $feeds = [
            "world-politics" => ["name" => "BBC News", "url" => "https://feeds.bbci.co.uk/news/world/rss.xml"],
            "world-economics" => ["name" => "BBC News", "url" => "https://feeds.bbci.co.uk/news/business/rss.xml?edition=int"],
            "cz-politics" => ["name" => "ČT24", "url" => "https://ct24.ceskatelevize.cz/rss/domaci"],
            "cz-economics" => ["name" => "ČT24", "url" => "https://ct24.ceskatelevize.cz/rss/ekonomika"],
            "world-tech" => ["name" => "Techmeme", "url" => "https://www.techmeme.com/feed.xml"],
        ];

        $selected = $feeds;
        if ($feed !== "") {
            if (!isset($feeds[$feed])) {
                throw new InvalidArgumentException("This is not a valid feed.");
            }
            $selected = [$feed => $feeds[$feed]];
        }

        $context = stream_context_create(["http" => ["header" => "User-Agent: xuan-tiep-news"]]);

        $results = [];
        foreach ($selected as $name => $source) {
            $cacheFile = sys_get_temp_dir() . "/xt-news-$name.xml";
            if (file_exists($cacheFile) && filemtime($cacheFile) > time() - 600) {
                $xml = file_get_contents($cacheFile);
            } else {
                $xml = @file_get_contents($source["url"], false, $context);
                if ($xml === false) {
                    throw new RuntimeException("Feed is unavailable.");
                }
                file_put_contents($cacheFile, $xml);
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
                    "source" => $source["name"],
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