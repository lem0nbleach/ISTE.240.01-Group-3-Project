<?php
	$pageTitle = 'SSH';
	$activeNav = 'ssh';
	$cssFile = 'content-page.css';
	$hasQuiz = true;
	$path = './';
	include $path . 'assets/inc/header.php';
?>

	<h1>SSH (Secure Shell)</h1>
	<p id="page-subheader">SSH is how people in your school most often reach a server — you use it to log into the school's machines from your own computer.</p>

	<section class="content-box">
		<h2>What is <span id="ssh">SSH</span>?</h2>
		<p>SSH is a protocol that allows users to remotely and securely access systems. It is very commonly used in unix environments when on-site administration of the target server or machine cannot be accomplished.</p>

		<h2>Commands for a basic SSH connection</h2>
		<ul>
			<li>'ssh user@<span id="hostname">hostname</span>' - This allows you to connect to the remote server using your credentials</li>
			<li>'exit' - This allows you to close the SSH connection</li>
		</ul>

		<h2>Try it yourself!</h2>
		<p>Try connecting to RIT's banjo.rit.edu server using SSH. List the contents using the 'ls' command (you will learn more about this later), and then exit the session.</p>
		<p><b>REMEMBER: Never enter your real password on a practice terminal </b></p>
		<div class="terminal">
			<div class="screen" id="ssh-screen"></div>
			<form id="ssh-form">
				<span class="prompt" id="ssh-prompt"></span>
				<input class="entry" id="ssh-entry" autocomplete="off" placeholder="Enter commands here">
			</form>
			<script src="assets/scripts/sshTerminal.js"></script>
		</div>
	</section>

<?php include $path . 'assets/inc/ssh-quiz.php'; ?>
<?php include $path . 'assets/inc/footer.php'; ?>
