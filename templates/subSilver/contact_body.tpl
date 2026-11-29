<section class="forum-panel card my-4">
	<header class="card-header"><h1 class="h4 mb-0">{L_CONTACT_TITLE}</h1></header>
	<div class="card-body">
		<!-- BEGIN contact_error --><div class="alert alert-danger" role="alert">{contact_error.TEXT}</div><!-- END contact_error -->
		<!-- BEGIN contact_success --><div class="alert alert-success" role="status">{contact_success.TEXT}</div><!-- END contact_success -->
		<p>{L_CONTACT_INTRO}</p>
		<form method="post" action="{S_CONTACT_ACTION}" class="vstack gap-3">
			<input type="hidden" name="sid" value="{SID}">
			<input type="hidden" name="form_started" value="{FORM_STARTED}">
			<div class="forum-contact-trap" aria-hidden="true"><input type="text" name="fax_number" value="" autocomplete="off" tabindex="-1"></div>
			<div><label for="contact-name" class="form-label">{L_CONTACT_NAME}</label><input id="contact-name" class="form-control" name="contact_name" maxlength="100" value="{CONTACT_NAME}" required></div>
			<div><label for="contact-email" class="form-label">{L_CONTACT_EMAIL}</label><input id="contact-email" type="email" class="form-control" name="contact_email" maxlength="254" value="{CONTACT_EMAIL}" required></div>
			<div><label for="contact-subject" class="form-label">{L_CONTACT_SUBJECT}</label><input id="contact-subject" class="form-control" name="contact_subject" maxlength="100" value="{CONTACT_SUBJECT}" required></div>
			<div><label for="contact-message" class="form-label">{L_CONTACT_MESSAGE}</label><textarea id="contact-message" class="form-control" name="contact_message" rows="8" maxlength="10000" required>{CONTACT_MESSAGE}</textarea></div>
			<div class="d-flex flex-column flex-sm-row align-items-sm-end gap-3"><img src="{CONTACT_CAPTCHA_IMAGE}" width="148" height="42" class="img-fluid border rounded" alt="{L_CONTACT_CAPTCHA_ALT}"><label for="contact-captcha" class="form-label mb-0">{L_CONTACT_CAPTCHA_ANSWER}<input id="contact-captcha" type="text" class="form-control" name="contact_captcha" maxlength="3" inputmode="numeric" autocomplete="off" required></label></div>
			<div><button type="submit" name="submit" value="1" class="btn btn-primary">{L_CONTACT_SEND}</button></div>
		</form>
	</div>
</section>
