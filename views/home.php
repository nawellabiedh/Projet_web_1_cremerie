{{ include('layouts/header.php', {title: 'Accueil'}) }}

<main data-base="{{ base }}" data-asset="{{ asset }}">

    <!-- Barre de recherche -->
    <section class="search-bar">

        <form
            id="search-form"
            action="{{ base }}/"
            method="GET"
            class="search-field">
            <label for="q">Recherche</label>

            <input
                type="search"
                id="q"
                name="q"
                placeholder="Rechercher une crèmerie"
                value="{{ q|default('')|e }}">

            <button
                type="submit"
                class="search-submit"
                id="search-submit">
                <img
                    src="{{ asset }}/img/search-icon.svg"
                    alt="Rechercher">
            </button>
        </form>

        <button type="button" popovertarget="filters">
            Filtres
            <img src="{{ asset }}/img/filtre-icon.svg" alt="">
        </button>

    </section>

    <!-- Panneau des filtres -->
    <div id="filters" popover>

        <div class="filters-header">
            <h2>Filtres</h2>

            <button
                type="button"
                popovertarget="filters"
                popovertargetaction="hide">
                <img
                    src="{{ asset }}/img/close-icon.svg"
                    alt="Fermer">
            </button>
        </div>

        <form
            id="filter-form"
            action="{{ base }}/"
            method="GET">

            <!-- Conserver la recherche -->
            <input
                type="hidden"
                name="q"
                value="{{ q|default('')|e }}">

            <!-- Filtre par ville -->
            <div class="filters-ville">
                <label for="city_id">Ville</label>

                <select name="city_id" id="city_id">

                    <option value="">Toutes les villes</option>

                    {% for city in cities %}
                    <option
                        value="{{ city.id }}"
                        {% if city_id|default('') == city.id %}selected{% endif %}>
                        {{ city.name }}
                    </option>
                    {% endfor %}

                </select>
            </div>

            <!-- Filtre par catégories -->
            <fieldset>
                <legend>Catégories</legend>

                <div class="filters-categories">

                    {% set categories_list = [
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

                    {% for category in categories_list %}

                    <div>
                        <input
                            type="checkbox"
                            name="categories[]"
                            value="{{ category }}"
                            id="category-{{ loop.index }}"
                            {% if category in selected_categories|default([]) %}checked{% endif %}>

                        <label for="category-{{ loop.index }}">
                            {{ category }}
                        </label>
                    </div>

                    {% endfor %}

                </div>
            </fieldset>

            <!-- Tri -->
            <div class="filters-tri">
                <label for="sort">Trier par</label>

                <select name="sort" id="sort">

                    <option
                        value="name"
                        {% if sort|default('name') == 'name' %}selected{% endif %}>
                        Nom (A à Z)
                    </option>

                    <option
                        value="rating"
                        {% if sort|default('name') == 'rating' %}selected{% endif %}>
                        Meilleure note
                    </option>

                    <option
                        value="recent"
                        {% if sort|default('name') == 'recent' %}selected{% endif %}>
                        Plus récentes
                    </option>

                </select>
            </div>

            <!-- Actions -->
            <div class="filters-actions">

                <button type="submit">
                    Appliquer
                </button>

                <a href="{{ base }}/">
                    Effacer
                </a>

            </div>

        </form>
    </div>

    <!-- Message de recherche -->
    <div id="search-message"></div>

    <!-- Liste des crèmeries -->
    <section>

        <h1 class="titre_accueil">
            Crèmeries
            </h2>

            <p class="nombre_cremerie" id="search-count">
                {{ shops|length }} crèmerie(s)
            </p>

            <ol class="liste_creme" id="shop-list">

                {% for shop in shops %}

                {% include 'layouts/shop_card.php' with {'shop': shop} %}

                {% else %}

                <li class="none_creme">
                    Aucune crèmerie trouvée.
                </li>

                {% endfor %}

            </ol>

    </section>

</main>

<!-- JavaScript de recherche API -->
<script type="module" src="{{ asset }}/js/search.js"></script>

{{ include('layouts/footer.php') }}