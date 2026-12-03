<?php
	$pageTitle = 'Glossary';
	$activeNav = 'glossary';
	$cssFile = 'glossary.css';
	$path = './';
	include $path . 'assets/inc/header.php';
?>

	<h1>Glossary</h1>
	<div class="glossary-layout">

		<!-- Each "glossary-section" groups terms by general category for quick reference. -->
		<!-- Each term links to a specific anchor on the page in the main content of the site. -->
		<!-- To add a term, copy an <li> and point its <a> at "page.php#anchor", then add that id on the page. -->

		<!-- NOTE: Currently the glossary isn't finished because there was a merge conflict caused by an accidental branch.-->
		<!-- I've attached the definitions that would've been here before Fay made more content. -->
		<!-- I've also rephrased the documentation above this one to be what I intend to do with the content here! -->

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

				<li>
					<a href="ID GOES HERE" rel="noopener">Word</a>
					<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Officia natus quidem saepe optio veniam aut! Suscipit nesciunt quae minima. Esse minima ducimus cupiditate nam possimus ex cum natus consectetur voluptatibus.</p>
				</li>

				<li>
					<a href="ID GOES HERE" rel="noopener">Word</a>
					<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Officia natus quidem saepe optio veniam aut! Suscipit nesciunt quae minima. Esse minima ducimus cupiditate nam possimus ex cum natus consectetur voluptatibus.</p>
				</li>

				<li>
					<a href="ID GOES HERE" rel="noopener">Word</a>
					<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Officia natus quidem saepe optio veniam aut! Suscipit nesciunt quae minima. Esse minima ducimus cupiditate nam possimus ex cum natus consectetur voluptatibus.</p>
				</li>


				
			</ul>

			
		</section>
		<section class="glossary-section">
			<a>
				<h2>Commands & Notation</h2>
			</a>
				<ul class="glossary-list">
					<p>
						<em>⚠</em> - be careful! this command could do some damage to your computer if you don't know how to use it.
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
						<a href="#rmdir" rel="noopener"><em>⚠</em> rmdir</a>
						<p> Removes a specified empty directory. 
						<br>
						Use `rmdir <directory>` to delete the specified empty directory.
						</p>
					</li>

					<li>
						<a href="#rm" rel="noopener"><em>⚠</em> rm</a>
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

		</section>
		<section class="glossary-section">
			<a>
				<h2>Commands & Notation</h2>
			</a>
				<ul class="glossary-list">
					<p>
						<em>⚠</em> - be careful! this command could do some damage to your computer if you don't know how to use it.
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
						<a href="#rmdir" rel="noopener"><em>⚠</em> rmdir</a>
						<p> Removes a specified empty directory. 
						<br>
						Use `rmdir <directory>` to delete the specified empty directory.
						</p>
					</li>

					<li>
						<a href="#rm" rel="noopener"><em>⚠</em> rm</a>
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

		<section class="glossary-section">
			<a>
				<h2>General Terms</h2>
			</a>
			
			<ul class="glossary-list">
				
				<li>
					<!-- make sure to provide the ID for the word you are trying to reach using a path. /index.php#id-for-word-here -->
					<!-- the word must be wrapped in an <a> tag with an href of the id. ex <a href="#target-word">word</a> -->
					<a href="#operating-system" rel="noopener">Operating System</a>
					<p>(often abbreviated to OS) <strong> Essentially the group of instructions that interact with the hardware (which are the physical components) of the computer and makes it work.</strong> The instructions that make your computer function as it does are called software and the "core" software that makes the computer work is the operating system. The UNIX operating system specifically consists of three parts: the kernel, shell, and programs.</p>
				</li>

				<li>
					<a href="#shell" rel="noopener">The shell</a>
					<p><strong>allows a user to communicate with the operating system's kernel.</strong> <br><br> UNIX's shell is a command-line interface (CLI)! Other shells also have a graphical user interface (GUI). CLI programs are the simple text input terminal, while GUI programs are an interactive visual representation of the computer. GUIs are harder on a computer to process and create in real time, but they're the "drag & drop" accessible interface many people are used to using.</p>
				</li>

				<li>
					<a href="#kernel" rel="noopener">The kernel</a>
					<p>the part of the operating system that communicates with and handles the hardware of the computer. It controls what time is spent on programs, as well as memory use and file storage.</p>
				</li>

				<li>
				<a href="#files" rel="noopener">Files</a>
					<p> the structures that UNIX organizes data and programs into.</p>
				</li>

				<li>
					<a href="#directories" rel="noopener">Directories</a>
					<p><strong>often called "folders", essentially containers for files.</strong>
					There are some specific terms used to refer to them and some simply exist as a part of the system hierarchy:
					<br><br>
					- <strong>root directory:</strong> represented by "/", is the directory at the very "top" of the filesystem. 
					<br>
					- <strong>subdirectory:</strong> a directory contained within another directory
					<br>
					- <strong>parent directory:</strong> a term used to refer to a directory that contains other directories
					<br>
					- <strong>child directory:</strong> the directory contained in the parent directory
					<br>
					- <strong>home directory:</strong> “/home” - used to store personal data for a user. When you log into another computer running UNIX (a UNIX host), it's the working directory that UNIX sets for the user who has logged in. 
					</p>
				</li>

				<li>
					<a href="#text-editor" rel="noopener">Text editor</a>
					<p>software used to edit plain text. <br><br>
					Source code (typically shortened to "code" or "source") is text, so any text editor can be used to edit code. Vim, Notepad, and Nano are a few popular examples.</p>
				</li>

				<li>
					<a href="#absolute-path" rel="noopener">Absolute path</a>
					<p>specifies the full path from the root directory. ex. "/home/user/documents/file.txt"</p>
				</li>

				<li>
					<a href="#relative-path" rel="noopener">Relative path</a>
					<p>specifies the location relative to the current working directory. <br><br>If you were working in '/home/user', you could just use `documents/file.txt` to refer to a txt file in the 'documents' directory. If you wanted to access a file in the parent directory, you could use `../file.txt`, where `..` points to the parent directory.</p>
				</li>


				
			</ul>

			
		</section>
		<section class="glossary-section">
			<a>
				<h2>Commands & Notation</h2>
			</a>
				<ul class="glossary-list">
					<p>
						<em>⚠</em> - be careful! this command could do some damage to your computer if you don't know how to use it.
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
						<a href="#rmdir" rel="noopener"><em>⚠</em> rmdir</a>
						<p> Removes a specified empty directory. 
						<br>
						Use `rmdir <directory>` to delete the specified empty directory.
						</p>
					</li>

					<li>
						<a href="#rm" rel="noopener"><em>⚠</em> rm</a>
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
