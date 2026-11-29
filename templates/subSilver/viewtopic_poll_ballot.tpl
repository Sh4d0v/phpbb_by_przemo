	<tr class="forum-poll-row">
		<td class="row2" colspan="2">
			<form method="post" action="{S_POLL_ACTION}" class="forum-poll-form">
	<div class="forum-poll-card">
		<p class="forum-poll-limit"><strong>{MAX_VOTING_1_EXPLAIN}{max_vote}{MAX_VOTING_2_EXPLAIN}</strong>{POLL_VOTE_BR}<span class="small">{MAX_VOTING_3_EXPLAIN}</span>{POLL_VOTE_BR}{POLL_VOTE_BR}</p>
		<h3 class="forum-poll-question">{POLL_QUESTION}</h3>
		<div class="forum-poll-options">
			<!-- BEGIN poll_option -->
			<label class="form-check forum-poll-option" for="poll-option-{poll_option.POLL_OPTION_ID}">
				<input class="form-check-input" type="{poll_option.POLL_VOTE_BOX}" name="vote_id[]" id="poll-option-{poll_option.POLL_OPTION_ID}" value="{poll_option.POLL_OPTION_ID}">
				<span class="form-check-label">{poll_option.POLL_OPTION_CAPTION}</span>
			</label>
			<!-- END poll_option -->
		</div>
		<div class="forum-poll-actions">
			<button type="submit" name="submit" value="{L_SUBMIT_VOTE}" class="btn btn-primary btn-sm">{L_SUBMIT_VOTE}</button>
			<a href="{U_VIEW_RESULTS}" class="btn btn-outline-primary btn-sm">{L_VIEW_RESULTS}</a>
		</div>
		{S_HIDDEN_FIELDS}
			</form>
		</td>
	</tr>
