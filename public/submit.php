<?php header('Content-Type:application/json; charset=utf-8');

	$api = 'http://196.188.120.3:11443/service-openup/toTradeWebPay';
	$appkey = '8fb69a69195045f2bf11bbbf6b4e01f7';
	$publicKey = 'MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAyK1QYKTUAfiMBxWjQL6WKYlYyZK3Yaitgi7IHcMRgHbrHPmye5GHS4Uk7xCXcA7HgEF97AQ8MQnJWywfNZBFs42rdvchsrHgodDLTq1agVZy3VyJL7QRrue3IpXneoIPkkqtTmaBG43gUn7dIhQuj5fUj2CT9J5coxz5pUgxm9fviuhhwuVgCP1wcF7XDFTzEzwEk88mwgzUxyyceCt9b+gveuGvsKbbslafTkaVWxGw7YrVT7vbGA48+F57f3uugw4ha7EMaHNR+WRKOKNgtwqMYc2lV06xEHr5dajXfTv4N2EoNsS1SGlhyAlXJz5RTZ77GdmMg4Bn50FNALfWmQIDAQAB';

	$data=[
		'outTradeNo' => $_POST['outTradeNo'],
		'subject' => $_POST['subject'],
		'totalAmount' => $_POST['totalAmount'],
		'shortCode' => $_POST['shortCode'],
		'notifyUrl' => $_POST['notifyUrl'],
		'returnUrl' => $_POST['returnUrl'],
		'receiveName' => $_POST['receiveName'],
		'appId' => $_POST['appid'],
		'timeoutExpress' => $_POST['timeoutExpress'],
		'nonce' => $_POST['nonce'],
		'timestamp' => $_POST['timestamp']
    ];
	ksort($data);
	$ussd = $data;
	$data['appKey'] = $appkey;
	ksort($data);
	$sign = sign($data);
	$encode = [
		'appid' => $data['appId'],
		'sign' => $sign['sha256'],
		'ussd' => encryptRSA(json_encode($ussd),$publicKey)
	];
	/* print_r(json_encode($ussd));
	print_r($data);
	print_r($encode);
	print_r(json_encode($encode));die; */
	
	list($returnCode, $returnContent) = http_post_json($api, json_encode($encode));
	// print_r($returnContent);die('<<------------------------->>');
	if($returnCode == 200){
		$rsp = json_decode($returnContent,true);
		print_r($rsp);die;
		echo 'xxxxxxx'.$returnContent .'  \n'.$sign['values'];
		header('location:'.$rsp['data']['toPayUrl']);
	}else{
		echo 'Fail:'.$returnCode . '   '.$sign['values'];
	}
	
	function sign($params){
		$signPars = '';
		foreach($params as $k => $v){
			if($signPars == ''){
				$signPars = $k.'='.$v;
			}else{
				$signPars = $signPars.'&'.$k.'='.$v;
			}
		}
		$sign = [
			'sha256' => hash("sha256", $signPars),
			'values' => $signPars
		];
		return $sign;
	}
	
	function encryptRSA($data, $public){
		$pubPem = chunk_split($public, 64, "\n");
		$pubPem = "-----BEGIN PUBLIC KEY-----\n" . $pubPem . "-----END PUBLIC KEY-----\n";
		$public_key = openssl_pkey_get_public($pubPem); 
		if(!$public_key){
			die('invalid public key');
		}
		$crypto = '';
		foreach(str_split($data, 117) as $chunk){
			$return = openssl_public_encrypt($chunk, $cryptoItem, $public_key);
			if(!$return){
				return('fail');
			}
			$crypto .= $cryptoItem;
		}
		$ussd = base64_encode($crypto);
		return $ussd;
	}
	
	function http_post_json($url, $jsonStr){
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_URL, $url);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonStr);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
				'Content-Type: application/json; charset=utf-8',
				'Content-Length: ' . strlen($jsonStr)
			)
		);
		$response = curl_exec($ch);
		$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
		// print_r(curl_error($ch));
		curl_close($ch);
		return array($httpCode, $response);
	}
?>