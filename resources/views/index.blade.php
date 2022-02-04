<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
	<meta charset="UTF-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />

	<!-- Meta Accessibility {from https://metatags.io} -->
	<title>Freshcassava</title>
	<meta name="title" content="Freshcassava" />
	<meta name="description" content="Freshcassava" />

	<!-- Open Graph / Facebook -->
	<meta property="og:type" content="website" />
	<meta property="og:url" content="https://freshcassava.com/" />
	<meta property="og:title" content="Freshcassava" />
	<meta property="og:description" content="Freshcassava" />
	<meta property="og:image" content="{{ asset('storage/images/favicon/favicon-196x196.png') }}" />

	<!-- Twitter -->
	<meta property="twitter:card" content="summary_large_image" />
	<meta property="twitter:url" content="https://freshcassava.com/" />
	<meta property="twitter:title" content="Freshcassava" />
	<meta property="twitter:description" content="Freshcassava" />
	<meta property="twitter:image" content="{{ asset('storage/images/favicon/favicon-196x196.png') }}" />

	<!-- Favicon {from https://favicomatic.com} -->
	<link rel="apple-touch-icon-precomposed" sizes="57x57"
		href="{{ asset('storage/images/favicon/apple-touch-icon-57x57.png') }}" />
	<link rel="apple-touch-icon-precomposed" sizes="114x114"
		href="{{ asset('storage/images/favicon/apple-touch-icon-114x114.png') }}" />
	<link rel="apple-touch-icon-precomposed" sizes="72x72"
		href="{{ asset('storage/images/favicon/apple-touch-icon-72x72.png') }}" />
	<link rel="apple-touch-icon-precomposed" sizes="144x144"
		href="{{ asset('storage/images/favicon/apple-touch-icon-144x144.png') }}" />
	<link rel="apple-touch-icon-precomposed" sizes="60x60"
		href="{{ asset('storage/images/favicon/apple-touch-icon-60x60.png') }}" />
	<link rel="apple-touch-icon-precomposed" sizes="120x120"
		href="{{ asset('storage/images/favicon/apple-touch-icon-120x120.png') }}" />
	<link rel="apple-touch-icon-precomposed" sizes="76x76"
		href="{{ asset('storage/images/favicon/apple-touch-icon-76x76.png') }}" />
	<link rel="apple-touch-icon-precomposed" sizes="152x152"
		href="{{ asset('storage/images/favicon/apple-touch-icon-152x152.png') }}" />
	<link rel="icon" type="image/png" href="{{ asset('storage/images/favicon/favicon-196x196.png') }}" sizes="196x196" />
	<link rel="icon" type="image/png" href="{{ asset('storage/images/favicon/favicon-96x96.png') }}" sizes="96x96" />
	<link rel="icon" type="image/png" href="{{ asset('storage/images/favicon/favicon-32x32.png') }}" sizes="32x32" />
	<link rel="icon" type="image/png" href="{{ asset('storage/images/favicon/favicon-16x16.png') }}" sizes="16x16" />
	<link rel="icon" type="image/png" href="{{ asset('storage/images/favicon/favicon-128.png') }}" sizes="128x128" />
	<meta name="application-name" content="&nbsp;" />
	<meta name="msapplication-TileColor" content="#FFFFFF" />
	<meta name="msapplication-TileImage" content="{{ asset('storage/images/favicon/mstile-144x144.png') }}" />
	<meta name="msapplication-square70x70logo" content="{{ asset('storage/images/favicon/mstile-70x70.png') }}" />
	<meta name="msapplication-square150x150logo" content="{{ asset('storage/images/favicon/mstile-150x150.png') }}" />
	<meta name="msapplication-wide310x150logo" content="{{ asset('storage/images/favicon/mstile-310x150.png') }}" />
	<meta name="msapplication-square310x310logo" content="{{ asset('storage/images/favicon/mstile-310x310.png') }}" />

	<!-- Production | Tailwind CSS {from https://tailwindcss.com} -->
	<link rel="stylesheet" href="{{ asset('css/build.css') }}" />

	<!-- Fonts {from https://fonts.google.com}-->
	<link rel="preconnect" href="https://fonts.googleapis.com" />
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
	<link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;600;700&display=swap" rel="stylesheet" />

	<!-- SwiperJS {from https://swiperjs.com} -->
	<link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
	<script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
</head>

<body class="font-raleway font-normal text-primary">
	<!-- Navbar -->
	<div id="navbar"
		class="h-20 xl:h-24 mx-auto px-24 grid lg:grid-cols-4 2xl:grid-cols-3 justify-center items-center w-full filter backdrop-blur-lg bg-white/60 fixed z-10">
		<nav id="logo" class="flex justify-start lg:col-span-1 2xl:col-span-1">
			<a href="#home" class="nav-item text-lg">
				Fresh<span class="font-bold">cassava</span>
			</a>
		</nav>
		<nav id="page" class="flex justify-between lg:col-span-2 2xl:col-span-1">
			<a href="#home" class="nav-item">Home</a>
			<a href="#about" class="nav-item">About</a>
			<a href="#values" class="nav-item">Values</a>
			<a href="#products" class="nav-item">Products</a>
			<a href="#teams" class="nav-item">Teams</a>
		</nav>
		<nav id="contact" class="flex justify-end lg:col-span-1 2xl:col-span-1">
			<a href="#footer" class="nav-item">Contact</a>
		</nav>
	</div>
	<!-- end Navbar -->

	<!-- Main Content -->
	<main id="home"
		class="h-screen lg:p-24 xl:p-36 2xl:p-44 flex flex-col gap-14 items-center justify-center relative overflow-hidden"
		style="background-image: radial-gradient(#ffffff9a, #00000069)">
		<div
			class="filter grayscale contrast-75 absolute w-screen h-screen top-0 left-0 -z-10 opacity-90 bg-no-repeat bg-cover bg-center"
			style="background-image: url({{ asset('header-images/'.$header[0]->bg_img) }})"></div>
		{{-- <h1 class="text-7xl w-5/12 2xl:w-2/6 text-center font-semibold">
			Fresh From The Start
		</h1> --}}
		<h1 class="text-7xl w-5/12 text-center font-semibold">{{ $header[0]->text }}</h1>
		<a href="#footer" class="btn btn-primary">Contact Us</a>
	</main>
	<!-- end Main Content -->

	<!-- About Us -->
	<section id="about" class="lg:p-24 xl:p-36 2xl:p-44 grid grid-cols-3">
		<div class="col-span-1">
			<h1 class="text-5xl">About Us</h1>
		</div>
		<div class="col-span-2 flex flex-col gap-10">
			<p class="desc">
				{{ $about[0]->text }}
			</p>
			<div class="w-full h-80 bg-center bg-cover bg-no-repeat"
				style="background-image: url({{ asset('about-images/'.$about[0]->picture) }})"></div>
		</div>
	</section>
	<!-- end About Us -->

	<!-- Our Values -->
	<section id="values" class="lg:p-24 xl:p-36 2xl:p-44 flex flex-col gap-20 xl:gap-28">
		<h1 class="text-5xl">Our Core Values</h1>
		<div class="grid grid-cols-2 grid-rows-2 justify-between gap-x-24 gap-y-12">
			<div class="flex flex-col gap-8">
				<h2 class="number text-4xl font-semibold">01</h2>
				<div class="flex flex-col gap-4">
					<h3 class="text-3xl">{{ $value[0]->title }}</h3>
					<p class="desc text-sm">
						{{ $value[0]->text }}
					</p>
				</div>
			</div>
			<div class="flex flex-col gap-8">
				<h2 class="number text-4xl font-semibold">02</h2>
				<div class="flex flex-col gap-4">
					<h3 class="text-3xl">{{ $value[1]->title }}</h3>
					<p class="desc text-sm">
						{{ $value[1]->text }}
					</p>
				</div>
			</div>
			<div class="flex flex-col gap-8">
				<h2 class="number text-4xl font-semibold">03</h2>
				<div class="flex flex-col gap-4">
					<h3 class="text-3xl">{{ $value[2]->title }}</h3>
					<p class="desc text-sm">
						{{ $value[2]->text }}
					</p>
				</div>
			</div>
			<div class="flex flex-col gap-8">
				<h2 class="number text-4xl font-semibold">04</h2>
				<div class="flex flex-col gap-4">
					<h3 class="text-3xl">{{ $value[3]->title }}</h3>
					<p class="desc text-sm">
						{{ $value[3]->text }}
					</p>
				</div>
			</div>
		</div>
	</section>
	<!-- end Our Values -->

	<!-- Our Products -->
	<div id="products" class="lg:py-24 xl:py-36 2xl:py-44 flex flex-col gap-20 xl:gap-28 bg-[#F6F6F6]">
		<div class="lg:px-24 xl:px-36 2xl:px-44">
			<h1 class="text-5xl">Our Feature Products</h1>
		</div>
		<div>
			<!-- Slider main container -->
			<div class="swiper w-full lg:px-24 xl:px-36 2xl:px-44">
				<!-- Additional required wrapper -->
				<div class="swiper-wrapper w-full">
					<!-- Slides -->
					@foreach ($product as $item)
					<div class="swiper-slide flex flex-col gap-8 w-96 mx-10">
						<div class="bg-cover bg-no-repeat bg-center w-96 h-60"
							style="background-image: url({{ asset('product-images/'.$item->picture) }})"></div>
						<div class="flex flex-col gap-4">
							<h3 class="text-3xl">{{ $item->title }}</h3>
							<p class="desc text-sm">
								{{ $item->text }}
							</p>
							<button class="btnSeeDetails btn btn-secondary w-max">See Details</button>
						</div>
					</div>
					@endforeach
				</div>
				<!-- If we need navigation buttons -->
				<div class="swiper-button-prev text-primary" style="filter: drop-shadow(0 0 5px white)"></div>
				<div class="swiper-button-next text-primary" style="filter: drop-shadow(0 0 5px white)"></div>
			</div>
		</div>
	</div>
	<!-- end Our Products -->

	<!-- Our Teams -->
	<section id="teams" class="lg:p-24 xl:p-36 2xl:p-44 flex flex-col gap-20 xl:gap-28">
		<h1 class="text-5xl">Our Teams</h1>
		<div class="flex justify-evenly gap-24">
			<div class="flex flex-col gap-8 items-center">
				<div class="bg-cover bg-no-repeat bg-center w-40 h-40 rounded-full"
					style="background-image: url({{ asset('team-images/'.$team[0]->picture) }})"></div>
				<div class="flex flex-col gap-4 text-center">
					<h3 class="text-3xl w-full">{{ $team[0]->name }}</h3>
					<p class="desc text-sm w-full">
						{{ $team[0]->text }}
					</p>
				</div>
			</div>
			<div class="flex flex-col gap-8 items-center">
				<div class="bg-cover bg-no-repeat bg-center w-40 h-40 rounded-full"
					style="background-image: url({{ asset('team-images/'.$team[1]->picture) }})"></div>
				<div class="flex flex-col gap-4 text-center">
					<h3 class="text-3xl w-full">{{ $team[1]->name }}</h3>
					<p class="desc text-sm w-full">
						{{ $team[1]->text }}
					</p>
				</div>
			</div>
		</div>
	</section>
	<!-- end Our Teams -->

	<!-- Footer -->
	<footer id="footer" class="w-full h-96 flex flex-col gap-12 items-center justify-center bg-[#3C4F51]">
		<a href="#home" class="text-4xl text-center leading-none text-[#FAFAFA]">
			Fresh <br /><span class="font-bold">cassava</span>
		</a>
		<p class="text-[#FAFAFA]">{{ $footer[0]->address }}</p>
		<div class="flex gap-10 h-6">
			<a href="{{ $footer[0]->fb }}">
				<img src="{{ asset('storage/images/icon/fb-icon.svg') }}" alt="Facebook icon" class="h-6 w-6" />
			</a>
			<a href="{{ $footer[0]->ig }}">
				<img src="{{ asset('storage/images/icon/ig-icon.svg') }}" alt="Facebook icon" class="h-6 w-6" />
			</a>
			<a href="{{ $footer[0]->lk }}">
				<img src="{{ asset('storage/images/icon/lin-icon.svg') }}" alt="Facebook icon" class="h-6 w-6" />
			</a>
			<a href="{{ $footer[0]->wa }}">
				<img src="{{ asset('storage/images/icon/wa-icon.svg') }}" alt="Facebook icon" class="h-6 w-6" />
			</a>
		</div>
	</footer>
	<footer class="flex items-center justify-center py-2 text-xs bg-[#303E40] text-[#FAFAFA]/60">
	© 2022 Freshcassava	 | ADNS
	</footer>
	<!-- end Footer -->

	<!-- Modal -->
	<!-- This example requires Tailwind CSS v2.0+ -->
	<div class="modalProduct hidden z-50 inset-0 overflow-y-auto opacity-0" aria-labelledby="modal-products" role="dialog"
		aria-modal="true">
		<div class="flex items-end justify-center min-h-screen text-center sm:block">
			<div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
			<span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
			<div
				class="modalContent inline-block align-bottom w-min bg-white text-left overflow-hidden shadow-xl transform transition-all sm:align-middle p-8">
				<div class="flex flex-col w-min gap-8">
					<div class="bg-cover bg-no-repeat bg-center w-96 h-60"
						style="background-image: url({{ asset('storage/images/bed.jpg') }})">
					</div>
					<div class="flex flex-col gap-4">
						<h3 class="text-3xl">Mattress</h3>
						<p class="desc text-xl font-semibold">
							$29.99
						</p>
						<p class="desc text-sm">
							Nibh sociis cursus turpis nec sapien pretium phasellus et.
							Faucibus senectus eu lectus sed risus proin imperdiet.
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end Modal -->

	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

	<script>
		const buttonSeeDetails = $('.btnSeeDetails');
		const modal = $('.modalProduct');

		buttonSeeDetails.each((i, btn) => {
			$(btn).on('click', () => {
				modal.removeClass('opacity-0 hidden');
				modal.addClass('opacity-100 fixed');
			});
		})

		$(document).mouseup(function (e) {
			const modalContent = $('.modalContent');

			// if the target of the click isn't the container nor a descendant of the container
			if (!modalContent.is(e.target) && modalContent.has(e.target).length === 0) {
				modal.addClass('opacity-0 hidden');
				modal.removeClass('opacity-100 fixed');
			}
		});

	</script>

	<!-- Swiper module -->
	<script type="module">
		import Swiper from "https://unpkg.com/swiper@7/swiper-bundle.esm.browser.min.js";

		const swiper = new Swiper(".swiper", {
			slidesPerView: "auto",
			navigation: {
				nextEl: ".swiper-button-next",
				prevEl: ".swiper-button-prev",
			},
			autoplay: {
				delay: 5000,
			},
		});
	</script>
</body>

</html>