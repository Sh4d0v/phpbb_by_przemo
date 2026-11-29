<section class="forum-panel card my-4">
	<header class="card-header"><h1 class="h4 mb-0">{L_UNSUBSCRIBE_TITLE}</h1></header>
	<div class="card-body">
		<!-- BEGIN confirm -->
		<p>{L_UNSUBSCRIBE_CONFIRM}</p>
		<form method="post" action="mass_email_unsubscribe.php" class="d-flex flex-wrap gap-2">
			<input type="hidden" name="u" value="{confirm.USER_ID}">
			<input type="hidden" name="t" value="{confirm.TOKEN}">
			<button class="btn btn-danger" type="submit">{L_UNSUBSCRIBE_BUTTON}</button>
		</form>
		<!-- END confirm -->
		<!-- BEGIN success --><div class="alert alert-success" role="status">{L_UNSUBSCRIBE_SUCCESS}</div><!-- END success -->
		<!-- BEGIN already --><div class="alert alert-info" role="status">{L_UNSUBSCRIBE_ALREADY}</div><!-- END already -->
		<!-- BEGIN error --><div class="alert alert-danger" role="alert">{L_UNSUBSCRIBE_ERROR}</div><!-- END error -->
	</div>
</section>
