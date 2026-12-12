<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

	<link rel="stylesheet" href="<?= BASE_PATH ?>/project/webroot/styles.css">

    <title><?= htmlspecialchars($title) ?></title>
</head>

<body>
    <header>
		<img
			src="<?= BASE_PATH ?>/project/webroot/images/logo.png"
			alt="Логотип сайта"
			class="logo"
		>

		<span>хедер сайта</span>
	</header>

    <div class="container">
        <aside class="sidebar left">
            левый сайдбар
        </aside>

        <main>
            <?= $content ?>
        </main>

        <aside class="sidebar right">
            правый сайдбар
        </aside>
    </div>

    <footer>
        футер сайта
    </footer>
</body>

</html>