{{ include('layouts/header.php', {
    title: shop ? 'Modifier une crèmerie' : 'Ajouter une crèmerie'
}) }}

<main>

    <h1 class="ajout_creme">
        {{ shop ? 'Modifier une crèmerie' : 'Ajouter une crèmerie' }}
    </h1>

    {% if errors is defined and errors.form is defined %}
    <p class="message message--error" role="alert">
        {{ errors.form|e }}
    </p>
    {% endif %}

    <form
        method="post"
        enctype="multipart/form-data"
        class="formulaire_creme"
        action="{{ shop ? base ~ '/shops/' ~ shop.id ~ '/edit' : base ~ '/shops/create' }}">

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
                required>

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
                class="input_description">{{ old.description|default(shop.description|default(''))|e }}</textarea>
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
                required>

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
                required>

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
                required>
                <option value="">Choisir une province</option>

                {% for province in provinces|default([]) %}
                <option
                    value="{{ province.id }}"
                    {% if old.province_id|default(province_id|default('')) == province.id %}
                    selected
                    {% endif %}>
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
                required>
                <option value="">Choisir une ville</option>

                {% for city in cities|default([]) %}
                <option
                    value="{{ city.id }}"
                    {% if old.city_id|default(shop.city_id|default('')) == city.id %}
                    selected
                    {% endif %}>
                    {{ city.name|e }}
                </option>
                {% endfor %}
            </select>
        </div>

        {# IMAGES #}
        <fieldset class="image-fields_creme">
            <legend class="legend_images">Images</legend>

            <repeatable-fields>
                {# IMAGE 1 #}
                <div class="obligatory_image">
                    <h2 class="number_image">Image 1 *</h2>
                    <image-preview style="display: contents;">

                        <label for="image1_url" class="label_url">URL</label>
                        <input
                            type="url"
                            id="image1_url"
                            name="image1_url"
                            class="input_url"
                            value="{{ old.image1_url|default(images[0].image_url|default(''))|e }}">

                        <label for="image1_file" class="label_url">Choisir une image</label>
                        <input type="file" id="image1_file" name="image1_file" accept="image/jpeg,image/png,image/gif,image/webp">

                        <label for="image1_caption" class="label_caption">
                            Légende
                        </label>
                        <input
                            type="text"
                            id="image1_caption"
                            name="image1_caption"
                            class="input_caption"
                            value="{{ old.image1_caption|default(images[0].caption|default(''))|e }}">

                        {% if images is defined and images[0] is defined %}
                        <img
                            src="{{ images[0].image_url|e }}"
                            alt="{{ images[0].caption|default('Image de la crèmerie')|e }}"
                            class="preview_image">

                        {% endif %}
                    </image-preview>
                </div>


                {# IMAGE 2 #}
                <div class="not-obligatory_image" {% if images[1] is not defined %}hidden{% endif %}>
                    <h2 class="number_image">Image 2</h2>

                    <image-preview style="display: contents;">
                        <label for="image2_url" class="label_url">URL</label>
                        <input
                            type="url"
                            id="image2_url"
                            name="image2_url"
                            class="input_url"
                            value="{{ old.image2_url|default(images[1].image_url|default(''))|e }}"
                            {% if images[1] is not defined %}disabled{% endif %}>

                        <label for="image2_file">Choisir une image</label>
                        <input
                            type="file"
                            id="image2_file"
                            name="image2_file"
                            accept="image/jpeg,image/png,image/gif,image/webp"
                            {% if images[1] is not defined %}disabled{% endif %}>

                        <label for="image2_caption" class="label_caption">
                            Légende
                        </label>

                        <input
                            type="text"
                            id="image2_caption"
                            name="image2_caption"
                            class="input_caption"
                            value="{{ old.image2_caption|default(images[1].caption|default(''))|e }}"
                            {% if images[1] is not defined %}disabled{% endif %}>

                        {% if images[1] is defined %}
                        <img
                            src="{{ images[1].image_url|e }}"
                            alt="{{ images[1].caption|default('Image de la crèmerie')|e }}"
                            class="preview_image">
                        {% endif %}
                    </image-preview>
                </div>

                {# IMAGE 3 #}
                <div class="not-obligatory_image" {% if images[2] is not defined %}hidden{% endif %}>
                    <h2 class="number_image">Image 3</h2>
                    <image-preview style="display: contents;">
                        <label for="image3_url" class="label_url">URL</label>
                        <input
                            type="url"
                            id="image3_url"
                            name="image3_url"
                            class="input_url"
                            value="{{ old.image3_url|default(images[2].image_url|default(''))|e }}"
                            {% if images[2] is not defined %}disabled{% endif %}>

                        <label for="image3_file">Choisir une image</label>
                        <input
                            type="file"
                            id="image3_file"
                            name="image3_file"
                            accept="image/jpeg,image/png,image/gif,image/webp"
                            {% if images[2] is not defined %}disabled{% endif %}>

                        <label for="image3_caption" class="label_caption">
                            Légende
                        </label>

                        <input
                            type="text"
                            id="image3_caption"
                            name="image3_caption"
                            class="input_caption"
                            value="{{ old.image3_caption|default(images[2].caption|default(''))|e }}"
                            {% if images[2] is not defined %}disabled{% endif %}>

                        {% if images[2] is defined %}
                        <img
                            src="{{ images[2].image_url|e }}"
                            alt="{{ images[2].caption|default('Image de la crèmerie')|e }}"
                            class="preview_image">
                        {% endif %}
                    </image-preview>
                </div>
            </repeatable-fields>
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
                    {% if category in old.categories|default(shop.categories|default([])) %}
                    checked
                    {% endif %}>

                <label class="label_category" for="category-{{ loop.index }}">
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

            {% if shop %}
            <button
                type="button"
                class="btn_delete"
                popovertarget="delete-confirm">
                Supprimer
            </button>
            {% endif %}
        </div>

    </form>

    {% if shop %}
    <div id="delete-confirm" popover class="delete-popover">
        <p>Cette action supprimera définitivement la crèmerie.</p>

        <div class="delete-actions">
            <button type="submit" form="delete-form" class="btn_popover">
                Supprimer
            </button>

            <button
                type="button"
                popovertarget="delete-confirm"
                popovertargetaction="hide">
                Annuler
            </button>
        </div>
    </div>

    <form
        method="post"
        action="{{ base ~ '/shops/' ~ shop.id ~ '/delete' }}"
        id="delete-form"
        hidden>
    </form>
    {% endif %}

</main>

<script src="{{ asset }}/js/shop-form.js" defer></script>

{{ include('layouts/footer.php') }}