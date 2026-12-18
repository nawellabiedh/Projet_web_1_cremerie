{{ include('layouts/header.php', {title: "Détails d'une crèmerie"}) }}

<main>
    <div role="status" id="favorite-message" class="container container__messages favorite-message"></div>

    <div class="shop-page">

        <header class="shop-page__header">
            <h1>{{ shop.name }}</h1>
        </header>

        <div class="shop-page__side">

            <section class="shop-details">
                <h2 class="shop-details__title">Détails</h2>

                <div class="shop-details__item">
                    <span class="shop-details__label">Adresse :</span>
                    <address>
                        <img src="{{ asset }}/img/location1.svg" alt="" class="icone-clair" width="20" height="20">
                        <img src="{{ asset }}/img/location2.svg" alt="" class="icone-sombre" width="20" height="20">
                        {{ shop.address }}
                        {% if shop.city_name %}, {{ shop.city_name }}{% endif %}
                        {% if shop.province_name %}, {{ shop.province_name }}{% endif %}
                        {{ shop.postal_code|default('') }}
                    </address>
                </div>

                {% if shop.description %}
                <div class="shop-details__item">
                    <span class="shop-details__label">Description :</span>
                    <p>{{ shop.description }}</p>
                </div>
                {% endif %}

                {% if categories is not empty %}
                <div class="shop-details__item">
                    <span class="shop-details__label">Catégories :</span>
                    <ul class="shop-details__categories">
                        {% for category in categories %}
                        {% set icone = category|lower|replace({'yogourt': 'yogurt'}) %}
                        <li class="shop-details__category">
                            <img class="shop-details__icon icone-clair"
                                src="{{ asset }}/img/{{ icone }}.svg" alt="" width="28" height="28">
                            <img class="shop-details__icon icone-sombre"
                                src="{{ asset }}/img/{{ icone }} dark.svg" alt="" width="28" height="28">
                            {{ category }}
                        </li>
                        {% endfor %}
                    </ul>
                </div>
                {% endif %}

                <div class="shop-details__item">
                    <span class="shop-details__label">Note moyenne :</span>
                    <p>
                        {% if shop.average_rating is not null %}
                        {{ shop.average_rating }}/5 ({{ shop.review_count }} avis)
                        {% else %}
                        Aucun avis
                        {% endif %}
                    </p>
                </div>

                {% if products is not empty %}
                <div class="shop-details__item">
                    <span class="shop-details__label">Produits :</span>

                    {% if user and user.role == 'client' %}
                    <form method="post" action="{{ base }}/shops/{{ shop.id }}/orders">

                        {% for product in products %}
                        <div>
                            <label for="quantity_{{ product.id }}">
                                {{ product.name }} — {{ product.price }}$
                            </label>

                            <input
                                type="number"
                                id="quantity_{{ product.id }}"
                                name="quantities[{{ product.id }}]"
                                min="0"
                                value="0">
                        </div>
                        {% endfor %}

                        <button type="submit" class ="user-edit_submit">Passer la commande</button>
                    </form>

                    {% else %}
                    <ul>
                        {% for product in products %}
                        <li>{{ product.name }} — {{ product.price }}$</li>
                        {% endfor %}
                    </ul>
                    {% endif %}
                </div>
                {% endif %}
            </section>

            <div class="shop-actions">
                {% if can_manage %}
                <a class="shop-actions__btn" href="{{ base }}/shops/{{ shop.id }}/edit">
                    Modifier la crèmerie
                </a>
                {% endif %}

                {% if user %}
                <form class="favorite-form shop-actions__form"
                    method="post"
                    action="{{ base }}/shops/{{ shop.id }}/favorites"
                    data-message-target="#favorite-message">
                    <button type="submit" class="shop-actions__btn">
                        {{ is_favorite ? 'Retirer des favoris' : 'Ajouter aux favoris' }}
                    </button>
                </form>
                {% else %}
                <a class="shop-actions__btn" href="{{ base }}/login">
                    Se connecter pour aimer
                </a>
                {% endif %}
            </div>
        </div>

        <div class="shop-page__content">

            {% if images is not empty %}
            <section class="shop-photos">
                <div class="shop-photos__frame">
                    <h2 class="shop-photos__title">Photos</h2>
                    <ul class="shop-photos__list">
                        {% for image in images %}
                        <li>
                            <figure class="shop-photos__figure">
                                <img class="shop-photos__img"
                                    src="{{ image.image_url }}"
                                    alt="{{ image.caption|default(shop.name) }}"
                                    loading="lazy">
                                {% if image.caption %}
                                <figcaption class="shop-photos__caption">
                                    {{ image.caption }}
                                </figcaption>
                                {% endif %}
                            </figure>
                        </li>
                        {% endfor %}
                    </ul>
                </div>
            </section>
            {% endif %}

            <section class="section_review shop-page__reviews">
                <div class="frame-review">
                    <div class="info_review">
                        <h2 class="titre_review">Avis</h2>

                        {% if shop.average_rating is not null %}
                        <p class="note note_review">
                            Note moyenne : {{ shop.average_rating }}/5
                        </p>
                        {% endif %}
                    </div>

                    <ol class="liste_review" id="reviews-list">
                        {% for review in reviews %}
                        <li>
                            <article class="article_review">
                                <div class="header_review">
                                    <p class="author_review">
                                        {{ review.first_name }} {{ review.last_name }}
                                    </p>
                                    <p class="author_note">{{ review.rating }}/5</p>
                                </div>

                                <time class="time_review" datetime="{{ review.created_at }}">
                                    {{ review.created_at|slice(0, 10) }}
                                </time>

                                <p class="commentary_review">{{ review.comment }}</p>
                            </article>
                        </li>
                        {% else %}
                        <li id="reviews-empty">
                            <p>Aucun avis pour le moment.</p>
                        </li>
                        {% endfor %}
                    </ol>
                </div>
            </section>

            {# Formulaire d'avis : conserve toutes les classes CSS #}
            {% if not user %}
            <p>
                <a class="btn_review" href="{{ base }}/login">
                    Connectez-vous pour laisser un avis
                </a>
            </p>
            {% elseif has_review %}
            <p>Vous avez déjà laissé un avis pour cette crèmerie.</p>
            {% else %}
            <form class="form_avis"
                id="review-form"
                method="post"
                action="{{ base }}/shops/{{ shop.id }}/reviews">

                <h2>Laisser un avis</h2>

                <div class="note_avis">
                    <label class="label_rating" for="rating">Note</label>
                    <select class="select_rating" id="rating" name="rating" required>
                        <option value="">Choisir une note</option>
                        {% for note in 1..5 %}
                        <option value="{{ note }}">{{ note }}/5</option>
                        {% endfor %}
                    </select>
                </div>

                <div class="text_avis">
                    <label class="label_avis" for="comment">Commentaire</label>
                    <textarea class="textarea_avis"
                        id="comment"
                        name="comment"
                        maxlength="2000"
                        placeholder="Votre expérience dans cette crèmerie"></textarea>
                </div>

                <button type="submit" class="btn_avis">
                    Publier mon avis
                </button>
            </form>
            {% endif %}

        </div>
    </div>
</main>

<script type="module" src="{{ asset }}/js/favorites.js"></script>
<script type="module" src="{{ asset }}/js/reviews.js"></script>

{{ include('layouts/footer.php') }}