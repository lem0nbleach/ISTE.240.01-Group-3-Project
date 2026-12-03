<?php
	$pageTitle = 'Glossary';
	$activeNav = 'glossary';
	$cssFile = 'glossary.css';
	$path = './';
	include $path . 'assets/inc/header.php';
?>

	<h1>Glossary</h1>
	<div class="glossary-layout">

		<!-- Each "glossary-section" groups terms by the page where they are explained. -->
		<!-- The section heading links to that page, and each term links to the specific anchor on it. -->
		<!-- To add a term, copy an <li> and point its <a> at "page.php#anchor", then add that id on the page. -->

		<section class="glossary-section">
			<a href="<?= $path ?>index.php">
				<h2>Home Page</h2>
			</a>
			<ul class="glossary-list">
				<li>
					<a href="<?= $path ?>index.php#unix">Unix</a>
					<p>A family of operating systems descended from the original AT&amp;T and Bell Labs system. Linux, macOS, and BSD are common modern examples.</p>
				</li>
				<li>
					<a href="<?= $path ?>index.php#unix-philosophy">Unix philosophy</a>
					<p>The design approach where each program does one small job well and programs communicate through a standard interface, keeping the system maintainable and easy to replace piece by piece.</p>
				</li>
				<li>
					<a href="<?= $path ?>index.php#command-line">Command line (CLI)</a>
					<p>A text-based interface for running programs by typing commands. Unix relies on it heavily for its robustness, short development time, and lightweight feel.</p>
				</li>
			</ul>
		</section>

		<section class="glossary-section">
			<a href="<?= $path ?>ssh.php">
				<h2>SSH</h2>
			</a>
			<ul class="glossary-list">
				<li>
					<a href="<?= $path ?>ssh.php#ssh">SSH (Secure Shell)</a>
					<p>A protocol for securely logging into a remote system and running commands on it. It is how you usually reach a shared server such as a school machine.</p>
				</li>
				<li>
					<a href="<?= $path ?>ssh.php#hostname">Hostname</a>
					<p>The address used to reach a machine, such as <code>banjo.rit.edu</code>. In an SSH command it follows the <code>user@</code> part.</p>
				</li>
			</ul>
		</section>

		<section class="glossary-section">
			<a href="<?= $path ?>basics.php">
				<h2>Basics</h2>
			</a>
			<ul class="glossary-list">
				<li>
					<a href="<?= $path ?>basics.php#root-directory">Root directory</a>
					<p>The top of the Unix file hierarchy, written as <code>/</code>. Every other path descends from it.</p>
				</li>
				<li>
					<a href="<?= $path ?>basics.php#absolute-path">Absolute path</a>
					<p>A full path that starts from the root directory, such as <code>/home/user/documents/file.txt</code>. It points to the same place no matter where you currently are.</p>
				</li>
				<li>
					<a href="<?= $path ?>basics.php#relative-path">Relative path</a>
					<p>A path interpreted from your current directory, such as <code>documents/file.txt</code>. It means different things depending on where you are.</p>
				</li>
				<li>
					<a href="<?= $path ?>basics.php#parent-directory"><code>..</code> / <code>.</code></a>
					<p>Special directory entries: <code>..</code> refers to the parent directory, while <code>.</code> refers to the current directory.</p>
				</li>
				<li>
					<a href="<?= $path ?>basics.php#ls"><code>ls</code></a>
					<p>Lists the contents of a directory.</p>
				</li>
				<li>
					<a href="<?= $path ?>basics.php#cd"><code>cd</code></a>
					<p>Changes your current working directory.</p>
				</li>
				<li>
					<a href="<?= $path ?>basics.php#pwd"><code>pwd</code></a>
					<p>Prints the full path of your current working directory.</p>
				</li>
				<li>
					<a href="<?= $path ?>basics.php#mkdir"><code>mkdir</code> / <code>rmdir</code></a>
					<p>Create a new directory (<code>mkdir</code>) or remove an empty one (<code>rmdir</code>).</p>
				</li>
			</ul>
		</section>

		<section class="glossary-section">
			<a href="<?= $path ?>permissions.php">
				<h2>Permissions</h2>
			</a>
			<ul class="glossary-list">
				<li>
					<a href="<?= $path ?>permissions.php#permissions">Permissions</a>
					<p>The rules that control who can read, write, or execute a file or directory, and who owns it.</p>
				</li>
				<li>
					<a href="<?= $path ?>permissions.php#owner-group-other">Owner / group / other</a>
					<p>The three audiences a permission applies to: the file's owner, the group it belongs to, and everyone else on the system.</p>
				</li>
				<li>
					<a href="<?= $path ?>permissions.php#permission-types">Read / write / execute (<code>r</code>/<code>w</code>/<code>x</code>)</a>
					<p>The three permission types: <code>r</code> lets you view, <code>w</code> lets you modify, and <code>x</code> lets you run a file or enter a directory.</p>
				</li>
				<li>
					<a href="<?= $path ?>permissions.php#ls-l"><code>ls -l</code></a>
					<p>Lists files in a detailed long format, including each file's permissions, owner, group, and size.</p>
				</li>
				<li>
					<a href="<?= $path ?>permissions.php#octal-notation">Octal notation</a>
					<p>A numeric way to express permissions, where read is 4, write is 2, and execute is 1. The values are added per audience to give a digit from 0 to 7.</p>
				</li>
				<li>
					<a href="<?= $path ?>permissions.php#chmod"><code>chmod</code></a>
					<p>The command used to change a file's or directory's permissions, using either octal or symbolic notation.</p>
				</li>
			</ul>
		</section>

		<section class="glossary-section">
			<a href="<?= $path ?>apps-tools.php">
				<h2>Apps &amp; Tools</h2>
			</a>
			<ul class="glossary-list">
				<li>
					<a href="<?= $path ?>apps-tools.php#sftp">SFTP</a>
					<p>Secure File Transfer Protocol: a way to upload, download, and manage files between computers. It is built on SSH, so transfers are secure.</p>
				</li>
				<li>
					<a href="<?= $path ?>apps-tools.php#nano">nano</a>
					<p>A simple text editor that runs inside the terminal, handy for creating or editing files without a graphical interface.</p>
				</li>


				
			</ul>

			
		</section>
		<section class="glossary-section">
			<a>
				<h2>Commands & Notation</h2>
			</a>
				<ul class="glossary-list">
					<p>
						⚠ - be careful! this command could do some damage to your computer if you don't know how to use it.
					</p>
					<li>
						<a href="#ls" rel="noopener">ls</a>
						<p>Lists directory contents: all files and directories in the current directory
							<br><br>
						<strong>ls -a </strong>  lists all files (including hidden files)
						<br>
						<strong>ls -l</strong> can be used to include extra information on files
						</p>
					</li>

					<li>
						<a href="#cd" rel="noopener">cd</a>
						<p>Change directory. <br> Use cd <directory> to move to a different directory.</p>
					</li>

					<li>
						<a href="#cp" rel="noopener">cp</a>
						<p>Copy a file or directory to another file/directory</p>
					</li>

					<li>
						<a href="#pwd" rel="noopener">pwd</a>
						<p>Print working directory.
							<br>
							Displays the full path of the current directory.</p>
					</li>
					<li>
						<a href="#mkdir" rel="noopener">mkdir</a>
						<p>Use `mkdir <directory>` to create a new directory with the specified name.</p>
					</li>

					<li>
						<a href="#rmdir" rel="noopener">⚠ rmdir</a>
						<p> Removes a specified empty directory. 
						<br>
						Use `rmdir <directory>` to delete the specified empty directory.
						</p>
					</li>

					<li>
						<a href="#rm" rel="noopener">⚠ rm</a>
						<p>Removes a specified file. </p>
					</li>

					<li>
						<a href="#man" rel="noopener">man</a>
						<p>Short for manual -- <strong>used with other commands to pull up an overview on how the command works </strong> (this kind of “help” page is called documentation)
						<br>
						(ex. man mkdir)
						</p>
					</li>
					<li>
						<a href="#touch" rel="noopener">touch</a>
						<p> Used to change file timestamps or create a new file.</p>
					</li>
					<li>
						<a href="#move" rel="noopener">move</a>
						<p>Moves files to different directories.
							(ex. move <current directory> <intended directory>)
						</p>
					</li>
					<li>
						<a href="#." rel="noopener">.</a>
						<p>References the current directory <br> Note: cd . does nothing.</p>
					</li>
					<li>
						<a href="#.." rel="noopener">..</a>
						<p>References the parent directory</p>
					</li>
					<li>
						<a href="#~" rel="noopener">~</a>
						<p>References the home directory <br> cd ~ will return you to your home directory </p>
					</li>
					<li>
						<a href="#*" rel="noopener">*</a>
						<p>Matches sequences of characters</p>
					</li>
					<li>
						<a href="#?" rel="noopener">?</a>
						<p>Matches single characters</p>
					</li>
					<p>Both * and ? are often used as search functions, as they can quickly pull up specific files.</p>
				</ul>
		</section>
		<section class="glossary-section">
			<a>
				<h2>SSH Commands</h2>
			</a>
			
			<ul class="glossary-list">
					<li>
						<a href="#hostname" rel="noopener">ssh user@hostname</a>
						<p>This allows you to connect to the remote server using your credentials.</p>
					</li>
					<li>
						<a href="#exit" rel="noopener">exit</a>
						<p>This allows you to close the SSH connection.</p>
					</li>
					<li>
						<a href="#lls" rel="noopener">lls</a>
						<p>List files in the current local directory.</p>
					</li>
					<li>
						<a href="#get-remote" rel="noopener">get remote-filename new-local-filename</a>
						<p>Will download a file from the remote server into a new filename.</p>
					</li>
					<li>
						<a href="#put-local" rel="noopener">put local-filename new-remote-filename</a>
						<p>Uploads a file to the remote server into a new filename.</p>
					</li>
					<li>
						<a href="#exit" rel="noopener">exit</a>
						<p>Closes the SFTP session.</p>
					</li>
		</section>
		<section class="glossary-section">
			<a>
				<h2>Permission Terms</h2>
			</a>
			
			<ul class="glossary-list">
					<li>
						<a href="#r" rel="noopener">r</a>
						<p><strong>Read permission.</strong> Allows a user to read the contents of a file or list the contents of a directory.</p>
					</li>
					<li>
						<a href="#w" rel="noopener">w</a>
						<p> <strong>Write permission.</strong> Allows a user to modify a file or create, remove, and modify entries within a directory.</p>
					</li>
					<li>
						<a href="#x" rel="noopener">x</a>
						<p><strong>Execute permission.</strong> Allows a user to run a file or access files and directories within a directory when permitted.</p>
					</li>
		</section>
	</div>
<?php include $path . 'assets/inc/footer.php'; ?>
