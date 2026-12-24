<?php
$baseUrl = "https://cl.dolarapi.com/v1/cotizaciones/usd";
// $ch = curl_init($baseUrl . '?' . $query);
$ch = curl_init ( $baseUrl );
curl_setopt_array ( $ch, [ 
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_TIMEOUT => 15,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTPHEADER => [ 
				'Accept: application/json'
			// 'Authorization: Bearer TU_TOKEN',
		]
] );

$response = curl_exec ( $ch );
$httpCode = curl_getinfo ( $ch, CURLINFO_HTTP_CODE );

if ($response === false) {
	$error = curl_error ( $ch );
	curl_close ( $ch );
	throw new RuntimeException ( "Error cURL: {$error}" );
}

curl_close ( $ch );

if ($httpCode >= 400) {
	throw new RuntimeException ( "HTTP {$httpCode}: {$response}" );
}

$data = json_decode ( $response, true, 512, JSON_THROW_ON_ERROR );
$moneda = $data ['moneda'];
$nombre = $data ['nombre'];
$compra = $data ['compra'];//Deja decimales si es que tiene
$compra = agregaDecimal($compra);//Si viene 1 decimal insertara 1 más quedando en 2, asi evita errores en Teleflow
$venta = ( int ) $data ['venta'];//Suprime decimales
$ultimoCierre = ( int ) $data ['ultimoCierre'];//Suprime decimales
$fechaActualizacion = $data ['fechaActualizacion'];
$year = substr ( $fechaActualizacion, 0, 4 );
$mes = substr ( $fechaActualizacion, 5, 2 );
$dia = substr ( $fechaActualizacion, 8, 2 );
$fechaActualizacion = "$year/$mes/$dia";
echo "$moneda,$nombre,$compra,$venta,$ultimoCierre,$fechaActualizacion,";

//Agrego un 0 si viene solo 1 decimal, para evitar errores con Teleflow y step "Say Money"
function agregaDecimal($valor){
	return number_format($valor, 2,'.',''); // 1.200,60
	
}
