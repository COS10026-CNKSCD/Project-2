<?php
/* Shared <head>. Set these variables BEFORE including this file:
   $page_title, $page_description (optional), $page_keywords (optional),
   $page_css (array of page CSS files), $extra_head (optional extra HTML in <head>) */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$page_title       = $page_title ?? "C-Group";
$page_description = $page_description ?? "C-Group Clean Energy careers and renewable energy solutions.";
$page_keywords    = $page_keywords ?? "C-Group, renewable energy, clean energy careers";
$page_css         = $page_css ?? [];
$extra_head       = $extra_head ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($page_keywords); ?>">
    <meta name="author" content="C-Group Clean Energy">
    <title><?php echo htmlspecialchars($page_title); ?></title>

    <!-- Shared stylesheet: navigation bar and footer (used by every page) -->
    <link rel="stylesheet" href="styles/styles.css">

    <!-- Page stylesheets -->
<?php foreach ($page_css as $css) { ?>
    <link rel="stylesheet" href="styles/<?php echo htmlspecialchars($css); ?>">
<?php } ?>
<?php echo $extra_head; ?>
</head>

<body>