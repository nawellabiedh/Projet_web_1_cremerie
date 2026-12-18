{{ include('layouts/header.php', {title: "Détails d'une commande"}) }}

<main>
    <h1>Détails d'une commande</h1>
    
    {% if order %}
    <div class="account-card">
        <fieldset class="account-fieldset">
            <legend class="account-fieldset_title">Commande</legend>
    
            <dl class="description-list">
                <dt class="description-list_term">Numéro</dt>
                <dd class="description-list_detail">
                    {{ order.order_number }}
                </dd>
    
                <dt class="description-list_term">Date</dt>
                <dd class="description-list_detail">
                    {{ order.created_at }}
                </dd>
    
                <dt class="description-list_term">Statut</dt>
                <dd class="description-list_detail">
                    {{ order.status }}
                </dd>
    
                <dt class="description-list_term">Total</dt>
                <dd class="description-list_detail">
                    {{ order.total }} $
                </dd>
            </dl>
        </fieldset>
    </div>
    
    <div class="account-card">
        <fieldset class="account-fieldset">
            <legend class="account-fieldset_title">Article(s) commandé(s)</legend>
    
            {% for item in items %}
            <dl class="description-list">
                <dt class="description-list_term">Produit</dt>
                <dd class="description-list_detail">
                    {{ item.product_name }}
                </dd>
    
                <dt class="description-list_term">Quantité</dt>
                <dd class="description-list_detail">
                    {{ item.quantity }}
                </dd>
    
                <dt class="description-list_term">Prix</dt>
                <dd class="description-list_detail">
                    {{ item.unit_price }} $
                </dd>
            </dl>
            {% endfor %}
        </fieldset>
    </div>
    
    <a href="{{ base }}/account/orders" class="user-edit_btn">Retour aux commandes</a>
    {% endif %}
</main>
{{ include('layouts/footer.php') }}