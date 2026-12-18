{{ include('layouts/header.php', {title: 'Erreur 404'}) }}

<main>
    <h1>404 - Page introuvable</h1>
    
    <p>La page que vous recherchez n'existe pas ou a été déplacée.</p>
    
    <a href="{{ base }}/">Retour à l'accueil</a>
</main>

{{ include ('layouts/footer.php')}}