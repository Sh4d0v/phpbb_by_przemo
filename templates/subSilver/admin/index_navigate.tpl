<div class="admin-navigation">
	<section class="admin-navigation-card">
		<div class="admin-navigation-heading">{L_ADMIN}</div>
		<a href="{U_ADMIN_INDEX}" target="main" class="admin-navigation-link row1">{L_ADMIN_INDEX}</a>
		<a href="{U_FORUM_INDEX}" target="_parent" class="admin-navigation-link row2">{L_FORUM_INDEX}</a>
		<a href="{U_FORUM_INDEX}" target="main" class="admin-navigation-link row1">{L_PREVIEW_FORUM}</a>
		<a href="{U_CHECKFILES}" target="main" class="admin-navigation-link row2">{L_CHECK_FILES}</a>
	</section>
	<!-- BEGIN catrow -->
	<section class="admin-navigation-card">
		<div id="adm{catrow.CAT_ID}_" style="display: ''; position: relative;">
			<button type="button" class="admin-navigation-heading btn btn-primary btn-sm" onclick="ShowHide('adm{catrow.CAT_ID}_','adm{catrow.CAT_ID}_2','adm{catrow.CAT_ID}_3');">{catrow.ADMIN_CATEGORY}</button>
			<div class="admin-navigation-items">
				<!-- BEGIN modulerow -->
				<a href="{catrow.modulerow.U_ADMIN_MODULE}" target="main" class="admin-navigation-link {catrow.modulerow.ROW_CLASS}">{catrow.modulerow.ADMIN_MODULE}</a>
				<!-- END modulerow -->
			</div>
		</div>
		<div id="adm{catrow.CAT_ID}_2" style="display: none; position: relative;">
			<button type="button" class="admin-navigation-heading btn btn-primary btn-sm" onclick="ShowHide('adm{catrow.CAT_ID}_','adm{catrow.CAT_ID}_2','adm{catrow.CAT_ID}_3');">{catrow.ADMIN_CATEGORY}</button>
		</div>
		<script type="text/javascript">
		if (GetCookie('adm{catrow.CAT_ID}_3') == '2') ShowHide('adm{catrow.CAT_ID}_', 'adm{catrow.CAT_ID}_2', 'adm{catrow.CAT_ID}_3');
		</script>
	</section>
	<!-- END catrow -->
</div>
