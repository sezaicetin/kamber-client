<?
/**
 * ŞABLON — Zamanlanmış iş (cron) denetleyicisi
 *
 * Veri akışı: sunucudaki crontab satırı -> curl ile /tr/cron/<is> adresi -> router
 * (routes.php) -> bu denetleyici -> checktoken() sırrı doğrular -> ilgili iş metodu
 * -> model -> JSON çıktı (cron günlüğünde okunabilsin diye).
 *
 * GÜVENLİK — iki kural:
 *
 * 1) Sır KARŞILAŞTIRMASI hash_equals ile yapılır. `$token != TOKEN` iki kusur taşır:
 *    gevşek karşılaştırma ("0" gibi değerlerde sürpriz) ve karakter karakter çıktığı için
 *    zamanlama farkı sızdırması. Red 200 değil 403 döner; yoksa izlemede "başarılı" görünür.
 *
 * 2) Sır tercihen BAŞLIKLA gönderilir, URL'de DEĞİL. URL'deki sır sunucunun erişim
 *    kayıtlarına (/host/logs/*access.log) düşer, yedeklenir ve log okuyan herkes görür.
 *    Geçiş kolaylığı için URL'den gelen değer de kabul edilir; crontab satırları başlığa
 *    çevrildikten sonra alttaki "URL geçiş yolu" bloğu silinebilir.
 *
 * Crontab satırı (FreeBSD; curl'ün TAM YOLU şart, cron kısıtlı PATH ile çalışır; /tr/ öneki
 * dil altyapısı açık olmayan sitelerde de doğru çalışır):
 *
 *   * * * * *  /usr/local/bin/curl -s -H "X-Cron-Token: <SIR>" "https://<site>/tr/cron/ornek" > /dev/null
 *
 * SIR NEREDEN: varsayılan olarak çerçevenin TOKEN sabiti kullanılır. TOKEN aynı zamanda
 * sitenin CSM yapılandırma anahtarıdır; cron için AYRI bir sır tanımlamak daha iyidir
 * (biri sızsa diğeri etkilenmez, tek başına döndürülebilir). Ayrı sır için
 * config/config.php'ye 32 haneli rastgele bir değer ekle:
 *
 *   'cron_token' => 'buraya-32-hane-rastgele',   // php -r "echo bin2hex(random_bytes(16));"
 *
 * @author  3XCode
 */
class croncontroller extends controller
{
	/**
	 * Örnek iş. Her iş metodu ilk satırda jetonu doğrular.
	 *
	 * @param  string $token URL'den gelen sır (başlık kullanılıyorsa boş gelir)
	 * @return void
	 */
	public function ornek($token = null)
	{
		if ( !$this->checktoken($token) ) return;

		$model = $this->model('defaultmodel');
		//...işin gövdesi...

		$this->out('ornek: tamam');
	}

	/**
	 * Cron sırrını doğrular: önce X-Cron-Token başlığı, sonra (geçiş) URL parametresi.
	 *
	 * @param  string $token
	 * @return bool true ise iş çalışabilir; false ise 403 basıldı, çağıran return etmeli
	 */
	public function checktoken($token = null)
	{
		$secret = $this->cronsecret();
		$header = isset($_SERVER['HTTP_X_CRON_TOKEN']) ? (string) $_SERVER['HTTP_X_CRON_TOKEN'] : '';

		if ( $header !== '' AND hash_equals($secret, $header) )            return true;
		if ( $token !== null AND trim((string) $token) !== ''              //URL geçiş yolu
		     AND hash_equals($secret, (string) $token) )                  return true;

		http_response_code(403);

		//DİKKAT: `AND` önceliği üçlü işlecin ALTINDADIR; bu kontrol tek satırda
		//`$a === '' AND (x ? y : z)` diye ayrıştırılıp mesaj yerine boolean basardı.
		if ( $header === '' AND ( $token === null OR trim((string) $token) === '' ) )
		{
			$this->out('Where is the token ?');
		}
		else
		{
			$this->out('token is not verified');
		}

		return false;
	}

	/**
	 * Cron sırrı: config/config.php'de 'cron_token' tanımlıysa o, değilse çerçeve TOKEN'ı.
	 *
	 * @return string
	 */
	private function cronsecret()
	{
		require ROOT_DIR.'/config/config.php'; //$config — kamber çekirdeği de aynı dosyayı okur

		if ( isset($config['cron_token']) AND trim((string) $config['cron_token']) !== '' )
		{
			return trim((string) $config['cron_token']);
		}

		return (string) TOKEN;
	}

	/**
	 * JSON çıktı + çalışma zamanı (cron günlüğünde okunaklı olsun diye).
	 *
	 * @param  mixed $data
	 * @return void
	 */
	private function out($data)
	{
		header('Content-Type: application/json; charset=utf-8');
		echo json_encode( array('time' => date('c'), 'result' => $data) );
	}
}
?>
