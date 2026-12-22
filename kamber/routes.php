<?
$routes = [
	''							=> 'defaultcontroller:home',
	'hakkimizda'				=> 'defaultcontroller:about',
	'testpage'					=> 'defaultcontroller:testpage',
	'testpage/:param/:param'	=> 'defaultcontroller:testpage',
	'contact'					=> 'defaultcontroller:contact',
	'sendmail'					=> 'defaultcontroller:sendmail',

	/* Zamanlanmış işler. Sır tercihen X-Cron-Token BAŞLIĞI ile gönderilir (URL'deki sır
	   erişim kayıtlarına düşer); ikinci satır yalnız geçiş dönemi içindir. */
	'cron/ornek'				=> 'croncontroller:ornek',
	'cron/ornek/:param'			=> 'croncontroller:ornek',
];
?>