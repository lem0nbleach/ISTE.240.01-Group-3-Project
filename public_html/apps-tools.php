<?php
	$pageTitle = 'Apps & Tools';
	$activeNav = 'apps';
	$cssFile = 'content-page.css';
	$hasQuiz = false;
	$path = './';
	$courseComplete = true;
	include $path . 'assets/inc/header.php';
?>

	<h1>Apps &amp; Tools</h1>
	<p id="page-subheader">There are many applications and tools that are essential when working with Unix-based operating systems. Whether you're remotely accessing another computer, transferring files between systems, or editing files directly through the terminal, understanding these tools is an important part of becoming comfortable with Unix. In this section, we’ll explore two commonly used tools: SFTP and nano. To connect to a server, see the SSH section.</p>

	<section class="content-box">
		<h2><span id="sftp">SFTP</span> (Secure File Transfer Protocol)</h2>
		<p>SFTP is a protocol which allows users to upload, download, and manage files between two computers. This protocol is built on SSH, allowing the transfer of files to be secure.</p>
	</section>
	<section class="content-box">
		<h2>Learn the commands!</h2>
		<p>Commands for Basic SFTP usage include connecting to a server, listing files, uploading, and downloading files.</p>
		<ul>
			<li>'sftp user@hostname' - Connect to the remote server using SFTP</li>
			<li>'ls' - List files in the current remote directory</li>
			<li>'lls' - List files in the current local directory</li>
			<li>'get remote-filename new-local-filename' - Download a file from the remote server into a new filename (optional)</li>
			<li>'put local-filename new-remote-filename' - Upload a file to the remote server into a new filename (optional)</li>
			<li>'exit' - Close the SFTP session</li>
		</ul>
	</section>
	<section class="content-box">
		<h2>Try it yourself!</h2>
		<ol>
			<li>Connect to the remote server using 'sftp user@hostname'</li>
			<li>List files in the remote directory</li>
			<li>List files in the local directory</li>
			<li>Download the 'remote-file.txt' file from the remote server under the same name</li>
			<li>Upload the 'local-file.txt' file to the remote server with the name 'new-remote-file.txt'</li>
			<li>List all the files again on the remote server and then the local server</li>
			<li>Close the SFTP session using 'exit'</li>
		</ol>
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
		<h2><span id="nano">Nano</span></h2>
		<p>Nano is a terminal based text editor commonly available on unix systems. It provides a native way to create, view, and edit text files without needing a complex graphical user interface.</p>
		<a href="<?= $path . 'apps-tools/nano.php'?>">Learn More</a>
	</section>

	
<?php include $path . 'assets/inc/apps-tools-quiz.php'; ?>
<?php include $path . 'assets/inc/footer.php'; ?>
