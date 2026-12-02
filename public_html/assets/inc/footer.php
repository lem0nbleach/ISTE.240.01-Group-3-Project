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
