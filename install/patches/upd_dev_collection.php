<?php

if(!defined('INSTALLER_RUN')) die('Patch update file access violation.');


// Reset the mode of the website tmp directories that cron job changes set to 0777
// and the owner and mode of the home base directory of the websites,
// shell history files only readable for the shell user, obsolete files removed

class upd_dev_collection extends installer_patch_update {

	public function onAfterSQL() {
		global $inst, $conf;

		$sql = "SELECT DISTINCT document_root FROM web_domain WHERE (type = 'vhost' or type = 'vhostsubdomain' or type = 'vhostalias') AND server_id = ? AND document_root != ''";
		$records = $inst->db->queryAllRecords($sql, $conf['server_id']);
		foreach($records as $rec) {
			$tmp_dir = $rec['document_root'].'/tmp';
			if(is_dir($tmp_dir) && !is_link($tmp_dir) && (fileperms($tmp_dir) & 07777) == 0777) {
				chmod($tmp_dir, 0770);
				ilog('Set the permissions of '.$tmp_dir.' to 0770');
			}
			$home_dir = $rec['document_root'].'/home';
			if(is_dir($home_dir) && !is_link($home_dir) && (fileowner($home_dir) != 0 || filegroup($home_dir) != 0 || (fileperms($home_dir) & 07777) != 0755)) {
				chown($home_dir, 'root');
				chgrp($home_dir, 'root');
				chmod($home_dir, 0755);
				ilog('Set the owner of '.$home_dir.' to root:root and the permissions to 0755');
			}
		}

		//* the chmod runs as the shell user, the home directory belongs to the website user
		$records = $inst->db->queryAllRecords("SELECT dir, username FROM shell_user WHERE server_id = ? AND dir != '' AND username != ''", $conf['server_id']);
		foreach($records as $rec) {
			$history = $rec['dir'].'/home/'.$rec['username'].'/.bash_history';
			if(is_file($history) && !is_link($history) && (fileperms($history) & 07777) == 0750) {
				exec('/sbin/runuser -u '.escapeshellarg($rec['username']).' -- chmod 0600 '.escapeshellarg($history).' 2>/dev/null', $out, $ret);
				if($ret == 0) ilog('Set the permissions of '.$history.' to 0600');
				else ilog('Could not set the permissions of '.$history.' to 0600');
			}
		}

		// delete all the files that were deleted on previous updates
		$delete = array(
			'interface/web/mail/autoconfig/autodiscover.php',
			'interface/web/mail/autoconfig/index.php',
			'interface/web/monitor/datalog_del.php',
			'interface/web/mail/form/spamfilter_config.tform.php',
			'interface/web/mail/lib/lang/ar_spamfilter_config.lng',
			'interface/web/mail/lib/lang/ar_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/bg_spamfilter_config.lng',
			'interface/web/mail/lib/lang/bg_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/br_spamfilter_config.lng',
			'interface/web/mail/lib/lang/br_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/ca_spamfilter_config.lng',
			'interface/web/mail/lib/lang/ca_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/cn_spamfilter_config.lng',
			'interface/web/mail/lib/lang/cn_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/cz_spamfilter_config.lng',
			'interface/web/mail/lib/lang/cz_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/de_spamfilter_config.lng',
			'interface/web/mail/lib/lang/de_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/dk_spamfilter_config.lng',
			'interface/web/mail/lib/lang/dk_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/el_spamfilter_config.lng',
			'interface/web/mail/lib/lang/el_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/en_spamfilter_config.lng',
			'interface/web/mail/lib/lang/en_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/es_spamfilter_config.lng',
			'interface/web/mail/lib/lang/es_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/fi_spamfilter_config.lng',
			'interface/web/mail/lib/lang/fi_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/fr_spamfilter_config.lng',
			'interface/web/mail/lib/lang/fr_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/hr_spamfilter_config.lng',
			'interface/web/mail/lib/lang/hr_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/hu_spamfilter_config.lng',
			'interface/web/mail/lib/lang/hu_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/id_spamfilter_config.lng',
			'interface/web/mail/lib/lang/id_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/it_spamfilter_config.lng',
			'interface/web/mail/lib/lang/it_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/ja_spamfilter_config.lng',
			'interface/web/mail/lib/lang/ja_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/jp_spamfilter_config.lng',
			'interface/web/mail/lib/lang/jp_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/nl_spamfilter_config.lng',
			'interface/web/mail/lib/lang/nl_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/pl_spamfilter_config.lng',
			'interface/web/mail/lib/lang/pl_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/pt_spamfilter_config.lng',
			'interface/web/mail/lib/lang/pt_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/ro_spamfilter_config.lng',
			'interface/web/mail/lib/lang/ro_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/ru_spamfilter_config.lng',
			'interface/web/mail/lib/lang/ru_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/se_spamfilter_config.lng',
			'interface/web/mail/lib/lang/se_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/sk_spamfilter_config.lng',
			'interface/web/mail/lib/lang/sk_spamfilter_config_list.lng',
			'interface/web/mail/lib/lang/tr_spamfilter_config.lng',
			'interface/web/mail/lib/lang/tr_spamfilter_config_list.lng',
			'interface/web/mail/list/spamfilter_config.list.php',
			'interface/web/mail/spamfilter_config_del.php',
			'interface/web/mail/spamfilter_config_edit.php',
			'interface/web/mail/spamfilter_config_list.php',
			'interface/web/mail/templates/spamfilter_config_getmail_edit.htm',
			'interface/web/mail/templates/spamfilter_config_list.htm',
			'interface/web/mail/templates/spamfilter_config_mail_edit.htm',
			'interface/web/mail/templates/spamfilter_config_server_edit.htm',
			'interface/web/mail/mail_spamfilter_del.php',
			'interface/web/mail/mail_spamfilter_edit.php',
			'interface/web/mail/mail_spamfilter_list.php',
			'interface/web/mail/form/mail_spamfilter.tform.php',
			'interface/web/mail/list/mail_spamfilter.list.php',
			'interface/web/mail/lib/lang/ar_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/ar_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/bg_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/bg_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/br_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/br_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/ca_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/ca_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/cn_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/cn_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/cz_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/cz_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/de_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/de_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/dk_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/dk_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/el_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/el_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/en_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/en_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/es_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/es_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/fi_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/fi_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/fr_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/fr_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/hr_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/hr_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/hu_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/hu_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/id_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/id_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/it_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/it_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/ja_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/ja_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/jp_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/jp_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/nl_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/nl_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/pl_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/pl_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/pt_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/pt_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/ro_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/ro_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/ru_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/ru_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/se_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/se_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/sk_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/sk_mail_spamfilter_list.lng',
			'interface/web/mail/lib/lang/tr_mail_spamfilter.lng',
			'interface/web/mail/lib/lang/tr_mail_spamfilter_list.lng',
			'interface/web/admin/form/dbsync.tform.php',
			'interface/web/tools/dns_import_tupa.php',
			'interface/web/tools/templates/dns_import_tupa.htm',
			'server/lib/classes/cron.d/100-monitor_mongodb.inc.php~',
			'server/cron_daily.php',
			'server/cron_daily.sh',
			'server/lib/classes/mod_mail_base.inc.php',
			'server/scripts/create_jailkit_chroot.sh',
			'server/scripts/create_jailkit_programs.sh',
			'server/scripts/create_jailkit_user.sh',
			'server/conf/nginx_reverse_proxy_plugin.vhost.conf.master',
			'interface/web/admin/lib/lang/it_software_package.lng',
			'interface/web/admin/lib/lang/it_software_package_install.lng',
			'interface/web/admin/lib/lang/it_software_package_list.lng',
			'interface/web/admin/lib/lang/it_software_repo.lng',
			'interface/web/admin/lib/lang/it_software_repo_list.lng',
			'interface/web/admin/lib/lang/it_software_update_list.lng'
		);

		$curpath = dirname(dirname(realpath(dirname(__FILE__))));

		$c = 0;
		$del_all = false;
		foreach($delete as $file) {
			if(strpos($file, '..') !== false) continue; // security!

			if($del_all == false) {
				$answer = $inst->simple_query('Delete obsolete file ' . $file . '?', array('y', 'n', 'a', 'all', 'none'), 'y');
				if($answer == 'n') continue;
				elseif($answer == 'a' || $answer == 'all') $del_all = true;
				elseif($answer == 'none') break;
			}
			if(@is_file('/usr/local/ispconfig/' . $file) && !@is_file($curpath . '/' . $file)) {
				// be sure this is not a file contained in installation!
				@unlink('/usr/local/ispconfig/' . $file);
				ilog('Deleted obsolete file /usr/local/ispconfig/' . $file);
				$c++;
			}
		}
		ilog($c . 'obsolete files deleted.');
	}

}
