<!-- BEGIN switch_enable_board_msg_index --> 
<div id="hm" style="display: ''; position: relative;">
<table width="100%" class="forumline table table-sm align-middle" cellspacing="1" cellpadding="3" border="0" align="center">
  <tr> 
   <th class="thCornerL" height="25" nowrap="nowrap" onclick="javascript:ShowHide('hm','hm2','hm3');" style="cursor: pointer" title="{L_VHIDE}">&nbsp;{L_BOARD_MSG}&nbsp;</th>
  </tr>
  <tr>
   <td class="row1"><span class="gen">{BOARD_MSG}</span></td>
  </tr>
</table>
</div>
<div id="hm2" style="display: none; position: relative;">
<table width="100%" class="forumline table table-sm align-middle" cellspacing="1" cellpadding="3" border="0" align="center">
  <tr> 
   <th class="thCornerL" height="25" nowrap="nowrap" onclick="javascript:ShowHide('hm','hm2','hm3');" style="cursor: pointer">&nbsp;{L_BOARD_MSG}&nbsp;</th>
  </tr>
</table>
</div>
<script language="javascript" type="text/javascript">
<!--
if(GetCookie('hm3') == '2') ShowHide('hm', 'hm2', 'hm3');
//-->
</script>
<!-- END switch_enable_board_msg_index --> 

<!-- BEGIN custom_registration -->
<form method="post" action="{S_PROFILE_ACTION}" class="home-quick-registration">
	<section class="forum-home-register-card">
		<h2 class="forum-home-register-title">{L_REGIST_TITLE}</h2>
		<div class="forum-home-register-grid">
			<label>{L_USERNAME}<input type="text" class="post form-control" name="username" maxlength="25" autocomplete="username"></label>
			<label>{L_PASSWORD}<input type="password" class="post form-control" name="new_password" maxlength="100" autocomplete="new-password"></label>
			<label>{L_CONFIRM_PASSWORD}<input type="password" class="post form-control" name="password_confirm" maxlength="100" autocomplete="new-password"></label>
			<div class="forum-home-register-email"><span>{L_EMAIL}</span><div class="input-group forum-email-parts"><input type="text" class="post form-control" name="email1" maxlength="200" aria-label="{L_REGISTRATION_EMAIL_LOCAL_PART}" autocomplete="email"><span class="input-group-text forum-email-at">@</span><input type="text" class="post form-control" name="email2" maxlength="200" aria-label="{L_REGISTRATION_EMAIL_DOMAIN_PART}" autocomplete="email"></div></div>
			<!-- BEGIN gender_box -->
			<fieldset class="forum-home-register-gender"><legend>{L_GENDER}</legend><label><input type="radio" name="gender" value="2" class="form-check-input"> {L_FEMALE}</label><label><input type="radio" name="gender" value="1" class="form-check-input"> {L_MALE}</label></fieldset>
			<!-- END gender_box -->
			<!-- BEGIN validation -->
			<div class="forum-home-register-captcha"><img src="{VALIDATION_IMAGE}" width="148" height="42" alt="{L_REGISTRATION_CALCULATION_ALT}"><label for="home-register-answer">{L_REGISTRATION_CALCULATION_LABEL}<input id="home-register-answer" type="text" class="post form-control" name="reg_key" maxlength="3" inputmode="numeric" autocomplete="off"></label></div>
			<!-- END validation -->
			<div class="forum-registration-trap" aria-hidden="true"><input type="text" name="fax_number" value="" autocomplete="off" tabindex="-1" aria-hidden="true"></div>
			<div class="forum-home-register-submit">{CUSTOM_FIELDS}{S_HIDDEN_FIELDS}<button type="submit" name="submit" value="{L_RSSUBMIT}" class="btn btn-primary">{L_RSSUBMIT}</button></div>
		</div>
	</section>
</form>
<!-- END custom_registration -->

<!-- BEGIN switch_user_logged_out -->
<form method="post" action="{S_LOGIN_ACTION}" class="forum-home-login">
<!-- END switch_user_logged_out -->

<table width="100%" cellspacing="1" cellpadding="3" border="0" align="center" class="forum-index-quickbar">
   <tr>
      <td align="left" valign="bottom"><span class="gensmall">
         <!-- BEGIN switch_user_logged_in -->
         {LAST_VISIT_DATE}<br>
         <!-- END switch_user_logged_in -->
         {CURRENT_TIME}<br></span><span class="nav"><a href="{U_INDEX}" class="nav">{L_INDEX}</a>{NAV_CAT_DESC}</span></td>
         <td align="right" valign="bottom" class="gensmall">
         <!-- BEGIN switch_user_logged_in -->
         <a href="{U_SEARCH_SELF}" class="gensmall">{L_SEARCH_SELF}</a><br>
         <!-- END switch_user_logged_in -->
         <a href="{U_SEARCH_UNANSWERED}" class="gensmall">{L_SEARCH_UNANSWERED}</a>
		<br>
		<!-- BEGIN switch_unread -->
		<a href="{U_SEARCH_NEW}" class="gensmall">{L_SEARCH_NEW} [{COUNT_NEW_POSTS}]</a> &laquo;&raquo;
		<!-- END switch_unread -->
		<!-- BEGIN switch_user_logged_in -->
		<a href="{U_SEARCH_LASTVISIT}" class="gensmall">{L_SEARCH_LASTVISIT}</a>
		<!-- END switch_user_logged_in -->
		<!-- BEGIN switch_user_logged_out -->
		<div class="gensmall forum-inline-login"><input class="post form-control" type="text" name="username" size="16" placeholder="{L_USERNAME}" autocomplete="username" aria-label="{L_USERNAME}"/><input class="post form-control" type="password" name="password" size="16" placeholder="{L_PASSWORD}" autocomplete="current-password" aria-label="{L_PASSWORD}">
		<!-- BEGIN switch_allow_autologin -->
		<label class="forum-inline-autologin"><input class="text form-check-input" type="checkbox" name="autologin" aria-label="{L_AUTO_LOGIN}"> {L_AUTO_LOGIN}</label>
		<!-- END switch_allow_autologin -->
		<input type="submit" class="liteoption btn btn-primary btn-sm" name="login" value="{L_LOGIN}"></div>
		<!-- END switch_user_logged_out -->
      </td>
   </tr>
</table>

<!-- BEGIN switch_user_logged_out -->
</form>
<!-- END switch_user_logged_out -->

{BOARD_INDEX}

<form method="post" action="{T_SELECT_ACTION}" name="quickchange">
<table width="100%" cellspacing="1" border="0" align="center" cellpadding="3">
   <tr>
		<td align="left"><span class="gensmall">
			<!-- BEGIN switch_user_logged_in -->
			<a href="{U_MARK_READ}" class="gensmall">{L_MARK_FORUMS_READ}</a>
			<!-- END switch_user_logged_in -->
		</span></td>
		<td align="right"><span class="gensmall">[ <a href="javascript:void(0);" OnClick="window.open('{U_PREFERENCES}', 'WindowOpen', 'HEIGHT=500,resizable=yes,scrollbars=yes,WIDTH=380');" style="text-decoration: none;">{L_PREFERENCES}</a> ]&nbsp;
			<!-- BEGIN change_style -->
			{change_style.L_CHANGE_STYLE}: 
			{change_style.TEMPLATE_SELECT}
			<!-- END change_style -->
		</span></td>
   </tr>
</table>
</form>

<!-- BEGIN custom_registration_bottom -->
<form method="post" action="{S_PROFILE_ACTION}" class="home-quick-registration">
	<section class="forum-home-register-card">
		<h2 class="forum-home-register-title">{L_REGIST_TITLE}</h2>
		<div class="forum-home-register-grid">
			<label>{L_USERNAME}<input type="text" class="post form-control" name="username" maxlength="25" autocomplete="username"></label>
			<label>{L_PASSWORD}<input type="password" class="post form-control" name="new_password" maxlength="100" autocomplete="new-password"></label>
			<label>{L_CONFIRM_PASSWORD}<input type="password" class="post form-control" name="password_confirm" maxlength="100" autocomplete="new-password"></label>
			<div class="forum-home-register-email"><span>{L_EMAIL}</span><div class="input-group forum-email-parts"><input type="text" class="post form-control" name="email1" maxlength="200" aria-label="{L_REGISTRATION_EMAIL_LOCAL_PART}" autocomplete="email"><span class="input-group-text forum-email-at">@</span><input type="text" class="post form-control" name="email2" maxlength="200" aria-label="{L_REGISTRATION_EMAIL_DOMAIN_PART}" autocomplete="email"></div></div>
			<!-- BEGIN gender_box -->
			<fieldset class="forum-home-register-gender"><legend>{L_GENDER}</legend><label><input type="radio" name="gender" value="2" class="form-check-input"> {L_FEMALE}</label><label><input type="radio" name="gender" value="1" class="form-check-input"> {L_MALE}</label></fieldset>
			<!-- END gender_box -->
			<!-- BEGIN validation -->
			<div class="forum-home-register-captcha"><img src="{VALIDATION_IMAGE}" width="148" height="42" alt="{L_REGISTRATION_CALCULATION_ALT}"><label for="home-register-answer-bottom">{L_REGISTRATION_CALCULATION_LABEL}<input id="home-register-answer-bottom" type="text" class="post form-control" name="reg_key" maxlength="3" inputmode="numeric" autocomplete="off"></label></div>
			<!-- END validation -->
			<div class="forum-registration-trap" aria-hidden="true"><input type="text" name="fax_number" value="" autocomplete="off" tabindex="-1" aria-hidden="true"></div>
			<div class="forum-home-register-submit">{CUSTOM_FIELDS}{S_HIDDEN_FIELDS}<button type="submit" name="submit" value="{L_RSSUBMIT}" class="btn btn-primary">{L_RSSUBMIT}</button></div>
		</div>
	</section>
</form>
<br>
<!-- END custom_registration_bottom -->

   <!-- BEGIN disable_viewonline -->
   <table width="100%" cellpadding="3" cellspacing="1" border="0" class="forumline forum-online-table table table-sm align-middle">
      <tr>
         <td class="catHead" colspan="2" height="28"><span class="cattitle"><a href="{U_VIEWONLINE}" class="cattitle" title="{L_VIEW_DETAILED}">{L_WHO_IS_ONLINE}</a></span></td>
      </tr>
      <tr>
         <td class="row1 forum-online-icon-cell" {ONMOUSE_COLORS}align="center" valign="middle" rowspan="2">
            <img class="forum-online-icon" src="templates/subSilver/images/whosonline.gif" width="46" height="25" alt=""></td>
         <td class="row1" {ONMOUSE_COLORS}align="left" width="100%">
            <span class="gensmall">{TOTAL_POSTS}<br>{TOTAL_USERS}<br>{NEWEST_USER}{COUNTER}</span></td>
      </tr>
      <tr>
         <td class="row1" {ONMOUSE_COLORS}align="left">
            <span class="gensmall">{TOTAL_USERS_ONLINE}<br>{LOGGED_IN_USER_LIST}<br>{RECORD_USERS}
			<!-- BEGIN staff_explain -->
			<a href="{disable_viewonline.staff_explain.U_GROUP_URL}" class="gensmall" style="color: #{disable_viewonline.staff_explain.GROUP_COLOR}{disable_viewonline.staff_explain.GROUP_STYLE}">{disable_viewonline.staff_explain.GROUP_PREFIX}{disable_viewonline.staff_explain.GROUP_NAME}</a>
			<!-- BEGIN se_separator -->
			&bull;
			<!-- END se_separator -->
			<!-- END staff_explain -->
			<br>{USERS_OF_THE_DAY_LIST}</span></td>
      </tr>
   </table>

   <table width="100%" cellpadding="1" cellspacing="1" border="0">
      <tr>
         <td align="left" valign="top"><span class="gensmall">{L_ONLINE_EXPLAIN}</span></td>
      </tr>
   </table>

   <!-- END disable_viewonline -->
   <br clear="all">
   <table cellspacing="3" border="0" align="center" cellpadding="0">
      <tr>
         <td width="20" align="center"><img src="{FOLDER_NEW_IMG}" alt=""/></td>
         <td><span class="gensmall">{L_NEW_POSTS}</span></td>
         <td>&nbsp;&nbsp;</td>
         <td width="20" align="center"><img src="{FOLDER_IMG}" alt=""></td>
         <td><span class="gensmall">{L_NO_NEW_POSTS}</span></td>
         <td>&nbsp;&nbsp;</td>
         <td width="20" align="center"><img src="{FOLDER_LOCKED_IMG}" alt=""></td>
         <td><span class="gensmall">{L_FORUM_LOCKED}</span></td>
      </tr>
   </table>
   <br clear="all">
	{SHOUTBOX_DISPLAY}
