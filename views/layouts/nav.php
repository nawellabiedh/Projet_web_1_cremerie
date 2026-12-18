{# ------- Nav desktop ------- #}

<nav{% if session.user is defined %} class="nav-authenticated" {% endif %}>
	{% if session.user is defined %}
	<ul class="nav-links">
		{% if session.user.role == 'client' %}
		<li><a href="{{ base }}/shops/favorites">Mes favoris</a></li>
		<li><a href="{{ base }}/account/orders">Mes commandes</a></li>

		{% elseif session.user.role == 'proprietaire' %}
		<li><a href="{{ base }}/shops/create">Ajouter une crèmerie</a></li>
		<li><a href="{{ base }}/shops/owned">Mes crèmeries</a></li>
		{% endif %}
	</ul>

	<a href="{{ base }}/" class="logo-light"><img src="{{ asset }}/img/logo-light.svg" alt="Cône"></a>
	<a href="{{ base }}/" class="logo-dark"><img src="{{ asset }}/img/logo-dark.svg" alt="Cône"></a>

	<ul class="nav-account theme-slot">
		<li class="btn"><a href="{{ base }}/account">Compte</a></li>
		<li class="btn">
			<form method="post" action="{{ base }}/logout">
				<button type="submit">Se déconnecter</button>
			</form>
		</li>
		<button type="button" class="theme-mode theme-toggle" aria-pressed="false">
			<img src="{{ asset }}/img/moon-icon.svg" alt="" class="icon-moon">
			<img src="{{ asset }}/img/sun-icon.svg" alt="" class="icon-sun">
		</button>
	</ul>
	{% else %}
	<a href="{{ base }}/" class="logo-light"><img src="{{ asset }}/img/logo-light.svg" alt="Cône"></a>
	<a href="{{ base }}/" class="logo-dark"><img src="{{ asset }}/img/logo-dark.svg" alt="Cône"></a>

	<ul class="nav-account theme-slot">
		<li class="btn"><a href="{{ base }}/login">Se connecter</a></li>
		<li class="btn"><a href="{{ base }}/register">Créer un compte</a></li>
		<button type="button" class="theme-mode theme-toggle" aria-pressed="false">
			<img src="{{ asset }}/img/moon-icon.svg" alt="" class="icon-moon">
			<img src="{{ asset }}/img/sun-icon.svg" alt="" class="icon-sun">
		</button>
	</ul>
	{% endif %}
	</nav>

	{# ------- Nav mobile ------- #}

	<nav class="mobile{% if session.user is defined %} nav-authenticated{% endif %}">
		<input type="checkbox" id="nav-toggle" class="nav-toggle-input">
		<label for="nav-toggle" class="nav-toggle" aria-label="Ouvrir le menu">
			<img src="{{ asset }}/img/menu-burger-light.svg" alt="" class="menu-burger-light">
			<img src="{{ asset }}/img/menu-burger-dark.svg" alt="" class="menu-burger-dark">
			<img src="{{ asset }}/img/close-icon.svg" alt="" class="close-icon">
		</label>

		<a href="{{ base }}/" class="logo-light"><img src="{{ asset }}/img/logo-light.svg" alt="Cône"></a>
		<a href="{{ base }}/" class="logo-dark"><img src="{{ asset }}/img/logo-dark.svg" alt="Cône"></a>

		<div class="theme-slot">
			<button type="button" class="theme-mode theme-toggle" aria-pressed="false">
				<img src="{{ asset }}/img/moon-icon.svg" alt="" class="icon-moon">
				<img src="{{ asset }}/img/sun-icon.svg" alt="" class="icon-sun">
			</button>
		</div>

		<div class="mobile-menu">
			{% if session.user is defined %}
			<ul class="nav-links">
				{% if session.user.role == 'client' %}
				<li><a href="{{ base }}/shops/favorites">Mes favoris</a></li>
				<li><a href="{{ base }}/account/orders">Mes commandes</a></li>

				{% elseif session.user.role == 'proprietaire' %}
				<li><a href="{{ base }}/shops/create">Ajouter une crèmerie</a></li>
				<li><a href="{{ base }}/shops/owned">Mes crèmeries</a></li>
				{% endif %}
			</ul>
			<ul class="nav-account">
				<li class="btn"><a href="{{ base }}/account">Compte</a></li>
				<li class="btn">
					<form method="post" action="{{ base }}/logout">
						<button type="submit">Se déconnecter</button>
					</form>
				</li>
			</ul>
			{% else %}
			<ul class="nav-account">
				<li class="btn"><a href="{{ base }}/login">Se connecter</a></li>
				<li class="btn"><a href="{{ base }}/register">Créer un compte</a></li>
			</ul>
			{% endif %}
		</div>
	</nav>