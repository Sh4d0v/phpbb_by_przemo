
<h1>{L_WORDS_TITLE}</h1>

<p>{L_WORDS_TEXT}</p>

<form method="post" action="{S_WORDS_ACTION}"><table cellspacing="1" cellpadding="4" border="0" align="center" class="forumline table table-sm align-middle">
	<tr>
		<th colspan="2" class="thHead">{L_WORD_CENSOR}</th>
	</tr>
	<tr>
		<td class="row1">{L_WORD}</td>
		<td class="row2"><input type="text" name="word" value="{WORD}" class="form-control"></td>
	</tr>
	<tr>
		<td class="row1">{L_REPLACEMENT}</td>
		<td class="row2"><input type="text" name="replacement" value="{REPLACEMENT}" class="form-control"></td>
	</tr>
	<tr>
		<td class="catBottom" colspan="2" align="center">{S_HIDDEN_FIELDS}<input type="submit" name="save" value="{L_SUBMIT}" class="mainoption btn btn-primary btn-sm"></td>
	</tr>
</table></form>
<br>