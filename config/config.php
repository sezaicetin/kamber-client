<? 
$config =  [
    'token'         => '<SIR:d61807e2f7>',
    'root'          => __DIR__,
    'timezone'      => 'Europe/Istanbul', 
	'setlocale'     => "'tr_TR.UTF-8', 'tr_TR', 'tr', 'turkish'",
    '301'           => false,
	'config-file'   => 'static', //static, update

	/* Zamanlanmış iş (cron) sırrı — bkz. kamber/controllers/croncontroller.php
	   Tanımlanmazsa çerçevenin TOKEN'ı kullanılır; AYRI sır daha iyidir (tek başına
	   döndürülebilir, CSM anahtarıyla aynı değildir). Üretmek için:
	       php -r "echo bin2hex(random_bytes(16));"
	'cron_token'    => '',
	*/
];
?>



