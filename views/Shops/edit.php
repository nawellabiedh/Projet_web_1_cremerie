
{{ include('layouts/header.php', {title: 'Modifier une crèmerie'}) }}

<div class="ajout_creme">

    <h1>Modifier {{ shop.name }}</h1>

    {% if errors is defined and errors.form is defined %}
        <p class="message message--error" role="alert">
            {{ errors.form|e }}
        </p>
    {% endif %}

    <form method="post"
          class="formulaire_creme"
          action="{{ base }}/shops/{{ shop.id }}/edit">

        <input type="hidden" name="id" value="{{ shop.id }}">

        {# NOM #}
        <div class="form_name">
            <label for="name" class="label_name">Nom *</label>
            <input type="text"
                   id="name"
                   name="name"
                   class="input_name"
                   value="{{ old.name|default(shop.name)|e }}"
                   required>
        </div>

        {# DESCRIPTION #}
        <div class="form_description">
            <label for="description" class="label_description">
                Description
            </label>
            <textarea id="description"
                      name="description"
                      class="input_description">{{ old.description|default(shop.description)|e }}</textarea>
        </div>

        {# ADRESSE #}
        <div class="form_address">
            <label for="address" class="label_address">Adresse *</label>
            <input type="text"
                   id="address"
                   name="address"
                   class="input_address"
                   value="{{ old.address|default(shop.address)|e }}"
                   required>
        </div>

        {# CODE POSTAL #}
        <div class="form_address form_postal">
            <label for="postal_code" class="label_address">
                Code postal *
            </label>
            <input type="text"
                   id="postal_code"
                   name="postal_code"
                   class="input_address"
                   value="{{ old.postal_code|default(shop.postal_code)|e }}"
                   maxlength="10"
                   required>
        </div>

        {# PROVINCE #}
        <div class="form_province">
            <label for="province" class="label_province">
                Province *
            </label>

            <select id="province"
                    name="province_id"
                    class="select_province"
                    required>
                <option value="">Choisir une province</option>

                {% for province in provinces %}
                    <option value="{{ province.id }}"
                        {% if selected_province_id|default('') == province.id %}
                            selected
                        {% endif %}>
                        {{ province.name }}
                    </option>
                {% endfor %}
            </select>
        </div>

        {# VILLE #}
        <div class="form_city">
            <label for="city" class="label_city">Ville *</label>

            <select id="city"
                    name="city_id"
                    class="select_city"
                    required>
                <option value="">Choisir une ville</option>

                {% for city in cities %}
                    <option value="{{ city.id }}"
                        {% if shop.city_id == city.id %}
                            selected
                        {% endif %}>
                        {{ city.name }}
                    </option>
                {% endfor %}
            </select>
        </div>

        {# IMAGES #}
        <fieldset class="image-fields_creme">
            <legend class="legend_images">Images</legend>

            {% for number in 1..3 %}
                {% set image = images[number - 1]|default(null) %}

                <div class="{{ number == 1 ? 'obligatory_image' : 'not-obligatory_image' }}"
                     {% if number > 1 and not image %}hidden{% endif %}>

                    <h2 class="number_image">
                        Image {{ number }}{% if number == 1 %} *{% endif %}
                    </h2>

                    <label for="image{{ number }}_url" class="label_url">
                        URL
                    </label>

                    <input type="url"
                           id="image{{ number }}_url"
                           name="image{{ number }}_url"
                           class="input_url"
                           value="{{ old['image' ~ number ~ '_url']|default(image.image_url|default(''))|e }}"
                           {% if number == 1 %}required{% endif %}
                           {% if number > 1 and not image %}disabled{% endif %}>

                    <label for="image{{ number }}_caption" class="label_caption">
                        Légende
                    </label>

                    <input type="text"
                           id="image{{ number }}_caption"
                           name="image{{ number }}_caption"
                           class="input_caption"
                           value="{{ old['image' ~ number ~ '_caption']|default(image.caption|default(''))|e }}"
                           {% if number > 1 and not image %}disabled{% endif %}>

                    {% if image %}
                        <img class="old-preview_image"
                             src="{{ image.image_url }}"
                             alt="{{ image.caption|default(shop.name) }}">
                    {% endif %}

                </div>
            {% endfor %}
        </fieldset>

        {# CATÉGORIES #}
        {% set category_list = [
            'Crème glacée',
            'Gelato',
            'Granita',
            'Kulfi',
            'Molle',
            'Paletas',
            'Roulée',
            'Sans gluten',
            'Sans noix',
            'Sans produits laitiers',
            'Sorbet',
            'Végane',
            'Yogourt glacé'
        ] %}

        <fieldset class="category-fields_creme">
            <legend class="legend_categories">
                Catégories (au moins une)
            </legend>

            {% for category in category_list %}
                <div>
                    <input type="checkbox"
                           id="category-{{ loop.index }}"
                           name="categories[]"
                           class="input_checkbox"
                           value="{{ category }}"
                           {% if category in shop.categories %}
                               checked
                           {% endif %}>

                    <label class="label_category"
                           for="category-{{ loop.index }}">
                        {{ category }}
                    </label>
                </div>
            {% endfor %}
        </fieldset>

        {% if errors is defined and errors.categories is defined %}
            <p class="message message--error">
                {{ errors.categories|e }}
            </p>
        {% endif %}

        {# BOUTONS #}
        <div class="form_buttons">
            <button type="submit" class="btn_form">
                Enregistrer
            </button>

            <button type="button"
                    class="btn_delete"
                    popovertarget="delete-confirmation">
                Supprimer
            </button>
        </div>

    </form>

    {# CONFIRMATION DE SUPPRESSION #}
    <div id="delete-confirmation"
         class="delete-popover"
         popover>

        <p>Voulez-vous vraiment supprimer cette crèmerie ?</p>

        <div class="delete-actions">

            <form method="post"
                  action="{{ base }}/shops/{{ shop.id }}/delete">

                <button type="submit" class="btn_popover">
                    Confirmer
                </button>

            </form>

            <button type="button"
                    popovertarget="delete-confirmation"
                    popovertargetaction="hide">
                Annuler
            </button>

        </div>
    </div>

</div>

<script src="{{ asset }}/js/shop-form.js" defer></script>

{{ include('layouts/footer.php') }}
