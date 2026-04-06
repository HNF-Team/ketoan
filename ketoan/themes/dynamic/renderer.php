<?php
/**********************************************************************
	Copyright (C) NotrinosERP.
	Released under the terms of the GNU General Public License, GPL, 
	as published by the Free Software Foundation, either version 3 
	of the License, or (at your option) any later version.
	This program is distributed in the hope that it will be useful,
	but WITHOUT ANY WARRANTY; without even the implied warranty of
	MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  
	See the License here <http://www.gnu.org/licenses/gpl-3.0.html>.
***********************************************************************/

class renderer {
	function wa_get_apps($title, $applications, $sel_app) {
		foreach($applications as $app) {
			foreach ($app->modules as $module) {
				$apps = array();
				foreach ($module->lappfunctions as $appfunction)
					$apps[] = $appfunction;
				foreach ($module->rappfunctions as $appfunction)
					$apps[] = $appfunction;
				$application = array();	
				foreach ($apps as $application)	{
					$lnk = $_SERVER['REQUEST_URI'];
					$pos = strpos($application->link, "/");
					if ($pos > 0) {
						$app_lnk = substr($application->link, $pos + 1);
						$pos = strpos($app_lnk, "?");
						if ($pos == false)
							$pos = strlen($app_lnk);
						$app_lnk = substr($app_lnk, 0, $pos);
						$pos = strrpos($lnk, "/");
						$lnk = substr($lnk, $pos + 1);
						$pos = strpos($lnk, "?");
						if ($pos == false)
							$pos = strlen($lnk);
						$lnk = substr($lnk, 0, $pos);
						if ($app_lnk == $lnk)  {
							$acc = access_string($app->name);
							return array($acc[0], $module->name, $application->label, $app->id);
						}	
					}	
				}
			}
		}
		return array('', '', '', $sel_app);
	}
	function wa_header() {
		page(_($help_context = "Main Menu"), false, true);
	}

	function wa_footer(){
		end_page(false, true);
	}
	function shortcut($url, $label) {
			echo "<li>".menu_link($url, $label)."</li>";
	}
	function menu_header($title, $no_menu, $is_index) {
		global $path_to_root, $SysPrefs, $version, $db_connections, $installed_extensions;

		$sel_app = $_SESSION['sel_app'];
		echo "<div class='fa-main'>\n";
		if (!$no_menu) {
			echo "<script src='".$path_to_root.'/themes/'.user_theme()."/ddmenu/ddlevelsmenu.js'></script>\n";
			$applications = $_SESSION['App']->applications;
			$img = "<img src='".$path_to_root."/themes/".user_theme()."/images/login.gif' width='14' height='14' border='0' alt='"._('Logout')."'>&nbsp;&nbsp;";
			$himg = "<img src='$path_to_root/themes/".user_theme()."/images/help.gif' width='14' height='14' border='0' alt='"._('Help')."'>&nbsp;&nbsp;";
			$kimg = "<img src='$path_to_root/themes/".user_theme()."/images/key.gif' width='14' height='14' border='0' alt='"._('Help')."'>&nbsp;&nbsp;";
			$pimg = "<img src='$path_to_root/themes/".user_theme()."/images/preferences.gif' width='14' height='14' border='0' alt='"._('Help')."'>&nbsp;&nbsp;";
			echo "<div id='header'>\n";
			echo "<ul>\n";
			echo "<li><a href='".$path_to_root."/admin/display_prefs.php?'>".$pimg._('Preferences')."</a></li>\n";
			echo "<li><a href='".$path_to_root.'/admin/change_current_user_password.php?selected_id='.$_SESSION['wa_current_user']->username."'>".$kimg._('Change password')."</a></li>\n";
			if ($SysPrefs->help_base_url != null)
				echo "<li><a target = '_blank' onclick=" .'"'."javascript:openWindow(this.href,this.target); return false;".'" '."href='". help_url()."'>".$himg._('Help') . "</a></li>";
			echo "<li><a href='$path_to_root/access/logout.php?'>".$img._('Logout')."</a></li>";
			echo "</ul>\n";
			$indicator = $path_to_root.'/themes/'.user_theme().'/images/ajax-loader.gif';
			echo "<h1>$SysPrefs->power_by $version<span style='padding-left:300px;'><img id='ajaxmark' src='$indicator' align='center' style='visibility:hidden;'></span></h1>\n";
			echo "</div>\n"; // header
				
			echo "<div id='ddtopmenubar' class='mattblackmenu'>";
			echo "<ul>\n";
			$i = 0;
			$account = $this->wa_get_apps($title, $applications, $sel_app);
			foreach($applications as $app) {
				if ($this->check_application_access($app)) {
					if ($account[3] == $app->id)
						$sel_application = $app;
					$acc = access_string($app->name);
					$i++;
					echo "<li ".($account[3] == $app->id ? "class='active' " : "") . "><a ".($account[3] == $app->id ? "class='active' " : "")." rel='ddsubmenu{$i}' href='$path_to_root/index.php?application=" . $app->id."'$acc[1]><b>" . $acc[0] . "</b></a></li>\n";
				}		
			}
			echo "</ul>\n"; 
			echo "</div>\n"; // menu
			echo "<script>ddlevelsmenu.setup('ddtopmenubar', 'topbar', '$path_to_root');</script>\n";
		}
		echo "<div class='fa-body'>\n";
		if (!$no_menu) {		
			add_access_extensions();
			$i = 0;
			foreach($applications as $app) {
				if (!$this->check_application_access($app))
					continue;
				if ($app->id == 'system')
					$imgs2 = array("page_edit.png", "page_edit.png", "page_edit.png", "page_edit.png", "folder.gif");
				else	
					$imgs2 = array("folder.gif", "report.png", "page_edit.png", "money.png", "folder.gif");
				$i++;
				$j = 0;
				echo "<ul id='ddsubmenu{$i}' class='ddsubmenustyle'>\n";
				foreach ($app->modules as $module) {
					if (!$this->check_module_access($module))
						continue;
					$img_src = "<img style='vertical-align:middle;' src='$path_to_root/themes/dynamic/images/".$imgs2[$j]."' width='14' height='14' border='0' />&nbsp;";
					echo "<li><a href='#'>$img_src $module->name</a>\n"; 
					$apps = array();
					foreach ($module->lappfunctions as $appfunction)
						$apps[] = $appfunction;
					foreach ($module->rappfunctions as $appfunction)
						$apps[] = $appfunction;
					$application = array();	
					if (count($apps))
						echo "<ul>\n";	
					foreach ($apps as $application)	{
						$lnk = access_string($application->label);
						if ($_SESSION["wa_current_user"]->can_access_page($application->access)) {
							if ($application->label != "")
								echo "<li><a href='$path_to_root/$application->link'><table cellpadding='0' cellspacing='0'><tr height='14px'><td style='padding-right:5px;'>$img_src</td><td>{$lnk[0]}</td></tr></table></a></li>\n";
						}
						elseif (!$this->hide_inaccessible_menu_items())	
							echo "<li><a href='#'><table cellpadding='0' cellspacing='0'><tr height='14px'><td style='padding-right:5px;'>$img_src</td><td><font color='gray'>{$lnk[0]}</font></td></tr></table></a>/li>\n";
					}
					$j++;
					if (count($apps))
						echo "</ul>\n";	
					echo "</li>\n";
				}
				echo "</ul>\n"; // menu
			}

			echo "<div class='fa-content'>\n";
		}
		if ($no_menu)
			echo "<br>";
		elseif ($title && !$no_menu && !$is_index)
			echo "<center><table id='title'><tr><td width='100%' class='titletext'>$title</td>"."<td align=right>".(user_hints() ? "<span id='hints'></span>" : '')."</td>"."</tr></table></center>";
	}

	function menu_footer($no_menu, $is_index){
		global $path_to_root, $SysPrefs, $version, $db_connections;
		include_once($path_to_root . "/includes/date_functions.inc");

		if (!$no_menu)
			echo "</div>\n"; // fa-content
		echo "</div>\n"; // fa-body
		if (!$no_menu) {
			echo "<div class='fa-footer'>\n";
			if (isset($_SESSION['wa_current_user'])) {
				echo "<span class='power'><a target='_blank' href='$SysPrefs->power_url'>$SysPrefs->power_by $version</a></span>\n";
				echo "<span class='date'>".Today() . "&nbsp;" . Now()."</span>\n";
				echo "<span class='date'>" . $db_connections[$_SESSION["wa_current_user"]->company]["name"] . "</span>\n";
				echo "<span class='date'>" . $_SERVER['SERVER_NAME'] . "</span>\n";
				echo "<span class='date'>" . $_SESSION["wa_current_user"]->name . "</span>\n";
				echo "<span class='date'>" . _("Theme:") . " " . user_theme() . "</span>\n";
				echo "<span class='date'>".show_users_online()."</span>\n";
			}
			echo "</div>\n"; // footer
		}
		echo "</div>\n"; // fa-main
	}

	function display_applications(&$waapp) {
		global $path_to_root, $SysPrefs;
		include_once("$path_to_root/includes/ui.inc");
		include_once($path_to_root . "/reporting/includes/class.graphic.inc");
		include_once($path_to_root.'/dashboard/includes/dashboard_classes.inc');
		include($path_to_root . "/includes/system_tests.inc");

		if ($SysPrefs->use_popup_windows) {
			$js = get_js_open_window(900, 500);
			add_js_source($js);
		}
		if (!defined('FLOAT_COMP_DELTA'))	
			define('FLOAT_COMP_DELTA', 0.004);

		$selected_app = $waapp->get_selected_application();
		if (!$this->check_application_access($selected_app))
			return;
		// first have a look through the directory, 
		// and remove old temporary pdfs and pngs
		$dir = company_path(). '/pdf_files';
	
		if ($d = @opendir($dir)) {
			while (($file = readdir($d)) !== false) {
				if (!is_file($dir.'/'.$file) || $file == 'index.php')
					continue;
				// then check to see if this one is too old
				$ftime = filemtime($dir.'/'.$file);
				// seems 3 min is enough for any report download, isn't it?
				if (time()-$ftime > 180)
					unlink($dir.'/'.$file);
			}
			closedir($d);
		}

		$dashboard = new Dashboard;

		$dashboard->addDashboard(_('Customer'), DA_CUSTOMER);
		$dashboard->addWidget(DA_CUSTOMER, 101, WIDGET_HALF);
		$dashboard->addWidget(DA_CUSTOMER, 102, WIDGET_HALF);
		$dashboard->addWidget(DA_CUSTOMER, 103, WIDGET_HALF);
		$dashboard->addWidget(DA_CUSTOMER, 104, WIDGET_HALF);

		$dashboard->addDashboard(_('Supplier'), DA_SUPPLIER);
		$dashboard->addWidget(DA_SUPPLIER, 201, WIDGET_HALF);
		$dashboard->addWidget(DA_SUPPLIER, 202, WIDGET_HALF);
		$dashboard->addWidget(DA_SUPPLIER, 203, WIDGET_HALF);

		$dashboard->addDashboard(_('Inventory'), DA_INVENTORY);
		$dashboard->addWidget(DA_INVENTORY, 301, WIDGET_HALF);
		$dashboard->addWidget(DA_INVENTORY, 302, WIDGET_HALF);

		$dashboard->addDashboard(_('Manufaturing'), DA_MANUFACTURE);
		$dashboard->addWidget(DA_MANUFACTURE, 401, WIDGET_HALF);
		$dashboard->addWidget(DA_MANUFACTURE, 402, WIDGET_HALF);

		$dashboard->addDashboard(_('Fixed Assets'), DA_FIXEDASSETS);
		$dashboard->addWidget(DA_FIXEDASSETS, 501, WIDGET_HALF);
		$dashboard->addWidget(DA_FIXEDASSETS, 502, WIDGET_HALF);

		$dashboard->addDashboard(_('Dimensions'), DA_DIMENSIONS);
		$dashboard->addWidget(DA_DIMENSIONS, 601, WIDGET_HALF);
		$dashboard->addWidget(DA_DIMENSIONS, 602, WIDGET_HALF);

		$dashboard->addDashboard(_('General Ledger'), DA_GL);
		$dashboard->addWidget(DA_GL, 701, WIDGET_HALF);
		$dashboard->addWidget(DA_GL, 702, WIDGET_HALF);
		$dashboard->addWidget(DA_GL, 703, WIDGET_HALF);
		$dashboard->addWidget(DA_GL, 704, WIDGET_HALF);

		$dashboard->addDashboard(_('Setup'), DA_SETUP);
		$dashboard->addWidget(DA_SETUP, 801, WIDGET_HALF);
		$dashboard->addWidget(DA_SETUP, 802, WIDGET_HALF);
		$dashboard->addWidget(DA_SETUP, 803, WIDGET_HALF);
		$dashboard->addWidget(DA_SETUP, 804, WIDGET_HALF);
		$dashboard->addWidget(DA_SETUP, 805, WIDGET_HALF);
		$dashboard->addWidget(DA_SETUP, 806, WIDGET_HALF);
		$dashboard->addWidget(DA_SETUP, 807, WIDGET_HALF);
		$dashboard->addWidget(DA_SETUP, 808, WIDGET_HALF);
		$dashboard->addWidget(DA_SETUP, 809, WIDGET_HALF);
		$dashboard->addWidget(DA_SETUP, 810, WIDGET_HALF);
		$dashboard->addWidget(DA_SETUP, 811, WIDGET_HALF);
		$dashboard->addWidget(DA_SETUP, 812, WIDGET_HALF);

		add_custom_dashboards($dashboard);

		echo $dashboard->display();
	}

	function check_application_access($waapp){
		if (!$this->hide_inaccessible_menu_items())
			return true;
			
		foreach ($waapp->modules as $module){
			if ($this->check_module_access($module))
				return true;
		}
		return false;		
	}
		
	function check_module_access($module){
			
		if (!$this->hide_inaccessible_menu_items())
			return true;
			
		if (sizeof($module->lappfunctions) > 0) {
			foreach ($module->lappfunctions as $appfunction) {
				if ($appfunction->label != "" && $_SESSION["wa_current_user"]->can_access_page($appfunction->access))
					return true;
			}
		}
		if (sizeof($module->rappfunctions) > 0) {
			foreach ($module->rappfunctions as $appfunction) {
				if ($appfunction->label != "" && $_SESSION["wa_current_user"]->can_access_page($appfunction->access))
					return true;
			}
		}
		return false;
	}
		
	function hide_inaccessible_menu_items() {
		global $hide_inaccessible_menu_items;
			
		if (!isset($hide_inaccessible_menu_items) || $hide_inaccessible_menu_items == 0)
			return false;
		else
			return true;
	}
}