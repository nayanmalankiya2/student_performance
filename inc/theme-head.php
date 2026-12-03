<?php
$themeStylesheet = ($base_url ?? '.') . '/assets/css/style.css';
$themeVersion = filemtime(__DIR__ . '/../assets/css/style.css');
?>
<link rel="stylesheet" href="<?php echo htmlspecialchars($themeStylesheet, ENT_QUOTES, 'UTF-8'); ?>?v=<?php echo $themeVersion; ?>">
