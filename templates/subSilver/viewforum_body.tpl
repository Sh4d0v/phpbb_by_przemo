<nav class="forum-breadcrumb mb-2" aria-label="{L_INDEX}">
	<a href="{U_INDEX}" class="nav">{L_INDEX}</a>{NAV_CAT_DESC}
</nav>
{BOARD_INDEX}
<div class="forum-topic-toolbar">
	<div class="forum-topic-toolbar-create"><a href="{U_POST_NEW_TOPIC}" class="btn btn-primary forum-new-topic">{L_POST_NEW_TOPIC}</a></div>
	<div class="forum-topic-toolbar-info"><span class="gensmall">{L_MODERATOR}: {MODERATORS}<br>{LOGGED_IN_USER_LIST}</span></div>
	<div class="forum-topic-toolbar-pagination"><span class="gensmall"><b>{PAGINATION}</b> <a href="{U_MARK_READ}">{L_MARK_TOPICS_READ}</a> {U_SHOW_IGNORE}</span></div>
</div>

<!-- BEGIN ignore_form -->
<script language="JavaScript" type="text/javascript">
function setCheckboxes(the_form, do_check)
{
	var elts = (typeof(document.forms[the_form].elements['list_ignore[]']) != 'undefined') ? document.forms[the_form].elements['list_ignore[]'] : document.forms[the_form].elements = '';
	var elts_cnt = (typeof(elts.length) != 'undefined') ? elts.length : 0;
	if (elts_cnt)
	{
		for (var i = 0; i < elts_cnt; i++)
		{
			if (do_check == "invert")
			{
				elts[i].checked == true ? elts[i].checked = false : elts[i].checked = true;
			}
			else
			{
				elts[i].checked = do_check;
			}
		}
	}
	else
	{
		elts.checked = do_check;
	}
	return true; }
</script>
<form method="post" action="{ignore_form.U_IGNORE_TOPICS}" name="ignoreform">
<!-- END ignore_form -->
<!-- BEGIN switch_show_hide -->
<div id="imp_topics_{FORUM_ID}" style="display: ''; position: relative;">
<!-- END switch_show_hide -->
<table border="0" cellpadding="4" cellspacing="1" width="100%" class="forumline table table-sm align-middle forum-topic-table">
	<tr class="forum-topic-column-head">
		<th colspan="{SPAN_I}" align="center" height="25" class="thCornerL" nowrap="nowrap"<!-- BEGIN switch_show_hide --> onclick="javascript:ShowHide('imp_topics_{FORUM_ID}','imp_topics2_{FORUM_ID}','imp_topics3_{FORUM_ID}');" style="cursor: pointer" title="{L_VHIDE}"<!-- END switch_show_hide -->>&nbsp;{L_TOPICS}&nbsp;</th>
		<th width="50" align="center" class="thTop" nowrap="nowrap">&nbsp;{L_REPLIES}&nbsp;</th>
		<th width="190" align="center" class="thTop forum-topic-author-heading" nowrap="nowrap">&nbsp;{L_AUTHOR}&nbsp;</th>
		<th width="50" align="center" class="thTop" nowrap="nowrap">&nbsp;{L_VIEWS}&nbsp;</th>
		<th width="150" align="center" class="thCornerR" nowrap="nowrap">&nbsp;{L_LASTPOST}&nbsp;</th>
	</tr>
	<!-- BEGIN important_topics -->
	<tr>
		<td class="catHead" colspan="{SPAN_J}"><span class="nav">&bull; {L_IMPORTANT_TOPICS}</span></td>
	</tr>
	<!-- END important_topics -->
	<!-- BEGIN topicrow -->
	<!-- BEGIN normal_topics_row -->
	<tr>
		<td class="catHead" colspan="{SPAN_J}"><span class="nav">&bull; {L_TOPICS}</span></td>
	</tr>
	<!-- END normal_topics_row -->
	<!-- BEGIN normal_topics -->
</table>
<br>
</div>
<div id="imp_topics2_{FORUM_ID}" style="display: none; position: relative;">
<table border="0" cellpadding="4" cellspacing="1" width="100%" class="forumline table table-sm align-middle forum-topic-table">
	<tr class="forum-topic-column-head">
		<th align="center" height="25" class="thCornerL" nowrap="nowrap" onclick="javascript:ShowHide('imp_topics_{FORUM_ID}','imp_topics2_{FORUM_ID}','imp_topics3_{FORUM_ID}');" style="cursor: pointer">&nbsp;{L_TOPICS}&nbsp;</th>
	</tr>
</table>
<br>
</div>
<script language="javascript" type="text/javascript">
<!--
if(GetCookie('imp_topics3_{FORUM_ID}') == '2') ShowHide('imp_topics_{FORUM_ID}', 'imp_topics2_{FORUM_ID}', 'imp_topics3_{FORUM_ID}');
//-->
</script>

<table border="0" cellpadding="4" cellspacing="1" width="100%" class="forumline table table-sm align-middle forum-topic-table">
	<tr class="forum-topic-column-head">
		<th colspan="{SPAN_I}" align="center" class="thCornerL" style="height: 24px;" nowrap="nowrap">&nbsp;{L_NORMAL_TOPICS}&nbsp;</th>
		<th width="50" align="center" class="thTop" style="height: 24px;" nowrap="nowrap">&nbsp;{L_REPLIES}&nbsp;</th>
		<th width="190" align="center" class="thTop forum-topic-author-heading" style="height: 24px;" nowrap="nowrap">&nbsp;{L_AUTHOR}&nbsp;</th>
		<th width="50" align="center" class="thTop" style="height: 24px;" nowrap="nowrap">&nbsp;{L_VIEWS}&nbsp;</th>
		<th width="150" align="center" class="thCornerR" style="height: 24px;" nowrap="nowrap">&nbsp;{L_LASTPOST}&nbsp;</th>
	</tr>
	<!-- END normal_topics -->
	<tr class="forum-topic-row">
		<td class="row1 forum-topic-status" align="center" valign="middle" width="20"><img class="forum-topic-folder-icon" src="{topicrow.TOPIC_FOLDER_IMG}" alt="" title="{topicrow.L_TOPIC_FOLDER_ALT}"></td>
		<!-- BEGIN icons -->
		<td class="row1 forum-topic-icon" align="center" valign="middle" width="16">{topicrow.ICON}</td>
		<!-- END icons -->
		<td class="{topicrow.ROW} forum-topic-title" {ONMOUSE_COLORS}><span class="topictitle">{topicrow.NEWEST_POST_IMG}{topicrow.TOPIC_ATTACHMENT_IMG}{topicrow.TOPIC_TYPE}
		<a href="{topicrow.U_VIEW_TOPIC}" class="topictitle"{topicrow.TOPIC_COLOR}
		<!-- BEGIN title_overlib -->
		 onMouseOver="if (window.matchMedia && window.matchMedia('(hover: none), (pointer: coarse)').matches) { return true; } return overlib('<left>{topicrow.title_overlib.UNREAD_POSTS}<fieldset><legend><b>{topicrow.title_overlib.L_FIRST_POST}</b></legend>{topicrow.title_overlib.O_TEXT1}</fieldset><!-- BEGIN last --><fieldset><legend><b>{topicrow.title_overlib.L_LAST_POST}</b></legend>{topicrow.title_overlib.last.O_TEXT2}</fieldset><!-- END last --></left>', ol_width=400, ol_offsetx=10, ol_offsety=10, CAPTION, '{topicrow.title_overlib.O_TITLE}')" onMouseOut="if (!(window.matchMedia && window.matchMedia('(hover: none), (pointer: coarse)').matches)) { nd(); }"<!-- END title_overlib -->>{topicrow.TOPIC_TITLE}</a></span><span class="gensmall">{topicrow.TOPIC_TITLE_E}<!-- BEGIN style -->{topicrow.style.TOPIC_STYLE}<!-- END style --></span><span class="gensmall">{topicrow.TOPIC_EXPIRE}</span><span class="gensmall"><br>{topicrow.GOTO_PAGE}</span></td>
		<!-- BEGIN ignore_checkbox -->
		<td class="row1 forum-topic-meta forum-topic-checkbox" align="right"><input type="checkbox" name="list_ignore[]" value="{topicrow.TOPIC_ID}" class="form-check-input"></td>
		<!-- END ignore_checkbox -->
		<td class="row2 forum-topic-meta forum-topic-replies" data-label="{L_REPLIES}" {ONMOUSE2_COLORS}align="center" valign="middle"><span class="postdetails">{topicrow.REPLIES}</span></td>
		<td class="row1 forum-topic-meta forum-topic-author" data-label="{L_AUTHOR}" width="190" {ONMOUSE_COLORS}align="center" valign="middle"><span class="name">{topicrow.TOPIC_AUTHOR}</span></td>
		<td class="row2 forum-topic-meta forum-topic-views" data-label="{L_VIEWS}" {ONMOUSE2_COLORS}align="center" valign="middle"><span class="postdetails">{topicrow.VIEWS}</span></td>
		<td class="row1 forum-topic-meta forum-topic-lastpost" data-label="{L_LASTPOST}" {ONMOUSE_COLORS}align="center" valign="middle" nowrap="nowrap"><span class="postdetails">{topicrow.LAST_POST_TIME}<br>{topicrow.LAST_POST_AUTHOR} {topicrow.LAST_POST_IMG}</span></td>
	</tr>
	<!-- END topicrow -->

	<!-- BEGIN switch_no_topics -->
	<tr>
		<td class="row1" colspan="{SPAN_J}" height="30" align="center" valign="middle"><span class="gen">{L_NO_TOPICS}</span></td>
	</tr>
	<!-- END switch_no_topics -->

	<!-- BEGIN ignore_form -->
	<tr>
		<td class="row1" colspan="{SPAN_J}" align="center" height="28"><span class="gensmall">
			<input type="submit" name="ignore" class="liteoption btn btn-primary btn-sm" value="{ignore_form.L_IGNORE_MARK}"<!-- BEGIN overlib --> onMouseOver="if (window.matchMedia && window.matchMedia('(hover: none), (pointer: coarse)').matches) { return true; } return overlib('<left>{ignore_form.overlib.L_IGNORE_EXPLAIN}</left>', ol_offsetx=-203, ol_offsety=8, CAPTION, '{ignore_form.L_IGNORE_MARK}')" onMouseOut="if (!(window.matchMedia && window.matchMedia('(hover: none), (pointer: coarse)').matches)) { nd(); }"<!-- END overlib -->>
			&nbsp;<a href="#" onclick="setCheckboxes('ignoreform', true); return false;">{ignore_form.L_MARK_ALL}</a>
		</span></td>
	</tr>
	<!-- END ignore_form -->

</table>
<!-- BEGIN ignore_form -->
</form>
<!-- END ignore_form -->

<form class="forum-topic-display-form d-flex flex-wrap justify-content-center align-items-center gap-2 my-3" method="post" action="{S_POST_DAYS_ACTION}">
	<label class="form-label mb-0" for="forum-topic-days">{L_DISPLAY_TOPICS}:</label>
	{S_SELECT_TOPIC_DAYS}
	<button type="submit" class="btn btn-primary liteoption" name="submit" value="{L_GO}">{L_GO}</button>
</form>

<div class="forum-topic-bottom-toolbar d-flex flex-wrap justify-content-between align-items-center gap-3 my-3">
	<a href="{U_POST_NEW_TOPIC}" class="btn btn-primary forum-new-topic">{L_POST_NEW_TOPIC}</a>
	<div class="forum-topic-bottom-pagination"><span class="nav">{PAGE_NUMBER}&nbsp;&nbsp;{PAGINATION}</span></div>
	<!-- BEGIN switch_search_for -->
	<form class="forum-topic-search d-flex flex-wrap align-items-center gap-2" method="post" action="{SEARCH_ACTION}">
		<input type="hidden" name="search_where" value="f{FORUM_ID}">
		<input type="hidden" name="show_results" value="topics">
		<input type="hidden" name="search_terms" value="any">
		<input type="hidden" name="search_fields" value="all">
		<label class="form-label mb-0" for="forum-search-keywords">{L_SEARCH_FOR}</label>
		<input class="form-control post" id="forum-search-keywords" type="text" name="search_keywords" value="" maxlength="150">
		<button type="submit" name="submit" class="btn btn-primary liteoption" value="{L_GO}">{L_GO}</button>
	</form>
	<!-- END switch_search_for -->
</div>

<div class="d-flex justify-content-end my-2">{JUMPBOX}</div>

<section class="forum-topic-footer my-3">
	<div class="forum-topic-legend d-flex flex-wrap gap-3">
		<span><img src="{FOLDER_NEW_IMG}" alt=""> {L_NEW_POSTS}</span>
		<span><img src="{FOLDER_IMG}" alt=""> {L_NO_NEW_POSTS}</span>
		<span><img src="{FOLDER_GLOBAL_ANNOUNCE_IMG}" alt=""> {L_GLOBAL_ANNOUNCEMENT}</span>
		<span><img src="{FOLDER_HOT_NEW_IMG}" alt=""> {L_NEW_POSTS_HOT}</span>
		<span><img src="{FOLDER_HOT_IMG}" alt=""> {L_NO_NEW_POSTS_HOT}</span>
		<span><img src="{FOLDER_ANNOUNCE_IMG}" alt=""> {L_ANNOUNCEMENT}</span>
		<span><img src="{FOLDER_LOCKED_NEW_IMG}" alt=""> {L_NEW_POSTS_LOCKED}</span>
		<span><img src="{FOLDER_LOCKED_IMG}" alt=""> {L_NO_NEW_POSTS_LOCKED}</span>
		<span><img src="{FOLDER_STICKY_IMG}" alt=""> {L_STICKY}</span>
	</div>
	<div class="forum-topic-auth-list gensmall">{S_AUTH_LIST}</div>
</section>
