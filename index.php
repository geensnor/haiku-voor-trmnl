<?php

declare(strict_types=1);

$haikuUrl = 'https://raw.githubusercontent.com/geensnor/DeDigitaleTuin/refs/heads/main/src/content/data/haiku.json';

$haikuLines = [];
$error = null;

$json = @file_get_contents($haikuUrl);

if ($json === false) {
    $error = 'Kon de haiku-lijst niet ophalen.';
} else {
    $haikus = json_decode($json, true);

    if (!is_array($haikus) || count($haikus) === 0) {
        $error = 'De haiku-lijst kon niet worden gelezen.';
    } else {
        $randomHaiku = $haikus[array_rand($haikus)];
        $haikuLines = array_map('trim', explode("\n", $randomHaiku));
    }
}
?>
<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <title>Haiku</title>
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Georgia, 'Times New Roman', serif;
        }

        .haiku {
            text-align: center;
            font-size: 2.5rem;
            line-height: 2.1;
            color: #2e2a25;
            max-width: 95vw;
            padding: 0 1rem;
            box-sizing: border-box;
        }

        .haiku p {
            margin: 0;
            white-space: nowrap;
        }

        @media (max-width: 600px) {
            .haiku {
                font-size: 1.1rem;
            }
        }

        @media (max-width: 400px) {
            .haiku {
                font-size: 0.85rem;
            }
        }

        .error {
            color: #a33;
            font-family: sans-serif;
            font-size: 1rem;
        }
    </style>
</head>

<body>

    <?php if ($error !== null): ?>
        <p class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php else: ?>
        <div class="haiku">
            <?php foreach ($haikuLines as $line): ?>
                <p><?= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>


</body>

</html>