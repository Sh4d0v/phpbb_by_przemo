<?php
/***************************************************************************
*                           lang_statistics.php
*                            -------------------
*   begin                : Tue February 26 2002
*   copyright            : (C) 2002 Nivisec.com
*   email                : admin@nivisec.com
*
*   $Id: lang_statistics.php,v 1.4 2002/11/09 16:04:08 acydburn Exp $
*
***************************************************************************/
/***************************************************************************
*
*   This program is free software; you can redistribute it and/or modify
*   it under the terms of the GNU General Public License as published by
*   the Free Software Foundation; either version 2 of the License, or
*   (at your option) any later version.
*
***************************************************************************/

// Original Statistics Mod (c) 2002 Nivisec - http://nivisec.com/mods

//
// If you want to credit the Author on the Statistics Page, uncomment the second line.
//
$lang['Version_info'] = '<br />Statistics Mod Version %s'; //%s = number
//$lang['Version_info'] = '<br />Statistics Mod Version %s &copy; 2002 <a href="http://www.opentools.de/board">Acyd Burn</a>';

//
// These Language Variables are available for all installed Modules
//
$lang['Rank'] = 'Rank';
$lang['Percent'] = 'Percent';
$lang['Graph'] = 'Graph';
$lang['Uses'] = 'Uses';
$lang['How_many'] = 'How many';

//
// Main Language
//

//
// Page Header/Footer
//
$lang['Install_info'] = 'Installed on %s'; //%s = date
$lang['Viewed_info'] = 'Statistics Page Loaded %d Times'; //%d = number
$lang['Statistics_title'] = 'Board Statistics';

//
// Statistics Config
//
$lang['Statistics_config_title'] = 'Statistics Configuration';

$lang['Return_limit'] = 'Return Limit';
$lang['Return_limit_desc'] = 'The number of items to include in each ranking. This is auto-passed to all modules by being specified here.';
$lang['Clear_cache'] = 'Clear Module Cache';
$lang['Clear_cache_desc'] = 'Clear all the current cached data for all modules';

//
// Status Messages
//
$lang['Messages'] = 'Admin Messages';
$lang['Updated'] = 'Updated';
$lang['Active'] = 'Active';
$lang['Activate'] = 'Activate';
$lang['Activated'] = 'Activated';
$lang['Not_active'] = 'Not Active';
$lang['Deactivated'] = 'Deactivated';
$lang['Install'] = 'Install';
$lang['Uninstall'] = 'Uninstall';
$lang['Uninstalled'] = 'Uninstalled';
$lang['Move_up'] = 'Move Up';
$lang['Move_down'] = 'Move Down';
$lang['Update_time'] = 'Update Time';
$lang['Auth_settings_updated'] = 'Authorization Settings - [These are always updated]';

//
// Modules Management
//
$lang['Back_to_management'] = 'Back to the Modules Management Screen';
$lang['Statistics_modules_title'] = 'Statistics Module Management';

$lang['Module_name'] = 'Name';
$lang['Directory_name'] = 'Directory Name';
$lang['Status'] = 'Status';
$lang['Update_time_minutes'] = 'Update Time in Hours';
$lang['Update_time_desc'] = 'Time Intervall (in Minutes) of refreshing the cached data with new Data.';
$lang['Auto_set_update_time'] = 'Refresh all modules';
$lang['Uninstall_module'] = 'Uninstall Module';
$lang['Uninstall_module_desc'] = 'Marks the module with "not installed" status, so that you may reinstall it with the install command.  It does not delete the module from your file system, you will manually need to delete the module folder to remove it completely.';
$lang['Active_desc'] = 'Option of if the Module is Active, so it is displayed depending on the set Permissions.';

$lang['Not_allowed_to_install'] = 'You are not able to install this Module. Mostly this is because you haven\'t installed a Mod needed in order to run this Module. Please contact the Author of this Module if you have questions and if the Extra Info printed here makes no sense to you.';
$lang['Wrong_stats_mod_version'] = 'You are not able to install this Module, because your Statistics Mod Version does not match the Version required by the Module. In order to install and run the Module, you need at least Version %s of the Statistics Mod.'; // replace %s with Version (2.1.3 for example)
$lang['Module_install_error'] = 'There was an error of some type installing this module. More than likely some SQL commands could not be exectued, check for failure messages above.';

$lang['Preview_debug_info'] = 'This Module was generated in %f seconds: %d queries were executed.'; // Replace %f with seconds and %d with queries
$lang['Update_time_recommend'] = 'The Statistics Mod recommends (depending on the debug info) a update time of <b>%d</b> Minutes.'; // Replace %d with Minutes


// Responsive statistics dashboard
$lang['Stats_dashboard_title'] = 'Forum statistics';
$lang['Stats_period_today'] = 'Today';
$lang['Stats_period_7d'] = 'Last 7 days';
$lang['Stats_period_30d'] = 'Last 30 days';
$lang['Stats_period_1y'] = 'Last year';
$lang['Stats_period_label'] = 'Date range';
$lang['Stats_period_apply'] = 'Show';
$lang['Stats_overview_summary'] = 'Activity: %s. Counts and chart cover this range; modules below show overall data.';
$lang['Stats_new_users'] = 'New users';
$lang['Stats_new_topics'] = 'New topics';
$lang['Stats_new_posts'] = 'New posts';
$lang['Stats_period_total'] = '%s &middot; total: %s';
$lang['Stats_active_users'] = 'Active users';
$lang['Stats_active_period'] = 'Last active &middot; %s';
$lang['Stats_activity_period_title'] = 'Activity in selected period';
$lang['Stats_activity_period_desc'] = 'New accounts, topics and posts';
$lang['Stats_activity_chart_aria'] = 'Activity chart for selected period';
$lang['Stats_series_new_users'] = 'New users';
$lang['Stats_series_new_topics'] = 'New topics';
$lang['Stats_series_new_posts'] = 'New posts';
$lang['Stats_gender_profile_title'] = 'User profile';
$lang['Stats_gender_profile_desc'] = 'Overall, by selected gender';
$lang['Stats_gender_chart_aria'] = 'User profile chart';
$lang['Stats_gender_male'] = 'Men';
$lang['Stats_gender_female'] = 'Women';
$lang['Stats_gender_unspecified'] = 'Unspecified';
$lang['Stats_generic_data'] = 'Data';
$lang['Stats_generic_title'] = 'Statistics';
$lang['Stats_month_activity_aria'] = '%s - activity by month';
$lang['Stats_no_data_to_display'] = 'No data to display';
$lang['Stats_no_activity_period'] = 'No activity in this period';
$lang['Stats_no_data'] = 'No data';
$lang['Stats_generic_value'] = 'Value';
$lang['Stats_generic_number'] = 'Count';
$lang['Stats_generic_statistic'] = 'Statistic';
$lang['Stats_comparison_chart_aria'] = '%s - comparison chart';
$lang['Stats_error_activity'] = 'Could not retrieve analytics data';
$lang['Stats_error_gender'] = 'Could not retrieve member analytics';
$lang['Stats_error_summary'] = 'Could not retrieve analytics summary';
?>