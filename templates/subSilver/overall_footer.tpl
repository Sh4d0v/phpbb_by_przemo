   {ROTATE_BANNER_4}
   
   </main>
<!-- BEGIN cookie_notice -->
<section id="forum-cookie-notice" class="forum-cookie-notice" role="region" aria-label="{L_COOKIE_NOTICE_TITLE}" aria-hidden="false">
	<div class="forum-cookie-notice-copy">{cookie_notice.TEXT}</div>
	<button type="button" id="forum-cookie-notice-dismiss" class="btn btn-primary btn-sm" aria-controls="forum-cookie-notice">{L_COOKIE_NOTICE_CLOSE}</button>
</section>
<!-- BEGIN reopen -->
<button type="button" id="forum-cookie-notice-reopen" class="forum-cookie-notice-reopen" aria-label="{L_COOKIE_NOTICE_REOPEN}" title="{L_COOKIE_NOTICE_TITLE}" aria-controls="forum-cookie-notice" aria-expanded="false" hidden><img src="templates/subSilver/images/cookie.svg" alt="" width="32" height="32"></button>
<!-- END reopen -->
<!-- END cookie_notice -->
   <div class="text-center">{BANNER_BOTTOM}</div>
   <div class="clearfix"></div>
   <footer class="forum-footer d-flex flex-wrap align-items-center justify-content-between gap-2">
   <span class="copyright">
      <a href="http://www.phpbb.com" target="_blank" rel="noopener noreferrer"><b>phpBB</b></a> by
      <a href="http://www.przemo.org/phpBB2/" target="_blank" rel="noopener noreferrer"><b>przemo</b></a> &nbsp;
<!-- BEGIN disable_viewonline -->
<!-- BEGIN staff -->
      <a href="{U_STAFF}">{L_STAFF}</a> &nbsp;
<!-- END staff -->
<!-- BEGIN warnings -->
      {U_WARNINGS} &nbsp;
<!-- END warnings -->      
<!-- END disable_viewonline -->
      {CLICK_HERE_TO_VIEW}
      &nbsp; <a href="{U_CONTACT}">{L_CONTACT}</a>
   </span>
      <span class="copyright">{GENERATE_TIME}</span>
   </footer>
   </div>
</div>{LOADING_FOOTER}
<!-- BEGIN forum_thin -->
</td>
</tr>
</table>
</td>
</tr>
</table>
<!-- END forum_thin -->
{ROTATE_BANNER_5}
<!-- BEGIN advert -->
	</td>
		<td><img src="images/spacer.gif" border="0" height="1" width="2" alt=""></td>
		<td valign="top" width="{advert.ADVERT_WIDTH}" nowrap="nowrap" height="100%" class="bodyline">
			<table width="100%" cellspacing="0" cellpadding="2" border="0" style="height: 100%;">
				<tr>
					<td valign="top" width="100%" height="100%">{advert.ADVERT}</td>
				</tr>
			</table>
		</td>
		<!-- BEGIN advert_forum_thin -->
		<td width="100%"><img src="images/spacer.gif" border="0" height="1" width="100%" alt=""></td>
		<!-- END advert_forum_thin -->
	</tr>
</table>
<!-- END advert -->
<!-- BEGIN pagina_pages -->
<div id="s_pagina" style="display: none; background: {T_TR_COLOR1}; border: solid {T_TR_COLOR3} 1px; width: 50px; height: 37px; position: absolute; filter: alpha(opacity=90); -moz-opacity: 0.90;" >
	<table align="center" cellspacing="0">
		<tr>
			<td align="right" valign="top">
				<div style="display: inline; font-size: 8px; width: 10px; height: 6px; cursor: pointer; margin: 0px;" align="right" onclick="document.getElementById('s_pagina').style.display='none';"><b>X</b></div>
			</td>
		</tr>
		<tr>
			<td align="center">
				<form action="{BASE_URL}" method="post"><select name="start" onchange="this.form.submit();" class="form-select">{pagina_pages.OPTIONS}</select></form>
			</td>
		</tr>
	</table>
</div>
<!-- END pagina_pages -->
<script defer src="templates/subSilver/external-link-warning.js?v=20261129a"></script>
</body>
</html>
