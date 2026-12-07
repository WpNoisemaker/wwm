<?php
/**
 * Our professional wedding services, each with a photo. WhatsApp CTAs throughout; counselling has
 * its own booking page. The photos can be swapped in HQ (services.image.*).
 */
$wa = 'https://wa.me/+2349078987201';
$services = [
	['cars', 'Car hire', 'Wedding car hire', 'photos/listing-g-class.jpg', 'A wedding car waiting on the street',
	 'Bridal cars, convoy vehicles and guest transfers arranged for you in Abuja and surrounding areas. We work with vetted operators and handle the booking so you do not have to.',
	 ['Bridal car with chauffeur', 'Convoy and groom\'s transport', 'Guest shuttle and transfers', 'Airport pickups and drop-offs', 'Flexible hourly or day rates']],
	['travel', 'Honeymoon & travel', 'Honeymoon planning', 'photos/listing-zanzibar.jpg', 'A palm-lined beach for a honeymoon',
	 'From the Maldives to Santorini, Dubai to Cape Verde, we put together the full package: flights, hotels, visas and activities, all in one itinerary. Tell us where you want to go and what you want to do when you get there.',
	 ['Flights and hotels', 'Visa support', 'Excursion planning', 'Anniversary travel too']],
	['stays', 'Shortlets & vacation homes', 'Shortlets and vacation homes', 'photos/listing-villa.jpg', 'A furnished villa with a pool',
	 'Fully furnished apartments and vacation homes for the couple, bridal party and guests who have come a long way. We source verified properties, handle the booking and make sure everything is ready on arrival.',
	 ['Abuja, Lagos and other cities', 'Verified and photographed properties', 'Flexible short-stay bookings', 'Group and family homes']],
	['home', 'Home organisation', 'Professional home organisation', 'photos/listing-studio.jpg', 'A neatly organised bedroom',
	 'Moving into a new home together is exciting and overwhelming. Our team comes in before you do and sets up every room: kitchen, bedroom, storage and living areas, so you walk in to a home that is already working.',
	 ['Full home setup and organisation', 'Kitchen and pantry arrangement', 'Wardrobe and storage systems', 'Personalised to how you live']],
];
$counselPic = timg('services.image.counselling', 'photos/couple-dance.jpg');
?>
<section class="hero hero--plain wrap">
	<div class="hero__head">
		<h1>Wedding services</h1>
		<p class="lede">We handle the parts of a wedding that need more than a website: cars, travel, accommodation, home preparation and professional counsel. Everything is arranged personally through our team.</p>
	</div>
</section>

<section class="sec wrap" aria-label="What we offer">
	<div class="mosaic feat feat--5 reveal">
		<a class="tile tile--w2" href="#cars"><?= icon('map') ?><span class="v">Car hire</span><span class="k">Wedding convoys, bridal cars and guest transportation in Abuja and beyond.</span></a>
		<a class="tile tile--w2" href="#travel"><?= icon('globe') ?><span class="v">Honeymoon &amp; travel</span><span class="k">Tailored honeymoon packages and flight booking for Nigerian couples travelling anywhere in the world.</span></a>
		<a class="tile tile--w2" href="#stays"><?= icon('home') ?><span class="v">Shortlets &amp; vacation homes</span><span class="k">Fully furnished shortlets and vacation homes for the couple, bridal party and out-of-town guests.</span></a>
		<a class="tile tile--w2" href="#home"><?= icon('star') ?><span class="v">Professional home organisation</span><span class="k">Full setup and organisation of your new home before you move in. Shelves, storage and every room sorted.</span></a>
		<a class="tile tile--w2" href="#counselling"><?= icon('heart') ?><span class="v">Marriage counselling &amp; therapy</span><span class="k">Talk to a certified counsellor or therapist, by the hour and as privately as you need.</span></a>
	</div>
</section>

<?php foreach ($services as $n => [$id, $eyebrow, $heading, $pic, $alt, $text, $points]): ?>
<section class="sec sec--svc wrap" id="<?= e($id) ?>">
	<div class="split svc<?= $n % 2 ? ' split--rev' : '' ?>">
		<div class="sec-head sec-head--side reveal">
			<span class="eyebrow"><?= e($eyebrow) ?></span>
			<h2><?= e($heading) ?></h2>
			<p><?= e($text) ?></p>
			<ul class="service-list">
				<?php foreach ($points as $pt): ?><li><?= icon('check') ?> <?= e($pt) ?></li><?php endforeach; ?>
			</ul>
			<a class="pill" href="<?= e($wa) ?>" target="_blank" rel="noopener noreferrer">Talk to us on WhatsApp <?= icon('arrow') ?></a>
		</div>
		<div class="svc__pic reveal"><?= sq(timg('services.image.' . $id, $pic), $alt, 'sq--wide') ?></div>
	</div>
</section>
<?php endforeach; ?>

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

<section class="sec wrap" id="counselling">
	<div class="glass finale reveal<?= $counselPic !== '' ? ' finale--pic' : '' ?>"<?= $counselPic !== '' ? ' style="--finale:url(\'' . e(img_url($counselPic)) . '\')"' : '' ?>>
		<span class="eyebrow">Marriage counselling &amp; therapy</span>
		<h2>Counselling and therapy</h2>
		<p>Our certified counsellors and therapists offer private sessions for couples and individuals, by the hour and on your terms. Book directly on the counselling page.</p>
		<div class="hero__ctas">
			<a class="pill" href="<?= e(App::url('/counselling')) ?>">Meet our counsellors <?= icon('arrow') ?></a>
		</div>
	</div>
</section>
