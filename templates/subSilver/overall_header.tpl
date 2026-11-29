<!doctype html>
<html dir="{S_CONTENT_DIRECTION}" data-forum-ui-text="{FORUM_UI_TEXT_JSON}">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset={S_CONTENT_ENCODING}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="Content-Style-Type" content="text/css">
  {META_DESC}
  {META}
  <link rel="icon" href="{FAVICON_URL}">
  <link rel="shortcut icon" href="{FAVICON_URL}">
  <title>{SITENAME} :: {PAGE_TITLE}</title>
  <script type="text/javascript">
  (function () {
    var theme = '';
    function readTheme(storageName, key) {
      try {
        var storage = window[storageName];
        if (!storage) return '';
        var value = storage.getItem(key);
        return value === 'light' || value === 'dark' ? value : '';
      } catch (ignore) {
        return '';
      }
    }
    function readThemeCookie(key) {
      var cookies = document.cookie ? document.cookie.split(';') : [];
      for (var i = 0; i < cookies.length; i++) {
        var cookie = cookies[i].replace(/^\s+/, '');
        if (cookie.indexOf(key + '=') === 0) {
          var value = cookie.substring(key.length + 1);
          if (value === 'light' || value === 'dark') return value;
        }
      }
      return '';
    }
    theme = readTheme('localStorage', 'forumTheme') || readTheme('sessionStorage', 'forumTheme') || readThemeCookie('forumTheme');
    if (!theme) theme = readTheme('localStorage', 'subSilverThemeV3') || readTheme('sessionStorage', 'subSilverThemeV3') || readThemeCookie('subSilverThemeV3');
    if (!theme) theme = readTheme('localStorage', 'subSilverThemeV2') || readTheme('localStorage', 'subSilverTheme') || readThemeCookie('subSilverThemeV2') || readThemeCookie('subSilverTheme');
    if (!theme && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) theme = 'dark';
    if (!theme) theme = 'light';
    document.documentElement.setAttribute('data-bs-theme', theme);
    try {
      if (window.sessionStorage.getItem('forumCookieNoticeClosed') === '1') {
        var root = document.documentElement;
        if (root.classList) root.classList.add('forum-cookie-notice-dismissed');
        else root.className = (root.className ? root.className + ' ' : '') + 'forum-cookie-notice-dismissed';
      }
    } catch (cookieNoticeStorageUnavailable) { void 0; }
  }());
  </script>
  <style>
  html { min-height: 100%; background: #e8eef4; }
  html[data-bs-theme="dark"] { color-scheme: dark; background: #111820; }
  html[data-bs-theme="dark"] body { background-color: #111820; color: #e6edf4; }
  </style>
  <link rel="stylesheet" href="templates/subSilver/bootstrap/bootstrap.min.css" type="text/css">
  <link rel="stylesheet" href="templates/subSilver/{T_HEAD_STYLESHEET}?v=20261129c" type="text/css">
  <!-- BEGIN switch_chartist_assets --><link rel="stylesheet" href="templates/subSilver/vendor/chartist/chartist.min.css" type="text/css"><script defer src="templates/subSilver/vendor/chartist/chartist.min.js?v=20261128"></script><script charset="UTF-8" defer src="templates/subSilver/statistics-dashboard.js?v=20261128e"></script><!-- END switch_chartist_assets -->
	<script language="Javascript" type="text/javascript">
	<!--
	var factive_color = '{T_ACTIVE_COLOR}';
	var faonmouse_color = '{T_ONMOUSE_COLOR}';
	var faonmouse2_color = '{T_ONMOUSE2_COLOR}';
	var l_empty_message = '{L_EMPTY_MESSAGE}';
	var no_text_selected = '{L_NO_TEXT_SELECTED}';
	var cname = '{UNIQUE_COOKIE_NAME}';
	var cpath = '{COOKIE_PATH}';
	var cdomain = '{COOKIE_DOMAIN}';
	var csecure = '{COOKIE_SECURE}';
	<!-- BEGIN switch_enable_pm_popup -->
	if ( {PRIVATE_MESSAGE_NEW_FLAG} )
	{
		window.open('{U_PRIVATEMSGS_POPUP}', '_phpbbprivmsg', 'HEIGHT=225, resizable=yes, WIDTH=400');
	}
	<!-- END switch_enable_pm_popup -->
	<!-- BEGIN switch_report_popup -->
	report = window.open('{switch_report_popup.U_REPORT_POPUP}', '_phpbbreport', 'HEIGHT={switch_report_popup.S_HEIGHT}, resizable=yes, scrollbars=yes, WIDTH={switch_report_popup.S_WIDTH}');
	report.focus();
	<!-- END switch_report_popup -->
	var rmw_max_width = 400;
	var rmw_border_1 = '0px solid {T_BODY_LINK}';
	var rmw_border_2 = '0px dotted {T_BODY_LINK}';
	var rmw_image_title = '';
	var img_addr = '{IMG_ADDR}';
	//-->
	</script>
	<script language="JavaScript" type="text/javascript" src="images/jsscripts.js"></script>
	<script type="text/javascript" src="images/jQuery.js"></script>
	<!-- BEGIN overlib -->
	<script language="JavaScript" type="text/javascript" src="templates/{STYLE_NAME}/overlib.js"><!-- overLIB (c) Erik Bosrup --></script>
	<!-- END overlib -->
	<script language="JavaScript" type="text/javascript" src="images/rmw_jslib.js"></script>
  <script defer src="templates/subSilver/bootstrap/bootstrap.bundle.min.js"></script>
  <script defer src="templates/subSilver/cookie-notice.js?v=20261129a"></script>
  <script defer src="templates/subSilver/subSilver-theme.js?v=20261129j"></script>
</head>
<body class="forum-page" bgcolor="{T_BODY_BGCOLOR}" text="{T_BODY_TEXT}" link="{T_BODY_LINK}" vlink="{T_BODY_VLINK}" onload="focus_field('focus');">
<!-- BEGIN body_with_loading -->
<script language="Javascript" type="text/javascript">
<!--
	document.write('<div id="hidepage" style="position: absolute; left:0px; top:0px; height: 100%; width: 100%; background-color: {T_BODY_BGCOLOR}; layer-background-color: {T_BODY_BGCOLOR};"><table width="100%" style="height: 100%"><tr><td align="center" valign="middle"><table width="50%" align="center" style="border: 1px solid {T_BODY_LINK}, solid"><tr><td align="center" class="row1"><span class="genmed"><br><b>{L_PAGE_LOAD_PLEASE_WAIT}<br><br><img src="images/loading.gif" alt=""><br><br>{PAGE_LOADING_STOP}<br>&nbsp;<\/span><\/td><\/tr><\/table><\/td><\/tr><\/table><\/div>');
//-->
</script>
<!-- END body_with_loading -->
<!-- BEGIN body_without_loading -->
<!-- END body_without_loading -->
<!-- BEGIN overlib -->
<div id="overDiv" style="position:absolute; visibility:hidden; filter: alpha(opacity=85); -moz-opacity: 0.85; opacity: 0.85; z-index: 10"></div>
<!-- END overlib -->
<!-- BEGIN advert -->
<table width="100%" cellspacing="0" cellpadding="0" border="0" align="center">
	<tr>
		<td valign="top">
<!-- END advert -->

<!-- BEGIN forum_thin -->
<table width="100%" border="0" cellpadding="0" cellspacing="0" bgcolor="{forum_thin.WIDTH_COLOR_1}">
<tr>
<td align="center">
<table width="{forum_thin.WIDTH_TABLE}" border="0" bgcolor="{forum_thin.WIDTH_COLOR_2}" cellpadding="0" cellspacing="{forum_thin.TABLE_BORDER}">
<tr>
<td align="center">
<!-- END forum_thin -->
<a name="top"></a>{ROTATE_BANNER_1}
<div class="container-fluid forum-layout-shell">
   <div class="bodyline forum-frame">
	  {FORUM_WARNINGS}
         {ROTATE_BANNER_2}{BANNER_TOP}
         <!-- BEGIN header -->
         <header class="forum-header">
           <div class="forum-brandbar">
             <a class="forum-brand-logo" href="{U_INDEX}"><img src="templates/subSilver/images/logo.png" alt="{L_INDEX}"></a>
             <div class="forum-brand-copy">
               <div class="maintitle">{SITENAME_COLOR}</div>
               <div class="forum-site-description">{SITE_DESCRIPTION}</div>
             </div>
             <!-- BEGIN switch_page_avatar -->
             <div class="forum-header-avatar">{MY_AVATAR_IMG}</div>
             <!-- END switch_page_avatar -->
           </div>
           <nav class="navbar navbar-expand-lg forum-navbar" aria-label="Nawigacja forum">
             <div class="container-fluid px-0">
               <button class="navbar-toggler btn btn-primary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#forum-navbar" aria-controls="forum-navbar" aria-expanded="false" aria-label="Otworz menu">
                 <span class="navbar-toggler-icon"></span>
               </button>
               <div class="collapse navbar-collapse" id="forum-navbar">
                 <ul class="navbar-nav me-auto">
                   <li class="nav-item"><a href="{U_FAQ}" class="nav-link"><img src="templates/subSilver/images/icon_mini_faq.gif" alt="">{L_FAQ}</a></li>
                   <li class="nav-item"><a href="{U_SEARCH}" class="nav-link"><img src="templates/subSilver/images/icon_mini_search.gif" alt="">{L_SEARCH}</a></li>
                   <li class="nav-item"><a href="{U_MEMBERLIST}" class="nav-link"><img src="templates/subSilver/images/icon_mini_members.gif" alt="">{L_MEMBERLIST}</a></li>
                   <li class="nav-item"><a href="{U_GROUP_CP}" class="nav-link"><img src="templates/subSilver/images/icon_mini_groups.gif" alt="">{L_USERGROUPS}</a></li>
                   <!-- BEGIN switch_user_logged_in -->
                   <!-- BEGIN statistics -->
                   <li class="nav-item"><a href="{U_STAT}" class="nav-link"><img src="templates/subSilver/images/icon_mini_statistics.gif" alt="">{L_STATISTICS}</a></li>
                   <!-- END statistics -->
                   <li class="nav-item forum-profile-links"><a href="{U_PROFILE_VIEW}" class="nav-link"><img src="templates/subSilver/images/icon_mini_profile.gif" alt="">{L_PROFILE}</a><a href="{U_PROFILE_EDIT}" class="nav-link forum-profile-edit">({L_PROFILE_EDIT})</a></li>
                   <li class="nav-item"><a href="{U_PRIVATEMSGS}" class="nav-link"><img src="templates/subSilver/images/icon_mini_message.gif" alt="">{PRIVATE_MESSAGE_INFO}</a></li>
                   <li class="nav-item"><a href="{U_LOGIN_LOGOUT}" class="nav-link"><img src="templates/subSilver/images/icon_mini_login.gif" alt="">{L_LOGIN_LOGOUT}</a></li>
                   <!-- END switch_user_logged_in -->
                   <!-- BEGIN switch_user_logged_out -->
                   <!-- BEGIN statistics -->
                   <li class="nav-item"><a href="{U_STAT}" class="nav-link"><img src="templates/subSilver/images/icon_mini_statistics.gif" alt="">{L_STATISTICS}</a></li>
                   <!-- END statistics -->
                   <li class="nav-item"><a href="{U_REGISTER}" class="nav-link"><img src="templates/subSilver/images/icon_mini_register.gif" alt="">{L_REGISTER}</a></li>
                   <li class="nav-item"><a href="{U_LOGIN_LOGOUT}" class="nav-link"><img src="templates/subSilver/images/icon_mini_login.gif" alt="">{L_LOGIN_LOGOUT}</a></li>
                   <!-- END switch_user_logged_out -->
                   <!-- BEGIN switch_report_list -->
                   <li class="nav-item"><a href="{switch_report_list.U_REPORT_LIST}" class="nav-link"><img src="templates/subSilver/images/icon_mini_report_list.gif" alt="">{switch_report_list.L_REPORT_LIST}</a></li>
                   <!-- END switch_report_list -->
                 </ul>
                 <button id="forum-theme-toggle" class="btn btn-sm forum-theme-toggle" type="button" aria-label="{L_THEME_TOGGLE}" title="{L_THEME_TOGGLE}" aria-pressed="false"><span class="forum-theme-switch-track" aria-hidden="true"><span class="forum-theme-switch-sun">&#9728;</span><span class="forum-theme-switch-moon">&#9790;</span><span class="forum-theme-switch-knob"></span></span><span id="forum-theme-label">{L_THEME_DARK}</span></button>
               </div>
             </div>
           </nav>
         </header>
         <!-- END header -->
		<!-- BEGIN simple_header -->
		<table width="100%" cellpadding="2" cellspacing="1" border="0" class="forumline table table-sm align-middle">
			<tr>
				<th>{SITENAME}</th>
			</tr>
			<tr>
				<td class="cat" align="center">
					<!-- BEGIN switch_user_logged_in -->
					&bull; <a href="{U_FAQ}" class="mainmenu">{L_FAQ}</a> &bull; <a href="{U_SEARCH}" class="mainmenu">{L_SEARCH}</a> &bull; <a href="{U_MEMBERLIST}" class="mainmenu">{L_MEMBERLIST}</a> &bull; <a href="{U_GROUP_CP}" class="mainmenu">{L_USERGROUPS}</a>
					<!-- BEGIN statistics -->
					&bull; <a href="{U_STAT}" class="mainmenu">{L_STATISTICS}</a>
					<!-- END statistics -->
					&bull; <a href="{U_PROFILE_VIEW}" class="mainmenu">{L_PROFILE}</a> (<a href="{U_PROFILE_EDIT}" class="mainmenu">{L_PROFILE_EDIT}</a>) &bull; <a href="{U_PRIVATEMSGS}" class="mainmenu">{PRIVATE_MESSAGE_INFO}</a> &bull; <a href="{U_LOGIN_LOGOUT}" class="mainmenu">{L_LOGIN_LOGOUT}</a>
					<!-- END switch_user_logged_in -->
					<!-- BEGIN switch_user_logged_out -->
					&bull; <a href="{U_FAQ}" class="mainmenu">{L_FAQ}</a>
					&bull; <a href="{U_SEARCH}" class="mainmenu">{L_SEARCH}</a> &bull; <a href="{U_MEMBERLIST}" class="mainmenu">{L_MEMBERLIST}</a> &bull; <a href="{U_GROUP_CP}" class="mainmenu">{L_USERGROUPS}</a>
					<!-- BEGIN statistics -->
					&bull; <a href="{U_STAT}" class="mainmenu">{L_STATISTICS}</a>
					<!-- END statistics -->
					&bull; <a href="{U_REGISTER}" class="mainmenu">{L_REGISTER}</a> &bull; <a href="{U_LOGIN_LOGOUT}" class="mainmenu">{L_LOGIN_LOGOUT}</a>
					<!-- END switch_user_logged_out -->
					<!-- BEGIN switch_report_list -->
					&bull; <a href="{switch_report_list.U_REPORT_LIST}" class="mainmenu">{switch_report_list.L_REPORT_LIST}</a>
					<!-- END switch_report_list -->
					&bull;
				</span></td>
            </tr>
         </table>
         <!-- END simple_header -->
      <main id="forum-main" class="forum-main-content">
      {ROTATE_BANNER_3}
      <!-- BEGIN switch_enable_board_msg --> 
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
	<!-- END switch_enable_board_msg -->
