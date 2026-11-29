			<tr class="posting-poll-heading">
				<th class="thHead" colspan="2" height="25"><b>{L_ADD_A_POLL}</b></th>
			</tr>
			<tr class="posting-poll-help">
				<td class="row1" colspan="2"><span class="gensmall">{L_ADD_POLL_EXPLAIN}</span></td>
			</tr>
			<tr class="posting-poll-row">
				<td class="row1" colspan="2">
					<div class="posting-poll-field">
						<label class="form-label" for="poll-title">{L_POLL_QUESTION}</label>
						<input id="poll-title" type="text" name="poll_title" maxlength="255" class="post form-control posting-poll-input" onFocus="Active(this)" onBlur="NotActive(this)" value="{POLL_TITLE}">
					</div>
				</td>
			</tr>
			<!-- BEGIN poll_option_rows -->
			<tr class="posting-poll-row">
				<td class="row1" colspan="2">
					<div class="posting-poll-field">
						<label class="form-label" for="poll-option-{poll_option_rows.S_POLL_OPTION_NUM}">{L_POLL_OPTION}</label>
						<div class="posting-poll-option-controls">
							<input id="poll-option-{poll_option_rows.S_POLL_OPTION_NUM}" type="text" name="poll_option_text[{poll_option_rows.S_POLL_OPTION_NUM}]" maxlength="255" class="post form-control posting-poll-input" onFocus="Active(this)" onBlur="NotActive(this)" value="{poll_option_rows.POLL_OPTION}">
							<input type="submit" name="edit_poll_option" value="{L_UPDATE_OPTION}" class="liteoption btn btn-primary btn-sm">
							<input type="submit" name="del_poll_option[{poll_option_rows.S_POLL_OPTION_NUM}]" value="{L_DELETE_OPTION}" class="liteoption btn btn-outline-danger btn-sm">
						</div>
					</div>
				</td>
			</tr>
			<!-- END poll_option_rows -->
			<tr class="posting-poll-row">
				<td class="row1" colspan="2">
					<div class="posting-poll-field">
						<label class="form-label" for="add-poll-option">{L_POLL_OPTION}</label>
						<div class="posting-poll-option-controls">
							<input id="add-poll-option" type="text" name="add_poll_option_text" maxlength="255" class="post form-control posting-poll-input" onFocus="Active(this)" onBlur="NotActive(this)" value="{ADD_POLL_OPTION}">
							<input type="submit" name="add_poll_option" value="{L_ADD_OPTION}" class="liteoption btn btn-primary btn-sm">
						</div>
					</div>
				</td>
			</tr>
			<tr class="posting-poll-row">
				<td class="row1" colspan="2">
					<div class="posting-poll-field posting-poll-compact-field">
						<label class="form-label" for="poll-max-vote">{L_MAX_VOTE}</label>
						<input id="poll-max-vote" type="text" name="max_vote" maxlength="3" class="post form-control posting-poll-short" value="{MAX_VOTE}" onFocus="Active(this)" onBlur="NotActive(this)">
						<div class="form-text"><strong>{L_OPTIONS}</strong>: {L_MAX_VOTE_EXPLAIN}</div>
					</div>
				</td>
			</tr>
			<tr class="posting-poll-row">
				<td class="row1" colspan="2">
					<div class="posting-poll-field">
						<label class="form-label" for="poll-length-days">{L_POLL_LENGTH}</label>
						<div class="posting-poll-duration-controls">
							<div class="input-group posting-poll-duration-input">
								<input id="poll-length-days" type="text" name="poll_length" maxlength="3" class="post form-control posting-poll-short" value="{POLL_LENGTH}" onFocus="Active(this)" onBlur="NotActive(this)">
								<span class="input-group-text">{L_DAYS}</span>
							</div>
							<div class="input-group posting-poll-duration-input">
								<input id="poll-length-hours" type="text" name="poll_length_h" maxlength="3" class="post form-control posting-poll-short" value="{POLL_LENGTH_H}" onFocus="Active(this)" onBlur="NotActive(this)">
								<span class="input-group-text">{L_HOURS}</span>
							</div>
						</div>
						<div class="form-text">{L_POLL_LENGTH_EXPLAIN}</div>
					</div>
				</td>
			</tr>
			<tr class="posting-poll-row">
				<td class="row1" colspan="2">
					<div class="posting-poll-field">
						<div class="form-label">{L_VHIDE}</div>
						<div class="posting-poll-visibility-controls">
							<label class="form-check"><input type="checkbox" name="hide_vote" {HIDE_VOTE} class="form-check-input"><span class="form-check-label">{L_HIDE_VOTE}</span></label>
							<label class="form-check"><input type="checkbox" name="tothide_vote" {TOTHIDE_VOTE} class="form-check-input"><span class="form-check-label">{L_TOTHIDE_VOTE}</span></label>
						</div>
						<div class="form-text">{L_HIDE_VOTE_EXPLAIN}</div>
					</div>
				</td>
			</tr>
			<!-- BEGIN switch_poll_delete_toggle -->
			<tr class="posting-poll-row">
				<td class="row1" colspan="2">
					<label class="form-check posting-poll-delete"><input type="checkbox" name="poll_delete" class="form-check-input"><span class="form-check-label">{L_POLL_DELETE}</span></label>
				</td>
			</tr>
			<!-- END switch_poll_delete_toggle -->
