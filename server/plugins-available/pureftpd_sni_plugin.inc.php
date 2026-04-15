<?php
/*
Copyright (c) 2026, Yasunori Matsuki (Dazoo Network)
All rights reserved.

Redistribution and use in source and binary forms, with or without modification,
are permitted provided that the following conditions are met:

    * Redistributions of source code must retain the above copyright notice,
      this list of conditions and the following disclaimer.
    * Redistributions in binary form must reproduce the above copyright notice,
      this list of conditions and the following disclaimer in the documentation
      and/or other materials provided with the distribution.
    * Neither the name of ISPConfig nor the names of its contributors
      may be used to endorse or promote products derived from this software without
      specific prior written permission.

THIS SOFTWARE IS PROVIDED BY THE COPYRIGHT HOLDERS AND CONTRIBUTORS "AS IS" AND
ANY EXPRESS OR IMPLIED WARRANTIES, INCLUDING, BUT NOT LIMITED TO, THE IMPLIED
WARRANTIES OF MERCHANTABILITY AND FITNESS FOR A PARTICULAR PURPOSE ARE DISCLAIMED.
IN NO EVENT SHALL THE COPYRIGHT OWNER OR CONTRIBUTORS BE LIABLE FOR ANY DIRECT,
INDIRECT, INCIDENTAL, SPECIAL, EXEMPLARY, OR CONSEQUENTIAL DAMAGES (INCLUDING,
BUT NOT LIMITED TO, PROCUREMENT OF SUBSTITUTE GOODS OR SERVICES; LOSS OF USE,
DATA, OR PROFITS; OR BUSINESS INTERRUPTION) HOWEVER CAUSED AND ON ANY THEORY
OF LIABILITY, WHETHER IN CONTRACT, STRICT LIABILITY, OR TORT (INCLUDING
NEGLIGENCE OR OTHERWISE) ARISING IN ANY WAY OUT OF THE USE OF THIS SOFTWARE,
EVEN IF ADVISED OF THE POSSIBILITY OF SUCH DAMAGE.
*/

class pureftpd_sni_plugin {

	var $plugin_name = 'pureftpd_sni_plugin';
	var $class_name = 'pureftpd_sni_plugin';

	/**
	 * This function is called during app initialization to register the functions
	 * to the server object.
	 */
	function onInstall() {
		global $app;
		$app->plugins->registerEvent('web_vhost_domain_insert', $this->plugin_name, 'ssl');
		$app->plugins->registerEvent('web_vhost_domain_update', $this->plugin_name, 'ssl');
	}

	/**
	 * This function is called when a SSL certificate is updated
	 */
	function ssl($event_name, $data) {
		global $app, $conf;

		// SSLが有効でない場合、またはドメイン設定がない場合は処理をスキップ
		if(!isset($data['new']['ssl']) || $data['new']['ssl'] != 'y' || empty($data['new']['domain'])) {
			return;
		}

		$domain = $data['new']['domain'];
		$ssl_dir = $data['new']['document_root'].'/ssl';
		$key_file = $ssl_dir.'/'.$domain.'.key';
		$crt_file = $ssl_dir.'/'.$domain.'.crt';
		$pem_file = '/etc/ssl/private/'.$domain.'.pem';

		// 証明書と鍵が揃っているか確認
		if(@file_exists($key_file) && @file_exists($crt_file)) {
			$app->log("Creating Pure-FTPd SNI PEM for $domain", LOGLEVEL_DEBUG);

			// CRT と KEY を結合して PEM を生成（規律ある出力）
			$content = file_get_contents($crt_file) . "\n" . file_get_contents($key_file);
			
			if(!empty($content)) {
				file_put_contents($pem_file, $content);
				chmod($pem_file, 0600);
				chown($pem_file, 'root');
				chgrp($pem_file, 'root');
				
				// サービス再起動のキューを入れる
				$app->services->restartService('pure-ftpd-mysql', 'restart');
				$app->log("Pure-FTPd SNI PEM created and service restart queued for $domain", LOGLEVEL_DEBUG);
			}
		}
	}
}
?>
