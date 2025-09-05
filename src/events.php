<!DOCTYPE html>
<html lang="en-US">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>We</title>
<link rel="stylesheet" href="http://localhost/graceunderpressure/wp-content/plugins/jetpack/css/jetpack.css" />
<link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Merriweather+Sans:300,400,700|PT+Serif:400,400italic,700&#038;subset=latin" />
<link rel="stylesheet" href="https://cdn.rawgit.com/twbs/bootstrap/v4-dev/dist/css/bootstrap.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
<link rel="stylesheet" href="http://localhost/enlightenment/wp-content/themes/enlightenment/core/css/flexslider.css" />
<link rel="stylesheet" href="style.css" />
<link rel="stylesheet" href="http://localhost/enlightenment/wp-includes/js/mediaelement/mediaelementplayer.min.css" />
<link rel="stylesheet" href="http://localhost/enlightenment/wp-includes/js/mediaelement/wp-mediaelement.css" />
</head>

<body class="archive post-type-archive post-type-archive-tribe_events">
<div id="page" class="hfeed site">
	<a class="skip-link screen-reader-text sr-only sr-only-focusable" href="#content">Skip to content</a>
	
	<header id="masthead" class="site-header navbar navbar-light bg-faded navbar-fixed-top" role="banner">
		<div class="container">
			<div class="site-branding">
				<button class="menu-toggle navbar-toggler pull-right hidden-sm-up" type="button" data-toggle="collapse" data-target="#site-navigation">
					<span class="screen-reader-text sr-only">Primary Menu</span>
					&#9776;
				</button>
				
				<a class="navbar-brand" href="./" rel="home">We</a>
				
				<span class="site-description">It's about us!</span>
			</div><!-- .site-branding -->
			
			<form role="search" method="get" id="searchform" class="search-form" action="">
				<div class="input-group">
					<input class="form-control" type="text" value="" placeholder="Type and press enter to search &#8230;" name="s" id="s">
					
					<span class="input-group-btn">
						<button class="btn btn-secondary" type="submit" id="searchsubmit"><i class="fa fa-search"></i><span class="sr-only">Search</span></button>
					</span>
				</div>
			</form>
			
			<nav id="social-navigation" class="social-navigation" role="navigation">
				<ul class="menu nav pull-left">
					<li class="menu-item nav-item"><a class="nav-link" href="https://facebook.com/">Facebook</a></li>
					<li class="menu-item nav-item"><a class="nav-link" href="https://twitter.com/">Twitter</a></li>
					<li class="menu-item nav-item"><a class="nav-link" href="https://instagram.com/">Instagram</a></li>
					<li class="menu-item nav-item"><a class="nav-link" href="https://soundcloud.com/">Soundcloud</a></li>
					<li class="menu-item nav-item"><a class="nav-link" href="https://vimeo.com/">Vimeo</a></li>
					<li class="menu-item nav-item"><a class="nav-link" href="https://last.fm/">Last FM</a></li>
					<li class="menu-item nav-item"><a class="nav-link" href="https://spotify.com/">Spotify</a></li>
				</ul>
			</nav>
			
			<nav class="header-account-login">
				<ul class="menu nav pull-right">
					<li class="dropdown">
						<a class="dropdown-toggle" href="#">
							<img class="avatar" src="https://s3.amazonaws.com/uifaces/faces/twitter/geeftvorm/73.jpg" />
							Erika Geeftvorm</a>
					</li>
				</ul>
			</nav>
			
			<nav id="secondary-navigation" class="secondary-navigation" role="navigation">
				<ul class="menu nav pull-right">
					<li class="menu-item nav-item"><a class="nav-link" href="#"><i class="fa fa-users"></i></a></li>
					<li class="menu-item nav-item"><a class="nav-link" href="#"><i class="fa fa-comments-o"></i></a></li>
					<li class="menu-item nav-item"><a class="nav-link" href="#"><i class="fa fa-globe"></i></a></li>
					<li class="menu-item nav-item"><a class="nav-link" href="#"><i class="fa fa-ellipsis-h"></i></a></li>
				</ul>
			</nav>
		</div>
	</header><!-- #masthead -->
	
	<div id="content" class="site-content">
	
		<div id="primary" class="content-area">
			<main id="main" class="site-main tribe-events-list" role="main">
			
				<header class="page-header">
					<div class="background-parallax-container">
						<div class="background-parallax" style="background-image: url(http://newenvisionfilmsme.leadersme.com/wp-content/uploads/2015/03/candid-event-photography.jpg);"></div>
					</div>
					
					<div class="container">
						<h1 class="page-title tribe-events-page-title">Upcoming Events</h1>
						
						<div class="tribe-bar-filters">
							<div class="tribe-bar-filters-inner tribe-clearfix">
								<div class="tribe-bar-date-filter">
									<div id="tribe-bar-dates">
										<label class="label-tribe-bar-date" for="tribe-bar-date">Events From</label>
										<input type="text" name="tribe-bar-date" style="position: relative;" id="tribe-bar-date" value="" placeholder="Date">
									</div>
								</div>
								
								<div class="tribe-bar-search-filter">
									<label class="label-tribe-bar-search" for="tribe-bar-search">Search</label>
									<input type="text" name="tribe-bar-search" id="tribe-bar-search" value="" placeholder="Search">
								</div>
								
								<div class="tribe-bar-geoloc-filter">
									<label class="label-tribe-bar-geoloc" for="tribe-bar-geoloc">Near</label>
									<input type="hidden" name="tribe-bar-geoloc-lat" id="tribe-bar-geoloc-lat" value="">
									<input type="hidden" name="tribe-bar-geoloc-lng" id="tribe-bar-geoloc-lng" value="">
									<input type="text" name="tribe-bar-geoloc" id="tribe-bar-geoloc" value="" placeholder="Location">
									<div id="tribe-geo-options" style="display: none;"><div id="tribe-geo-links"></div></div>
								</div>
								
								<div class="tribe-bar-submit">
									<input class="tribe-events-button tribe-no-param" type="submit" name="submit-bar" value="Find Events">
								</div><!-- .tribe-bar-submit -->
							</div><!-- .tribe-bar-filters-inner -->
						</div>
						
						<nav id="blog-navigation" class="blog-navigation" role="navigation">
							<ul class="menu nav">
								<li class="menu-item nav-item current-menu-item active dropdown">
									<a class="nav-link dropdown-toggle" href="#">Day</a>
								</li>
								<li class="menu-item nav-item dropdown">
									<a class="nav-link dropdown-toggle" href="#">Event Category</a>
								</li>
								<li class="menu-item nav-item dropdown">
									<a class="nav-link dropdown-toggle" href="#">Organizers</a>
								</li>
								<li class="menu-item nav-item dropdown">
									<a class="nav-link dropdown-toggle" href="#">Tags</a>
								</li>
								<li class="menu-item nav-item dropdown">
									<a class="nav-link dropdown-toggle" href="#">Time</a>
								</li>
								<li class="menu-item nav-item dropdown">
									<a class="nav-link dropdown-toggle" href="#">Venues</a>
								</li>
							</ul>
						</nav><!-- #blog-navigation -->
					</div>
				</header>
				
				<div class="container">
					<div class="row">
						<div class="col-lg-9 tribe-events-loop vcalendar">
							<span class="tribe-events-list-separator-month"><span>October 2015</span></span>
							
							<article class="hentry vevent type-tribe_events">
								<header class="entry-header">
									<figure class="entry-media tribe-events-event-image">
										<img class="wp-post-image" src="https://pbs.twimg.com/profile_images/588380457387106304/ueAdtBjU.png" />
									</figure>
									
									<h2 class="entry-title tribe-events-list-event-title"><a href="#">WordCamp NYC</a></h2>
									
									<aside class="entry-meta tribe-events-event-meta vcard">
										<span class="entry-date posted-on time-details">
											<a href="#">
												<time class="date-start dtstart published" datetime="2014-11-18T17:40:13+00:00">
													<span class="month"><strong>Oct</strong>ober</span> <span class="day">30</span>
												</time>
												
												<time class="date-end dtend updated" datetime="2014-11-19T07:17:37+00:00">
													<span class="month"><strong>Nov</strong>ember</span> <span class="day">1</span>
												</time>
											</a>
										</span>
										
										<span class="entry-location location tribe-events-venue-details">
											<span class="author fn org"><a href="#">New York Marriott at the Brooklyn Bridge</a></span>
											
											<address class="tribe-events-address"><span class="adr">
												<span class="street-address">333 Adams Street</span>
													<br>
													<span class="locality">New York</span><span class="delimiter">,</span>
													<abbr class="region tribe-events-abbr" title="New York">NY</abbr>
													<span class="postal-code">11201</span>
													<span class="country-name">United States</span>
												</span>
											</address>
										</span>
									</aside>
								</header>
								
								<div class="entry-summary tribe-events-list-event-description tribe-events-content description">
									<p>It’s official, folks. Get ready for WordCamp New York City! This year, we’re back at the New York Marriott at the Brooklyn Bridge in downtown Brooklyn. Last year’s attendees can attest to the quality of the space. We are really excited to be back in this venue. Be the first to know when tickets go on sale by subscribing to email updates and following us on Twitter at @WordCampNYC, on Facebook or Google+. We’ll keep you posted on all the details over &#8230;</p>
								</div>
								
								<footer class="entry-footer">
									<aside class="entry-utility">
										<span class="entry-likes"><a href="#"><i class="fa fa-heart-o"></i> 332</a></span>
										<span class="entry-comments"><a href="#"><i class="fa fa-comment-o"></i> 54</a></span>
										
										<div class="sharedaddy sd-sharing-enabled"><div class="robots-nocontent sd-block sd-social sd-social-icon sd-sharing"><h3 class="sd-title">Share it with your friends</h3><div class="sd-content"><ul><li class="share-facebook"><a rel="nofollow" data-shared="sharing-facebook-24" class="share-facebook sd-button share-icon no-text" href="http://srv.local/graceunderpressure/2015/06/a-farewell-to-arms/?share=facebook&amp;nb=1" target="_blank" title="Share on Facebook"><span><span class="share-count">11</span></span><span class="sharing-screen-reader-text">Share on Facebook (Opens in new window)</span></a></li><li class="share-twitter"><a rel="nofollow" data-shared="sharing-twitter-24" class="share-twitter sd-button share-icon no-text" href="http://srv.local/graceunderpressure/2015/06/a-farewell-to-arms/?share=twitter&amp;nb=1" target="_blank" title="Click to share on Twitter"><span><span class="share-count">13</span></span><span class="sharing-screen-reader-text">Click to share on Twitter (Opens in new window)</span></a></li><li class="share-pinterest"><a rel="nofollow" data-shared="sharing-pinterest-24" class="share-pinterest sd-button share-icon no-text" href="http://srv.local/graceunderpressure/2015/06/a-farewell-to-arms/?share=pinterest&amp;nb=1" target="_blank" title="Click to share on Pinterest"><span><span class="share-count">5</span></span><span class="sharing-screen-reader-text">Click to share on Pinterest (Opens in new window)</span></a></li><li class="share-tumblr"><a rel="nofollow" data-shared="" class="share-tumblr sd-button share-icon no-text" href="http://srv.local/graceunderpressure/2015/06/a-farewell-to-arms/?share=tumblr&amp;nb=1" target="_blank" title="Click to share on Tumblr"><span></span><span class="sharing-screen-reader-text">Click to share on Tumblr (Opens in new window)</span></a></li><li class="share-google-plus-1"><a rel="nofollow" data-shared="sharing-google-24" class="share-google-plus-1 sd-button share-icon no-text" href="http://srv.local/graceunderpressure/2015/06/a-farewell-to-arms/?share=google-plus-1&amp;nb=1" target="_blank" title="Click to share on Google+"><span></span><span class="sharing-screen-reader-text">Click to share on Google+ (Opens in new window)</span></a></li><li class="share-end"></li></ul></div></div></div>
									</aside>
								</footer>
							</article>
							
							<span class="tribe-events-list-separator-month"><span>November 2015</span></span>
							
							<article class="hentry vevent type-tribe_events">
								<header class="entry-header">
									<figure class="entry-media tribe-events-event-image">
										<img class="wp-post-image" src="http://www.globalnerdy.com/wordpress/wp-content/uploads/2011/01/coffee-and-code-at-cloud.jpg" />
									</figure>
									
									<h2 class="entry-title tribe-events-list-event-title"><a href="#">Toronto Coffee &amp; Code</a></h2>
									
									<aside class="entry-meta tribe-events-event-meta vcard">
										<span class="entry-date posted-on time-details">
											<a href="#">
												<time class="date-start dtstart published" datetime="2014-11-18T17:40:13+00:00">
													<span class="month"><strong>Nov</strong>ember</span> <span class="day">1</span>
												</time>
												
												<time class="date-end dtend updated" datetime="2014-11-19T07:17:37+00:00">
													<span class="month"><strong>Nov</strong>ember</span> <span class="day">1</span>
												</time>
											</a>
										</span>
										
										<span class="entry-location location tribe-events-venue-details">
											<span class="author fn org"><a href="#">The Green Grind</a></span>
											
											<address class="tribe-events-address"><span class="adr">
												<span class="street-address">567 College Street</span>
													<br>
													<span class="locality">Toronto</span><span class="delimiter">,</span>
													<abbr class="region tribe-events-abbr" title="New York">Ontario</abbr>
													<span class="country-name">Canada</span>
												</span>
											</address>
										</span>
									</aside>
								</header>
								
								<div class="entry-summary tribe-events-list-event-description tribe-events-content description">
									<p>Veterans of the group know what’s-what. However, if you’re new, follow these simple rules: 1) Show up at ANY time between 10 AM and 3 PM and for ANY length of time. No pressure to have to arrive at a specific time or stay until the end. If you’re a keener, you can even show up earlier and stay later; it’s totally up to you! 2) Bring a project! It can be a game, a website, or a learning resource &#8230;</p>
								</div>
								
								<footer class="entry-footer">
									<aside class="entry-utility">
										<span class="entry-likes"><a href="#"><i class="fa fa-heart-o"></i> 332</a></span>
										<span class="entry-comments"><a href="#"><i class="fa fa-comment-o"></i> 54</a></span>
										
										<div class="sharedaddy sd-sharing-enabled"><div class="robots-nocontent sd-block sd-social sd-social-icon sd-sharing"><h3 class="sd-title">Share it with your friends</h3><div class="sd-content"><ul><li class="share-facebook"><a rel="nofollow" data-shared="sharing-facebook-24" class="share-facebook sd-button share-icon no-text" href="http://srv.local/graceunderpressure/2015/06/a-farewell-to-arms/?share=facebook&amp;nb=1" target="_blank" title="Share on Facebook"><span><span class="share-count">11</span></span><span class="sharing-screen-reader-text">Share on Facebook (Opens in new window)</span></a></li><li class="share-twitter"><a rel="nofollow" data-shared="sharing-twitter-24" class="share-twitter sd-button share-icon no-text" href="http://srv.local/graceunderpressure/2015/06/a-farewell-to-arms/?share=twitter&amp;nb=1" target="_blank" title="Click to share on Twitter"><span><span class="share-count">13</span></span><span class="sharing-screen-reader-text">Click to share on Twitter (Opens in new window)</span></a></li><li class="share-pinterest"><a rel="nofollow" data-shared="sharing-pinterest-24" class="share-pinterest sd-button share-icon no-text" href="http://srv.local/graceunderpressure/2015/06/a-farewell-to-arms/?share=pinterest&amp;nb=1" target="_blank" title="Click to share on Pinterest"><span><span class="share-count">5</span></span><span class="sharing-screen-reader-text">Click to share on Pinterest (Opens in new window)</span></a></li><li class="share-tumblr"><a rel="nofollow" data-shared="" class="share-tumblr sd-button share-icon no-text" href="http://srv.local/graceunderpressure/2015/06/a-farewell-to-arms/?share=tumblr&amp;nb=1" target="_blank" title="Click to share on Tumblr"><span></span><span class="sharing-screen-reader-text">Click to share on Tumblr (Opens in new window)</span></a></li><li class="share-google-plus-1"><a rel="nofollow" data-shared="sharing-google-24" class="share-google-plus-1 sd-button share-icon no-text" href="http://srv.local/graceunderpressure/2015/06/a-farewell-to-arms/?share=google-plus-1&amp;nb=1" target="_blank" title="Click to share on Google+"><span></span><span class="sharing-screen-reader-text">Click to share on Google+ (Opens in new window)</span></a></li><li class="share-end"></li></ul></div></div></div>
									</aside>
								</footer>
							</article>
							
							<article class="hentry vevent type-tribe_events">
								<header class="entry-header">
									<figure class="entry-media tribe-events-event-image">
										<img class="wp-post-image" src="http://www.sequence.co.uk/~/media/images/blog/future-of-web-design/fowd.ashx" />
									</figure>
									
									<h2 class="entry-title tribe-events-list-event-title"><a href="#">Future of Web Design</a></h2>
									
									<aside class="entry-meta tribe-events-event-meta vcard">
										<span class="entry-date posted-on time-details">
											<a href="#">
												<time class="date-start dtstart published" datetime="2014-11-18T17:40:13+00:00">
													<span class="month"><strong>Nov</strong>ember</span> <span class="day">2</span>
												</time>
												
												<time class="date-end dtend updated" datetime="2014-11-19T07:17:37+00:00">
													<span class="month"><strong>Nov</strong>ember</span> <span class="day">3</span>
												</time>
											</a>
										</span>
										
										<span class="entry-location location tribe-events-venue-details">
											<span class="author fn org"><a href="#">New World Stages</a></span>
											
											<address class="tribe-events-address"><span class="adr">
												<span class="street-address">340 West 50th Street</span>
													<br>
													<span class="locality">New York</span><span class="delimiter">,</span>
													<abbr class="region tribe-events-abbr" title="New York">NY</abbr>
													<span class="country-name">United States</span>
												</span>
												
												<a class="tribe-events-gmap" href="http://maps.google.com/maps?f=q&amp;source=s_q&amp;hl=en&amp;geocode=&amp;q=340+West+50th+Street+New+York+NY+United+States" title="Click to view a Google Map" target="_blank">View Map</a>
											</address>
										</span>
									</aside>
								</header>
								
								<div class="entry-summary tribe-events-list-event-description tribe-events-content description">
									<p>Future of Web Design, New York is back for it’s 9th year in the city! It’s THE event for web designers and developers who want to be on top of their game in usability, UX, responsive design, CSS, and front-end development. With a healthy blend of inspirational sessions and practical advice, #FOWD is the design and developer conference to take your skills to the next level and meet like-minded individuals ready to make the web awesome together. – 4 amazing &#8230;</p>
								</div>
								
								<footer class="entry-footer">
									<aside class="entry-utility">
										<span class="entry-likes"><a href="#"><i class="fa fa-heart-o"></i> 332</a></span>
										<span class="entry-comments"><a href="#"><i class="fa fa-comment-o"></i> 54</a></span>
										
										<div class="sharedaddy sd-sharing-enabled"><div class="robots-nocontent sd-block sd-social sd-social-icon sd-sharing"><h3 class="sd-title">Share it with your friends</h3><div class="sd-content"><ul><li class="share-facebook"><a rel="nofollow" data-shared="sharing-facebook-24" class="share-facebook sd-button share-icon no-text" href="http://srv.local/graceunderpressure/2015/06/a-farewell-to-arms/?share=facebook&amp;nb=1" target="_blank" title="Share on Facebook"><span><span class="share-count">11</span></span><span class="sharing-screen-reader-text">Share on Facebook (Opens in new window)</span></a></li><li class="share-twitter"><a rel="nofollow" data-shared="sharing-twitter-24" class="share-twitter sd-button share-icon no-text" href="http://srv.local/graceunderpressure/2015/06/a-farewell-to-arms/?share=twitter&amp;nb=1" target="_blank" title="Click to share on Twitter"><span><span class="share-count">13</span></span><span class="sharing-screen-reader-text">Click to share on Twitter (Opens in new window)</span></a></li><li class="share-pinterest"><a rel="nofollow" data-shared="sharing-pinterest-24" class="share-pinterest sd-button share-icon no-text" href="http://srv.local/graceunderpressure/2015/06/a-farewell-to-arms/?share=pinterest&amp;nb=1" target="_blank" title="Click to share on Pinterest"><span><span class="share-count">5</span></span><span class="sharing-screen-reader-text">Click to share on Pinterest (Opens in new window)</span></a></li><li class="share-tumblr"><a rel="nofollow" data-shared="" class="share-tumblr sd-button share-icon no-text" href="http://srv.local/graceunderpressure/2015/06/a-farewell-to-arms/?share=tumblr&amp;nb=1" target="_blank" title="Click to share on Tumblr"><span></span><span class="sharing-screen-reader-text">Click to share on Tumblr (Opens in new window)</span></a></li><li class="share-google-plus-1"><a rel="nofollow" data-shared="sharing-google-24" class="share-google-plus-1 sd-button share-icon no-text" href="http://srv.local/graceunderpressure/2015/06/a-farewell-to-arms/?share=google-plus-1&amp;nb=1" target="_blank" title="Click to share on Google+"><span></span><span class="sharing-screen-reader-text">Click to share on Google+ (Opens in new window)</span></a></li><li class="share-end"></li></ul></div></div></div>
									</aside>
								</footer>
							</article>
							
							<article class="hentry vevent type-tribe_events">
								<header class="entry-header">
									<figure class="entry-media tribe-events-event-image">
										<img class="wp-post-image" src="http://photos2.meetupstatic.com/photos/event/1/b/a/f/highres_8227087.jpeg" />
									</figure>
									
									<h2 class="entry-title tribe-events-list-event-title"><a href="#">Vancouver WordPress Meetup</a></h2>
									
									<aside class="entry-meta tribe-events-event-meta vcard">
										<span class="entry-date posted-on time-details">
											<a href="#">
												<time class="date-start dtstart published" datetime="2014-11-18T17:40:13+00:00">
													<span class="month"><strong>Nov</strong>ember</span> <span class="day">2</span>
												</time>
												
												<time class="date-end dtend updated" datetime="2014-11-19T07:17:37+00:00">
													<span class="month"><strong>Nov</strong>ember</span> <span class="day">3</span>
												</time>
											</a>
										</span>
										
										<span class="entry-location location tribe-events-venue-details">
											<span class="author fn org"><a href="#">Information Cultural Exchange</a></span>
											
											<address class="tribe-events-address"><span class="adr">
												<span class="street-address">8 Victoria Rd</span>
													<br>
													<span class="locality">Parramatta</span><span class="delimiter">,</span>
													<abbr class="region tribe-events-abbr" title="New York">NSW</abbr>
													<span class="postal-code">2150</span>
													<span class="country-name">Australia</span>
												</span>
											</address>
										</span>
									</aside>
								</header>
								
								<div class="entry-summary tribe-events-list-event-description tribe-events-content description">
									<p>Just like WordPress, this group will always be FREE. The WordPress Sydney Meetup is for any WordPress user from new to experienced to get together and discuss all things WordPress. We know there is a vibrant WordPress community hiding out there and we want to get everyone together to talk all things WordPress If you are a Web Designer or manage a website for your company but have never used WordPress please join, we will try to alternate between advanced &#8230;</p>
								</div>
								
								<footer class="entry-footer">
									<aside class="entry-utility">
										<span class="entry-likes"><a href="#"><i class="fa fa-heart-o"></i> 332</a></span>
										<span class="entry-comments"><a href="#"><i class="fa fa-comment-o"></i> 54</a></span>
										
										<div class="sharedaddy sd-sharing-enabled"><div class="robots-nocontent sd-block sd-social sd-social-icon sd-sharing"><h3 class="sd-title">Share it with your friends</h3><div class="sd-content"><ul><li class="share-facebook"><a rel="nofollow" data-shared="sharing-facebook-24" class="share-facebook sd-button share-icon no-text" href="http://srv.local/graceunderpressure/2015/06/a-farewell-to-arms/?share=facebook&amp;nb=1" target="_blank" title="Share on Facebook"><span><span class="share-count">11</span></span><span class="sharing-screen-reader-text">Share on Facebook (Opens in new window)</span></a></li><li class="share-twitter"><a rel="nofollow" data-shared="sharing-twitter-24" class="share-twitter sd-button share-icon no-text" href="http://srv.local/graceunderpressure/2015/06/a-farewell-to-arms/?share=twitter&amp;nb=1" target="_blank" title="Click to share on Twitter"><span><span class="share-count">13</span></span><span class="sharing-screen-reader-text">Click to share on Twitter (Opens in new window)</span></a></li><li class="share-pinterest"><a rel="nofollow" data-shared="sharing-pinterest-24" class="share-pinterest sd-button share-icon no-text" href="http://srv.local/graceunderpressure/2015/06/a-farewell-to-arms/?share=pinterest&amp;nb=1" target="_blank" title="Click to share on Pinterest"><span><span class="share-count">5</span></span><span class="sharing-screen-reader-text">Click to share on Pinterest (Opens in new window)</span></a></li><li class="share-tumblr"><a rel="nofollow" data-shared="" class="share-tumblr sd-button share-icon no-text" href="http://srv.local/graceunderpressure/2015/06/a-farewell-to-arms/?share=tumblr&amp;nb=1" target="_blank" title="Click to share on Tumblr"><span></span><span class="sharing-screen-reader-text">Click to share on Tumblr (Opens in new window)</span></a></li><li class="share-google-plus-1"><a rel="nofollow" data-shared="sharing-google-24" class="share-google-plus-1 sd-button share-icon no-text" href="http://srv.local/graceunderpressure/2015/06/a-farewell-to-arms/?share=google-plus-1&amp;nb=1" target="_blank" title="Click to share on Google+"><span></span><span class="sharing-screen-reader-text">Click to share on Google+ (Opens in new window)</span></a></li><li class="share-end"></li></ul></div></div></div>
									</aside>
								</footer>
							</article>
							
							<div id="infscr-loading">
								<img alt="Loading..." src="http://localhost/graceunderpressure/wp-content/themes/graceunderpressure/core/images/ajax-loader-transparent.gif">
								<!--<div>You've reached the end of activity.</div>-->
								<div><i class="fa fa-spinner fa-pulse"></i></div>
							</div>
						</div>
							
						<div class="col-lg-3 sticky">
							<div class="widget-area sidebar sidebar-primary">
								<aside class="widget tribe-events-countdown-widget">
									<h3 class="widget-title">Countdown to Fun!</h3>
									
									<div class="tribe-countdown-text">
										<a href="#">WordCamp Europe</a>
									</div>
									
									<div class="tribe-countdown-timer">
										<span class="tribe-countdown-seconds">1492518</span>
										
										<span class="tribe-countdown-format">
											<div class="tribe-countdown-timer tribe-clearfix">
												<div class="tribe-countdown-days tribe-countdown-number">DD<br />
													<span class="tribe-countdown-under">days</span>
												</div>
												
												<div class="tribe-countdown-colon">:</div>
												
												<div class="tribe-countdown-hours tribe-countdown-number">HH<br />
													<span class="tribe-countdown-under">hours</span>
												</div>
												
												<div class="tribe-countdown-colon">:</div>
												
												<div class="tribe-countdown-minutes tribe-countdown-number">MM<br />
													<span class="tribe-countdown-under">min</span>
												</div>
												
												<div class="tribe-countdown-colon">:</div>
												
												<div class="tribe-countdown-seconds tribe-countdown-number tribe-countdown-right">SS<br />
													<span class="tribe-countdown-under">sec</span>
												</div>
											</div>
										</span>
										
										<h3 class="tribe-countdown-complete">Hooray!</h3>
									</div>
								</aside>
								
								<aside id="tribe-mini-calendar-2" class="widget tribe_mini_calendar_widget">
									<h3 class="widget-title">Events Calendar</h3>
									
									<div class="tribe-mini-calendar-wrapper"><div class="tribe-mini-calendar-grid-wrapper"><table class="tribe-mini-calendar" data-count="3" data-eventDate="2015-11-01" data-tax-query="" data-nonce="a630a6f1f0"><thead class="tribe-mini-calendar-nav"><tr><td colspan="7"><div><a class="tribe-mini-calendar-nav-link prev-month" href="#" data-month="2015-10-01" title="October"><span>&laquo;</span></a><span id="tribe-mini-calendar-month">November 2015</span><a class="tribe-mini-calendar-nav-link next-month" href="#" data-month="2015-12-01" title="December"><span>&raquo;</span></a><img id="ajax-loading-mini" src="images/tribe-loading.gif" alt="loading..."/></div></td></tr></thead><thead><tr><th class="tribe-mini-calendar-dayofweek">S</th><th class="tribe-mini-calendar-dayofweek">M</th><th class="tribe-mini-calendar-dayofweek">T</th><th class="tribe-mini-calendar-dayofweek">W</th><th class="tribe-mini-calendar-dayofweek">T</th><th class="tribe-mini-calendar-dayofweek">F</th><th class="tribe-mini-calendar-dayofweek">S</th></tr></thead><tbody class="hfeed vcalendar"><tr><td class="tribe-events-thismonth tribe-events-past tribe-events-has-events mobile-trigger tribe-event-day-01"><div id="daynum-1"><a href="#" data-day="2015-11-01" class="tribe-mini-calendar-day-link">1</a></div></td><td class="tribe-events-thismonth tribe-events-present tribe-events-has-events mobile-trigger tribe-event-day-02"><div id="daynum-2"><a href="#" data-day="2015-11-02" class="tribe-mini-calendar-day-link">2</a></div></td><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-03"><div id="daynum-3"><a href="#" data-day="2015-11-03" class="tribe-mini-calendar-day-link">3</a></div></td><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-04"><div id="daynum-4"><a href="#" data-day="2015-11-04" class="tribe-mini-calendar-day-link">4</a></div></td><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-05 tribe-events-right"><div id="daynum-5"><a href="#" data-day="2015-11-05" class="tribe-mini-calendar-day-link">5</a></div></td><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-06 tribe-events-right"><div id="daynum-6"><a href="#" data-day="2015-11-06" class="tribe-mini-calendar-day-link">6</a></div></td><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-07 tribe-events-right"><div id="daynum-7"><a href="#" data-day="2015-11-07" class="tribe-mini-calendar-day-link">7</a></div></td></tr><tr><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-08"><div id="daynum-8"><a href="#" data-day="2015-11-08" class="tribe-mini-calendar-day-link">8</a></div></td><td class="tribe-events-thismonth tribe-events-future mobile-trigger tribe-event-day-09"><div id="daynum-9"><span class="tribe-mini-calendar-no-event">9</span></div></td><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-10"><div id="daynum-10"><a href="#" data-day="2015-11-10" class="tribe-mini-calendar-day-link">10</a></div></td><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-11"><div id="daynum-11"><a href="#" data-day="2015-11-11" class="tribe-mini-calendar-day-link">11</a></div></td><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-12 tribe-events-right"><div id="daynum-12"><a href="#" data-day="2015-11-12" class="tribe-mini-calendar-day-link">12</a></div></td><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-13 tribe-events-right"><div id="daynum-13"><a href="#" data-day="2015-11-13" class="tribe-mini-calendar-day-link">13</a></div></td><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-14 tribe-events-right"><div id="daynum-14"><a href="#" data-day="2015-11-14" class="tribe-mini-calendar-day-link">14</a></div></td></tr><tr><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-15"><div id="daynum-15"><a href="#" data-day="2015-11-15" class="tribe-mini-calendar-day-link">15</a></div></td><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-16"><div id="daynum-16"><a href="#" data-day="2015-11-16" class="tribe-mini-calendar-day-link">16</a></div></td><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-17"><div id="daynum-17"><a href="#" data-day="2015-11-17" class="tribe-mini-calendar-day-link">17</a></div></td><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-18"><div id="daynum-18"><a href="#" data-day="2015-11-18" class="tribe-mini-calendar-day-link">18</a></div></td><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-19 tribe-events-right"><div id="daynum-19"><a href="#" data-day="2015-11-19" class="tribe-mini-calendar-day-link">19</a></div></td><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-20 tribe-events-right"><div id="daynum-20"><a href="#" data-day="2015-11-20" class="tribe-mini-calendar-day-link">20</a></div></td><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-21 tribe-events-right"><div id="daynum-21"><a href="#" data-day="2015-11-21" class="tribe-mini-calendar-day-link">21</a></div></td></tr><tr><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-22"><div id="daynum-22"><a href="#" data-day="2015-11-22" class="tribe-mini-calendar-day-link">22</a></div></td><td class="tribe-events-thismonth tribe-events-future mobile-trigger tribe-event-day-23"><div id="daynum-23"><span class="tribe-mini-calendar-no-event">23</span></div></td><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-24"><div id="daynum-24"><a href="#" data-day="2015-11-24" class="tribe-mini-calendar-day-link">24</a></div></td><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-25"><div id="daynum-25"><a href="#" data-day="2015-11-25" class="tribe-mini-calendar-day-link">25</a></div></td><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-26 tribe-events-right"><div id="daynum-26"><a href="#" data-day="2015-11-26" class="tribe-mini-calendar-day-link">26</a></div></td><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-27 tribe-events-right"><div id="daynum-27"><a href="#" data-day="2015-11-27" class="tribe-mini-calendar-day-link">27</a></div></td><td class="tribe-events-thismonth tribe-events-future mobile-trigger tribe-event-day-28 tribe-events-right"><div id="daynum-28"><span class="tribe-mini-calendar-no-event">28</span></div></td></tr><tr><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-29"><div id="daynum-29"><a href="#" data-day="2015-11-29" class="tribe-mini-calendar-day-link">29</a></div></td><td class="tribe-events-thismonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-30"><div id="daynum-30"><a href="#" data-day="2015-11-30" class="tribe-mini-calendar-day-link">30</a></div></td><td class="tribe-events-othermonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-01"><div id="daynum-1"><a href="#" data-day="2015-12-01" class="tribe-mini-calendar-day-link">1</a></div></td><td class="tribe-events-othermonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-02"><div id="daynum-2"><a href="#" data-day="2015-12-02" class="tribe-mini-calendar-day-link">2</a></div></td><td class="tribe-events-othermonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-03 tribe-events-right"><div id="daynum-3"><a href="#" data-day="2015-12-03" class="tribe-mini-calendar-day-link">3</a></div></td><td class="tribe-events-othermonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-04 tribe-events-right"><div id="daynum-4"><a href="#" data-day="2015-12-04" class="tribe-mini-calendar-day-link">4</a></div></td><td class="tribe-events-othermonth tribe-events-future tribe-events-has-events mobile-trigger tribe-event-day-05 tribe-events-right"><div id="daynum-5"><a href="#" data-day="2015-12-05" class="tribe-mini-calendar-day-link">5</a></div></td></tr></tbody></table></div><div class="tribe-mini-calendar-list-wrapper"><div class="tribe-events-loop hfeed vcalendar"><div class="hentry vevent type-tribe_events post-29342 tribe-clearfix tribe-events-category-wordcamps tribe-events-venue-29396 tribe-events-organizer-29392 tribe-events-organizer-29393 tribe-events-organizer-29394 tribe-events-organizer-29395 tribe-events-first"><div class="tribe-mini-calendar-event event-0 first "><div class="list-date"><span class="list-dayname">Fri</span><span class="list-daynumber">30</span></div><div class="list-info"><h2 class="entry-title summary"><a href="http://wpshindig.com/event/wordcamp-nyc/" rel="bookmark">WordCamp NYC</a></h2><div class="duration"><span class="date-start dtstart">October 30<span class="value-title" title="2015-10-30PST12:00"></span></span> - <span class="date-end dtend">November 1<span class="value-title" title="2015-11-01PST11:59"></span></span></div><div class="vcard adr location"></div></div></div></div><div class="hentry vevent type-tribe_events post-30415 tribe-clearfix tribe-events-category-tech-events tribe-events-venue-30417 tribe-events-organizer-30413"><div class="tribe-mini-calendar-event event-1 "><div class="list-date"><span class="list-dayname">Mon</span><span class="list-daynumber">02</span></div><div class="list-info"><h2 class="entry-title summary"><a href="http://wpshindig.com/event/future-of-web-design-2/" rel="bookmark">Future of Web Design</a></h2><div class="duration"><span class="date-start dtstart">November 2<span class="value-title" title="2015-11-02PST12:00"></span></span> - <span class="date-end dtend">November 3<span class="value-title" title="2015-11-03PST11:59"></span></span></div><div class="vcard adr location"></div></div></div></div><div class="hentry vevent type-tribe_events post-30287 tribe-clearfix tribe-events-category-wp-meetups tribe-events-venue-29488 tribe-events-organizer-0 tribe-events-last"><div class="tribe-mini-calendar-event event-2 last "><div class="list-date"><span class="list-dayname">Mon</span><span class="list-daynumber">02</span></div><div class="list-info"><h2 class="entry-title summary"><a href="http://wpshindig.com/event/paramatta-wordpress-meetup/2015-11-02/" rel="bookmark">Paramatta WordPress Meetup</a></h2><div class="duration"><span class="date-start dtstart">November 2 @ 7:00 pm<span class="value-title" title="2015-11-02PST07:00"></span></span> - <span class="end-time dtend">10:00 pm<span class="value-title" title="2015-11-02PST10:00"></span></span></div><div class="vcard adr location"></div></div></div></div></div></div></div>
								</aside>
								
								<aside class="widget widget_facebook_likebox">
									<h3 class="widget-title">Like us on Facebook</h3>
									
									<div class="fb-page" data-href="https://www.facebook.com/OneDesigns/" data-width="260" data-small-header="true" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true" data-show-posts="false"><div class="fb-xfbml-parse-ignore"><blockquote cite="https://www.facebook.com/OneDesigns/"><a href="https://www.facebook.com/OneDesigns/">One Designs</a></blockquote></div></div>
								</aside>
							</div>
						</div>
					</div>
				</div>
				
			</main>
		</div>
		
	</div>
	
</div><!-- #page -->

<script src="https://code.jquery.com/jquery-2.1.4.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>
<script type='text/javascript'>
/* <![CDATA[ */
var enlightenment_slider_args = {"selector":".custom-query-slider","controlNav":"","fadeFirstSlide":""};
/* ]]> */
</script>
<script src="http://localhost/enlightenment/wp-content/themes/enlightenment/core/js/jquery.flexslider.js"></script>
<script type='text/javascript'>
/* <![CDATA[ */
var enlightenment_masonry_args = {"container":".widget_latest_photos ul","columnWidth":65};
/* ]]> */
</script>
<script src="http://localhost/enlightenment/test/wp-includes/js/masonry.min.js?ver=3.1.2"></script>
<script src="http://localhost/enlightenment/wp-content/themes/enlightenment/core/js/call.js"></script>
<script src="js/stickyfill.min.js"></script>
<script src="js/widget-countdown.js"></script>
<script src="js/main.js"></script>
<script src="http://s0.wp.com/wp-content/js/devicepx-jetpack.js?ver=201541"></script>
<script src="http://srv.local/graceunderpressure/wp-content/plugins/jetpack/modules/tiled-gallery/tiled-gallery/tiled-gallery.js"></script>
<script async src="//platform.twitter.com/widgets.js" charset="utf-8"></script>
<script async defer src="//platform.instagram.com/en_US/embeds.js"></script>
<div id="fb-root"></div>
<script>(function(d, s, id) {
  var js, fjs = d.getElementsByTagName(s)[0];
  if (d.getElementById(id)) return;
  js = d.createElement(s); js.id = id;
  js.src = "//connect.facebook.net/en_US/sdk.js#xfbml=1&version=v2.2";
  fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));</script>

</body>
</html>