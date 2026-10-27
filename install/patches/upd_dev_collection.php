<?php

if(!defined('INSTALLER_RUN')) die('Patch update file access violation.');


// Reset the mode of the website tmp directories that cron job changes set to 0777
// and the owner and mode of the home base directory of the websites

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
	}

}
