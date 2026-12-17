
<!doctype html>
<html lang="fr">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?= htmlspecialchars($titre) ?> - Hexashop
    </title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;1,9..144,400;1,9..144,600&amp;family=DM+Sans:wght@400;500;700&amp;display=swap"
        rel="stylesheet"
    >

    <link
        rel="stylesheet"
        href="/assets/css/style.css"
    >

</head>

<body>

    <?= $header ?>

    <div style="background:#F5EFE6; color:#1F1B16; font-family:'DM Sans',system-ui,sans-serif; line-height:1.5">

        <?= $contenu ?>

        <?= $footer ?>

    </div>

</body>

</html>
