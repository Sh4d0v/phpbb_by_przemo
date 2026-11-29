
<script language="javascript" type="text/javascript">
<!--
function refresh_username(selected_username)
{
	if (!window.opener || window.opener.closed)
	{
		return;
	}

	var opener_document = window.opener.document;
	var username_field = null;
	var post_form = opener_document.forms['post'];
	if (post_form && post_form.elements['username'] && post_form.elements['username'].type == 'text')
	{
		username_field = post_form.elements['username'];
	}
	else
	{
		for (var i = 0; i < opener_document.forms.length && !username_field; i++)
		{
			var candidate = opener_document.forms[i].elements['username'];
			if (candidate && candidate.type == 'text' && !candidate.disabled)
			{
				username_field = candidate;
			}
		}
	}

	if (username_field)
	{
		username_field.value = selected_username;
		username_field.focus();
		window.opener.focus();
		window.close();
	}
}
//-->
</script>

<form method="post" name="search" action="{S_SEARCH_ACTION}" class="forum-user-search-popup">
	<header class="forum-user-search-header">{L_SEARCH_USERNAME}</header>
	<div class="forum-user-search-content">
		<div class="input-group forum-user-search-input-group">
			<input id="search-username" type="text" name="search_username" value="{USERNAME}" aria-label="{L_SEARCH_USERNAME}" class="post form-control" onFocus="Active(this)" onBlur="NotActive(this)" autocomplete="off" autofocus>
			<input type="submit" name="search" value="{L_SEARCH}" class="liteoption btn btn-primary">
		</div>
		<p class="form-text">{L_SEARCH_EXPLAIN}</p>
		<!-- BEGIN switch_select_name -->
		<div class="forum-user-search-select">
			<label class="form-label" for="username-list">{L_UPDATE_USERNAME}</label>
			<div class="input-group">
				<select id="username-list" name="username_list" class="form-select">{S_USERNAME_OPTIONS}</select>
				<input type="submit" class="liteoption btn btn-outline-primary" onClick="refresh_username(this.form.username_list.options[this.form.username_list.selectedIndex].value);return false;" name="use" value="{L_SELECT}">
			</div>
		</div>
		<!-- END switch_select_name -->
		<a href="javascript:window.close();" class="forum-user-search-close">{L_CLOSE_WINDOW}</a>
	</div>
</form>
