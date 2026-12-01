<?php
	$pageTitle = 'Apps & Tools';
	$activeNav = 'apps';
	$cssFile = 'content-page.css';
	$path = './';
	include $path . 'assets/inc/header.php';
?>

	<h1>Apps &amp; Tools</h1>
	<p id="page-subheader">There are many applications and tools that are essential when working with Unix-based operating systems. Whether you're remotely accessing another computer, transferring files between systems, or editing files directly through the terminal, understanding these tools is an important part of becoming comfortable with Unix. In this section, we’ll explore three commonly used tools: SSH, SFTP, and nano.</p>

	<section class="content-box">
		<h2>SSH (Secure Shell)</h2>
		<p>SSH is a protocol that allows users to remotely and securely access systems. It is very commonly used in unix environments when on-site administration of the target server or machine cannot be accomplished.</p>
		<h2>Commands for a basic SSH connection</h2>
		<ul>
			<li>'ssh user@hostname' - This allows you to connect to the remote server using your credentials</li>
			<li>'exit' - This allows you to close the SSH connection</li>
		</ul>
		<h2>Try it yourself!</h2>
		<p>Try connecting to RIT's banjo.rit.edu server using SSH. List the contents, and then exit the session.</p>
		<p><b>REMEMBER: Never enter your real password on a practice terminal </b></p>
		<div class="terminal">
			<div class="screen" id="ssh-screen"></div>
			<form id="ssh-form">
				<span class="prompt" id="ssh-prompt"></span>
				<input class="entry" id="ssh-entry" autocomplete="off" placeholder="Enter commands here">
			</form>
			<script src="assets/scripts/sshTerminal.js"></script>
		</div>
		<a href="<?= $path . 'apps-tools/ssh.php'?>">Learn More</a>
	</section>

	<section class="content-box">
		<h2>SFTP (Secure File Transfer Protocol)</h2>
		<p>SFTP is a protocol which allows users to upload, download, and manage files between two computers. This protocol is built on SSH, allowing the transfer of files to be secure.</p>
		<h2>Try it yourself!</h2>
		<p>Commands for Basic SFTP usage include connecting to a server, listing files, uploading, and downloading files.</p>
		<ul>
			<li>'sftp user@hostname' - Connect to the remote server using SFTP</li>
			<li>'ls' - List files in the current remote directory</li>
			<li>'lls' - List files in the current local directory</li>
			<li>'get remote-filename new-local-filename' - Download a file from the remote server into a new filename (optional)</li>
			<li>'put local-filename new-remote-filename' - Upload a file to the remote server into a new filename (optional)</li>
			<li>'exit' - Close the SFTP session</li>
		</ul>

		<p>Try connecting to RIT's banjo.rit.edu server using SFTP and list the contents of both the remote and local directories.</p>
		<p>Next, download the remote file using the same name. Then, upload your local file under the name new-remote-file.txt.</p>
		<p>Lastly, list the contents of the remote directory again to verify the changes and then exit the session</p>
		<p><b>REMEMBER: Never enter your real password on a practice terminal </b></p>
		<div class="terminal">
			<div class="screen" id="sftp-screen"></div>
			<form id="sftp-form">
				<span class="prompt" id="sftp-prompt"></span>
				<input class="entry" id="sftp-entry" autocomplete="off" placeholder="Enter commands here">
			</form>
			<script src="assets/scripts/sftpTerminal.js"></script>
		</div>
		<a href="<?= $path . 'apps-tools/sftp.php'?>">Learn More</a>
	</section>

	<section class="content-box">
		<h2>Nano</h2>
		<p>Nano is a terminal based text editor commonly available on unix systems. It provides a native way to create, view, and edit text files without needing a complex graphical user interface.</p>
		<a href="<?= $path . 'apps-tools/nano.php'?>">Learn More</a>
	</section>

	

<?php include $path . 'assets/inc/footer.php'; ?>
