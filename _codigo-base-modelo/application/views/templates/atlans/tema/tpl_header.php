<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge" />

	<meta name="viewport" content="initial-scale=0.1">
	<meta name="csrf-token" content="jjGJHGsfzWAUZMPUcXdJoVagyv8adgYe8yCH7yXX" />
	<meta name="recaptcha-token" content="6LcBRsoUAAAAAGdhgj8pDcYIM4VQ3MO7jNQCQdD7" />
	<title><?= $vps[0]->titulo; ?></title>
	<link href="<?= base_url()?>assets/css/web.css?id=b13003e94d9db1db2647" rel="stylesheet" />
	<link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Lato" />
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css" integrity="sha384-B4dIYHKNBt8Bc12p+WXckhzcICo0wtJAoU8YZTY5qE0Id1GSseTk6S+L3BlXeVIU" crossorigin="anonymous">
	<link href="<?= base_url();?>assets/css/summernote.css" rel="stylesheet" />

	 <link href="<?= base_url();?>assets/css/footable.core.css" rel="stylesheet">
	<script src="https://www.google.com/recaptcha/api.js?onload=vueRecaptchaApiLoaded&render=explicit" async defer></script>
	<script src='https://www.google.com/recaptcha/api.js'></script>   
	<script>
		!function(f,b,e,v,n,t,s)
		{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
			n.callMethod.apply(n,arguments):n.queue.push(arguments)};
			if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
			n.queue=[];t=b.createElement(e);t.async=!0;
			t.src=v;s=b.getElementsByTagName(e)[0];
			s.parentNode.insertBefore(t,s)}(window, document,'script',
				'https://connect.facebook.net/en_US/fbevents.js');
			fbq('init', '557870214596391');
			fbq('track', 'PageView');
		</script>
		<noscript><img height="1" width="1" style="display:none" src="https://www.instagram.com/wydarcher/"/></noscript>
		<script async src="https://www.googletagmanager.com/gtag/js?id=UA-58507559-1"></script>
		<script>
			window.dataLayer = window.dataLayer || [];
			function gtag(){dataLayer.push(arguments);}
			gtag('js', new Date());
			gtag('config', 'UA-58507559-1');
		</script>
	</head>