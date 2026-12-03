<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Musée futuriste : Cyber Escape Challenge</title>
  <link rel="stylesheet" href="cyberescape.css">
  <style>
    body { font-family: system-ui, sans-serif; background: #fff; color: #111; text-align: center; padding-top: 80px; }
    #lancer { font-size: 1.1rem; padding: 12px 24px; cursor: pointer; }
  </style>
</head>
<body>
  <h1>🏛️ Musée des inventions</h1>
  <p>Page de test : la section « Cyber Escape Challenge » s'ouvre ci-dessous.</p>
  <button id="lancer" onclick="CyberEscape.ouvrir()">🔐 Cyber Escape Challenge</button>

  <script src="cyberescape.js"></script>
</body>
</html>