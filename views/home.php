{{ include('layouts/header.php', {title: 'Accueil'}) }}

<h1>Crèmeries</h1>

{% if user %}
    <p>Bonjour {{ user.first_name }}, vous êtes connectée.</p>
{% endif %}

<!-- Insérer la barre de recherche et les listes de crèmeries dans le script 2 -->

{{ include('layouts/footer.php') }}