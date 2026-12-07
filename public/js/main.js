document.addEventListener("DOMContentLoaded", async () => {
    const newsTemplate = document.getElementById("news__section--template");
    const articleTemplate = document.getElementById("news__row--template");
    const tabTemplate = document.getElementById("tab--template");

    const loadingEl = document.getElementById("loading");

    const newsContainer = document.getElementById("news");
    const tabsContainer = document.getElementById("tabs");

    const showFeed = (name) => {
        for (const section of newsContainer.querySelectorAll(".news__section")) {
            section.hidden = section.dataset.feed !== name;
        }
        for (const tab of tabsContainer.querySelectorAll(".tab")) {
            tab.setAttribute("aria-pressed", tab.dataset.feed === name);
        }
    };

    const buildNews = (feeds) => {
        for (const [name, articles] of Object.entries(feeds)) {
            const tab = tabTemplate.content.cloneNode(true).querySelector(".tab");
            tab.dataset.feed = name;
            tab.innerText = name;
            tabsContainer.appendChild(tab);

            const element = newsTemplate.content.cloneNode(true);
            element.querySelector(".news__section").dataset.feed = name;

            const articleList = element.querySelector(".news__list");
            articles.forEach((article) => {
                const el = articleTemplate.content.cloneNode(true);
                const link = el.querySelector(".article__link");
                link.href = article.link;
                link.innerText = article.title;
                el.querySelector(".article__source").innerText = article.source;
                el.querySelector(".article__date").innerText = new Date(
                    article.publishedAt,
                ).toLocaleString(undefined, {
                    dateStyle: "medium",
                    timeStyle: "short",
                });
                el.querySelector(".article__desc").innerText =
                    article.description;
                articleList.appendChild(el);
            });
            newsContainer.appendChild(element);
        }
        showFeed(Object.keys(feeds)[0]);
    };

    tabsContainer.addEventListener("click", (e) => {
        const tab = e.target.closest(".tab");
        if (!tab) {
            return;
        }
        showFeed(tab.dataset.feed);
        window.scrollTo(0, 0);
    });

    const fetchNews = async (loading) => {
        const response = await fetch("/api/news.php");
        const items = await response.json();
        clearInterval(loading);
        if (!response.ok) {
            loadingEl.innerText = items.message;
            return;
        }
        buildNews(items);
        loadingEl.remove();
    };

    let frame = 0;
    const loadingAnimation = async () => {
        const frames = ["Loading...", "Loading..", "Loading.", "Loading.."];
        const frameLen = frames.length;
        loadingEl.innerText = frames[frame];
        frame = (frame + 1) % frameLen;
    };

    loadingAnimation();
    const loading = setInterval(() => {
        loadingAnimation();
    }, 1000);
    await fetchNews(loading);
});
