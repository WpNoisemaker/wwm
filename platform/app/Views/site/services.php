<?php
/**
 * Our professional wedding services. WhatsApp CTAs throughout; counselling has its own booking page.
 */
$wa = 'https://wa.me/+2349078987201';
?>
<section class="hero hero--plain wrap">
	<div class="hero__head">
		<h1>Wedding services</h1>
		<p class="lede">We handle the parts of a wedding that need more than a website: cars, travel, accommodation, home preparation and professional counsel. Everything is arranged personally through our team.</p>
	</div>
</section>

<section class="sec wrap">
	<div class="sec-head reveal">
		<span class="eyebrow">What we offer</span>
		<h2>Our services</h2>
	</div>
	<div class="mosaic feat reveal">
		<a class="tile tile--w2" href="<?= e(App::url('/services#cars')) ?>"><?= icon('car') ?><span class="v">Car hire</span><span class="k">Wedding convoys, bridal cars and guest transportation in Abuja and beyond.</span></a>
		<a class="tile tile--w2" href="<?= e(App::url('/services#travel')) ?>"><?= icon('globe') ?><span class="v">Honeymoon &amp; travel</span><span class="k">Tailored honeymoon packages and flight booking for Nigerian couples travelling anywhere in the world.</span></a>
		<a class="tile tile--w2" href="<?= e(App::url('/services#stays')) ?>"><?= icon('home') ?><span class="v">Shortlets &amp; vacation homes</span><span class="k">Fully furnished shortlets and vacation homes for the couple, bridal party and out-of-town guests.</span></a>
		<a class="tile tile--w2" href="<?= e(App::url('/services#home')) ?>"><?= icon('star') ?><span class="v">Professional home organisation</span><span class="k">Full setup and organisation of your new home before you move in. Shelves, storage and every room sorted.</span></a>
		<a class="tile tile--w2" href="<?= e(App::url('/counselling')) ?>"><?= icon('heart') ?><span class="v">Marriage counselling &amp; therapy</span><span class="k">Talk to a certified counsellor or therapist, by the hour and as privately as you need.</span></a>
	</div>
</section>

<section class="sec wrap" id="cars">
	<div class="split split--list">
		<div class="sec-head sec-head--side reveal">
			<span class="eyebrow">Car hire</span>
			<h2>Wedding car hire</h2>
			<p>Bridal cars, convoy vehicles and guest transfers arranged for you in Abuja and surrounding areas. We work with vetted operators and handle the booking so you do not have to.</p>
			<a class="pill" href="<?= e($wa) ?>" target="_blank" rel="noopener noreferrer">Talk to us on WhatsApp <?= icon('arrow') ?></a>
		</div>
		<div class="glass glass--plain sec-side reveal">
			<ul class="service-list">
				<li><?= icon('check') ?> Bridal car with chauffeur</li>
				<li><?= icon('check') ?> Convoy and groom's transport</li>
				<li><?= icon('check') ?> Guest shuttle and transfers</li>
				<li><?= icon('check') ?> Airport pickups and drop-offs</li>
				<li><?= icon('check') ?> Flexible hourly or day rates</li>
			</ul>
		</div>
	</div>
</section>

<section class="sec wrap" id="travel">
	<div class="split split--list split--rev">
		<div class="sec-head sec-head--side reveal">
			<span class="eyebrow">Honeymoon &amp; travel</span>
			<h2>Honeymoon planning</h2>
			<p>From the Maldives to Santorini, Dubai to Cape Verde, we put together the full package: flights, hotels, visas and activities, all in one itinerary. Tell us where you want to go and what you want to do when you get there.</p>
			<a class="pill" href="<?= e($wa) ?>" target="_blank" rel="noopener noreferrer">Talk to us on WhatsApp <?= icon('arrow') ?></a>
		</div>
		<div class="glass glass--plain sec-side reveal">
			<ul class="service-list">
				<li><?= icon('check') ?> Flights and hotels</li>
				<li><?= icon('check') ?> Visa support</li>
				<li><?= icon('check') ?> Excursion planning</li>
				<li><?= icon('check') ?> Anniversary travel too</li>
			</ul>
		</div>
	</div>
</section>

<section class="sec wrap" id="stays">
	<div class="split split--list">
		<div class="sec-head sec-head--side reveal">
			<span class="eyebrow">Shortlets &amp; vacation homes</span>
			<h2>Shortlets and vacation homes</h2>
			<p>Fully furnished apartments and vacation homes for the couple, bridal party and guests who have come a long way. We source verified properties, handle the booking and make sure everything is ready on arrival.</p>
			<a class="pill" href="<?= e($wa) ?>" target="_blank" rel="noopener noreferrer">Talk to us on WhatsApp <?= icon('arrow') ?></a>
		</div>
		<div class="glass glass--plain sec-side reveal">
			<ul class="service-list">
				<li><?= icon('check') ?> Abuja, Lagos and other cities</li>
				<li><?= icon('check') ?> Verified and photographed properties</li>
				<li><?= icon('check') ?> Flexible short-stay bookings</li>
				<li><?= icon('check') ?> Group and family homes</li>
			</ul>
		</div>
	</div>
</section>

<section class="sec wrap" id="home-org">
	<div class="split split--list split--rev">
		<div class="sec-head sec-head--side reveal">
			<span class="eyebrow">Home organisation</span>
			<h2>Professional home organisation</h2>
			<p>Moving into a new home together is exciting and overwhelming. Our team comes in before you do and sets up every room: kitchen, bedroom, storage and living areas, so you walk in to a home that is already working.</p>
			<a class="pill" href="<?= e($wa) ?>" target="_blank" rel="noopener noreferrer">Talk to us on WhatsApp <?= icon('arrow') ?></a>
		</div>
		<div class="glass glass--plain sec-side reveal">
			<ul class="service-list">
				<li><?= icon('check') ?> Full home setup and organisation</li>
				<li><?= icon('check') ?> Kitchen and pantry arrangement</li>
				<li><?= icon('check') ?> Wardrobe and storage systems</li>
				<li><?= icon('check') ?> Personalised to how you live</li>
			</ul>
		</div>
	</div>
</section>

<section class="sec wrap">
	<div class="sec-head reveal">
		<span class="eyebrow">Our partners</span>
		<h2>Trusted partners</h2>
		<p>We work alongside a network of specialists to deliver each service.</p>
	</div>
	<div class="partners-sec reveal">
		<div class="partner-reel" aria-label="Our partners">
			<?php foreach ([
				['abujacarhire', 'Car hire'],
				['Viasky', 'Honeymoon & Travel'],
				['IX-Projects', 'Shortlets & Vacation Homes'],
				['OrganizedbySheedah', 'Home Organisation'],
			] as [$name, $desc]): ?>
			<div class="partner-pill glass glass--plain">
				<span class="partner-pill__name"><?= e($name) ?></span>
				<span class="partner-pill__desc"><?= e($desc) ?></span>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="sec wrap">
	<div class="sec-head reveal">
		<span class="eyebrow">Marriage counselling &amp; therapy</span>
		<h2>Counselling and therapy</h2>
		<p>Our certified counsellors and therapists offer private sessions for couples and individuals, by the hour and on your terms. Book directly on the counselling page.</p>
	</div>
	<div class="form-actions reveal">
		<a class="pill" href="<?= e(App::url('/counselling')) ?>">See counsellors and therapists <?= icon('arrow') ?></a>
	</div>
</section>
