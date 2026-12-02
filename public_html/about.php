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
				<img src="https://placecats.com/300/300" alt="Headshot of Tigersay team member">
			</div>
			<span>Graphic Designer</span>
			<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Nihil, est. Unde sunt esse consectetur non cupiditate dolorum quos qui quia earum ut quis reprehenderit perspiciatis, adipisci ex laudantium, deleniti magnam.</p>
		</section>

		<section class="team-member">
			<div class="member-header">
				<h2>Jack!</h2>
				<img src="https://placecats.com/300/300" alt="Headshot of Tigersay team member">
			</div>
			<span>Interaction Designer</span>
			<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Nihil, est. Unde sunt esse consectetur non cupiditate dolorum quos qui quia earum ut quis reprehenderit perspiciatis, adipisci ex laudantium, deleniti magnam.</p>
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
