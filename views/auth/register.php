{{ include('layouts/header.php', {title: 'Créer un compte'}) }}

{% block scripts %}
<script type="module" src="{{ asset }}/js/PasswordToggle.js"></script>
<script type="module" src="{{ asset }}/js/password.js"></script>
{% endblock %}

<main>

    <h1>Créer un compte</h1>
    
    {% if errors.form is defined %}
    <p class="message message--error" role="alert">{{ errors.form }}</p>
    {% endif %}
    
    <form method="post" action="{{ base }}/register" class="register-form">
        <div class="register-form__field">
            <label for="email" class="register-form__label">Courriel *</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old.email }}"
                autocomplete="email"
                required
                class="register-form__input">
            {% if errors.email is defined %}
            <p class="register-form__error">{{ errors.email }}</p>
            {% endif %}
        </div>
    
        <div class="register-form__field">
            <label for="name" class="register-form__label">Nom *</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old.name }}"
                autocomplete="name"
                required
                class="register-form__input">
            {% if errors.name is defined %}
            <p class="register-form__error">{{ errors.name }}</p>
            {% endif %}
        </div>
    
        <div class="register-form__field">
            <label for="password" class="register-form__label">
                Mot de passe *
                <span class="register-form__hint">
                    (au moins 8 caractères, une lettre majuscule et un chiffre)
                </span>
            </label>
            <password-toggle>
                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="new-password"
                    required
                    class="register-form__input">
            </password-toggle>
            {% if errors.password is defined %}
            <p class="register-form__error">{{ errors.password }}</p>
            {% endif %}
        </div>
    
        <button type="submit" class="register-form__submit">Créer le compte</button>
    </form>
</main>

{{ include ('layouts/footer.php')}}