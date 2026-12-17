<?php
/* Preserve Markdown tags on code paths which use strip_tags instead of HTMLPurifier. */
if(!isset($config->allowedTags) || !is_string($config->allowedTags)) return;
foreach(array('code', 'blockquote', 'h6', 'thead', 'del') as $markdownTag)
{
    if(!str_contains($config->allowedTags, "<$markdownTag>")) $config->allowedTags .= "<$markdownTag>";
}
