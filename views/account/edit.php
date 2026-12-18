{{ include('layouts/header.php', {title: 'Modifier le compte'}) }}

<main>
    <h1>Modifier le compte</h1>
    
    <form method="post" action="{{ base }}/account/update" class="account-card">
    
        <fieldset class="account-fieldset">
            <legend class="account-fieldset_title">Compte</legend>
    
            <div>
                <label for="email">Courriel</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old.email ?? profile.email }}"
                    autocomplete="email"
                    required>
            </div>
    
            <div>
                <label for="name">Nom</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old.name ?? (profile.first_name ~ ' ' ~ profile.last_name) }}"
                    autocomplete="name"
                    required>
            </div>
        </fieldset>
    
        <button type="submit" class="user-edit_submit">
            Enregistrer
        </button>
    
    </form>
    
    <div class="account-actions">
        <a href="{{ base }}/account/password" class="user-edit_btn">Modifier le mot de passe</a>
        <a href="{{ base }}/account/delete" class="user-edit_btn-delete">Supprimer le compte</a>
    </div>
</main>


{{ include('layouts/footer.php') }}