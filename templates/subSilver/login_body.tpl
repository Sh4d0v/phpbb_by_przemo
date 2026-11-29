<nav class="forum-breadcrumb mb-3" aria-label="{L_INDEX}">
	<a href="{U_INDEX}" class="nav">{L_INDEX}</a>
</nav>

<form action="{S_LOGIN_ACTION}" method="post" target="_top" class="forum-auth-form">
	<section class="card forum-auth-card mx-auto mb-3" aria-labelledby="login-title">
		<h1 id="login-title" class="card-header">{L_ENTER_PASSWORD}</h1>
		<div class="card-body">
			<div class="mb-3">
				<label class="form-label" for="focus">{L_USERNAME}:</label>
				<input type="text" name="username" maxlength="40" value="{USERNAME}" class="form-control post2" id="focus" onFocus="Active(this)" onBlur="NotActive(this)" autocomplete="username">
			</div>
			<div class="mb-3">
				<label class="form-label" for="login-password">{L_PASSWORD}:</label>
				<input type="password" name="password" maxlength="40" class="form-control post2" id="login-password" onFocus="Active(this)" onBlur="NotActive(this)" autocomplete="current-password">
			</div>
			<!-- BEGIN switch_allow_autologin -->
			<div class="form-check mb-3">
				<input class="form-check-input" type="checkbox" name="autologin" id="login-autologin">
				<label class="form-check-label" for="login-autologin">{L_AUTO_LOGIN}</label>
			</div>
			<!-- END switch_allow_autologin -->
			{S_HIDDEN_FIELDS}
			<div class="d-grid d-sm-flex justify-content-sm-center mb-3">
				<button type="submit" name="login" class="btn btn-primary mainoption">{L_LOGIN}</button>
			</div>
			<div class="text-center">
				<a href="{U_SEND_PASSWORD}" class="gensmall">{L_SEND_PASSWORD}</a>
			</div>
		</div>
	</section>
</form>
