document.addEventListener("DOMContentLoaded", async () => {
    const newsTemplate = document.getElementById('news__section--template');
    const articleTemplate = document.getElementById('news__row--template');

    const loadingEl = document.getElementById("loading");
    
    const newsContainer = document.getElementById("news");

    const buildNews = (feeds) => {
        for (const [name, articles] of Object.entries(feeds)) {
            const element = newsTemplate.content.cloneNode(true);
            element.id = name;
            element.querySelector(".news__heading").innerText = name;

            const articleList = element.querySelector(".news__list");
            articles.forEach(article => {
                const el = articleTemplate.content.cloneNode(true);
                el.querySelector(".article__heading").innerText = article.title;
                el.querySelector(".article__link").href = article.link;
                el.querySelector(".article__date").innerText = (new Date(article.publishedAt)).toLocaleDateString(undefined, { dateStyle: "medium", timeStyle: "short" });
                el.querySelector(".article__desc").innerText = article.description;
                articleList.appendChild(el);
            });
            newsContainer.appendChild(element);
        }
    };

    const fetchNews = async (loading) => {
        const response = await fetch("/api/news.php");
        const items = await response.json();
        await buildNews(items);
        clearInterval(loading);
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
    await fetchNews();
});
