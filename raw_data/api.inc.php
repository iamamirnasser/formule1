<?php
function callAPI($id, $endpoint)
{
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://v1.formula-1.api-sports.io/' . $endpoint . '?id=' . $id,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-apisports-key: ' . API_KEY,
            'x-rapidapi-host: api-formula-1.p.rapidapi.com'
        ),
    ));

    $response = curl_exec($curl);
    curl_close($curl);
    $responseOBJ = json_decode($response)->response[0];
    return $responseOBJ;
}

function callApiranking($year)
{
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://v1.formula-1.api-sports.io/rankings/drivers/?season=' . $year,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-apisports-key: ' . API_KEY,
            'x-rapidapi-host: api-formula-1.p.rapidapi.com'
        ),
    ));

    $response = curl_exec($curl);
    curl_close($curl);
    $season = json_decode($response)->response;
    return $season;
}
