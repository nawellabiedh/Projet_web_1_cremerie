
{{ include('layouts/header.php', {title: 'Mes crèmeries'}) }}

<main>
    <section class="mes_cremeries">

        <h1 class="titre_accueil">Mes crèmeries</h1>

        <p class="nombre_cremerie">
            {{ shops|length }} crèmerie(s)
        </p>

        {% if shops %}

            <ul class="liste_creme">

                {% for shop in shops %}

                    <li class="article_creme">

                        {# NOM CLIQUABLE #}
                        <h2>
                            <a href="{{ base }}/shops/{{ shop.id }}">
                                {{ shop.name|e }}
                            </a>
                        </h2>

                        {# IMAGE #}
                        <figure class="image_creme">

                            {% if shop.image_url %}
                                <img
                                    src="{{ shop.image_url|e }}"
                                    alt="{{ shop.image_alt|default(shop.name)|e }}"
                                >
                            {% else %}
                                <img
                                    src="{{ asset }}/img/popsicles.png"
                                    alt="{{ shop.name|e }}"
                                >
                            {% endif %}

                            {% if shop.image_alt %}
                                <figcaption>
                                    {{ shop.image_alt|e }}
                                </figcaption>
                            {% endif %}

                        </figure>

                        {# ADRESSE #}
                        <address>

                            <img
                                class="icone_adresse icone-clair"
                                src="{{ asset }}/img/location1.svg"
                                alt=""
                            >

                            <img
                                class="icone_adresse icone-sombre"
                                src="{{ asset }}/img/location2.svg"
                                alt=""
                            >

                            {{ shop.address|e }}

                            {% if shop.city_name %}
                                , {{ shop.city_name|e }}
                            {% endif %}

                            {% if shop.province_name %}
                                , {{ shop.province_name|e }}
                            {% endif %}

                        </address>

                        {# NOTE MOYENNE #}
                        {% if shop.average_rating is defined and shop.average_rating %}
                            <p class="note">
                                Note moyenne :
                                {{ shop.average_rating|number_format(1) }}/5
                            </p>
                        {% endif %}

                        {# CATEGORIES #}
                        {% if shop.categories is defined and shop.categories %}

                            {% set icons = {
                                'Crème glacée': 'creme-glacee.svg',
                                'Gelato': 'gelato.svg',
                                'Granita': 'granita.svg',
                                'Kulfi': 'kulfi.svg',
                                'Molle': 'molle.svg',
                                'Paletas': 'paletas.svg',
                                'Roulée': 'roulee.svg',
                                'Sans gluten': 'sans-gluten.svg',
                                'Sans noix': 'sans-noix.svg',
                                'Sans produits laitiers': 'sans-produits-laitiers.svg',
                                'Sorbet': 'sorbet.svg',
                                'Végane': 'vegane.svg',
                                'Yogourt glacé': 'yogourt-glace.svg'
                            } %}

                            <ul class="categories_creme">

                                {% for category in shop.categories %}

                                    <li class="type_creme">

                                        {% if icons[category] is defined %}
                                            <img
                                                src="{{ asset }}/img/{{ icons[category] }}"
                                                alt=""
                                                width="22"
                                                height="22"
                                                style="width:22px;height:22px;object-fit:contain;"
                                            >
                                        {% endif %}

                                        {{ category|e }}

                                    </li>

                                {% endfor %}

                            </ul>

                        {% endif %}

                        {# DESCRIPTION #}
                        {% if shop.description %}
                            <p class="description">
                                {{ shop.description|e }}
                            </p>
                        {% endif %}

                    </li>

                {% endfor %}

            </ul>

        {% else %}

            <p>Vous n'avez pas encore ajouté de crèmerie.</p>

        {% endif %}

    </section>
</main>

{{ include('layouts/footer.php') }}
