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
// Author: Joe Hunt, 09/13/2010
include_once('xpMenu.class.php');

class renderer {
	function wa_header() {
		page(_($help_context = "Main Menu"), false, true);
	}

	function wa_footer() {
		end_page(false, true);
	}
	function shortcut($url, $label) {
		echo "<li>";
		echo menu_link($url, $label);
		echo "</li>";
	}
	function menu_header($title, $no_menu, $is_index) {
		global $path_to_root, $SysPrefs, $version, $db_connections;

		$sel_app = $_SESSION['sel_app'];
		echo "<div class='fa-main'>\n";
		if (!$no_menu) {
			$applications = $_SESSION['App']->applications;
			
			$img = "<img src='$path_to_root/themes/".user_theme()."/images/login.gif' alt='"._('Logout')."'>&nbsp;&nbsp;";
			$kimg = "<img src='$path_to_root/themes/".user_theme()."/images/key.gif' alt='"._('Password')."'>&nbsp;&nbsp;";
			$himg = "<img src='$path_to_root/themes/".user_theme()."/images/help.gif' alt='"._('Help')."'>&nbsp;&nbsp;";
			$pimg = "<img src='$path_to_root/themes/".user_theme()."/images/cog.png' alt='"._('Preferences')."'>&nbsp;&nbsp;";
			echo "<div id='header'>\n";
			echo "<ul>\n";
			echo "  <li><a href='$path_to_root/admin/display_prefs.php?'>".$pimg._('Preferences')."</a></li>\n";
			echo "  <li><a href='$path_to_root/admin/change_current_user_password.php?selected_id=".$_SESSION["wa_current_user"]->username . "'>".$kimg._('Change password')."</a></li>\n";
			 if ($SysPrefs->help_base_url)
				echo "  <li><a target = '_blank' onclick=" .'"'."javascript:openWindow(this.href,this.target); return false;".'" '. "href='". help_url()."'>".$himg. _("Help") . "</a></li>";
			echo "  <li><a href='$path_to_root/access/logout.php?'>".$img._("Logout")."</a></li>";
			echo "</ul>\n";
			$indicator = "$path_to_root/themes/".user_theme(). "/images/ajax-loader.gif";
			echo '<h1>'.$SysPrefs->power_by.' '.$version."<span style='padding-left:300px;'><img id='ajaxmark' src='$indicator' align='center' style='visibility:hidden;'></span></h1>\n";
			echo "</div>\n"; // header
			echo "<div class='fa-menu'>";
			echo "<ul>\n";
			foreach($applications as $app) {
				if ($sel_app == $app->id)
					$sel_application = $app;
				$acc = access_string($app->name);
				echo "<li ".($sel_app == $app->id ? "class='active' " : "")."><a href='$path_to_root/index.php?application=".$app->id."'$acc[1]><b>".$acc[0]."</b></a></li>\n";
			}
			echo "</ul>\n"; 
			echo "</div>\n"; // menu
			echo "<div class='clear'></div>\n";
		}				
		echo "<div class='fa-body'>\n";
		if (!$no_menu) {		
			add_access_extensions();
			echo "<div class='fa-side'>\n";
			echo "<div class='fa-submenu'>\n";
			$app = $sel_application;
			$xpmenu = new xpMenu();
			$xpmenu->addMenu($sel_app);
			$acc = access_string($app->name);
			$imgs = array('orders'=>'invoice.gif', 'AP'=>'receive.gif', 'stock'=>'basket.png', 'manuf'=>'cog.png', 'proj'=>'time.png', 'GL'=>'gl.png', 'system'=>'controller.png');
			if (!isset($imgs[$app->id]))
				$imgs[$app->id] = "controller.png";
			$xpmenu->addCategory($app->id, $acc[0], $path_to_root.'/themes/'.user_theme().'/images/'.$imgs[$app->id], $app->id);
			$i = $j = 0;
			if ($sel_app == "system")
				$imgs2 = array("page_edit.png", "page_edit.png", "page_edit.png", "page_edit.png", "folder.gif");
			else	
				$imgs2 = array("folder.gif", "report.png", "page_edit.png", "money.png", "folder.gif");
			foreach ($app->modules as $module) {
				$xpmenu->addOption($i++, $module->name, $path_to_root.'/themes/'.user_theme().'/images/transparent.gif', '', $app->id, $sel_app);
				$apps = array();
				foreach ($module->lappfunctions as $appfunction)
					$apps[] = $appfunction;
				foreach ($module->rappfunctions as $appfunction)
					$apps[] = $appfunction;
				$application = array();	
				foreach ($apps as $application)	{
					$lnk = access_string($application->label);
					if ($_SESSION['wa_current_user']->can_access_page($application->access)) {
						if ($application->label != '')
							$xpmenu->addOption($i++, $lnk[0], $path_to_root.'/themes/'.user_theme().'/images/'.$imgs2[$j], $path_to_root.'/'.$application->link, $app->id, $sel_app);
					}
					else	
						$xpmenu->addOption($i++, $lnk[0], $path_to_root.'/themes/'.user_theme().'/images/'.$imgs2[$j], '#', $app->id, $sel_app);
				}
				$j++;	
			}
			$txt = $xpmenu->javaScript();
			$txt .= $xpmenu->javaScript();
			$txt .= $xpmenu->style();
			$txt .= $xpmenu->mountMenu($sel_app, $sel_app);
			echo $txt;
			echo "</div>\n"; // submenu
			echo "<div class='clear'></div>\n";
			echo "</div>\n"; // fa-side
			echo "<div class='fa-content'>\n";
		}
		if ($no_menu)
			echo "<br>";
		elseif ($title && !$no_menu && !$is_index)
			echo "<center><table id='title'><tr><td width='100%' class='titletext'>$title</td>"."<td align=right>".(user_hints() ? "<span id='hints'></span>" : '')."</td>"."</tr></table></center>";
	}

	function menu_footer($no_menu, $is_index) {
		global $path_to_root, $SysPrefs, $version, $db_connections;
		include_once($path_to_root . "/includes/date_functions.inc");

		if (!$no_menu)
			echo "</div>\n"; // fa-content
		echo "</div>\n"; // fa-body
		if (!$no_menu) {
			echo "<div class='fa-footer'>\n";
			if (isset($_SESSION['wa_current_user'])) {
				echo "<span class='power'><a target='_blank' href='$SysPrefs->power_url'>".$SysPrefs->power_by.' '.$version."</a></span>\n";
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
		global $path_to_root, $use_popup_windows;
		include_once($path_to_root.'/includes/ui.inc');
		include_once($path_to_root . "/reporting/includes/class.graphic.inc");
		include_once($path_to_root.'/dashboard/includes/dashboard_classes.inc');
		include($path_to_root . "/includes/system_tests.inc");

		if ($use_popup_windows) {
			echo "<script language='javascript'>\n";
			echo get_js_open_window(900, 500);
			echo "</script>\n"; 
		}
		$selected_app = $waapp->get_selected_application();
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
}
