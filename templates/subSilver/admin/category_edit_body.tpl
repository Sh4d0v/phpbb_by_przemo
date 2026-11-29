
<h1>{L_EDIT_CATEGORY}</h1>

<p>{L_EDIT_CATEGORY_EXPLAIN}</p>

<form action="{S_FORUM_ACTION}" method="post">
  <table cellpadding="4" cellspacing="1" border="0" class="forumline table table-sm align-middle" align="center">
	<tr> 
	  <th class="thHead" colspan="2">{L_EDIT_CATEGORY}</th>
	</tr>
	<tr> 
	  <td class="row1">{L_CATEGORY}</td>
	  <td class="row2"><input type="text" size="25" name="cat_title" value="{CAT_TITLE}" class="form-control"></td>
	</tr>
	<tr>
	  <td class="row1">{L_CAT_DESCRIPTION}</td>
	  <td class="row2"><textarea rows="5" cols="45" name="cat_desc" class="post form-control">{CAT_DESCRIPTION}</textarea></td>
	</tr>
	<tr>
	  <td class="row1">{L_CATEGORY_ATTACHMENT}</td>
	  <td class="row2"><select name="cat_main" class="form-select">{S_CAT_LIST}</select></td>
	</tr>
	<tr> 
	  <td class="catBottom" colspan="2" align="center">{S_HIDDEN_FIELDS}<input type="submit" name="submit" value="{S_SUBMIT_VALUE}" class="mainoption btn btn-primary btn-sm"></td>
	</tr>
  </table>
</form>
		
<br clear="all">
