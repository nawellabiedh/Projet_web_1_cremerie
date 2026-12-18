{{ include('layouts/header.php', {title: 'Se connecter'}) }}

{% block scripts %}
    <script type="module" src="{{ asset }}/js/PasswordToggle.js"></script>
    <script type="module" src="{{ asset }}/js/password.js"></script>
{% endblock %}

<main>

    <h1>Se connecter</h1>
    
    {% if errors.form is defined %}
    <p class="message message--error" role="alert">{{ errors.form }}</p>
    {% endif %}
    
    <form method="post" action="{{ base }}/login" class="login-form">
        <div class="login-form__field">
            <label for="email" class="login-form__label">Courriel *</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old.email }}"
                autocomplete="email"
                required
                class="login-form__input">
            {% if errors.email %}
            <p class="login-form__error">{{ errors.email }}</p>
            {% endif %}
        </div>
    
        <div class="login-form__field">
            <label for="password" class="login-form__label">Mot de passe *</label>
            <password-toggle>
                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="current-password"
                    required
                    class="login-form__input">
            </password-toggle>
            {% if errors.password %}
            <p class="login-form__error">{{ errors.password }}</p>
            {% endif %}
        </div>
    
        <button type="submit" class="login-form__submit">Se connecter</button>
    </form>
</main>

{{ include ('layouts/footer.php')}}