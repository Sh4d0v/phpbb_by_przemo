<script type="text/javascript">
//
<!--
var rmw_max_width = 400;
var rmw_border_1 = '0px solid {T_BODY_LINK}';
var rmw_border_2 = '0px dotted {T_BODY_LINK}';
var rmw_image_title = '';
var img_addr = '{IMG_ADDR}';
//-->
</script>
<br>
<nav class="forum-topic-navigation" aria-label="{L_VIEW_TOPIC}">
	<div class="forum-topic-crumb nav"><a href="{U_INDEX}" class="nav">{L_INDEX}</a>{NAV_CAT_DESC}</div>
	<div class="forum-topic-navigation-actions">
		{PAGINATION}
		<a href="{U_VIEW_OLDER_TOPIC}" class="btn btn-outline-primary btn-sm">{L_VIEW_PREVIOUS_TOPIC}</a>
		<a href="{U_VIEW_NEWER_TOPIC}" class="btn btn-outline-primary btn-sm">{L_VIEW_NEXT_TOPIC}</a>
	</div>
</nav>
<!-- BEGIN moderate -->
<form id="forum-topic-moderation-form" action="{moderate.S_MODERATE_ACTION}" method="post"></form>
<!-- END moderate -->

<table class="forumline forum-topic-table forum-view-post-table table table-sm" width="100%" cellspacing="1" cellpadding="3" border="0">
	<tr align="right">
	<!-- BEGIN topic_action -->
	<td class="catHead" align="left" nowrap="nowrap"><span class="gensmall">{topic_action.TOPIC_ACTION} {topic_action.L_WHO}: <a href="{topic_action.PROFILE_URL}"><b>{topic_action.USERNAME}</b></a><br>{topic_action.DATE}
	<!-- BEGIN topic_action_delete -->   
	<b><a href="{topic_action.topic_action_delete.U_DELETE_ACTION}" title="{topic_action.topic_action_delete.DELETE_TITLE}">X</a></b>
	<!-- END topic_action_delete -->
	</span></td>
	<td class="catHead forum-topic-title-cell" align="left" height="28">
	<!-- END topic_action -->
	<!-- BEGIN switch_no_topic_action -->
	<td colspan="2" class="catHead forum-topic-title-cell" align="left" height="28">
	<!-- END switch_no_topic_action -->
	<div class="forum-topic-titlebar"><a class="nav forum-topic-title" href="{U_VIEW_TOPIC}"{TOPIC_COLOR}>{TOPIC_TITLE}</a><span class="forum-topic-title-actions">{IGNORE_STATUS}</span></div></td>
   </tr>
   {POLL_DISPLAY} 
   <tr class="forum-topic-column-head">
	  <th class="thLeft forum-topic-author-heading" width="230" height="26" nowrap="nowrap">{L_AUTHOR}</th>
      <th class="thRight" nowrap="nowrap">{L_MESSAGE}</th>
   </tr><!-- BEGIN postrow -->
   <tr class="forum-post-row">
	      <td align="left" valign="top" class="{postrow.ROW_CLASS} forum-post-author-cell" width="230">
         <div class="forum-post-author-card">
            <div class="forum-post-author-avatar">{postrow.POSTER_AVATAR}</div>
            <div class="forum-post-author-heading">
               <span class="name"><a name="{postrow.U_POST_ID}"></a><b>{postrow.POSTER_NAME}</b><!-- BEGIN gender -->&nbsp;<img class="forum-post-author-gender" src="{postrow.gender.GENDER}" alt="" border="0"><!-- END gender --></span>
               <span class="postdetails forum-post-author-rank">{postrow.POSTER_RANK}{postrow.CUSTOM_RANK}{postrow.RANK_IMAGE}</span>
            </div>
            <div class="postdetails forum-post-author-details">
               <!-- BEGIN custom_fields_avatar -->
               <span class="forum-post-author-custom-field">{postrow.custom_fields_avatar.DESC}{postrow.custom_fields_avatar.FIELD}</span>
               <!-- END custom_fields_avatar -->
               {postrow.SPECIAL_RANK}{postrow.POSTER_AGE}{postrow.POSTER_JOINED}{postrow.POSTER_POSTS}{postrow.POSTER_FROM}{postrow.POSTER_ONLINE}
            </div>
            <div class="forum-post-author-levels">
         <!-- BEGIN levelmodl -->
         <span class="postdetails">
         {L_LEVEL}: <b>{postrow.levelmodl.POSTER_LEVEL}</b>
	 </span>
         <table cellspacing="0" cellpadding="0" border="0">
            <tr>
               <td align="left"><span class="postdetails">HP:&nbsp;<b>{postrow.levelmodl.POSTER_HP}</b></span></td>
            </tr>
            <tr> 
               <td>
                  <table cellspacing="0" cellpadding="0" border="0">
                     <tr>
                        <td><img src="images/level_mod/hp_bar_left.gif" alt="" width="2" height="6"></td>
                        <td><img src="images/level_mod/hp_bar_fil.gif" alt="" width="{postrow.levelmodl.POSTER_HP_WIDTH}" height="6"></td>
                        <td><img src="images/level_mod/hp_bar_fil_end.gif" alt="" width="1" height="6"></td>
                        <td><img src="images/level_mod/level_bar_emp.gif" alt="" width="{postrow.levelmodl.POSTER_HP_EMPTY}" height="6"></td>
                        <td><img src="images/level_mod/level_bar_right.gif" alt="" width="1" height="6"></td>
                     </tr>
                  </table>
               </td>
               <td align="left"><span class="gensmall">&nbsp;{postrow.levelmodl.POSTER_HP_WIDTH}%</span></td>
            </tr>
         </table>
         <table cellspacing="0" cellpadding="0" border="0">
            <tr>
               <td align="left"><span class="postdetails">MP:&nbsp;</span><span class="postdetails"><b>{postrow.levelmodl.POSTER_MP}</b></span></td>
            </tr>
            <tr>
               <td>
                  <table cellspacing="0" cellpadding="0" border="0">
                     <tr>
                        <td><img src="images/level_mod/mp_bar_left.gif" alt="" width="2" height="6"></td>
                        <td><img src="images/level_mod/mp_bar_fil.gif" alt="" width="{postrow.levelmodl.POSTER_MP_WIDTH}" height="6"></td>
                        <td><img src="images/level_mod/mp_bar_fil_end.gif" alt="" width="1" height="6"></td>
                        <td><img src="images/level_mod/level_bar_emp.gif" alt="" width="{postrow.levelmodl.POSTER_MP_EMPTY}" height="6"></td>
                        <td><img src="images/level_mod/level_bar_right.gif" alt="" width="1" height="6"></td>
                     </tr>
                  </table>
               </td>
               <td align="left"><span class="gensmall">&nbsp;{postrow.levelmodl.POSTER_MP_WIDTH}%</span></td>
            </tr>
         </table>
         <table cellspacing="0" cellpadding="0" border="0">
            <tr>
               <td align="left"><span class="postdetails">EXP:&nbsp;</span><span class="postdetails"><b>{postrow.levelmodl.POSTER_EXP}</b></span></td>
            </tr>
            <tr>
               <td>
                  <table cellspacing="0" cellpadding="0" border="0">
                     <tr>
                        <td><img src="images/level_mod/exp_bar_left.gif" alt="" width="2" height="6"></td>
                        <td><img src="images/level_mod/exp_bar_fil.gif" alt="" width="{postrow.levelmodl.POSTER_EXP_WIDTH}" height="6"></td>
                        <td><img src="images/level_mod/exp_bar_fil_end.gif" alt="" width="1" height="6"></td>
                        <td><img src="images/level_mod/level_bar_emp.gif" alt="" width="{postrow.levelmodl.POSTER_EXP_EMPTY}" height="6"></td>
                        <td><img src="images/level_mod/level_bar_right.gif" alt="" width="1" height="6"></td>
                     </tr>
                  </table>
               </td>
               <td align="left"><span class="gensmall">&nbsp;{postrow.levelmodl.POSTER_EXP_WIDTH}%</span></td>
            </tr>
         </table>
         <!-- END levelmodl -->
         <!-- BEGIN warnings -->
         <table cellspacing="0" cellpadding="0" border="0">
            <tr>
               <td align="left"><span class="postdetails">{postrow.warnings.WARNINGS}:</span></td>
            </tr>
            <tr> 
               <td>
                  <table cellspacing="0" cellpadding="0" border="0">
                     <tr>
                        <td><img src="images/level_mod/exp_bar_left.gif" alt="" width="2" height="9"></td>
                        <td><img src="images/level_mod/exp_bar_fil.gif" alt="" width="{postrow.warnings.POSTER_W_WIDTH}" height="9"></td>
                        <td><img src="images/level_mod/exp_bar_fil_end.gif" alt="" width="1" height="9"></td>
                        <td><img src="images/level_mod/level_bar_emp.gif" alt="" width="{postrow.warnings.POSTER_W_EMPTY}" height="9"></td>
                        <td nowrap="nowrap"><img src="images/level_mod/level_bar_right.gif" alt="" width="1" height="9" align="middle"/>&nbsp;<span class="postdetails">{postrow.warnings.HOW}/{postrow.warnings.WRITE}/{postrow.warnings.MAX}</span></td>
                     </tr>
                  </table>
               </td>
            </tr>
         </table>
         <!-- END warnings -->
            </div>
         </div>
      </td>
      <td class="{postrow.ROW_CLASS}" width="100%" valign="top">
         {postrow.POST_EXPIRE_NOTICE}
         <table class="forum-post-content-table" width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr>
               <td valign="top" align="left">{postrow.ICON}
               <!-- BEGIN icon_comment -->
			   <a href="{postrow.icon_comment.U_COMMENT_POST}"><img src="{COMMENT_POST_IMG}" alt="{L_COMMENT_IMG_TITLE}" title="{L_COMMENT_IMG_TITLE}" border="0"></a>
               <!-- END icon_comment -->
			   <a href="{postrow.U_MINI_POST}"><img src="{postrow.MINI_POST_IMG}" alt="" border="0"></a><span class="postdetails">{L_POSTED}: {postrow.POST_DATE}&nbsp; &nbsp;<b>{postrow.POST_SUBJECT}</b>
               <!-- BEGIN custom_fields_post -->
               <br>&nbsp;&nbsp;
               {postrow.custom_fields_post.DESC}{postrow.custom_fields_post.FIELD}
               <!-- END custom_fields_post -->
               </span></td>
               <td valign="top" align="right"><div class="forum-post-top-actions">{postrow.IGNORE}{postrow.QUOTE_BUTTON} {postrow.EDIT_BUTTON} {postrow.DELETE_BUTTON} {postrow.IP_BUTTON} {postrow.REPORT_BUTTON} {postrow.COPY_LINK_BUTTON}</div></td>
            </tr>
            <tr>
               <td colspan="2"><span class="gensmall"><hr></span></td>
            </tr>
            <tr>
               <td valign="top" colspan="2" {postrow.QUOTE_USERNAME}><span class="postbody">{postrow.MESSAGE}{postrow.ATTACHMENTS}</span></td>
            </tr>
			<!-- BEGIN signature -->
			<tr>
				<td colspan="2" valign="bottom" align="left"><span class="postbody">_________________<br>{postrow.SIGNATURE}{postrow.SIG_IMAGE}</span></td>
			</tr>
			<!-- END signature -->
			<!-- BEGIN post_edited -->
			<tr>
				<td colspan="2" align="right"><span class="gensmall">{postrow.EDITED_MESSAGE}&nbsp;&nbsp;{postrow.post_edited.VIEW_POST_HISTORY}</span></td>
			</tr>
			<!-- END post_edited -->
         </table>
      </td>
   </tr>
	<tr class="forum-post-footer-row">
		<td class="{postrow.ROW_CLASS} forum-post-controls" align="center" valign="middle">
			<!-- BEGIN top -->
			{postrow.top.TOP_IMG}
			<!-- END top -->
		</td>
		<td class="{postrow.ROW_CLASS} forum-post-footer-cell" width="100%" valign="top">
			<div class="forum-post-footer-layout">
				<div class="forum-post-actions">
					{postrow.HELPED_ME}
					{postrow.PROFILE_BUTTON} {postrow.PM_BUTTON} {postrow.EMAIL_BUTTON} {postrow.WWW_BUTTON}
					{postrow.ADD_WARNING_BUTTON}
				</div>
				<div class="forum-post-user-fields">
					<!-- BEGIN custom_fields_upost -->
					<span class="forum-post-custom-field">{postrow.custom_fields_upost.DESC}{postrow.custom_fields_upost.FIELD}</span>
					<!-- END custom_fields_upost -->
				</div>
				<div class="forum-post-meta">
					<span class="forum-post-meta-actions nav">
					<!-- BEGIN post_moderate -->
					{L_ACCEPT}<input type="checkbox" name="accept_post[]" value="{postrow.U_POST_ID}" form="forum-topic-moderation-form" class="form-check-input">&nbsp;{L_REJECT}<input type="checkbox" name="reject_post[]" value="{postrow.U_POST_ID}" form="forum-topic-moderation-form" class="form-check-input">&nbsp;&nbsp;
					<!-- END post_moderate -->
					{postrow.NEW_POST}&nbsp; {postrow.POST_REPLY_IMG}
					</span>
					<span class="forum-user-agent">{postrow.VIEW_USER_AGENT}</span>
				</div>
			</div>
            <!-- BEGIN levelmodd -->
            <table cellspacing="0" cellpadding="0" border="0">
               <tr>
                  <td colspan="2">
                     <table cellspacing="0" cellpadding="0" border="0">
                        <tr>
                           <td nowrap="nowrap"><span class="postdetails"><b>{L_LEVEL}: {postrow.levelmodd.POSTER_LEVEL}</b>&nbsp;HP&nbsp;</span></td>
                           <td><img src="images/level_mod/hp_bar_left.gif" alt="" width="2" height="6"></td>
                           <td><img src="images/level_mod/hp_bar_fil.gif" alt="" width="{postrow.levelmodd.POSTER_HP_WIDTH}" height="6"></td>
                           <td><img src="images/level_mod/hp_bar_fil_end.gif" alt="" width="1" height="6"></td>
                           <td><img src="images/level_mod/level_bar_emp.gif" alt="" width="{postrow.levelmodd.POSTER_HP_EMPTY}" height="6"></td>
                           <td><img src="images/level_mod/level_bar_right.gif" alt="" width="1" height="6"><span class="gensmall">&nbsp;{postrow.levelmodd.POSTER_HP_WIDTH}%</span></td>
                           <td align="right"><span class="postdetails"><b>&nbsp;&nbsp;{postrow.levelmodd.POSTER_HP}</b></span></td>
                        </tr>
                     </table>
                  </td>
                  <td colspan="2">
                     <table cellspacing="0" cellpadding="0" border="0">
                        <tr>
                           <td><span class="postdetails">&nbsp;&nbsp;&nbsp;MP&nbsp;</span></td>
                           <td><img src="images/level_mod/mp_bar_left.gif" alt="" width="2" height="6"></td>
                           <td><img src="images/level_mod/mp_bar_fil.gif" alt="" width="{postrow.levelmodd.POSTER_MP_WIDTH}" height="6"></td>
                           <td><img src="images/level_mod/mp_bar_fil_end.gif" alt="" width="1" height="6"></td>
                           <td><img src="images/level_mod/level_bar_emp.gif" alt="" width="{postrow.levelmodd.POSTER_MP_EMPTY}" height="6"></td>
                           <td><img src="images/level_mod/level_bar_right.gif" alt="" width="1" height="6"><span class="gensmall">&nbsp;{postrow.levelmodd.POSTER_MP_WIDTH}%</span></td>
                           <td align="right"><span class="postdetails"><b>&nbsp;&nbsp;{postrow.levelmodd.POSTER_MP}</b></span></td>
                        </tr>
                     </table>
                  </td>
                  <td colspan="2">
                     <table cellspacing="0" cellpadding="0" border="0">
                        <tr>
                           <td><span class="postdetails">&nbsp;&nbsp;&nbsp;EXP&nbsp;</span></td>
                           <td><img src="images/level_mod/exp_bar_left.gif" alt="" width="2" height="6"></td>
                           <td><img src="images/level_mod/exp_bar_fil.gif" alt="" width="{postrow.levelmodd.POSTER_EXP_WIDTH}" height="6"></td>
                           <td><img src="images/level_mod/exp_bar_fil_end.gif" alt="" width="1" height="6"></td>
                           <td><img src="images/level_mod/level_bar_emp.gif" alt="" width="{postrow.levelmodd.POSTER_EXP_EMPTY}" height="6"></td>
                           <td><img src="images/level_mod/level_bar_right.gif" alt="" width="1" height="6"><span class="gensmall">&nbsp;{postrow.levelmodd.POSTER_EXP_WIDTH}%</span></td>
                           <td align="right"><span class="postdetails"><b>&nbsp;&nbsp;{postrow.levelmodd.POSTER_EXP}</b></span></td>
                        </tr>
                     </table>
                  </td>
               </tr>
            </table>
            <!-- END levelmodd -->
      </td>
   </tr>
   <!-- END postrow -->
   <!-- BEGIN moderate -->
   <tr>
      <td class="catBottom" align="right" nowrap="nowrap" colspan="2"><input type="submit" form="forum-topic-moderation-form" class="liteoption btn btn-primary btn-sm" value="{moderate.L_ACCEPT-REJECT_POST}"></td>
   </tr>
   <!-- END moderate -->
   <tr align="center">
      <td class="catBottom forum-post-filter-cell" align="center" nowrap="nowrap" colspan="2">
         <form method="post" action="{S_POST_DAYS_ACTION}" class="forum-post-filter-form">
         <table cellspacing="0" cellpadding="0" align="center" border="0">
            <tr>
               <td align="center"><span class="gensmall forum-post-filter-controls">{L_DISPLAY_POSTS}: {S_SELECT_POST_DAYS}&nbsp;{S_SELECT_POST_ORDER}&nbsp;<input type="submit" value="{L_GO}" class="liteoption btn btn-primary btn-sm" name="submit"></span></td>
            </tr>
         </table>
	 </form>
      </td>
   </tr>
</table>

<table width="100%" cellspacing="2" cellpadding="2" border="0" align="center">
   <tr>
      <td align="left" valign="middle" class="nav"><span class="nav" style="color: #FF6600;"><a href="{U_INDEX}" class="nav">{L_INDEX}</a>{NAV_CAT_DESC}</span></td>
      <td align="right" valign="middle" nowrap="nowrap"><span class="nav">{PAGINATION}
	  <!-- BEGIN next_unread_posts -->
	  <a href="{next_unread_posts.U_TOPIC_NEXT_UNREAD_POSTS}">{next_unread_posts.L_TOPIC_NEXT_UNREAD_POSTS}</a>
	  <!-- END next_unread_posts -->
	  </span></td>
   </tr>
   <tr>
      <td colspan="2" class="forum-topic-bottom-actions-cell" valign="top">
         <div class="forum-topic-bottom-actions">
            <a href="{U_POST_REPLY_TOPIC}" class="btn btn-primary btn-sm forum-reply-topic-button">{L_POST_REPLY_TOPIC}</a>
            <div class="forum-topic-admin-actions"><span class="nav">{S_TOPIC_ADMIN}</span></div>
         </div>
      </td>
   </tr>
</table>

<table class="forum-topic-utility-nav" width="100%" cellspacing="2" cellpadding="2" border="0" align="center">
   <tr> 
      <td align="left" valign="top" nowrap="nowrap"><span class="gensmall">{S_AUTH_LIST}</span></td>
      <td align="right" valign="top" nowrap="nowrap"><span class="gensmall">{TELLFRIEND_BOX}<a href="{U_PRINT}">{L_PRINT}</a>{TOPIC_VIEW_IMG}{S_WATCH_TOPIC}{U_MARK_TOPIC_UNREAD}{U_MARK_TOPIC_READ}<br><br></span>{JUMPBOX}</td>
   </tr>
</table>
<div style="display:none" id="resizemod"></div>
{QUICKREPLY_OUTPUT}
