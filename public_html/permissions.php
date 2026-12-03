<?php
	$pageTitle = 'Permissions';
	$activeNav = 'permissions';
	$cssFile = 'content-page.css';
	$hasQuiz = true;
	$path = './';
	include $path . 'assets/inc/header.php';
?>

	<h1>Permissions</h1>
	<p id="page-subheader">What a site may ask of your device — and what happens when you say yes.</p>

	 <section class="content-box">
		<h2>Understanding Unix <span id="permissions">Permissions</span></h2>
		<p>In Unix systems, permissions determine who can access files and directories and what actions they are allowed to perform. 
			Every file and directory has permissions assigned to its <span id="owner-group-other">owner, a group, and other users</span> on the system. 
			These permissions help protect files from unauthorized access, modification, or deletion. Permissions are especially important on shared systems where multiple users may have access to the same files and directories.
		</p>
		<p>
			Permissions are divided into three main categories: read, write, and execute. 
			Read permissions allow a user to view the contents of a file or directory, write permissions allow a user to modify a file or directory, and execute permissions allow a user to run a file as a program or script. 
			For directories, these permissions affect the ability to view contents, create or remove files, and access the directory.
		</p>
		<h3><span id="permission-types">Permission Types</span></h3>
		<ul>
			<li><span id="r"><code>r</code></span> - Read permission. Allows a user to read the contents of a file or list the contents of a directory.</li>
			<li><span id="w"><code>w</code></span> - Write permission. Allows a user to modify a file or create, remove, and modify entries within a directory.</li>
			<li><span id="x"><code>x</code></span> - Execute permission. Allows a user to run a file or access files and directories within a directory when permitted.</li>
		</ul>
	</section>

	<section class="content-box">
		<h2>Viewing Permissions</h2>
		<p>
			Use the <code id="ls-l">ls -l</code> command to display a detailed listing of files and directories, including their permissions. The first column displays the permissions assigned to the owner, group, and other users.
		</p>

		<div class="code-section">
			<pre><code><span class="shell-prompt">user@tigersay:~$</span> <span class="shell-command">ls -l</span>
<span class="shell-output">-rwxr-xr-- 1 user group 1024 Nov 10 12:00 my-script.sh
drwxr-xr-x 2 user group 4096 Nov 10 12:00 documents</span></code></pre>
		</div>

		<p>
			In the example above, <code>my-script.sh</code> is a file with read, write, and execute permissions for its owner, read and execute permissions for its group, and read permissions for other users. The <code>documents</code> directory has read, write, and execute permissions for its owner, and read and execute permissions for its group and other users.
		</p>
	</section>

	<section class="content-box">
		<h2>Permission Formatting &amp; <span id="octal-notation">Octal Representation</span></h2>
		<p>
			Unix permissions are displayed as a string of ten characters. 
			The first character identifies the file type, while the remaining nine characters represent permissions for the owner, group, and other users. 
			Each group of three characters represents read, write, and execute permissions in that order.
		</p>
		<p>
			Permissions can also be represented using octal numbers. 
			Each permission has a numerical value: read is 4, write is 2, and execute is 1. 
			Adding these values together produces a number between 0 and 7 for each permission group. 
			These numbers can be used with the <code>chmod</code> command to modify file permissions.
		</p>
	</section>
	<section class="content-box">
		<h2>Changing Permissions with <span id="chmod">chmod</span></h2>
		<p>
			The <code>chmod</code> command is used to change file or directory permissions. 
			Permissions can be modified using either octal notation or symbolic notation.
		</p>
		<ul>
			<li><code>chmod 755 my-script.sh</code> - Gives the owner read, write, and execute permissions, while giving the group and other users read and execute permissions.</li>
			<li><code>chmod 644 my-file.txt</code> - Gives the owner read and write permissions, while giving the group and other users read permissions.</li>
			<li><code>chmod +x my-script.sh</code> - Adds execute permission to the file without changing its existing read or write permissions.</li>
		</ul>
		<p>
			Understanding permission formatting and octal values makes it easier to manage files, control access, and use commands like <code>chmod</code> safely. 
			These permissions are commonly used when working with scripts, shared directories, and system files.
		</p>
	</section>
	<section class="content-box">
		<h2>Try each permission change in this terminal.</h2>
		<!-- Turn these steps into an ordered list -->
		<ol>
			<li>List the files and their permissions using <code>ls -l</code>.</li>
			<li>Use chmod to change my-script.sh giving the owner read, write, and execute permissions, and the group and other users read and execute permissions.</li>
			<li>Use chmod to add the <b>write</b> permission to my-file.txt without changing its existing read or write permissions.</li>
			<li>List the files and their permissions again using <code>ls -l</code> to verify the changes.</li>
		</ol>
		<div class="terminal">
			<div class="screen" id="perms-screen"></div>
			<form id="perms-form">
				<span class="prompt" id="perms-prompt"></span>
				<input class="entry" id="perms-entry" autocomplete="off" placeholder="Enter commands here">
			</form>
			<script src="assets/scripts/permissionsTerminal.js"></script>
		</div>
	</section>
	<!-- Page content goes here. Each page sets $pageTitle and $activeNav above. -->

<?php include $path . 'assets/inc/permissions-quiz.php'; ?>
<?php include $path . 'assets/inc/footer.php'; ?>
