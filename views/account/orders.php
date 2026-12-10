{{ include('layouts/header.php', {title: 'Commandes'}) }}


<h1>Commandes</h1>

{% if orders %}
{% for order in orders %}
<div class="account-card">
    <fieldset class="account-fieldset">
        <legend class="account-fieldset_title">Commande #{{ order.order_number }}</legend>

        <dl class="description-list">
            <dt class="description-list_term">Date</dt>
            <dd class="description-list_detail">{{ order.created_at }}</dd>

            <dt class="description-list_term">Statut</dt>
            <dd class="description-list_detail">{{ order.status }}</dd>

            <dt class="description-list_term">Total</dt>
            <dd class="description-list_detail">{{ order.total }} $</dd>
        </dl>

    </fieldset>
</div>
<a href="{{ base }}/account/order?id={{ order.id }}" class="user-edit_btn">Voir les détails</a>
{% endfor %}
{% else %}
<p>Vous n'avez aucune commande pour le moment.</p>
{% endif %}


{{ include('layouts/footer.php') }}