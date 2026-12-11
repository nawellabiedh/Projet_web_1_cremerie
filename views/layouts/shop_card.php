{% set is_favorite = shop.id in favorites|default([]) %}

<li class="article_creme">

    <figure class="image_creme">
        <a href="{{ base }}/shops/{{ shop.id }}">
            {% if shop.image_url %}
            <img src="{{ shop.image_url }}"
                alt="{{ shop.image_alt|default('Photo de ' ~ shop.name) }}"
                loading="lazy">
            {% else %}
            <img src="{{ asset }}/img/popsicles.png" alt="{{ shop.name }}">
            {% endif %}
        </a>

        <figcaption>
            {{ shop.image_alt|default('Photo de la crèmerie') }}
        </figcaption>
    </figure>

    <h2>
        <a href="{{ base }}/shops/{{ shop.id }}">{{ shop.name }}</a>
    </h2>

    <address>
        <img class="icone_adresse icone-clair"
            src="{{ asset }}/img/location1.svg" alt="">
        <img class="icone_adresse icone-sombre"
            src="{{ asset }}/img/location2.svg" alt="">

        {{ shop.address|default('Adresse non disponible') }}
        {% if shop.city_name %}, {{ shop.city_name }}{% endif %}
        {% if shop.province_name %}, {{ shop.province_name }}{% endif %}
    </address>

    <p class="note">
        {% if shop.average_rating %}
        Note moyenne : {{ shop.average_rating }}/5
        {% else %}
        Aucun avis
        {% endif %}
    </p>

    {% if shop.categories %}
    <ul class="categories_creme">
        {% for category in shop.categories %}

        {% set icone = category|lower|replace({'yogourt': 'yogurt'}) %}
        {% set icone_url = icone|url_encode %}

        <li class="type_creme">
            <img class="icone_creme icone-clair"
                src="{{ asset }}/img/{{ icone_url }}.svg"
                alt="">

            <img class="icone_creme icone-sombre"
                src="{{ asset }}/img/{{ icone_url }}%20dark.svg"
                alt="">

            {{ category }}
        </li>

        {% endfor %}
    </ul>
    {% endif %}

    {% if shop.description %}
    <p class="description">{{ shop.description }}</p>
    {% endif %}

</li>