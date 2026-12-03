<?php
	$pageTitle = 'Basics';
	$activeNav = 'basics';
	$cssFile = 'content-page.css';
	$hasQuiz = true;
	$path = './';
	include $path . 'assets/inc/header.php';
?>

	<h1>Basics</h1>
	<section class="content-box">
		<h2>File Structure</h2>
		<p>In Unix systems, the file structure is hierarchical, starting from the <span id="root-directory">root directory</span> denoted by
			`/`. All files and directories stem from this root. Common directories include, `/etc` for
			configuration files, `/home` for user home directories, and `/var` for variable data.
		</p>
		<p>
			Files and directories can be referenced using either absolute or relative paths. An
			<span id="absolute-path">absolute path</span>
			specifies the full path from the root directory, such as `/home/user/documents/file.txt`. A
			<span id="relative-path">relative path</span> specifies the location relative to the current working directory. If you were working in '/home/user',
			you could just use `documents/file.txt` to refer to a txt file in the 'documents' directory. If you wanted
			to access a file in the parent directory, you could use `../file.txt`, where <span id="parent-directory">..</span> points to the parent directory.
		</p>
		<h3>Important Directory Commands</h3>
		<ul>
			<li><span id="ls">`ls`</span> - List directory contents. Lists all files and directories in the current directory.</li>
			<li><span id="cd">`cd`</span> - Change directory. Use `cd &lt;directory&gt;` to move to a different directory.</li>
			<li><span id="pwd">`pwd`</span> - Print working directory. Displays the full path of the current directory.</li>
			<li><span id="mkdir">`mkdir`</span> - Create a new directory. Use `mkdir &lt;directory&gt;` to create a new directory with the specified name.</li>
			<li><span id="rmdir">`rmdir`</span> - Remove an empty directory. Use `rmdir &lt;directory&gt;` to delete the specified empty directory.</li>
		</ul>
	</section>
	<section class="content-box">
		<h2>Try out some commands in this terminal!</h2>
		<p>You are located in somewhere in the home directory Your goals are to: </p> 
		<ol>
			<li>Find out where you are.</li>
			<li>Navigate to the parent directory.</li>
			<li>List directories.</li>
			<li>Change directory to the music folder.</li>
			<li>Create a new 'albums' directory inside the music folder.</li>
			<li>List its contents to see your new directory.</li>
		</ol>

		<!-- This is what a terminal looks like in a html file -->
		<div class="terminal">
			<div class="screen" id="files-screen"></div>
			<form id="files-form">
				<span class="prompt" id="files-prompt"></span>
				<input class="entry" id="files-entry" autocomplete="off" placeholder="Enter commands here">
			</form>
			<script src="assets/scripts/basicsTerminal.js"></script>
		</div>
	</section>
	<section class="content-box">
		<h2>File Manipulation</h2>
		<p>Just like any graphical system, in unix, you can create move and copy files using
			concise commands and your newly acquired knowledge of the file structure.
		</p>
		<h3>Learn these 3 important file manipulation commands:</h3>
		<ul>
			<li><span id="touch">`touch`</span> - Create a new empty file. Use `touch &lt;filename&gt;` to create a new file with the specified name.</li>
			<li><span id="mv">`mv`</span> - Move or rename a file. Use `mv &lt;source&gt; &lt;destination&gt;` to move or rename a file.</li>
			<li><span id="cp">`cp`</span> - Copy a file. Use `cp &lt;source&gt; &lt;destination&gt;` to create a copy of a file.</li>
		</ul>
		
	</section>
	<section class="content-box">
		<h2>Try these new commands in this terminal!</h2>
		<p>Your goals are to:</p>
		<ol>
			<li>Create a new file named 'newfile.txt'.</li>
			<li>List the contents of the current directory to see 'newfile.txt' and 'moveme.txt'.</li>
			<li>Copy 'newfile.txt' to the documents directory.</li>
			<li>Move 'moveme.txt' to the documents directory.</li>
			<li>Navigate to the documents directory.</li>
			<li>List the contents of the documents directory to see the new files.</li>
		</ol>
		<div class="terminal">
			<div class="screen" id="touch-screen"></div>
			<form id="touch-form">
				<span class="prompt" id="touch-prompt"></span>
				<input class="entry" id="touch-entry" autocomplete="off" placeholder="Enter commands here">
			</form>
			<script src="assets/scripts/touchTerminal.js"></script>
		</div>
	</section>
	<!-- Page content goes here. Each page sets $pageTitle and $activeNav above. -->

<?php include $path . 'assets/inc/basics-quiz.php'; ?>
<?php include $path . 'assets/inc/footer.php'; ?>
