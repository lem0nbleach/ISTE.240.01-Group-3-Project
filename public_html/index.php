<?php
	$pageTitle = 'Home';
	$activeNav = 'home';
	$cssFile = 'index.css';
	$path = './';
	include $path . 'assets/inc/header.php';
?>

	<section class="hero" data-lines="a unix tutorial, written by students.|learn the shell by actually using it.|the command line, explained properly.">
		<h1 class="sr-only">Tigersay</h1>
		<p class="hero-line" aria-hidden="true"><span class="hero-text"></span><span class="hero-cursor"></span></p>
		<p class="hero-note">A shared reference for understanding how the web works, what it permits, and which tools make it usable.</p>
	</section>

	<section class="start-here">
		<h2>Start learning</h2>
		<p class="start-here-intro">New to the shell? Work through these sections in order &mdash; each builds on the last, and every one has a terminal you can practice in.</p>
		<ul class="card-grid">
			<li class="is-featured">
				<a class="card card--featured" href="<?= $path ?>ssh.php">
					<span class="card-eyebrow">Start here</span>
					<h3>SSH</h3>
					<p>Log in to a remote server securely &mdash; how you reach your school's machines.</p>
					<span class="card-cta">Begin &rarr;</span>
				</a>
			</li>
			<li>
				<a class="card" href="<?= $path ?>basics.php">
					<h3>Basics</h3>
					<p>The file system, absolute vs. relative paths, and the core navigation commands.</p>
				</a>
			</li>
			<li>
				<a class="card" href="<?= $path ?>permissions.php">
					<h3>Permissions</h3>
					<p>Who can read, write, or run a file, and how to change that with chmod.</p>
				</a>
			</li>
			<li>
				<a class="card" href="<?= $path ?>apps-tools.php">
					<h3>Apps &amp; Tools</h3>
					<p>Everyday terminal tools like SFTP for transferring files and nano for editing them.</p>
				</a>
			</li>
			<li>
				<a class="card" href="<?= $path ?>glossary.php">
					<h3>Glossary</h3>
					<p>Quick look-up definitions for every term used across the site.</p>
				</a>
			</li>
		</ul>
	</section>

	<section class="content-box">
		<h2>What is <span id="unix">Unix</span>?</h2>
		<p>The name Unix in modern definition, refers to a family of operating systems that was
			derived from the original system named `unix`, of which was developed by AT&amp;T and Bell
			Labs. Famous examples of current day Unix are Linux, MacOS, and BSD.
		</p>
		<p>
			The distinctive characteristics of Unix systems is their adherence to the <span id="unix-philosophy">Unix
			philosophy</span>. The said philosophy asks for modularization and unified communication
			across software. Meaning every program should be restricted to very limited functions
			and they should have a standard way to communicate with each other. The purpose of
			this philosophy is to make the system maintainable as each program can be easily
			replaceable.
		</p>
		<p>
			For a more easily observable distinction, the higher usage of the <span id="command-line">Command Line</span> would
			be another difference. On Unix systems, many tools are built to have CLI functionality
			or CLI only for the purpose of robustness, shorter development time, and lightweight. 
		</p>
	</section>
	<section class="content-box">
		<h2>Why do People Use Unix?</h2>
		<p>
			Partly because of its original purpose of being an easy platform for programmers,
			people doing software related work still is the main audience for Unix. Current day
			server side systems are dominantly Linux and thus forcing new programmers joining
			the work force to adopt Unix systems in a way as well.
		</p>
		<p>
			Recently there has been a wider, more targeted non-programmer, wave of Unix adoption
			as the Graphical Interface improvements on Linux and the ever growing privacy concern
			of Windows.  
		</p>
	</section>
	<!-- Page content goes here. Each page sets $pageTitle and $activeNav above. -->

	<script src="assets/scripts/heroType.js"></script>

	<?php include $path . 'assets/inc/footer.php'; ?>
