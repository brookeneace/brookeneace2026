<?php include 'header.php'; ?>

<header>
	
	<div class="intro">
		<div class="top">Brooke Neace</div>
	
		<div class="bottom extra-margin-top">
		<p><b>Hello, I’m a multidisciplinary designer and strategic product leader.</b></p>
		
		<p>I have 10+ years of experience driving growth and scaling products in e-commerce, telecommunications, and food service industries.</p>
		<br/>
		<img src="img/avatar.png" alt="Brooke Neace photo" class="avatar"/>	
	</div>
		
	</div>
	<div class="intro-title">
		<h1>Great design doesn't happen in isolation. It happens when people, data, and technology come together to solve complex problems. I enjoy connecting those dots, bringing teams together around a shared vision and creating experiences that serve the bigger picture.</h1>
	</div>
	
	
	
</header>


<section class="left-aligned">
	
	<div class="row-left">
		<div class="date">2026</div>
		<div class="description">
			<p>Product design</p>
			<h1>My 2026, wrapped</h1>
			<button>
				View in figma slides <img src="img/external-link.svg" class="button-icon"/>
			</button>
		</div>
	</div>
	
	<div class="row-right">
		<img
	  	src="img/2026wrapped.png"
	 	alt="Preview of my 2026 wrapped experience"
		>
	</div>
</section>


<section class="right-aligned">
	<div class="row-left">
		<img
	  	src="img/att-security-preview2.png"
	  	alt="Preview of the AT&T safety and security product experience">
	</div>
	<div class="row-right">
		<div class="date">2024-Present</div>
		<div class="description">
			<p>Product design</p>
			<h1>AT&T safety and security product evolution</h1>
			<button
				class="project-drawer-trigger"
				data-drawer="drawer-att-security"
				aria-controls="drawer-att-security"
				aria-expanded="false">
				View project
			</button>
		</div>
	</div>
</section>


<section class="left-aligned">
	
	<div class="row-left">
		<div class="date">2022-2024</div>
		<div class="description">
			<p>Product design</p>
			<h1>Kroger pricing systems design</h1>
			<button
				class="project-drawer-trigger"
				data-drawer="drawer-kroger-pricing"
				aria-controls="drawer-kroger-pricing"
				aria-expanded="false">
				View project
			</button>
		</div>
	</div>
	
	<div class="row-right">
		<img
	  	src="img/kroger-pricing-preview.png"
	 	alt="Preview of the Kroger pricing systems design experience"
		>
	</div>
</section>


<section class="right-aligned">
	<div class="row-left">
		<img
	  	src="img/kroger-pricingpersonas-preview.png"
	  	alt="Preview of the Kroger ad, display, and offers automation product experience"
		>
	</div>
	<div class="row-right">
		<div class="date">2022-2024</div>
		<div class="description">
			<p>Product design</p>
			<h1>Pricing personas</h1>
			<button
				class="project-drawer-trigger"
				data-drawer="drawer-kroger-pricingpersonas"
				aria-controls="drawer-kroger-pricingpersonas"
				aria-expanded="false">
				View project
			</button>
		</div>
	</div>
</section>

<div class="project-drawer-overlay" aria-hidden="true"></div>

<?php include 'includes/case-studies/att-security.php'; ?>
<?php include 'includes/case-studies/kroger-pricing.php'; ?>
<?php include 'includes/case-studies/kroger-pricingpersonas.php'; ?>

 <?php include 'footer.php'; ?>
