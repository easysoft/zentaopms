<?php
/* This hook is merged into the common model. Resolve paths relative to the installed site. */
$editorMarkdownBoot = $this->app->getExtensionRoot() . 'custom/common/ext/editormarkdown/boot.php';
if(is_file($editorMarkdownBoot)) include $editorMarkdownBoot;
