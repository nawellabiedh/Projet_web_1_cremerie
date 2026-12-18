{{ include('layouts/header.php', {title: 'Erreur'}) }}

<main>

    <h1 class="account-delete_title">Page introuvable</h1>

    <img
        src="../public/img/sad_ice_cream_v2.gif"
        alt="Une crème glacée rose qui pleure"
        class="account-delete_image">

    <div class="account-card account-delete_card">

        <p class="account-delete_warning erreur_message">
            {{ message|default('La page demandée n’existe pas ou a été déplacée.') }}
        </p>

        <a href="{{ base }}/" class="shop-actions__btn erreur_btn">
            Retour à l’accueil
        </a>

    </div>

</main>

{{ include('layouts/footer.php') }}