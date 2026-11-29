<h1>{L_CONFIGURATION_TITLE}</h1>

<table class="admin-config-tabs" width="100%" cellpadding="0" cellspacing="0" border="0">
<tr>
	<td nowrap="nowrap" align="center" width="13%" style="border-bottom : 1px solid Black;"><table cellpadding="2" cellspacing="0" border="0" width="100%" class="bodyline"><tr><td nowrap="nowrap" class="row3" align="center">&nbsp;&nbsp;<a href="{S_CONFIG_ACTION}&amp;mode=config" class="nav">{L_CONFIG}</a>&nbsp;&nbsp;</td></tr></table></td>
	<td nowrap="nowrap" align="center" width="13%" style="border-bottom : 1px solid Black;"><table cellpadding="2" cellspacing="0" border="0" width="100%" class="bodyline"><tr><td nowrap="nowrap" class="row3" align="center">&nbsp;&nbsp;<a href="{S_CONFIG_ACTION}&amp;mode=addons" class="nav">{L_ADDONS}</a>&nbsp;&nbsp;</td></tr></table></td>
	<td nowrap="nowrap" align="center" width="13%" style="border-bottom : 1px solid Black;"><table cellpadding="2" cellspacing="0" border="0" width="100%" class="bodyline"><tr><td nowrap="nowrap" class="row3" align="center">&nbsp;&nbsp;<a href="{S_CONFIG_ACTION}&amp;mode=main_page" class="nav">{L_MAIN_PAGE}</a>&nbsp;&nbsp;</td></tr></table></td>
	<td nowrap="nowrap" align="center" width="13%" style="border-bottom : 1px solid Black;"><table cellpadding="2" cellspacing="0" border="0" width="100%" class="bodyline"><tr><td nowrap="nowrap" class="row3" align="center">&nbsp;&nbsp;<a href="{S_CONFIG_ACTION}&amp;mode=viewtopic" class="nav">{L_VIEWTOPIC}</a>&nbsp;&nbsp;</td></tr></table></td>
	<td nowrap="nowrap" align="center" width="13%" style="border-bottom : 1px solid Black;"><table cellpadding="2" cellspacing="0" border="0" width="100%" class="bodyline"><tr><td nowrap="nowrap" class="row3" align="center">&nbsp;&nbsp;<a href="{S_CONFIG_ACTION}&amp;mode=profile" class="nav">{L_PROFILE}</a>&nbsp;&nbsp;</td></tr></table></td>
	<td nowrap="nowrap" align="center" width="13%" style="border-bottom : 1px solid Black;"><table cellpadding="2" cellspacing="0" border="0" width="100%" class="bodyline"><tr><td nowrap="nowrap" class="row3" align="center">&nbsp;&nbsp;<a href="{S_CONFIG_ACTION}&amp;mode=posting" class="nav">{L_POSTING}</a>&nbsp;&nbsp;</td></tr></table></td>
	<td class="row1" nowrap="nowrap" align="center" width="22%" style="border-left : 1px solid Black; border-top : 1px solid Black; border-right : 1px solid Black;"><span class="nav"><b>&nbsp;&nbsp;{L_SSL}&nbsp;&nbsp;</b></span></td>
</tr>
<tr>
	<td colspan="7" class="row1" style="border-left : 1px solid Black; border-bottom : 1px solid Black; border-right : 1px solid Black;">
		<table cellpadding="0" cellspacing="6" width="100%" border="1"><tr><td class="row1">
		<form action="{S_CONFIG_ACTION}" method="post"><table width="100%" cellpadding="2" cellspacing="1" border="0" align="center" class="forumline table table-sm align-middle">
		<tr><th class="thHead" colspan="2">SSL</th></tr>
		<tr><td class="row1">{L_FORCE_SSL}<br><span class="gensmall">{L_FORCE_SSL_EXPLAIN}</span></td><td class="row2" width="50%"><input type="radio" name="force_ssl" value="1" {FORCE_SSL_YES} class="form-check-input">{L_YES}&nbsp;&nbsp;<input type="radio" name="force_ssl" value="0" {FORCE_SSL_NO} class="form-check-input">{L_NO}</td></tr>
		<tr><td class="row1">{L_COOKIE_SECURE}<br><span class="gensmall">{L_COOKIE_SECURE_EXPLAIN}</span></td><td class="row2" width="50%"><input type="radio" name="cookie_secure" value="0" {S_COOKIE_SECURE_DISABLED} class="form-check-input">{L_DISABLED}&nbsp;&nbsp;<input type="radio" name="cookie_secure" value="1" {S_COOKIE_SECURE_ENABLED} class="form-check-input">{L_ENABLED}</td></tr>
		<tr><td class="catBottom" colspan="2" align="center">{S_HIDDEN_FIELDS}<input type="submit" name="submit" value="{L_SUBMIT}" class="mainoption btn btn-primary btn-sm"></td></tr>
		</table></form>
		</td></tr></table>
	</td>
</tr>
</table>
