<nav class="pm-read-folder-actions" aria-label="{L_MESSAGE}">{INBOX} {SENTBOX} {OUTBOX} {SAVEBOX}</nav>

<br clear="all">

<form id="pm-read-actions-form" method="post" action="{S_PRIVMSGS_ACTION}">
{S_HIDDEN_FIELDS}
</form>
<table width="100%" cellspacing="2" cellpadding="2" border="0" class="pm-read-toolbar">
   <tr>
      <td valign="middle"><div class="pm-read-actions">{REPLY_PM}</div></td>
      <td width="100%"><span class="nav">&nbsp;<a href="{U_INDEX}" class="nav">{L_INDEX}</a></span></td>
   </tr>
</table>

<table border="0" cellpadding="4" cellspacing="1" width="100%" class="forumline pm-read-table table table-sm align-middle">
   <tr> 
      <th colspan="3" class="thHead" nowrap="nowrap">{BOX_NAME} :: {L_MESSAGE}</th>
   </tr>
   <tr> 
      <td class="row2"><span class="genmed">{L_FROM}:</span></td>
      <td width="100%" class="row2" colspan="2"><span class="genmed"><a href="{MESSAGE_FROM_URL}" class="name"{MESSAGE_FROM_STYLE}>{MESSAGE_FROM}</a></span></td>
   </tr>
   <tr> 
      <td class="row2"><span class="genmed">{L_TO}:</span></td>
      <td width="100%" class="row2" colspan="2"><span class="genmed"><a href="{MESSAGE_TO_URL}" class="name"{MESSAGE_TO_STYLE}>{MESSAGE_TO}</a></span></td>
   </tr>
   <tr> 
      <td class="row2"><span class="genmed">{L_POSTED}:</span></td>
      <td width="100%" class="row2" colspan="2"><span class="genmed">{POST_DATE}</span></td>
   </tr>
   <tr class="pm-read-subject-row">
      <td class="row2"><span class="genmed">{L_SUBJECT}:</span></td>
      <td width="100%" class="row2"><span class="genmed">{POST_SUBJECT}</span></td>
      <td nowrap="nowrap" class="row2" align="right"><div class="pm-read-actions">{QUOTE_PM} {EDIT_PM}</div></td>
   </tr>
   <tr> 
      <td valign="top" colspan="3" class="row1">
         <span class="postbody">{MESSAGE}
         </span>
         <!-- BEGIN postrow -->
         {ATTACHMENTS}
         <!-- END postrow -->
      </td>
   </tr>
   <tr> 
      <td width="78%" height="28" valign="bottom" colspan="3" class="row1"> 
         <div class="pm-read-footer-actions">
            <div class="pm-read-actions pm-read-person-actions">{PROFILE} {EMAIL} {WWW}</div>
            <div class="pm-read-actions pm-read-message-actions">
               <input type="submit" name="save" form="pm-read-actions-form" value="{L_SAVE_MSG}" class="liteoption btn btn-primary btn-sm">
               <input type="submit" name="delete" form="pm-read-actions-form" value="{L_DELETE_MSG}" class="liteoption btn btn-primary btn-sm">
               <!-- BEGIN switch_attachments -->
               <input type="submit" name="pm_delete_attach" form="pm-read-actions-form" value="{L_DELETE_ATTACHMENTS}" class="liteoption btn btn-outline-danger btn-sm">
               <!-- END switch_attachments -->
            </div>
         </div>
         <table width="100%" cellspacing="2" border="0" align="center" cellpadding="2">
            <tr> 
               <td><div class="pm-read-actions">{REPLY_PM}</div></td>
               <td align="right" valign="top"><span class="gensmall">{S_TIMEZONE}</span></td>
            </tr>
         </table>

         <table width="100%" cellspacing="2" border="0" align="center" cellpadding="2">
            <tr> 
               <td valign="top" align="right"><span class="gensmall">{JUMPBOX}</span></td>
            </tr>
         </table>
      </td>
   </tr>
</table>
