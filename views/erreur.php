{% include 'layouts/header.php' %}

<section class="shop-management">

    <h1 class="home__title">{{ title|default('Page introuvable') }}</h1>

    <p>{{ message|default('La page demandée n’existe pas ou a été déplacée.') }}</p>

    <p><a class="shop-actions__btn" href="{{ base }}/">Retour à l’accueil</a></p>

</section>

{% include 'layouts/footer.php' %}