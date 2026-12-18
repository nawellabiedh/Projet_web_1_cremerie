{{ include('layouts/header.php', {title: 'Détails du compte'}) }}

<main>
    <h1>Détails du compte</h1>
    
    {% if profile is defined %}
    <div class="account-card">
        <fieldset class="account-fieldset">
            <legend class="account-fieldset_title">Compte</legend>
            <dl class="description-list">
                <dt class="description-list_term">Courriel</dt>
                <dd class="description-list_detail">{{ profile.email }}</dd>
    
                <dt class="description-list_term">Nom</dt>
                <dd class="description-list_detail">
                    {{ profile.first_name }} {{ profile.last_name }}
                </dd>
            </dl>
        </fieldset>
    </div>
    
    <div class="account-actions">
        <a href="{{ base }}/account/edit" class="user-edit_btn">Modifier le compte</a>
        <a href="{{ base }}/account/orders" class="user-edit_btn">Voir les commandes</a>
    </div>
    {% endif %}
</main>

{{ include('layouts/footer.php') }}