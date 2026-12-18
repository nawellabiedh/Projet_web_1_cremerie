{{ include('layouts/header.php', {title: 'Mes favoris'}) }}

<main>
	<h1 class="titre_accueil">Mes favoris</h1>

	<p class="nombre_cremerie">{{ shops|length }} crèmerie(s)</p>

	{% if shops %}
	<ul class="liste_creme">
		{% for shop in shops %}
		{# La carte est partagée avec l'accueil : un seul balisage à maintenir. #}
		{% include 'layouts/shop_card.php' with {shop: shop} %}
		{% endfor %}
	</ul>
	{% else %}
	<p class="none_creme">
		Vous n’avez pas encore de crèmeries favorites.
		<a href="{{ base }}/">Parcourir les crèmeries</a>
	</p>
	{% endif %}
</main>

{{ include('layouts/footer.php') }}