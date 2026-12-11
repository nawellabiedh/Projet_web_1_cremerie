{{ include('layouts/header.php', {title: 'Erreur 403'}) }}

<h1>Accès interdit</h1>

<p>Vous n'avez pas la permission d'accéder à cette page.</p>

<a href="{{ base }}/">Retour à l'accueil</a>

{{ include ('layouts/footer.php')}}