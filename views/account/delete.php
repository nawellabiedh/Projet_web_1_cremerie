{{ include('layouts/header.php', {title: 'Supprimer le compte'}) }}

<main>

    <h1 class="account-delete_title">Supprimer le compte</h1>
    
    <img
        src="../public/img/sad_ice_cream_v2.gif"
        alt="une crème glacé rose qui pleure"
        class="account-delete_image">
    
    <div class="account-card account-delete_card">
        <p class="account-delete_warning">
            Cette action supprimera définitivement votre compte.
        </p>
    
        {% if deleteError is defined %}
        <p class="error">{{ deleteError }}</p>
        {% endif %}
    
        <form method="POST" action="{{ base }}/account/delete">
            <button type="submit" class="user-edit_btn-delete">
                Supprimer le compte
            </button>
        </form>
    </div>
</main>

{{ include('layouts/footer.php') }}