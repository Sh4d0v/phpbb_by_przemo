<!-- BEGIN quick_reply -->
<script language="Javascript" type="text/javascript">
<!--
function bbcode(strFore, strAft)
{
	wrapSelection(document.post.message, strFore, strAft);
}
//-->
</script>

<section class="card forum-quick-reply mb-3" aria-labelledby="quick-reply-title">
	<div class="card-header" id="quick-reply-title">{L_QUICK_REPLY}</div>
	<form action="{quick_reply.POST_ACTION}" method="post" name="post" onsubmit="return checkForm(this)" class="card-body forum-quick-reply-form">
		<!-- BEGIN user_logged_out -->
		<div class="forum-quick-reply-username mb-3">
			<label class="form-label" for="quick-reply-username">{L_USERNAME}</label>
			<input id="quick-reply-username" type="text" class="post form-control" onFocus="Active(this)" onBlur="NotActive(this)" tabindex="1" name="username" size="25" maxlength="25" value="">
		</div>
		<!-- END user_logged_out -->

		<div class="forum-quick-reply-editor">
			<div class="forum-quick-reply-toolbar mt-3">
				<!-- BEGIN smilies_col -->
				<img class="forum-quick-reply-smiley" src="{quick_reply.smilies_col.SMILEY_IMG}" border="0" onmouseover="cp(this);" onclick="emoticon('{quick_reply.smilies_col.SMILEY_CODE}');" alt="">
				<!-- END smilies_col -->
				<!-- BEGIN smilies -->
				<input type="button" class="button btn btn-primary btn-sm" name="SmilesButt" value="{L_ALL_SMILIES}" OnClick="window.open('{U_MORE_SMILIES}', '_phpbbsmilies', 'HEIGHT=300,resizable=yes,scrollbars=yes,WIDTH=250');">
				<!-- END smilies -->
				<!-- BEGIN quote_box -->
				<input type="button" name="quoteselected" class="button btn btn-primary btn-sm" value="{L_QUOTE_SELECTED}" onclick="if (document.post && document.post.message) quoteSelection(); return false" onmouseover="selectedText = document.selection? document.selection.createRange().text : document.getSelection();">
				<!-- END quote_box -->
				<!-- BEGIN expire_box -->
				<label class="forum-quick-reply-expire">{L_EXPIRE_Q}
					<select class="post form-select form-select-sm" name="msg_expire">
						<option value="0" class="genmed" selected="selected">0</option>
						<option value="1" class="genmed">1</option>
						<option value="2" class="genmed">2</option>
						<option value="3" class="genmed">3</option>
						<option value="4" class="genmed">4</option>
						<option value="5" class="genmed">5</option>
						<option value="6" class="genmed">6</option>
						<option value="7" class="genmed">7</option>
						<option value="14" class="genmed">14</option>
						<option value="30" class="genmed">30</option>
						<option value="90" class="genmed">90</option>
					</select>
					{L_DAYS}
				</label>
				<!-- END expire_box -->
			</div>

			<div class="forum-quick-reply-bbcode mt-3" role="group" aria-label="BBCode">
				<!-- BEGIN button_b -->
				<input type="button" class="button btn btn-primary btn-sm" value="B" onclick="bbcode('[b]', '[/b]')">
				<!-- END button_b -->
				<!-- BEGIN button_i -->
				<input type="button" class="button btn btn-primary btn-sm" value="I" onclick="bbcode('[i]', '[/i]')">
				<!-- END button_i -->
				<!-- BEGIN button_u -->
				<input type="button" class="button btn btn-primary btn-sm" value="U" onclick="bbcode('[u]', '[/u]')">
				<!-- END button_u -->
				<!-- BEGIN button_im -->
				<input type="button" class="button btn btn-primary btn-sm" value="IMG" onclick="imgcode(this.form,'img','http://')">
				<!-- END button_im -->
				<!-- BEGIN button_c -->
				<input type="button" class="button btn btn-primary btn-sm" value="Code" onclick="bbcode('[code]', '[/code]')">
				<!-- END button_c -->
				<!-- BEGIN button_q -->
				<input type="button" class="button btn btn-primary btn-sm" value="Quote" onclick="bbcode('[quote]', '[/quote]')">
				<!-- END button_q -->
			</div>

			<textarea name="message" rows="10" cols="84" tabindex="3" class="post form-control forum-quick-reply-textarea" onFocus="Active(this)" onBlur="NotActive(this)" onselect="storeCaret(this);" onclick="storeCaret(this);" onkeyup="storeCaret(this);"></textarea>
		</div>

		<div class="forum-quick-reply-options mt-3">
			<!-- BEGIN user_logged_in -->
			<div class="forum-quick-reply-options-title">{L_OPTIONS}</div>
			<label class="form-check form-check-inline"><input type="checkbox" name="attach_sig" {quick_reply.user_logged_in.ATTACH_SIGNATURE} class="form-check-input"><span class="form-check-label">{L_ATTACH_SIGNATURE}</span></label>
			<label class="form-check form-check-inline"><input type="checkbox" name="notify" {quick_reply.user_logged_in.NOTIFY_ON_REPLY} class="form-check-input"><span class="form-check-label">{L_NOTIFY_ON_REPLY}</span></label>
			<!-- END user_logged_in -->
			<!-- BEGIN switch_lock_topic -->
			<label class="form-check form-check-inline"><input type="checkbox" name="lock" class="form-check-input"><span class="form-check-label">{L_LOCK_TOPIC}</span></label>
			<!-- END switch_lock_topic -->
			<!-- BEGIN switch_unlock_topic -->
			<label class="form-check form-check-inline"><input type="checkbox" name="unlock" class="form-check-input"><span class="form-check-label">{L_UNLOCK_TOPIC}</span></label>
			<!-- END switch_unlock_topic -->
			<!-- BEGIN switch_no_split_post -->
			<label class="form-check form-check-inline"><input type="checkbox" name="nosplit" class="form-check-input"><span class="form-check-label">{L_NO_SPLIT_POST}</span></label>
			<!-- END switch_no_split_post -->
		</div>

		<div class="forum-quick-reply-actions d-flex flex-wrap justify-content-end gap-2 mt-3 pt-3">
			{S_HIDDEN_FIELDS}
			<input type="hidden" name="mode" value="reply">
			<input type="hidden" name="disable_html" value="1">
			<input type="hidden" name="t" value="{quick_reply.TOPIC_ID}">
			<input type="hidden" name="last_msg" value="{quick_reply.LAST_MESSAGE}">
			<input type="submit" name="preview" class="mainoption btn btn-primary" value="{L_PREVIEW}">
			<input type="submit" name="post" class="mainoption btn btn-primary" value="{L_SUBMIT}">
		</div>
	</form>
</section>
<script defer src="templates/subSilver/mention-autocomplete.js?v=20261129a" data-endpoint="{U_MENTION_ENDPOINT}"></script>
<!-- END quick_reply -->
