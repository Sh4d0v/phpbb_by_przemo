 
<form action="{S_GROUPCP_ACTION}" method="post">

<table width="100%" cellspacing="2" cellpadding="2" border="0" align="center">
	<tr>
		<td align="left" class="nav"><a href="{U_INDEX}" class="nav">{L_INDEX}</a></td>
	</tr>
</table>

<table class="forumline table table-sm align-middle group-info-table" width="100%" cellspacing="1" cellpadding="4" border="0">
	<tr> 
		<th class="thHead" colspan="7" height="25"><span class="tableTitle">{L_GROUP_INFORMATION}</span></th>
	</tr>
	<tr> 
		<td class="row1" width="20%"><span class="gen">{L_GROUP_NAME}:</span></td>
		<td class="row2"><span class="gen"{GROUP_COLOR}{GROUP_STYLE}><b>{GROUP_NAME}</b></span></td>
	</tr>
	<tr> 
		<td class="row1" width="20%"><span class="gen">{L_GROUP_DESC}:</span></td>
		<td class="row2"><span class="gen">{GROUP_DESC}</span></td>
	</tr>
	<tr> 
		<td class="row1" width="20%"><span class="gen">{L_GROUP_MEMBERSHIP}:</span></td>
		<td class="row2"><span class="gen">{GROUP_DETAILS} &nbsp;&nbsp;
		<!-- BEGIN switch_subscribe_group_input -->
		<input class="mainoption btn btn-primary btn-sm" type="submit" name="joingroup" value="{L_JOIN_GROUP}">
		<!-- END switch_subscribe_group_input -->
		<!-- BEGIN switch_unsubscribe_group_input -->
		<input class="mainoption btn btn-primary btn-sm" type="submit" name="unsub" value="{L_UNSUBSCRIBE_GROUP}">
		<!-- END switch_unsubscribe_group_input -->
		</span></td>
	</tr>
	<!-- BEGIN switch_mod_option -->
	<tr> 
		<td class="row1" width="20%"><span class="gen">{L_GROUP_TYPE}:</span></td>
		<td class="row2"><span class="gen"><input type="radio" name="group_type" value="{S_GROUP_OPEN_TYPE}" {S_GROUP_OPEN_CHECKED} class="form-check-input"> {L_GROUP_OPEN} &nbsp;&nbsp;<input type="radio" name="group_type" value="{S_GROUP_CLOSED_TYPE}" {S_GROUP_CLOSED_CHECKED} class="form-check-input">	{L_GROUP_CLOSED} &nbsp;&nbsp;<input type="radio" name="group_type" value="{S_GROUP_HIDDEN_TYPE}" {S_GROUP_HIDDEN_CHECKED} class="form-check-input">	{L_GROUP_HIDDEN} &nbsp;&nbsp; <input class="mainoption btn btn-primary btn-sm" type="submit" name="groupstatus" value="{L_UPDATE}"></span></td>
	</tr>
	<!-- END switch_mod_option -->
</table>

{S_HIDDEN_FIELDS}

</form>
<br>
<form action="{S_GROUPCP_ACTION}" method="post" name="post">
<table width="100%" cellpadding="4" cellspacing="1" border="0" class="forumline table table-sm align-middle group-members-table">
	<colgroup>
		<col style="width: 10%"><col style="width: 22%"><col style="width: 9%"><col style="width: 15%"><col style="width: 14%"><col style="width: 14%"><col style="width: 16%">
	</colgroup>
	<tr> 
	  <th class="thCornerL" height="25">{L_PM}</th>
	  <th class="thTop">{L_USERNAME}</th>
	  <th class="thTop">{L_POSTS}</th>
	  <th class="thTop">{L_FROM}</th>
	  <th class="thTop">{L_EMAIL}</th>
	  <th class="thTop">{L_WEBSITE}</th>
	  <th class="thCornerR">{L_SELECT}</th>
	</tr>
	<tr> 
	  <td class="catSides" colspan="7" height="28"><span class="cattitle">{L_GROUP_MODERATOR}</span></td>
	</tr>
	<tr class="group-member-row group-moderator-row">
	  <td class="row1" data-label="{L_PM}" align="center"> {MOD_PM_IMG} </td>
	  <td class="row1" data-label="{L_USERNAME}" align="center"><span class="gen"><a href="{U_MOD_VIEWPROFILE}" class="name"{MOD_USERNAME_STYLE}>{MOD_USERNAME}</a></span></td>
	  <td class="row1" data-label="{L_POSTS}" align="center" valign="middle"><span class="gen">{MOD_POSTS}</span></td>
	  <td class="row1" data-label="{L_FROM}" align="center" valign="middle"><span class="gen">{MOD_FROM}</span></td>
	  <td class="row1" data-label="{L_EMAIL}" align="center" valign="middle"><span class="gen">{MOD_EMAIL_IMG}</span></td>
	  <td class="row1" data-label="{L_WEBSITE}" align="center">{MOD_WWW_IMG}</td>
	  <td class="row1" data-label="{L_SELECT}" align="center"> &nbsp; </td>
	</tr>
	<tr> 
	  <td class="catSides" colspan="7" height="28"><span class="cattitle">{L_GROUP_MEMBERS}</span></td>
	</tr>
	<!-- BEGIN member_row -->
	<tr class="group-member-row">
	  <td class="{member_row.ROW_CLASS}" data-label="{L_PM}" align="center"> {member_row.PM_IMG} </td>
	  <td class="{member_row.ROW_CLASS}" data-label="{L_USERNAME}" align="center"><span class="name"><a href="{member_row.U_VIEWPROFILE}" class="name"{member_row.USERNAME_STYLE}>{member_row.USERNAME}</a></span></td>
	  <td class="{member_row.ROW_CLASS}" data-label="{L_POSTS}" align="center"><span class="gen">{member_row.POSTS}</span></td>
	  <td class="{member_row.ROW_CLASS}" data-label="{L_FROM}" align="center"><span class="gen"> {member_row.FROM}
		</span></td>
	  <td class="{member_row.ROW_CLASS}" data-label="{L_EMAIL}" align="center" valign="middle"><span class="gen">{member_row.EMAIL_IMG}</span></td>
	  <td class="{member_row.ROW_CLASS}" data-label="{L_WEBSITE}" align="center"> {member_row.WWW_IMG}</td>
	  <td class="{member_row.ROW_CLASS}" data-label="{L_SELECT}" align="center">
	  <!-- BEGIN switch_mod_option -->
	  <input type="checkbox" name="members[]" value="{member_row.USER_ID}" class="form-check-input">
	  <!-- END switch_mod_option -->
	  </td>
	</tr>
	<!-- END member_row -->

	<!-- BEGIN switch_no_members -->
	<tr> 
	  <td class="row1" colspan="7" align="center"><span class="gen">{L_NO_MEMBERS}</span></td>
	</tr>
	<!-- END switch_no_members -->

	<!-- BEGIN switch_hidden_group -->
	<tr> 
	  <td class="row1" colspan="7" align="center"><span class="gen">{L_HIDDEN_MEMBERS}</span></td>
	</tr>
	<!-- END switch_hidden_group -->

	<!-- BEGIN switch_mod_option -->
	<tr>
		<td class="catBottom" colspan="7" align="right"><span class="cattitle">
			<input type="submit" name="remove" value="{L_REMOVE_SELECTED}" class="mainoption btn btn-primary btn-sm"></span>
		</td>
	</tr>
	<!-- END switch_mod_option -->
</table>

	<div class="group-member-toolbar">
		<!-- BEGIN switch_mod_option -->
		<div class="group-member-actions">
			<div class="input-group group-member-add-input">
				<input type="text" class="post form-control" onFocus="Active(this)" onBlur="NotActive(this)" name="username" maxlength="50" size="20" aria-label="{L_USERNAME}" placeholder="{L_USERNAME}">
				<input type="submit" name="add" value="{L_ADD_MEMBER}" class="mainoption btn btn-primary">
			</div>
			<input type="submit" name="usersubmit" value="{L_FIND_USERNAME}" class="liteoption btn btn-outline-primary" onClick="window.open('{U_SEARCH_USER}', '_phpbbsearch', 'HEIGHT=320,resizable=yes,WIDTH=440');return false;">
			<!-- BEGIN switch_mass_email -->
			<input type="submit" name="mass_email" value="{L_MASS_EMAIL}" class="liteoption btn btn-outline-primary">
			<!-- END switch_mass_email -->
		</div>
		<!-- END switch_mod_option -->
		<div class="group-member-pagination">
			<span class="nav">{PAGE_NUMBER}</span>
			<span class="gensmall">{S_TIMEZONE}</span>
			<span class="nav">{PAGINATION}</span>
		</div>
	</div>

{PENDING_USER_BOX}

{S_HIDDEN_FIELDS}</form>

<table width="100%" cellspacing="2" border="0" align="center">
  <tr> 
	<td valign="top" align="right">{JUMPBOX}</td>
  </tr>
</table>
