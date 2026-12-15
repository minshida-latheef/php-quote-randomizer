<?php
$quotes = [
    ["text" => "Code is like humor. When you have to explain it, it’s bad.", "author" => "Cory House"],
    ["text" => "Simplicity is the soul of efficiency.", "author" => "Austin Freeman"],
    ["text" => "Make it work, make it right, make it fast.", "author" => "Kent Beck"],
    ["text" => "First, solve the problem. Then, write the code.", "author" => "John Johnson"],
    ["text" => "Every great developer you know got there by solving problems they were unqualified to solve until they actually did it.", "author" => "Patrick McKenzie"]
];

// Pick a random quote using PHP
$randomIndex = array_rand($quotes);
$selectedQuote = $quotes[$randomIndex];

// Pick a random accent color
$colors = ["#4F46E5", "#059669", "#D97706", "#DC2626", "#7C3AED"];
$accentColor = $colors[array_rand($colors)];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Random PHP Quote Generator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="--accent: <?php echo $accentColor; ?>;">

    <main class="card">
        <span class="badge">PHP Randomizer</span>
        <blockquote id="quote-text">"<?php echo htmlspecialchars($selectedQuote['text']); ?>"</blockquote>
        <p id="quote-author">— <?php echo htmlspecialchars($selectedQuote['author']); ?></p>

        <div class="actions">
            <button onclick="window.location.reload()" class="btn primary">New Quote (PHP)</button>
            <button id="copy-btn" class="btn secondary">Copy Quote</button>
            <button id="theme-btn" class="btn secondary">Random Color (JS)</button>
        </div>
        <p id="status-msg" class="status"></p>
    </main>

    <script src="script.js"></script>
</body>
</html>
