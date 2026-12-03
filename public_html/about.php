<?php
	$pageTitle = 'About The Team';
	$activeNav = 'about';
	$cssFile = 'about.css';
	$path = './';
	include $path . 'assets/inc/header.php';
?>

	<h1>About The Team</h1>

	<!-- WHEN WE GET ACTUAL PICTURES, WE CAN CHANGE THE IMG SRC TO THE ACTUAL HEADSHOTS -->
	<div class="team-grid">

		<section class="team-member">
			<div class="member-header">
				<h2>Merlin!</h2>
				<img src="./assets/images/team_photos/merlin_hooray.jpeg" alt="a VERY distorted picture of Merlin with a pointed wizard hat">
			</div>
			<span>Team Leader</span>
			<p>Design Doc Warrior & Computer User for 2 Years Total! I learned a whole lot working on this project :-)</p>
		</section>

		<section class="team-member">
			<div class="member-header">
				<h2>Mia!</h2>
				<img src="./assets/images/team_photos/mia_clownin_around.jpg" alt="Mia with white and blue clown face paint with two sticks in their mouth, imitating a walrus.">
			</div>
			<span>Graphic Designer</span>
			<p>Made the wireframes and visual designs for the website, had a hard time implementing the actual CSS, but my goated team members helped me out! I was chronically confused the whole time and really appreciate everyone's help! </p>
		</section>

		<section class="team-member">
			<div class="member-header">
				<h2>Jack!</h2>
				<img src="./assets/images/team_photos/pumpkin-jack.jpeg" alt="Jack winking with pumpkin on his head">
			</div>
			<span>Interaction Designer</span>
			<p>Wildly expanded what previously limited javascript knowledge I had with the creation of the lesson terminals. Wrote content for all the lessons and did some of the css styling for the site as well. </p>
		</section>

		<section class="team-member">
			<div class="member-header">
				<h2>Fay!</h2>
				<img src="./assets/images/team_photos/triple-glasses.jpg" alt="Fay wearing three glasses">
			</div>
			<span>Information Architect</span>
			<p>Proud creater of the hero; Commited Git manager; Unofficial documentation maintainer; Partial content writer; MIA Professional.</p>
			<p>"Join the Cycling Club y'all"</p>
		</section>

		<section class="team-member">
			<div class="member-header">
				<h2>Vincent!</h2>
				<img src="./assets/images/team_photos/vincent-chud.jpg" alt="Vincent as a chud">
			</div>
			<span>Content Creator / Strategist</span>
			<p>I love coding so much and making websites and web and mobile two. I helped develop the main content pages and writing php. I wrote a lot of the content initially, but it was refactored later.</p>
		</section>

		<section class="team-member">
			<div class="member-header">
				<h2>Tigersay!</h2>
				<img src="./assets/images/team_photos/tigersayheadshot.jpeg" alt="a headshot of our mascot">
			</div>
			<span>Our Mascot!</span>
			<p>Friend of cowsay & here to help you learn UNIX!</p>
		</section>

	</div>
<?php include $path . 'assets/inc/footer.php'; ?>
