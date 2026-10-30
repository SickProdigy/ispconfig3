-- Log out all panel users once
DELETE FROM `sys_session`;

-- Grant the new datalog function permission to remote users with the server functions
UPDATE `remote_user` SET `remote_functions` = CONCAT(`remote_functions`, ';sys_datalog_get')
WHERE CONCAT(',', REPLACE(`remote_functions`, ';', ','), ',') LIKE '%,server_get,%'
AND CONCAT(',', REPLACE(`remote_functions`, ';', ','), ',') REGEXP ',(server_config_set|get_function_list|client_templates_get_all|server_get_serverid_by_ip|server_ip_get|server_ip_add|server_ip_update|server_ip_delete|system_config_set|system_config_get|config_value_get|config_value_add|config_value_update|config_value_replace|config_value_delete),'
AND CONCAT(',', REPLACE(`remote_functions`, ';', ','), ',') NOT LIKE '%,sys_datalog_get,%';

-- openvz_vm: new installs created the iptables column as iptabless
ALTER TABLE `openvz_vm` CHANGE `iptabless` `iptables` TEXT DEFAULT NULL;

-- sys_remoteaction: new installs created action_type with 20 characters, too short for extension_license_update
ALTER TABLE `sys_remoteaction` CHANGE `action_type` `action_type` varchar(64) NOT NULL DEFAULT '';
