-- Document root subfolder for websites, #6674
ALTER TABLE `web_domain` ADD COLUMN `document_root_subfolder` varchar(255) NOT NULL DEFAULT '' AFTER `nginx_directives`;
