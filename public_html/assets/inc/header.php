<?php
	$pageTitle = $pageTitle ?? 'Tigersay';
	$activeNav = $activeNav ?? '';
	$cssFile = $cssFile ?? '';
	$path = $path ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<script>
		/* Apply the saved theme before the stylesheets load, so there is no flash
		   of the wrong mode. Dark is the default when nothing is stored. */
		(function () {
			var theme = 'dark';
			try {
				if (localStorage.getItem('theme') === 'light') { theme = 'light'; }
			} catch (e) {}
			document.documentElement.setAttribute('data-theme', theme);
		})();
	</script>
	<title><?php echo htmlspecialchars($pageTitle); ?> — Tigersay</title>
	<?php
		echo '<link href="' . $path . 'assets/css/styles.css" rel="stylesheet">';
	?>
	<?php
		if (!empty($cssFile)) {
			echo '<link href="'. $path . 'assets/css/' . htmlspecialchars($cssFile) . '" rel="stylesheet">';
		}
	?>
	<?php if (!empty($hasQuiz)) : ?>
		<link href="<?= $path ?>assets/css/quiz.css" rel="stylesheet">
		<script src="<?= $path ?>assets/scripts/quiz.js" defer></script>
	<?php endif; ?>
	<script src="assets/scripts/themeToggle.js" defer></script>
	<script src="assets/scripts/navToggle.js" defer></script>
</head>
<body>

	<header class="site-header">
		<div class="wrap header-inner">
			<?php include __DIR__ . '/nav.php'; ?>
		</div>
	</header>

	<main class="wrap">
