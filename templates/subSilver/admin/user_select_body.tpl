
<h1>{L_USER_TITLE}</h1>

<p>{L_USER_EXPLAIN}</p>

<form method="post" name="post" action="{S_USER_ACTION}"><table cellspacing="1" cellpadding="4" border="0" align="center" class="forumline table table-sm align-middle">
	<tr>
		<th class="thHead" align="center">{L_USER_SELECT}</th>
	</tr>
	<tr>
		<td class="row1" align="center"><input type="text" class="post form-control" name="username" maxlength="50" size="20"> <input type="hidden" name="mode" value="edit">{S_HIDDEN_FIELDS}<input type="submit" name="submituser" value="{L_LOOK_UP}" class="mainoption btn btn-primary btn-sm"> <input type="submit" name="usersubmit" value="{L_FIND_USERNAME}" class="liteoption btn btn-primary btn-sm" onClick="window.open('{U_SEARCH_USER}', '_phpbbsearch', 'HEIGHT=250,resizable=yes,WIDTH=400');return false;"></td>
	</tr>
</table></form>
<br>