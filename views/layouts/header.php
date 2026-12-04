<!-- <?php
if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}

$title = $title ?? 'Cône';
?> -->
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ title }}</title>
    <link rel="stylesheet" href="{{ asset }}/css/style.css">
    <script type="module" src="{{ asset }}/js/theme.js"></script>
</head>

<body>

    <header class="base_header">
        {{ include('layouts/nav.php') }}
    </header>

    <main>