{{ include('layouts/header.php', {
    title: shop ? 'Modifier une crèmerie' : 'Ajouter une crèmerie'
}) }}

<main class="ajout_creme">

    <h1>
        {{ shop ? 'Modifier une crèmerie' : 'Ajouter une crèmerie' }}
    </h1>

    {% if errors is defined and errors.form is defined %}
        <p class="message message--error" role="alert">
            {{ errors.form|e }}
        </p>
    {% endif %}

    <form
        method="post"
        class="formulaire_creme"
        action="{{ shop ? base ~ '/shops/' ~ shop.id ~ '/edit' : base ~ '/shops/create' }}"
    >

        {% if shop %}
            <input type="hidden" name="id" value="{{ shop.id }}">
        {% endif %}

        {# NOM #}
        <div class="form_name">
            <label for="name" class="label_name">Nom *</label>

            <input
                type="text"
                id="name"
                name="name"
                class="input_name"
                value="{{ old.name|default(shop.name|default(''))|e }}"
                required
            >

            {% if errors is defined and errors.name is defined %}
                <p class="message message--error">{{ errors.name|e }}</p>
            {% endif %}
        </div>

        {# DESCRIPTION #}
        <div class="form_description">
            <label for="description" class="label_description">
                Description
            </label>

            <textarea
                id="description"
                name="description"
                class="input_description"
            >{{ old.description|default(shop.description|default(''))|e }}</textarea>
        </div>

        {# ADRESSE #}
        <div class="form_address">
            <label for="address" class="label_address">Adresse *</label>

            <input
                type="text"
                id="address"
                name="address"
                class="input_address"
                value="{{ old.address|default(shop.address|default(''))|e }}"
                required
            >

            {% if errors is defined and errors.address is defined %}
                <p class="message message--error">{{ errors.address|e }}</p>
            {% endif %}
        </div>

        {# CODE POSTAL #}
        <div class="form_address form_postal">
            <label for="postal_code" class="label_address">
                Code postal *
            </label>

            <input
                type="text"
                id="postal_code"
                name="postal_code"
                class="input_address"
                value="{{ old.postal_code|default(shop.postal_code|default(''))|e }}"
                maxlength="10"
                required
            >

            {% if errors is defined and errors.postal_code is defined %}
                <p class="message message--error">
                    {{ errors.postal_code|e }}
                </p>
            {% endif %}
        </div>

        {# PROVINCE #}
        <div class="form_province">
            <label for="province" class="label_province">
                Province *
            </label>

            <select
                id="province"
                name="province_id"
                class="select_province"
                required
            >
                <option value="">Choisir une province</option>

                {% for province in provinces|default([]) %}
                    <option
                        value="{{ province.id }}"
                        {% if old.province_id|default('') == province.id %}
                            selected
                        {% endif %}
                    >
                        {{ province.name|e }}
                    </option>
                {% endfor %}
            </select>
        </div>

        {# VILLE #}
        <div class="form_city">
            <label for="city" class="label_city">
                Ville *
            </label>

            <select
                id="city"
                name="city_id"
                class="select_city"
                required
            >
                <option value="">Choisir une ville</option>

                {% for city in cities|default([]) %}
                    <option
                        value="{{ city.id }}"
                        {% if old.city_id|default(shop.city_id|default('')) == city.id %}
                            selected
                        {% endif %}
                    >
                        {{ city.name|e }}
                    </option>
                {% endfor %}
            </select>
        </div>

        {# IMAGES #}
        <fieldset class="image-fields_creme">
            <legend class="legend_images">Images</legend>

            {# IMAGE 1 #}
            <div class="obligatory_image">
                <h2 class="number_image">Image 1 *</h2>

                <label for="image1_url" class="label_url">URL</label>
                <input
                    type="url"
                    id="image1_url"
                    name="image1_url"
                    class="input_url"
                    value="{{ old.image1_url|default('')|e }}"
                    required
                >

                <label for="image1_caption" class="label_caption">
                    Légende
                </label>
                <input
                    type="text"
                    id="image1_caption"
                    name="image1_caption"
                    class="input_caption"
                    value="{{ old.image1_caption|default('')|e }}"
                >
            </div>

            {# IMAGE 2 #}
            <div class="not-obligatory_image" hidden>
                <h2 class="number_image">Image 2</h2>

                <label for="image2_url" class="label_url">URL</label>
                <input
                    type="url"
                    id="image2_url"
                    name="image2_url"
                    class="input_url"
                    disabled
                >

                <label for="image2_caption" class="label_caption">
                    Légende
                </label>
                <input
                    type="text"
                    id="image2_caption"
                    name="image2_caption"
                    class="input_caption"
                    disabled
                >
            </div>

            {# IMAGE 3 #}
            <div class="not-obligatory_image" hidden>
                <h2 class="number_image">Image 3</h2>

                <label for="image3_url" class="label_url">URL</label>
                <input
                    type="url"
                    id="image3_url"
                    name="image3_url"
                    class="input_url"
                    disabled
                >

                <label for="image3_caption" class="label_caption">
                    Légende
                </label>
                <input
                    type="text"
                    id="image3_caption"
                    name="image3_caption"
                    class="input_caption"
                    disabled
                >
            </div>
        </fieldset>

       {# CATÉGORIES #}

{% set categories = [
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

<label class="legend_categories">
    Catégories (au moins une)
</label>

<fieldset class="category-fields_creme">

    {% for category in categories %}
        <div>
            <input
                type="checkbox"
                id="category-{{ loop.index }}"
                name="categories[]"
                class="input_checkbox"
                value="{{ category }}"
                {% if old.categories is defined and category in old.categories %}
                    checked
                {% endif %}
            >

            <label
                class="label_category"
                for="category-{{ loop.index }}"
            >
                {{ category }}
            </label>
        </div>
    {% endfor %}

</fieldset>

{% if errors is defined and errors.categories is defined %}
    <p>{{ errors.categories|e }}</p>
{% endif %}

        {# BOUTONS #}
        <div class="form_buttons">
            <button type="submit" class="btn_form">
                {{ shop ? 'Modifier la crèmerie' : 'Ajouter la crèmerie' }}
            </button>
        </div>

    </form>
</main>

<script src="{{ asset }}/js/shop-form.js" defer></script>

{{ include('layouts/footer.php') }}