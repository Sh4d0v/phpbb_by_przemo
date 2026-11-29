<h1>{L_SITE_MAP_TITLE}</h1>
<p>{L_SITE_MAP_EXPLAIN}</p>
<!-- BEGIN notice --><div class="alert alert-success" role="status">{notice.NOTICE}</div><!-- END notice -->
<form method="post" action="{S_ACTION}" class="forum-panel card">
	<div class="card-body">
		<input type="hidden" name="sid" value="{SID}">
		<fieldset class="mb-3"><legend class="h5">{L_SITE_MAP_QUESTION}</legend>
			<label class="form-check form-check-inline"><input class="form-check-input" type="radio" name="sitemap_enabled" value="1"{ENABLED_YES}>{L_SITE_MAP_YES}</label>
			<label class="form-check form-check-inline"><input class="form-check-input" type="radio" name="sitemap_enabled" value="0"{ENABLED_NO}>{L_SITE_MAP_NO}</label>
		</fieldset>
		<p>{L_SITE_MAP_ADDRESS}: <a href="{SITEMAP_URL}" target="_blank" rel="noopener noreferrer">{SITEMAP_URL}</a></p>
		<button type="submit" name="submit" value="1" class="btn btn-primary">{L_SITE_MAP_SAVE}</button>
	</div>
</form>
