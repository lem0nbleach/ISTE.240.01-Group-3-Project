<?php
	$pageTitle = 'Apps & Tools';
	$activeNav = 'apps';
	$cssFile = 'content-page.css';
	$hasQuiz = true;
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
	</section>

	<section class="content-box">
		<h2><span id="nano">Nano</span></h2>
		<p>Nano is a terminal based text editor commonly available on Unix systems. It lets you create, view, and edit plain text files, such as notes, scripts, and configuration files. Because it runs inside the terminal, you can also use it to edit files on a remote computer during an SSH session.</p>

		<h3>Opening and editing a file</h3>
		<p>Run <code>nano notes.txt</code> to open a file in your current directory. If the file does not exist, Nano opens an empty buffer and creates the file when you save. Use the arrow keys to move the cursor, type to insert text, and use <code>Backspace</code> to remove characters. Press <code>Enter</code> to start a new line.</p>

		<h3>Useful shortcuts</h3>
		<p>The shortcuts at the bottom of Nano use <code>^</code> to mean the <code>Ctrl</code> key. For example, <code>^O</code> means hold <code>Ctrl</code> and press the letter <code>O</code>.</p>
		<ul>
			<li><code>Ctrl + G</code> &mdash; Open the help screen.</li>
			<li><code>Ctrl + O</code> &mdash; Save the file, then press <code>Enter</code> to confirm the filename.</li>
			<li><code>Ctrl + W</code> &mdash; Search for text by typing a word or phrase and pressing <code>Enter</code>.</li>
			<li><code>Ctrl + K</code> &mdash; Cut the current line when no text is selected.</li>
			<li><code>Ctrl + U</code> &mdash; Paste text from Nano's cut buffer.</li>
			<li><code>Ctrl + X</code> &mdash; Exit Nano and return to the shell.</li>
		</ul>
		<p>If you exit with unsaved changes, Nano asks whether to save them. Press <code>Y</code>, then <code>Enter</code> to confirm the filename, or <code>N</code> to discard the changes. Press <code>Ctrl + C</code> at the prompt to cancel and keep editing.</p>

		<h3>Try it yourself!</h3>
		<p>Practice in your own terminal, in a directory where you can save files.</p>
		<ol>
			<li>Run <code>nano nano-practice.txt</code> and type a few lines of text.</li>
			<li>Use the arrow keys to move back and change a word.</li>
			<li>Press <code>Ctrl + O</code>, then <code>Enter</code>, to save.</li>
			<li>Press <code>Ctrl + X</code> to exit, then run <code>cat nano-practice.txt</code> to check your saved work.</li>
		</ol>
	</section>

	
<?php include $path . 'assets/inc/apps-tools-quiz.php'; ?>
<?php include $path . 'assets/inc/footer.php'; ?>
