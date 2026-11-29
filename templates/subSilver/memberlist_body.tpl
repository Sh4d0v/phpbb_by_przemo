<form method="post" action="{S_MODE_ACTION}">
	<div class="memberlist-toolbar mb-3">
		<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
			<div class="gensmall">
			<!-- BEGIN staff_explain -->
			<a href="{staff_explain.U_GROUP_URL}" class="gensmall" style="color: #{staff_explain.GROUP_COLOR}{staff_explain.GROUP_STYLE}">{staff_explain.GROUP_PREFIX}{staff_explain.GROUP_NAME}</a>
			<!-- BEGIN se_separator -->
			&bull;
			<!-- END se_separator -->
			<!-- END staff_explain -->
			</div>
			<div class="d-flex flex-wrap align-items-center gap-2">
				<label class="form-label mb-0" for="memberlist-sort-mode">{L_SELECT_SORT_METHOD}:</label>
				{S_MODE_SELECT}
				{S_ORDER_SELECT}
				<button type="submit" name="submit" value="{L_SUBMIT}" class="btn btn-primary liteoption">{L_SUBMIT}</button>
			</div>
		</div>
		<div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
			<a href="{U_INDEX}" class="nav">{L_INDEX}</a>
			<div class="memberlist-letter-index"><span class="form-label me-2">{L_SORT_PER_LETTER}</span>{S_LETTER_SELECT}{S_LETTER_HIDDEN}</div>
		</div>
	</div>

<table width="100%" cellpadding="1" cellspacing="1" border="0" class="forumline table table-sm align-middle memberlist-table">
	<tr class="memberlist-header">
		<th class="thTop" nowrap="nowrap">{L_AVATAR}</th>
		<th class="thTop" nowrap="nowrap">{L_USERNAME}</th>
		<th class="thTop" nowrap="nowrap">{L_EMAIL}</th>
		<th class="thTop" nowrap="nowrap">PM</th>
		<th class="thTop" nowrap="nowrap">{L_FROM}</th>
		<th class="thTop" nowrap="nowrap">{L_JOINED}</th>
		<!-- BEGIN llogin -->
		<th class="thTop" nowrap="nowrap">{L_LAST_VISIT}</th>
		<!-- END llogin -->
		<th class="thTop" nowrap="nowrap">{L_POSTS}</th>
		<th class="thCornerR" nowrap="nowrap">{L_WEBSITE}</th>
	</tr>
	<!-- BEGIN memberrow -->
	<tr class="memberlist-row">
		<td class="{memberrow.ROW_CLASS} memberlist-avatar" data-label="{L_AVATAR}" width="8%" align="center" valign="middle">{memberrow.AVATAR_IMG}</td>
		<td class="{memberrow.ROW_CLASS} memberlist-username" data-label="{L_USERNAME}" width="15%" nowrap="nowrap" align="center"><span class="name"><a href="{memberrow.U_VIEWPROFILE}" class="name"{memberrow.USERNAME_COLOR}>{memberrow.USERNAME}</a></span></td>
		<td class="{memberrow.ROW_CLASS}" data-label="{L_EMAIL}" width="5%" align="center" valign="middle">{memberrow.EMAIL}</td>
		<td class="{memberrow.ROW_CLASS}" data-label="PM" width="5%" align="center">{memberrow.PM}</td>
		<td class="{memberrow.ROW_CLASS}" data-label="{L_FROM}" width="15%" align="center" valign="middle"><span class="gen">{memberrow.FROM}</span></td>
		<td class="{memberrow.ROW_CLASS}" data-label="{L_JOINED}" width="15%" nowrap="nowrap" align="center" valign="middle"><span class="gensmall">{memberrow.JOINED}</span></td>
		<!-- BEGIN llogin_row -->
		<td class="{memberrow.ROW_CLASS}" data-label="{L_LAST_VISIT}" width="15%" align="center" nowrap="nowrap" valign="middle"><span class="gensmall">{memberrow.LAST_VISIT}</span></td>
		<!-- END llogin_row -->
		<td class="{memberrow.ROW_CLASS}" data-label="{L_POSTS}" width="3%" align="center" valign="middle"><span class="gen">{memberrow.POSTS}</span></td>
		<td class="{memberrow.ROW_CLASS}" data-label="{L_WEBSITE}" width="5%" align="center">{memberrow.WWW}</td>
	</tr>
	<!-- END memberrow -->
	<tr class="memberlist-footer">
		<td class="catbottom" colspan="5" height="28" align="left">{U_STAFF}</td><td class="catbottom" colspan="{COLSPAN}" height="28" align="right">{U_SEARCH_USERS}</td>
	</tr>
</table>

<table width="100%" cellspacing="2" border="0" align="center" cellpadding="2">
	<tr>
		<td align="right" valign="top"></td>
	</tr>
</table>

<table width="100%" cellspacing="2" cellpadding="2" border="0">
	<tr>
		<td><span class="nav">{PAGE_NUMBER}</span></td>
		<td align="right"><span class="nav">{PAGINATION}</span></td>
	</tr>
</table>
</form>

<table width="100%" cellspacing="2" border="0" align="center">
	<tr>
		<td valign="top" align="right">{JUMPBOX}</td>
	</tr>
</table>
