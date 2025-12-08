<style>
    body {
        background: #fff;
        margin: 0;
        padding: 0;
    }
    .hello-container {
        max-width: 680px;
        margin: 0 auto;
        padding: 80px 20px;
        font-family: 'Segoe UI', sans-serif;
    }
    article header h1 {
        font-size: 2.5em;
        margin: 0 0 10px 0;
        font-weight: 400;
        color: #D33C43;
        line-height: 1.2;
    }
    article header time {
        color: #999;
        font-size: 0.9em;
    }
    article section {
        margin: 40px 0;
        line-height: 1.8;
    }
    article section p {
        margin: 0 0 20px 0;
        color: #333;
        font-size: 1.1em;
    }
    article footer nav {
        padding-top: 30px;
        border-top: 1px solid #eee;
    }
    article footer nav a {
        color: #D33C43;
        text-decoration: none;
        margin-right: 20px;
        font-size: 0.95em;
    }
    article footer nav a:hover {
        text-decoration: underline;
    }
</style>

<div class="hello-container">
    <div class="hello-card">
        <article>
            <header>
                <h1>Bem-vindo ao CakePHP 5</h1>
                <time datetime="2025-12-08">Dezembro 8, 2025</time>
            </header>
            
            <section>
                <p><?= h($mensagem) ?></p>
                <p>Framework PHP moderno para desenvolvimento ágil e elegante.</p>
            </section>
            
            <footer>
                <nav>
                    <a href="/">← Home</a>
                </nav>
            </footer>
        </article>
    </div>
</div>
