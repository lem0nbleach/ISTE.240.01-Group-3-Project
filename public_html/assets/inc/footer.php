	<?php
		/* Where "next" points on each page, following the tutorial order.
		   Pages not listed here show no call-to-action; pages that set
		   $courseComplete show a completion message instead. */
		$nextSections = [
			'home'        => ['title' => 'SSH', 'href' => 'ssh.php'],
			'ssh'         => ['title' => 'Basics', 'href' => 'basics.php'],
			'basics'      => ['title' => 'Permissions', 'href' => 'permissions.php'],
			'permissions' => ['title' => 'Apps & Tools', 'href' => 'apps-tools.php'],
		];
		$nextSection = $nextSections[$activeNav] ?? null;
		$courseComplete = $courseComplete ?? false;
	?>
	<?php if ($nextSection) : ?>
		<section class="next-section">
			<p class="next-section-label">All done?</p>
			<a class="next-section-link" href="<?= $path . $nextSection['href'] ?>">Learn about <strong><?= htmlspecialchars($nextSection['title']) ?></strong> next <span aria-hidden="true">&rarr;</span></a>
		</section>
	<?php elseif ($courseComplete) : ?>
		<section class="next-section next-section--complete">
			<p class="next-section-label">Congratulations</p>
			<p class="next-section-message">You've completed the tutorial &mdash; nice work!</p>
		</section>
	<?php endif; ?>

	</main>

	<footer class="site-footer">
		<div class="wrap">
			<p class="footer-links">
				<a href="<?= $path ?>references.php"<?php echo $activeNav === 'references' ? ' aria-current="page"' : ''; ?>>References</a>
				<span aria-hidden="true">&nbsp;&middot;&nbsp;</span>
				<a href="<?= $path ?>about.php"<?php echo $activeNav === 'about' ? ' aria-current="page"' : ''; ?>>About</a>
			</p>
			<p>&copy; <?php echo date('Y'); ?> Tigersay — ISTE.240 Group Project</p>
		</div>
	</footer>

</body>
</html>
