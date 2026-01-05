<?php
function slugify($text)
{
  $text = strtolower(trim($text));
  $text = preg_replace('/[^a-z0-9]+/', '-', $text);
  return trim($text, '-');
}

function excerpt($text, $limit = 150)
{
  return substr(strip_tags($text), 0, $limit) . '...';
}
