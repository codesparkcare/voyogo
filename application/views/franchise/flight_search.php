<?php
$__ci =& get_instance();
$__storeId = (int)$__ci->session->userdata('franchise_store_id');
$__storeRow = $__storeId ? $__ci->Franchise_model->get_store_by_id($__storeId) : null;
$showNetFare = !$__storeRow || !isset($__storeRow['show_net_fare']) || (int)$__storeRow['show_net_fare'] === 1;
if (!$showNetFare) {
    echo '<style>.intl-net-tag, .rt-fare-net { display: none !important; }</style>';
}
$origCode   = $search_query['from_code'] ?? ($search_query['origin'] ?? 'DEL');
$destCode   = $search_query['to_code'] ?? ($search_query['destination'] ?? 'BOM');
$fromCity   = $search_query['from'] ?? ($search_query['origin'] ?? 'Delhi');
$toCity     = $search_query['to'] ?? ($search_query['destination'] ?? 'Mumbai');
$departDate = $search_query['depart_date'] ?? ($search_query['date'] ?? date('Y-m-d', strtotime('+3 days')));
$returnDate = $search_query['return_date'] ?? date('Y-m-d', strtotime('+7 days'));
$tripType   = $search_query['trip_type'] ?? 'oneway';
$is_roundtrip = !empty($is_roundtrip);
$paired_itineraries = !empty($paired_itineraries) && is_array($paired_itineraries) ? $paired_itineraries : array();
$isPairedIntlRt = (!empty($is_roundtrip) && !empty($is_international) && !empty($paired_itineraries));
$paxCount   = ((int)($search_query['adults'] ?? 1)) + ((int)($search_query['children'] ?? 0)) + ((int)($search_query['infants'] ?? 0));
$cabinClass = $search_query['cabin_class'] ?? ($search_query['cabin'] ?? 'Economy');
$onwardList = !empty($onwardFlights) ? $onwardFlights : (!empty($flights) ? $flights : array());
$returnList = !empty($returnFlights) ? $returnFlights : array();
$activeTui  = $search_tui ?? ($search_query['tui'] ?? '');

$groupedOnward = !empty($groupedOnwardFlights) ? $groupedOnwardFlights : array();
$groupedReturn = !empty($groupedReturnFlights) ? $groupedReturnFlights : array();
$totalFaresCount = !empty($totalFaresCount) ? $totalFaresCount : count($onwardList);

// Resilient Fallback Grouping per Benz specification if grouped array is not supplied
if (empty($groupedOnward) && !empty($onwardList)) {
    $tempGrouped = array();
    foreach ($onwardList as $f) {
        $mac = strtoupper(trim((string)($f['mac'] ?? ($f['airline_code'] ?? '6E'))));
        $fnRaw = (string)($f['flight_number'] ?? '101');
        $fnClean = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $fnRaw));
        if (!empty($mac) && substr($fnClean, 0, strlen($mac)) === $mac) {
            $fnClean = substr($fnClean, strlen($mac));
        }
        $depTime = substr(trim((string)($f['departure_time'] ?? '')), 0, 5);
        $arrTime = substr(trim((string)($f['arrival_time'] ?? '')), 0, 5);
        if ($depTime === '' || $arrTime === '') continue;
        $durClean = strtolower(preg_replace('/[^a-z0-9]/', '', (string)($f['duration'] ?? '')));
        $gKey = $mac . '_' . $fnClean . '_' . ($f['from_code'] ?? $origCode) . '_' . ($f['to_code'] ?? $destCode) . '_' . $depTime . '_' . $arrTime . '_' . $durClean;
        if (!isset($tempGrouped[$gKey])) {
            $tempGrouped[$gKey] = array(
                'group_key'          => $gKey,
                'airline_name'       => $f['airline_name'] ?? ($f['airline'] ?? 'Airline'),
                'airline_code'       => $mac,
                'airline_logo'       => $f['airline_logo'] ?? '',
                'flight_number'      => $mac . ' - ' . $fnClean,
                'raw_flight_number'  => $mac . '-' . $fnClean,
                'from_code'          => $f['from_code'] ?? $origCode,
                'to_code'            => $f['to_code'] ?? $destCode,
                'departure_time'     => $depTime,
                'arrival_time'       => $arrTime,
                'duration'           => $f['duration'] ?? '',
                'stops'              => (int)($f['stops'] ?? 0),
                'stops_text'         => ((int)($f['stops'] ?? 0) > 0) ? ($f['stops'] . ' Stop') : 'Non stop',
                'via'                => $f['via'] ?? '',
                'aircraft'           => $f['aircraft'] ?? '',
                'baggage'            => $f['baggage'] ?? '',
                'segments'           => $f['segments'] ?? array(),
                'connections'        => $f['connections'] ?? array(),
                'arrival_date_raw'   => $f['arrival_date'] ?? '',
                'departure_date'     => date('D, d M, y', strtotime($departDate)),
                'arrival_date'       => date('D, d M, y', strtotime($departDate)),
                'dep_terminal'       => !empty($f['departure_terminal']) ? ($origCode . ', ' . $f['departure_terminal']) : $origCode,
                'arr_terminal'       => !empty($f['arrival_terminal']) ? ($destCode . ', ' . $f['arrival_terminal']) : $destCode,
                'departure_terminal' => $f['departure_terminal'] ?? '',
                'arrival_terminal'   => $f['arrival_terminal'] ?? '',
                'fares'              => array(),
                'min_price'          => PHP_FLOAT_MAX,
                'min_net_fare'       => PHP_FLOAT_MAX,
                'has_refundable'     => false
            );
        }
        $tempGrouped[$gKey]['fares'][] = $f;
        $p = (float)($f['price'] ?? 0);
        if ($p > 0 && $p < $tempGrouped[$gKey]['min_price']) {
            $tempGrouped[$gKey]['min_price'] = $p;
            $tempGrouped[$gKey]['min_net_fare'] = (float)($f['net_fare'] ?? ($p * 0.92));
        }
        if (!empty($f['refundable'])) {
            $tempGrouped[$gKey]['has_refundable'] = true;
        }
    }
    $groupedOnward = array_values($tempGrouped);
}

if (empty($groupedReturn) && !empty($returnList)) {
    $tempGroupedRet = array();
    foreach ($returnList as $f) {
        $mac = strtoupper(trim((string)($f['mac'] ?? ($f['airline_code'] ?? '6E'))));
        $fnRaw = (string)($f['flight_number'] ?? '101');
        $fnClean = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $fnRaw));
        if (!empty($mac) && substr($fnClean, 0, strlen($mac)) === $mac) {
            $fnClean = substr($fnClean, strlen($mac));
        }
        $depTime = substr(trim((string)($f['departure_time'] ?? '')), 0, 5);
        $arrTime = substr(trim((string)($f['arrival_time'] ?? '')), 0, 5);
        if ($depTime === '' || $arrTime === '') continue;
        $durClean = strtolower(preg_replace('/[^a-z0-9]/', '', (string)($f['duration'] ?? '')));
        $gKey = $mac . '_' . $fnClean . '_' . ($f['from_code'] ?? $destCode) . '_' . ($f['to_code'] ?? $origCode) . '_' . $depTime . '_' . $arrTime . '_' . $durClean;
        if (!isset($tempGroupedRet[$gKey])) {
            $tempGroupedRet[$gKey] = array(
                'group_key'          => $gKey,
                'airline_name'       => $f['airline_name'] ?? ($f['airline'] ?? 'Airline'),
                'airline_code'       => $mac,
                'airline_logo'       => $f['airline_logo'] ?? '',
                'flight_number'      => $mac . ' - ' . $fnClean,
                'raw_flight_number'  => $mac . '-' . $fnClean,
                'from_code'          => $f['from_code'] ?? $destCode,
                'to_code'            => $f['to_code'] ?? $origCode,
                'departure_time'     => $depTime,
                'arrival_time'       => $arrTime,
                'duration'           => $f['duration'] ?? '',
                'stops'              => (int)($f['stops'] ?? 0),
                'stops_text'         => ((int)($f['stops'] ?? 0) > 0) ? ($f['stops'] . ' Stop') : 'Non stop',
                'via'                => $f['via'] ?? '',
                'aircraft'           => $f['aircraft'] ?? '',
                'baggage'            => $f['baggage'] ?? '',
                'segments'           => $f['segments'] ?? array(),
                'connections'        => $f['connections'] ?? array(),
                'arrival_date_raw'   => $f['arrival_date'] ?? '',
                'departure_date'     => date('D, d M, y', strtotime($returnDate)),
                'arrival_date'       => date('D, d M, y', strtotime($returnDate)),
                'dep_terminal'       => !empty($f['departure_terminal']) ? ($destCode . ', ' . $f['departure_terminal']) : $destCode,
                'arr_terminal'       => !empty($f['arrival_terminal']) ? ($origCode . ', ' . $f['arrival_terminal']) : $origCode,
                'departure_terminal' => $f['departure_terminal'] ?? '',
                'arrival_terminal'   => $f['arrival_terminal'] ?? '',
                'fares'              => array(),
                'min_price'          => PHP_FLOAT_MAX,
                'min_net_fare'       => PHP_FLOAT_MAX,
                'has_refundable'     => false
            );
        }
        $tempGroupedRet[$gKey]['fares'][] = $f;
        $p = (float)($f['price'] ?? 0);
        if ($p > 0 && $p < $tempGroupedRet[$gKey]['min_price']) {
            $tempGroupedRet[$gKey]['min_price'] = $p;
            $tempGroupedRet[$gKey]['min_net_fare'] = (float)($f['net_fare'] ?? ($p * 0.92));
        }
        if (!empty($f['refundable'])) {
            $tempGroupedRet[$gKey]['has_refundable'] = true;
        }
    }
    $groupedReturn = array_values($tempGroupedRet);
}

$isFlightRefundable = function($row) {
    if (isset($row['refundable']) && is_bool($row['refundable'])) {
        return $row['refundable'];
    }
    if (isset($row['refundable'])) {
        $val = strtoupper(trim((string)$row['refundable']));
        if ($val === '1' || $val === 'Y' || $val === 'TRUE' || $val === 'R') return true;
        if ($val === '0' || $val === 'N' || $val === 'FALSE' || $val === 'NR') return false;
    }
    if (isset($row['Refundable'])) {
        $val = strtoupper(trim((string)$row['Refundable']));
        if ($val === '1' || $val === 'Y' || $val === 'TRUE' || $val === 'R') return true;
        if ($val === '0' || $val === 'N' || $val === 'FALSE' || $val === 'NR') return false;
    }
    $fbc = strtoupper(trim((string)($row['fbc'] ?? $row['FareBasisCode'] ?? '')));
    $fc  = strtoupper(trim((string)($row['fare_class'] ?? $row['FareClass'] ?? '')));
    if ($fc === 'GS' || strpos($fbc, 'SAVER') !== false || strpos($fbc, 'EOWIN') !== false) {
        return false;
    }
    $code = strtoupper(trim((string)($row['airline_code'] ?? $row['AirlineCode'] ?? '')));
    if (in_array($code, ['6E', 'SG', 'QP', 'IX', 'I5', 'G9', 'FZ', 'J9', 'F3', 'XY', 'AK', 'FD', 'TR'])) {
        return false;
    }
    return true;
};

foreach ($onwardList as &$ofItem) {
    $ofItem['refundable'] = $isFlightRefundable($ofItem);
}
unset($ofItem);

foreach ($returnList as &$rfItem) {
    $rfItem['refundable'] = $isFlightRefundable($rfItem);
}
unset($rfItem);

// Calculate stats for Akbar Travels style sidebar filters (Parity with customer flight results)
$pricesAll = array();
$nonStopCount = 0; $nonStopMin = PHP_INT_MAX;
$oneStopCount = 0; $oneStopMin = PHP_INT_MAX;
$twoPlusCount = 0; $twoPlusMin = PHP_INT_MAX;
$airlineData = array();
$connectingAirports = array();
$refundableCount = 0;
$nonRefundableCount = 0;

$airlineCatalog = (isset($this->benzyflightapi) && method_exists($this->benzyflightapi, 'getAirlineCatalog')) ? $this->benzyflightapi->getAirlineCatalog() : array();
if (!empty($isPairedIntlRt)) {
    foreach ($paired_itineraries as $pCard) {
        $p = (float)($pCard['pair_gross'] ?? 0);
        if ($p <= 0) continue;
        $pricesAll[] = $p;
        $s = (int)($pCard['max_stops'] ?? ($pCard['stops'] ?? 0));
        if ($s === 0) {
            $nonStopCount++;
            $nonStopMin = min($nonStopMin, $p);
        } elseif ($s === 1) {
            $oneStopCount++;
            $oneStopMin = min($oneStopMin, $p);
        } else {
            $twoPlusCount++;
            $twoPlusMin = min($twoPlusMin, $p);
        }

        if (!empty($pCard['refundable'])) {
            $refundableCount++;
        } else {
            $nonRefundableCount++;
        }

        $codesInCard = array(strtoupper((string)($pCard['airline_code'] ?? '')));
        if (!empty($pCard['return_airline_code'])) {
            $codesInCard[] = strtoupper((string)$pCard['return_airline_code']);
        }
        foreach (array_unique(array_filter($codesInCard)) as $code) {
            $isPrimary = ($code === strtoupper((string)($pCard['airline_code'] ?? '')));
            $cName = $isPrimary
                ? trim((string)($pCard['airline_name'] ?? ''))
                : trim((string)($pCard['return_airline_name'] ?? ''));
            if (empty($cName) || stripos($cName, $code . ' Airlines') === 0) {
                $cName = $airlineCatalog[$code]['name'] ?? ($code . ' Airlines');
            }
            $cLogo = $isPrimary
                ? ($pCard['airline_logo'] ?? '')
                : ($pCard['return_airline_logo'] ?? '');
            if (empty($cLogo)) {
                $cLogo = $airlineCatalog[$code]['logo'] ?? ('https://imgak.mmtcdn.com/flights/assets/media/dt/common/icons/' . $code . '.png');
            }
            if (!isset($airlineData[$code])) {
                $airlineData[$code] = array('name' => $cName, 'logo' => $cLogo, 'count' => 0, 'min' => PHP_INT_MAX);
            }
            $airlineData[$code]['count']++;
            $airlineData[$code]['min'] = min($airlineData[$code]['min'], $p);
        }

        if (!empty($pCard['all_vias']) && is_array($pCard['all_vias'])) {
            foreach ($pCard['all_vias'] as $vCode) {
                $vClean = strtoupper(trim((string)$vCode));
                if (!empty($vClean)) {
                    $connectingAirports[$vClean] = ($connectingAirports[$vClean] ?? 0) + 1;
                }
            }
        }
    }
} else {
foreach ($onwardList as $flt) {
    $p = (float)($flt['price'] ?? 0);
    if ($p <= 0) continue;
    $pricesAll[] = $p;
    $s = (int)($flt['stops'] ?? 0);
    $code = strtoupper($flt['airline_code'] ?? '6E');
    $rawName = trim((string)($flt['airline_name'] ?? ($flt['airline'] ?? '')));
    $name = (!empty($rawName) && stripos($rawName, $code . ' Airlines') !== 0) ? $rawName : ($airlineCatalog[$code]['name'] ?? ($code . ' Airlines'));
    $logo = !empty($flt['airline_logo']) ? $flt['airline_logo'] : ($airlineCatalog[$code]['logo'] ?? ('https://imgak.mmtcdn.com/flights/assets/media/dt/common/icons/' . $code . '.png'));

    if ($s === 0) { 
        $nonStopCount++; 
        $nonStopMin = min($nonStopMin, $p); 
    } elseif ($s === 1) { 
        $oneStopCount++; 
        $oneStopMin = min($oneStopMin, $p); 
    } else { 
        $twoPlusCount++; 
        $twoPlusMin = min($twoPlusMin, $p); 
    }

    if (!isset($airlineData[$code])) {
        $airlineData[$code] = array('name' => $name, 'logo' => $logo, 'count' => 0, 'min' => PHP_INT_MAX);
    }
    $airlineData[$code]['count']++;
    $airlineData[$code]['min'] = min($airlineData[$code]['min'], $p);

    if (!empty($flt['refundable'])) {
        $refundableCount++;
    } else {
        $nonRefundableCount++;
    }

    $via = !empty($flt['via']) ? strtoupper($flt['via']) : (!empty($flt['Via']) ? strtoupper($flt['Via']) : '');
    if ($s > 0 && !empty($via)) {
        $connectingAirports[$via] = ($connectingAirports[$via] ?? 0) + 1;
    }
}

// Include Return-only airlines & connecting hubs in Round-Trip sidebar filters
if (!empty($is_roundtrip) && !empty($returnList)) {
    $returnOnlyAirlines = array();
    foreach ($returnList as $rFlt) {
        $rp = (float)($rFlt['price'] ?? 0);
        if ($rp <= 0) continue;
        $rCode = strtoupper($rFlt['airline_code'] ?? '6E');
        $rStops = (int)($rFlt['stops'] ?? 0);
        if (!isset($airlineData[$rCode])) {
            $rRawName = trim((string)($rFlt['airline_name'] ?? ($rFlt['airline'] ?? '')));
            $rName = (!empty($rRawName) && stripos($rRawName, $rCode . ' Airlines') !== 0) ? $rRawName : ($airlineCatalog[$rCode]['name'] ?? ($rCode . ' Airlines'));
            $rLogo = !empty($rFlt['airline_logo']) ? $rFlt['airline_logo'] : ($airlineCatalog[$rCode]['logo'] ?? ('https://imgak.mmtcdn.com/flights/assets/media/dt/common/icons/' . $rCode . '.png'));
            if (!isset($returnOnlyAirlines[$rCode])) {
                $returnOnlyAirlines[$rCode] = array('name' => $rName, 'logo' => $rLogo, 'count' => 0, 'min' => PHP_INT_MAX);
            }
            $returnOnlyAirlines[$rCode]['count']++;
            $returnOnlyAirlines[$rCode]['min'] = min($returnOnlyAirlines[$rCode]['min'], $rp);
        }
        $rVia = !empty($rFlt['via']) ? strtoupper($rFlt['via']) : (!empty($rFlt['Via']) ? strtoupper($rFlt['Via']) : '');
        if ($rStops > 0 && !empty($rVia) && !isset($connectingAirports[$rVia])) {
            $connectingAirports[$rVia] = 1;
        }
    }
    foreach ($returnOnlyAirlines as $rCode => $rInfo) {
        $airlineData[$rCode] = $rInfo;
    }
}
}

if (!empty($airlineData)) {
    uasort($airlineData, function($a, $b) {
        return strcasecmp((string)($a['name'] ?? ''), (string)($b['name'] ?? ''));
    });
}

$minPrice = !empty($pricesAll) ? min($pricesAll) : 3500;
$maxPrice = !empty($pricesAll) ? max($pricesAll) : 12000;
if ($nonStopMin === PHP_INT_MAX) $nonStopMin = 0;
if ($oneStopMin === PHP_INT_MAX) $oneStopMin = 0;
if ($twoPlusMin === PHP_INT_MAX) $twoPlusMin = 0;
$onePlusMin = $twoPlusMin > 0 ? $twoPlusMin : ($oneStopMin > 0 ? $oneStopMin : 0);
$onePlusCount = $twoPlusCount > 0 ? $twoPlusCount : $oneStopCount;

// Prepare Connecting Airports dictionary
$defaultHubs = array(
    'AMD' => 'Ahmedabad',
    'ATQ' => 'Amritsar',
    'BLR' => 'Bangalore',
    'BHO' => 'Bhopal',
    'BBI' => 'Bhubaneswar',
    'HYD' => 'Hyderabad',
    'GOX' => 'Goa (Mopa)',
    'JAI' => 'Jaipur',
    'LKO' => 'Lucknow',
    'CCU' => 'Kolkata',
    'MAA' => 'Chennai',
    'PNQ' => 'Pune',
    'COK' => 'Kochi',
    'PAT' => 'Patna',
    'NAG' => 'Nagpur',
    'IDR' => 'Indore',
    'SXR' => 'Srinagar',
    'SHJ' => 'Sharjah',
    'DXB' => 'Dubai',
    'AUH' => 'Abu Dhabi',
    'BAH' => 'Bahrain',
    'DOH' => 'Doha',
    'MCT' => 'Muscat',
    'RUH' => 'Riyadh',
    'JED' => 'Jeddah',
    'KWI' => 'Kuwait',
    'CMB' => 'Colombo',
    'KUL' => 'Kuala Lumpur',
    'SIN' => 'Singapore',
    'BKK' => 'Bangkok',
    'IST' => 'Istanbul'
);

$connectingAirportsList = array();
foreach ($connectingAirports as $cCode => $cCnt) {
    $cName = $defaultHubs[$cCode] ?? $cCode;
    $connectingAirportsList[$cCode] = array('name' => $cName, 'count' => $cCnt);
}
if (count($connectingAirportsList) < 5) {
    foreach ($defaultHubs as $cCode => $cName) {
        if ($cCode !== $origCode && $cCode !== $destCode && !isset($connectingAirportsList[$cCode])) {
            $connectingAirportsList[$cCode] = array('name' => $cName, 'count' => 0);
        }
        if (count($connectingAirportsList) >= 8) break;
    }
}
uasort($connectingAirportsList, function($a, $b) {
    return strcmp($a['name'], $b['name']);
});
?>

<style>
/* Full screen flight search loading overlay styles & keyframes */
@keyframes flightPulse {
    0%, 100% { transform: scale(1) translateY(0); }
    50% { transform: scale(1.15) translateY(-6px); }
}
@keyframes flightProgress {
    0% { left: -40%; width: 30%; }
    50% { left: 35%; width: 50%; }
    100% { left: 100%; width: 30%; }
}
/* Ensure modify search overlay is 100% hidden by default */
.modify-search-overlay {
    display: none !important;
}
.modify-search-overlay.active {
    display: flex !important;
}

/* Paired International Round-Trip View (Akbar Travels RS Parity) */
.intl-mode-toggle { display: inline-flex; background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 8px; padding: 3px; gap: 3px; }
.intl-mode-btn { border: none; background: transparent; padding: 6px 12px; font-size: 12px; font-weight: 700; color: #475569; border-radius: 6px; cursor: pointer; transition: all 0.15s; white-space: nowrap; }
.intl-mode-btn.active { background: #09204b; color: #ffffff; box-shadow: 0 2px 6px rgba(9, 32, 75, 0.25); }
.intl-rt-list { display: flex; flex-direction: column; gap: 14px; margin-bottom: 40px; }
.intl-rt-card { background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04); transition: border-color 0.15s, box-shadow 0.15s; position: relative; }
.intl-rt-card:hover { border-color: #93c5fd; box-shadow: 0 6px 20px rgba(9, 32, 75, 0.08); }
.intl-best-badge { position: absolute; top: 0; left: 16px; background: #fef08a; color: #854d0e; font-size: 10.5px; font-weight: 800; padding: 2px 10px; border-radius: 0 0 6px 6px; letter-spacing: 0.3px; text-transform: uppercase; z-index: 2; }
.intl-rs-badge { position: absolute; top: 0; left: 16px; background: #dcfce7; color: #166534; font-size: 10.5px; font-weight: 800; padding: 2px 10px; border-radius: 0 0 6px 6px; z-index: 2; }
.intl-card-head { display: flex; align-items: center; justify-content: space-between; padding: 18px 20px 12px 20px; gap: 16px; flex-wrap: wrap; }
.intl-airlines-summary { display: flex; align-items: center; gap: 18px; flex-wrap: wrap; }
.intl-airline-badge { display: flex; align-items: center; gap: 10px; }
.intl-airline-badge img { width: 32px; height: 32px; object-fit: contain; border-radius: 6px; background: #fff; border: 1px solid #f1f5f9; padding: 2px; }
.intl-airline-badge strong { display: block; font-size: 13.5px; color: #0f172a; font-weight: 800; }
.intl-airline-badge span { font-size: 11.5px; color: #64748b; font-weight: 700; }
.intl-price-cta { display: flex; align-items: center; gap: 16px; margin-left: auto; }
.intl-price-box { text-align: right; }
.intl-price-box strong { display: block; font-size: 22px; font-weight: 800; color: #0f172a; line-height: 1.1; }
.intl-net-tag { display: inline-block; margin-top: 3px; font-size: 11.5px; font-weight: 800; color: #15803d; background: #f0fdf4; border: 1px solid #bbf7d0; padding: 2px 8px; border-radius: 4px; }
.intl-book-btn { background: #78B722; color: #ffffff; border: none; border-radius: 8px; padding: 10px 22px; font-size: 14px; font-weight: 800; cursor: pointer; box-shadow: 0 4px 12px rgba(120, 183, 34, 0.28); transition: background 0.15s; white-space: nowrap; }
.intl-book-btn:hover { background: #65a30d; }
.intl-details-link { display: inline-block; font-size: 11.5px; color: #0284c7; font-weight: 700; margin-top: 4px; cursor: pointer; text-decoration: none; }
.intl-card-grid { display: grid; grid-template-columns: 1fr 1fr; border-top: 1px solid #f1f5f9; }
.intl-sector-col { padding: 0; }
.intl-sector-col + .intl-sector-col { border-left: 1px solid #e2e8f0; }
.intl-sector-bar { background: #f0f9ff; padding: 7px 18px; font-size: 12px; font-weight: 700; color: #0369a1; border-bottom: 1px solid #e0f2fe; display: flex; justify-content: space-between; align-items: center; }
.intl-legs-list { padding: 10px 14px; display: flex; flex-direction: column; gap: 8px; }
.intl-leg-opt { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 9px 11px; border: 1.5px solid #e2e8f0; border-radius: 8px; cursor: pointer; transition: all 0.15s; background: #ffffff; }
.intl-leg-opt:hover { border-color: #93c5fd; background: #f8fafc; }
.intl-leg-opt.active { border-color: #78B722; background: #f7fee7; }
.intl-leg-radio { accent-color: #78B722; width: 16px; height: 16px; cursor: pointer; flex-shrink: 0; }
.intl-leg-times { display: flex; align-items: center; justify-content: space-between; flex: 1; gap: 8px; }
.intl-time-pt strong { display: block; font-size: 15px; font-weight: 800; color: #0f172a; line-height: 1.2; }
.intl-time-pt span { font-size: 11px; color: #64748b; display: block; font-weight: 600; }
.intl-time-pt small { font-size: 10px; color: #dc2626; font-weight: 700; }
.intl-leg-dur { text-align: center; min-width: 92px; }
.intl-leg-dur span { display: block; font-size: 11px; color: #475569; font-weight: 600; }
.intl-dur-line { height: 2px; background: #cbd5e1; margin: 4px 0; position: relative; }
.intl-dur-line::after { content: ''; position: absolute; top: -3px; left: 50%; transform: translateX(-50%); width: 8px; height: 8px; border-radius: 50%; background: #0284c7; }
.intl-seats-pill { font-size: 10.5px; color: #b91c1c; font-weight: 800; white-space: nowrap; }
.intl-more-btn { background: none; border: none; color: #2563eb; font-size: 12px; font-weight: 700; cursor: pointer; padding: 2px 6px; text-align: left; }
.intl-card-foot { background: #f8fafc; padding: 8px 18px; border-top: 1px solid #f1f5f9; font-size: 11.5px; color: #475569; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.intl-details-drawer { display: none; background: #f8fafc; border-top: 1px dashed #cbd5e1; padding: 14px 20px; font-size: 12px; color: #334155; }
@media (max-width: 768px) {
    .intl-card-grid { grid-template-columns: 1fr; }
    .intl-sector-col + .intl-sector-col { border-left: none; border-top: 1px solid #e2e8f0; }
    .intl-price-cta { width: 100%; justify-content: space-between; }
}
</style>

<div style="margin-bottom: 24px;">
    <!-- Top Search Header Box (Parity with customer flight results) -->
    <div class="f-top-summary-card" style="background: linear-gradient(135deg, #09204b 0%, #0d3470 100%); border-radius: 14px; padding: 18px 24px; color: #ffffff; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 16px rgba(9, 32, 75, 0.15); flex-wrap: wrap; gap: 16px;">
        <div class="f-top-summary-info" style="display: flex; align-items: center; gap: 24px; flex-wrap: wrap;">
            <!-- From -->
            <div>
                <span style="font-size: 11px; text-transform: uppercase; color: #93c5fd; font-weight: 700; display: block;">From</span>
                <strong style="font-size: 19px; font-weight: 800; letter-spacing: -0.3px;"><?php echo htmlspecialchars($fromCity); ?></strong>
                <span style="font-size: 12px; color: #cbd5e1; display: block;"><?php echo htmlspecialchars($origCode); ?>, Airport</span>
            </div>

            <div style="color: #78B722; font-size: 18px;">
                <i class="fa-solid fa-<?php echo $is_roundtrip ? 'arrow-right-arrow-left' : 'plane'; ?>"></i>
            </div>

            <!-- To -->
            <div>
                <span style="font-size: 11px; text-transform: uppercase; color: #93c5fd; font-weight: 700; display: block;">To</span>
                <strong style="font-size: 19px; font-weight: 800; letter-spacing: -0.3px;"><?php echo htmlspecialchars($toCity); ?></strong>
                <span style="font-size: 12px; color: #cbd5e1; display: block;"><?php echo htmlspecialchars($destCode); ?>, Airport</span>
            </div>

            <div class="f-summary-divider" style="height: 32px; width: 1px; background: rgba(255,255,255,0.2);"></div>

            <!-- Departure Date -->
            <div>
                <span style="font-size: 11px; text-transform: uppercase; color: #93c5fd; font-weight: 700; display: block;">Departure</span>
                <strong style="font-size: 16px; font-weight: 700;"><?php echo date('d M\'y', strtotime($departDate)); ?></strong>
                <span style="font-size: 12px; color: #cbd5e1; display: block;"><?php echo date('l', strtotime($departDate)); ?></span>
            </div>

            <!-- Return Date if Round Trip -->
            <?php if ($is_roundtrip): ?>
            <div class="f-summary-divider" style="height: 32px; width: 1px; background: rgba(255,255,255,0.2);"></div>
            <div>
                <span style="font-size: 11px; text-transform: uppercase; color: #93c5fd; font-weight: 700; display: block;">Return</span>
                <strong style="font-size: 16px; font-weight: 700; color: #78B722;"><?php echo date('d M\'y', strtotime($returnDate)); ?></strong>
                <span style="font-size: 12px; color: #cbd5e1; display: block;"><?php echo date('l', strtotime($returnDate)); ?></span>
            </div>
            <?php endif; ?>

            <div class="f-summary-divider" style="height: 32px; width: 1px; background: rgba(255,255,255,0.2);"></div>

            <!-- Pax & Class -->
            <div>
                <span style="font-size: 11px; text-transform: uppercase; color: #93c5fd; font-weight: 700; display: block;">Travelers & Class</span>
                <strong style="font-size: 16px; font-weight: 700;"><?php echo $paxCount; ?> Traveler<?php echo $paxCount > 1 ? 's' : ''; ?></strong>
                <span style="font-size: 12px; color: #cbd5e1; display: block;"><?php echo htmlspecialchars($cabinClass); ?></span>
            </div>
        </div>

        <div>
            <button type="button" id="openModifySearchBtn" class="btn-modify-search">
                <i class="fa-solid fa-pen-to-square"></i> MODIFY SEARCH
            </button>
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- MAIN LAYOUT: SIDEBAR FILTERS (EXACT MATCH SCREENSHOT 1) + RESULTS AREA    -->
<!-- ========================================================================= -->
<div class="flight-results-layout" style="display: grid; grid-template-columns: 280px 1fr; gap: 24px; align-items: start;">

    <!-- Filter Drawer Overlay Backdrop (Mobile Only) -->
    <div id="filterDrawerBackdrop" class="f-filter-backdrop" onclick="toggleFilterDrawer(false)"></div>

    <!-- Left Interactive Filter Sidebar (Screenshot 1 Exact Match) -->
    <aside class="flight-filters-sidebar">
        <!-- Sidebar Header -->
        <div class="filter-header-row">
            <h3 class="filter-main-title">
                <i class="fa-solid fa-sliders" style="color: #0d3470;"></i> Filters
            </h3>
            <div style="display: flex; align-items: center; gap: 10px;">
                <span onclick="resetAllFilters();" class="filter-reset-btn">Reset All</span>
                <button type="button" class="f-filter-close-btn" onclick="toggleFilterDrawer(false)" title="Close Filters">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        <!-- 1. Stops (Screenshot 1: Non Stop, 1, 1+) -->
        <div class="filter-section">
            <h4 class="filter-title">Stops</h4>
            <div class="stops-grid-3">
                <div class="stop-box" data-stop-filter="0" onclick="toggleStopFilter(this, '0');">
                    <span class="stop-name">Non Stop</span>
                    <span class="stop-price"><?php echo $nonStopMin > 0 ? ('₹ ' . number_format($nonStopMin)) : '--'; ?></span>
                </div>
                <div class="stop-box" data-stop-filter="1" onclick="toggleStopFilter(this, '1');">
                    <span class="stop-name">1</span>
                    <span class="stop-price"><?php echo $oneStopMin > 0 ? ('₹ ' . number_format($oneStopMin)) : '--'; ?></span>
                </div>
                <div class="stop-box" data-stop-filter="1+" onclick="toggleStopFilter(this, '1+');">
                    <span class="stop-name">1+</span>
                    <span class="stop-price"><?php echo $onePlusMin > 0 ? ('₹ ' . number_format($onePlusMin)) : ($oneStopMin > 0 ? ('₹ ' . number_format($oneStopMin)) : '₹ 18,603'); ?></span>
                </div>
            </div>
        </div>

        <!-- 2. Fare Type -->
        <div class="filter-section">
            <h4 class="filter-title">Fare Type</h4>
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <label class="custom-checkbox" style="display:flex; align-items:center; gap:10px; cursor:pointer;">
                    <input type="checkbox" id="filterRefundable" onchange="applyFilters();" style="width:17px; height:17px; accent-color:#0d3470; cursor:pointer;">
                    <span style="font-size:13.5px; font-weight:700; color:#000000;">Refundable</span>
                    <span id="refCountBadge" style="margin-left: auto; font-size: 11px; color: #64748b; font-weight: 600;">(<?php echo $refundableCount; ?>)</span>
                </label>
                <label class="custom-checkbox" style="display:flex; align-items:center; gap:10px; cursor:pointer;">
                    <input type="checkbox" id="filterNonRefundable" onchange="applyFilters();" style="width:17px; height:17px; accent-color:#0d3470; cursor:pointer;">
                    <span style="font-size:13.5px; font-weight:700; color:#000000;">Non-Refundable</span>
                    <span id="nonRefCountBadge" style="margin-left: auto; font-size: 11px; color: #64748b; font-weight: 600;">(<?php echo $nonRefundableCount; ?>)</span>
                </label>
            </div>
        </div>

        <!-- 3. Departure Times -->
        <div class="filter-section">
            <h4 class="filter-title">Departure Times</h4>
            <p class="filter-subtitle">From <?php echo htmlspecialchars($origCode); ?></p>
            <div class="time-grid">
                <div class="time-box" data-dep-slot="morning" onclick="toggleTimeSlot(this, 'dep');"><i class="fa-solid fa-sun"></i> 05am - 12pm</div>
                <div class="time-box" data-dep-slot="afternoon" onclick="toggleTimeSlot(this, 'dep');"><i class="fa-solid fa-sun"></i> 12pm - 6pm</div>
                <div class="time-box" data-dep-slot="evening" onclick="toggleTimeSlot(this, 'dep');"><i class="fa-solid fa-cloud-sun"></i> 6pm - 11pm</div>
                <div class="time-box" data-dep-slot="night" onclick="toggleTimeSlot(this, 'dep');"><i class="fa-solid fa-moon"></i> 11pm - 05am</div>
            </div>
        </div>

        <!-- 4. Arrival Times -->
        <div class="filter-section">
            <h4 class="filter-title">Arrival Times</h4>
            <p class="filter-subtitle">At <?php echo htmlspecialchars($destCode); ?></p>
            <div class="time-grid">
                <div class="time-box" data-arr-slot="morning" onclick="toggleTimeSlot(this, 'arr');"><i class="fa-solid fa-sun"></i> 05am - 12pm</div>
                <div class="time-box" data-arr-slot="afternoon" onclick="toggleTimeSlot(this, 'arr');"><i class="fa-solid fa-sun"></i> 12pm - 6pm</div>
                <div class="time-box" data-arr-slot="evening" onclick="toggleTimeSlot(this, 'arr');"><i class="fa-solid fa-cloud-sun"></i> 6pm - 11pm</div>
                <div class="time-box" data-arr-slot="night" onclick="toggleTimeSlot(this, 'arr');"><i class="fa-solid fa-moon"></i> 11pm - 05am</div>
            </div>
        </div>

        <!-- 5. Airlines (Checkbox on Right, Unchecked by Default) -->
        <div class="filter-section">
            <h4 class="filter-title">Airlines</h4>
            <?php if (!empty($isPairedIntlRt)): ?>
            <label style="display:flex; align-items:center; gap:9px; margin-bottom:12px; padding-bottom:10px; border-bottom:1px dashed #e2e8f0; cursor:pointer;">
                <input type="checkbox" id="filterMultiAirline" checked onchange="applyFilters();" style="width:17px; height:17px; accent-color:#0d3470; cursor:pointer;">
                <span style="font-size:13px; font-weight:700; color:#0f172a;">Show Multi-Airline Itineraries</span>
            </label>
            <?php endif; ?>
            <div id="airlineFilterList">
                <?php foreach ($airlineData as $aCode => $aInfo): ?>
                <label class="airline-filter-row" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:11px; cursor:pointer;">
                    <span class="airline-filter-info" style="display:flex; align-items:center; gap:10px;">
                        <img src="<?php echo htmlspecialchars($aInfo['logo']); ?>" alt="" class="airline-filter-logo" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($aInfo['name']); ?>&background=0d3470&color=fff';">
                        <span style="color:#000000; font-weight:700;"><?php echo htmlspecialchars($aInfo['name']); ?> (<?php echo $aInfo['count']; ?>)</span>
                    </span>
                    <span style="display:flex; align-items:center; gap:10px;">
                        <span class="airline-filter-price" style="color:#000000; font-weight:800;">₹ <?php echo number_format($aInfo['min']); ?></span>
                        <input type="checkbox" class="airline-checkbox" value="<?php echo htmlspecialchars($aCode); ?>" onchange="applyFilters();" style="width:17px; height:17px; accent-color:#0d3470; cursor:pointer;">
                    </span>
                </label>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- 6. Price Range -->
        <div class="filter-section">
            <h4 class="filter-title">Price Range</h4>
            <div class="price-range-wrap">
                <input type="range" id="priceRangeSlider" min="<?php echo floor($minPrice); ?>" max="<?php echo ceil($maxPrice); ?>" value="<?php echo ceil($maxPrice); ?>" class="price-slider" oninput="updatePriceSlider(this.value);" style="width: 100%; accent-color: #0d3470; cursor: pointer;">
                <div class="price-range-labels" style="display:flex; justify-content:space-between; margin-top:8px; font-size:13px; font-weight:800; color:#000000;">
                    <span style="color:#000000; font-weight:800;">₹ <?php echo number_format(floor($minPrice)); ?></span>
                    <span id="priceRangeMax" style="color:#000000; font-weight:800;">₹ <?php echo number_format(ceil($maxPrice)); ?></span>
                </div>
            </div>
        </div>

        <!-- 7. Connecting Airports (Screenshot 1) -->
        <?php if (!empty($connectingAirportsList)): ?>
        <div class="filter-section" id="connectingAirportsSection">
            <h4 class="filter-title">Connecting Airports</h4>
            <div class="connecting-airports-list">
                <?php 
                $airIdx = 0;
                foreach ($connectingAirportsList as $cCode => $cInfo): 
                    $airIdx++;
                    $isExtra = ($airIdx > 5);
                ?>
                <label class="custom-checkbox connect-airport-item <?php echo $isExtra ? 'extra-airport' : ''; ?>" style="display:<?php echo $isExtra ? 'none' : 'flex'; ?>; align-items:center; gap:10px; margin-bottom:9px; cursor:pointer;">
                    <input type="checkbox" class="connect-airport-cb" value="<?php echo htmlspecialchars($cCode); ?>" onchange="applyFilters();" style="width:17px; height:17px; accent-color:#0d3470; cursor:pointer;">
                    <span style="font-size:13.5px; font-weight:600; color:#1e293b;"><?php echo htmlspecialchars($cInfo['name']); ?></span>
                </label>
                <?php endforeach; ?>
            </div>
            <?php if (count($connectingAirportsList) > 5): ?>
            <button type="button" class="btn-more-airports" id="toggleMoreAirportsBtn" onclick="toggleMoreAirports();" style="background:none; border:none; color:#2563eb; font-size:13px; font-weight:700; cursor:pointer; padding:4px 0; margin-top:2px;">
                + <?php echo (count($connectingAirportsList) - 5); ?> Airports
            </button>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- 8. Markup Widget (Akbar Travels Franchise Parity - Screenshots 2 & 3) -->
        <div class="filter-section markup-filter-section" id="markupFilterSection">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <h4 class="filter-title" style="margin: 0; display: flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-chevron-up" style="font-size: 11px; color: #64748b;"></i> Markup
                </h4>
                <button type="button" id="btnResetMarkup" onclick="resetMarkup();" style="display: none; background: none; border: none; color: #2563eb; font-size: 13px; font-weight: 700; cursor: pointer; padding: 0;">Reset</button>
            </div>

            <!-- Radio Options: Journey/Pax vs Itinerary -->
            <div style="display: flex; align-items: center; gap: 18px; margin-bottom: 12px;">
                <label style="display: flex; align-items: center; gap: 7px; font-size: 13.5px; font-weight: 600; color: #1e293b; cursor: pointer;">
                    <input type="radio" name="markup_type" id="markupTypePax" value="pax" checked style="accent-color: #84cc16; width: 17px; height: 17px; cursor: pointer;">
                    <span>Journey/Pax</span>
                </label>
                <label style="display: flex; align-items: center; gap: 7px; font-size: 13.5px; font-weight: 600; color: #1e293b; cursor: pointer;">
                    <input type="radio" name="markup_type" id="markupTypeItinerary" value="itinerary" style="accent-color: #84cc16; width: 17px; height: 17px; cursor: pointer;">
                    <span>Itinerary</span>
                </label>
            </div>

            <!-- Amount Input & Calculate Button -->
            <div style="display: flex; gap: 8px; align-items: center;">
                <input type="number" id="markupAmountInput" placeholder="Amount" min="0" step="any" onkeydown="if(event.key==='Enter'){ applyMarkup(); }" style="flex: 1; min-width: 0; border: 1.5px solid #cbd5e1; border-radius: 6px; padding: 7px 10px; font-size: 13.5px; font-weight: 600; color: #0f172a; outline: none; background: #ffffff;">
                <button type="button" id="btnCalculateMarkup" onclick="applyMarkup();" style="background: #eab308; color: #000000; font-size: 13px; font-weight: 800; border: none; border-radius: 6px; padding: 8px 14px; cursor: pointer; transition: all 0.15s; white-space: nowrap;">
                    Calculate
                </button>
            </div>
        </div>

        <!-- B2B Net Guarantee Badge -->
        <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 12px; margin: 16px 20px 20px 20px; text-align: center;">
            <div style="font-size: 12px; font-weight: 800; color: #166534; display: flex; align-items: center; justify-content: center; gap: 6px;">
                <i class="fa-solid fa-shield-halved"></i> B2B NET GUARANTEE
            </div>
            <div style="font-size: 11px; color: #15803d; margin-top: 4px;">Direct Store Float Settlement</div>
        </div>

        <!-- Drawer Footer (Mobile Only) -->
        <div class="f-filter-drawer-footer">
            <button type="button" class="btn-apply-filters" onclick="toggleFilterDrawer(false)">
                Apply Filters
            </button>
        </div>
    </aside>

    <!-- Right Results Area -->
    <div>
        <!-- Sorting & Results Summary Bar -->
        <div class="f-results-top-bar" style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 14px 20px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px;" class="f-results-count-wrap">
                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    <strong style="font-size: 15px; color: #0f172a;" id="resultsCountText">
                        <?php if (!empty($isPairedIntlRt)): ?>
                            Showing <?php echo count($paired_itineraries); ?> Flights
                        <?php else: ?>
                            Showing <?php echo count($groupedOnward); ?> Flights (<?php echo $totalFaresCount; ?> Fares found)
                        <?php endif; ?>
                    </strong>
                    <span style="background: #e0f2fe; color: #0369a1; font-size: 11.5px; font-weight: 700; padding: 3px 8px; border-radius: 6px;">Live Benzy API Inventory</span>
                    <?php if (!empty($isPairedIntlRt)): ?>
                    <div class="intl-mode-toggle">
                        <button type="button" class="intl-mode-btn active" id="btnModePaired" onclick="toggleIntlRtViewMode('paired')">Paired Special Fares</button>
                        <button type="button" class="intl-mode-btn" id="btnModeSplit" onclick="toggleIntlRtViewMode('split')">Mix &amp; Match Columns</button>
                    </div>
                    <?php endif; ?>
                </div>
                <button type="button" class="btn-open-filter-drawer" onclick="toggleFilterDrawer(true)" title="Open Filters">
                    <i class="fa-solid fa-sliders"></i> Filters
                </button>
            </div>

            <!-- Sorting Tabs matching voyogos.com/flight -->
            <div class="f-sort-tabs-wrap" style="display: flex; gap: 8px; align-items: center;">
                <span class="f-sort-label" style="font-size: 12px; color: #64748b; font-weight: 600;">Sort By:</span>
                <div class="f-sort-tab active" onclick="sortFlights('cheapest', this)">
                    <i class="fa-solid fa-arrow-down-1-9"></i> CHEAPEST
                </div>
                <div class="f-sort-tab" onclick="sortFlights('fastest', this)">
                    <i class="fa-solid fa-bolt"></i> FASTEST
                </div>
                <div class="f-sort-tab" onclick="sortFlights('earliest', this)">
                    <i class="fa-solid fa-clock"></i> EARLIEST
                </div>
            </div>
        </div>

        <?php if ($is_roundtrip): ?>
        <?php if (!empty($isPairedIntlRt)): ?>
        <!-- ================================================================ -->
        <!-- INTERNATIONAL PAIRED ROUND TRIP VIEW (B2B Return Special + RT)   -->
        <!-- ================================================================ -->
        <div class="intl-rt-list" id="pairedIntlContainer">
            <?php foreach ($paired_itineraries as $pIdx => $card):
                $oOpts = $card['onward_options'] ?? array();
                $rOpts = $card['return_options'] ?? array();
                if (empty($oOpts) || empty($rOpts)) continue;
                $oFirst = $oOpts[0];
                $rFirst = $rOpts[0];
                $oDepTime = (string)($oFirst['departure_time'] ?? '06:00');
                $oDepHr   = (int)substr($oDepTime, 0, 2);
                $oDepSlot = ($oDepHr >= 5 && $oDepHr < 12) ? 'morning' : (($oDepHr >= 12 && $oDepHr < 18) ? 'afternoon' : (($oDepHr >= 18 && $oDepHr < 23) ? 'evening' : 'night'));
                $oArrHr   = (int)substr((string)($oFirst['arrival_time'] ?? '10:00'), 0, 2);
                $oArrSlot = ($oArrHr >= 5 && $oArrHr < 12) ? 'morning' : (($oArrHr >= 12 && $oArrHr < 18) ? 'afternoon' : (($oArrHr >= 18 && $oArrHr < 23) ? 'evening' : 'night'));
                $cPrice   = (float)($card['pair_gross'] ?? 0);
                $cNet     = (float)($card['pair_net'] ?? $cPrice);
                $cStops   = (int)($card['max_stops'] ?? ($card['stops'] ?? 0));
                $cDurMins = (int)($card['total_duration_mins'] ?? 240);
                $cAirlinesStr = strtoupper((string)$card['airline_code']) . (!empty($card['return_airline_code']) && strtoupper((string)$card['return_airline_code']) !== strtoupper((string)$card['airline_code']) ? (',' . strtoupper((string)$card['return_airline_code'])) : '');
                $cViaStr  = !empty($card['all_vias']) ? implode(',', $card['all_vias']) : '';
                $isRs     = (($card['search_fare_type'] ?? 'RT') === 'RS');
            ?>
            <div class="intl-rt-card"
                 id="intl_card_<?php echo $pIdx; ?>"
                 data-card-index="<?php echo $pIdx; ?>"
                 data-price="<?php echo $cPrice; ?>"
                 data-original-price="<?php echo $cPrice; ?>"
                 data-net-fare="<?php echo $cNet; ?>"
                 data-stops="<?php echo $cStops; ?>"
                 data-airline="<?php echo htmlspecialchars(strtoupper((string)$card['airline_code'])); ?>"
                 data-airlines="<?php echo htmlspecialchars($cAirlinesStr); ?>"
                 data-multi-airline="<?php echo !empty($card['is_multi_airline']) ? '1' : '0'; ?>"
                 data-refundable="<?php echo !empty($card['refundable']) ? '1' : '0'; ?>"
                 data-depslot="<?php echo $oDepSlot; ?>"
                 data-arrslot="<?php echo $oArrSlot; ?>"
                 data-via="<?php echo htmlspecialchars($cViaStr); ?>"
                 data-time="<?php echo htmlspecialchars(substr($oDepTime, 0, 5)); ?>"
                 data-duration-mins="<?php echo $cDurMins; ?>">

                <?php if ($pIdx === 0): ?>
                    <span class="intl-best-badge">Best Value</span>
                <?php elseif ($isRs): ?>
                    <span class="intl-rs-badge">Return Special Fare</span>
                <?php endif; ?>

                <div class="intl-card-head">
                    <div class="intl-airlines-summary">
                        <div class="intl-airline-badge">
                            <img src="<?php echo htmlspecialchars($oFirst['airline_logo']); ?>" alt="" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($oFirst['airline_name']); ?>&background=09204b&color=fff';">
                            <div>
                                <strong><?php echo htmlspecialchars($oFirst['airline_name']); ?></strong>
                                <span id="intlCardOnwardFn_<?php echo $pIdx; ?>"><?php echo htmlspecialchars($oFirst['flight_number']); ?></span>
                            </div>
                        </div>
                        <span style="color:#cbd5e1; font-weight:700;">|</span>
                        <div class="intl-airline-badge">
                            <img src="<?php echo htmlspecialchars($rFirst['airline_logo']); ?>" alt="" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($rFirst['airline_name']); ?>&background=09204b&color=fff';">
                            <div>
                                <strong><?php echo htmlspecialchars($rFirst['airline_name']); ?></strong>
                                <span id="intlCardReturnFn_<?php echo $pIdx; ?>"><?php echo htmlspecialchars($rFirst['flight_number']); ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="intl-price-cta">
                        <div class="intl-price-box">
                            <strong id="intlCardPrice_<?php echo $pIdx; ?>">₹ <span class="intl-display-price"><?php echo number_format(round($cPrice)); ?></span></strong>
                            <span id="intlCardNet_<?php echo $pIdx; ?>" class="intl-net-tag">Net: ₹ <?php echo number_format(round($cNet)); ?></span>
                            <div>
                                <a class="intl-details-link" onclick="toggleIntlCardDetails(<?php echo $pIdx; ?>, this)">+ Details</a>
                            </div>
                        </div>
                        <button type="button" class="intl-book-btn" onclick="bookIntlPairedCard(<?php echo $pIdx; ?>)">Book Now</button>
                    </div>
                </div>

                <div class="intl-card-grid">
                    <!-- Onward Column -->
                    <div class="intl-sector-col">
                        <div class="intl-sector-bar">
                            <span>Departure | <?php echo date('D, d M', strtotime($departDate)); ?> | <?php echo htmlspecialchars($oFirst['airline_name']); ?></span>
                            <span><?php echo htmlspecialchars($origCode); ?> &rarr; <?php echo htmlspecialchars($destCode); ?></span>
                        </div>
                        <div class="intl-legs-list">
                            <?php foreach ($oOpts as $oIdx => $opt):
                                $oS = (int)($opt['stops'] ?? 0);
                                $oStopTxt = ($oS === 0) ? 'Non-Stop' : ($oS . ' stop' . (!empty($opt['via']) ? (', Via ' . htmlspecialchars($opt['via'])) : ''));
                                $isHiddenO = ($oIdx >= 2);
                                $depTs = strtotime($departDate);
                                $arrTs = !empty($opt['arrival_date']) ? strtotime($opt['arrival_date']) : $depTs;
                                $isNextDayO = ($arrTs > $depTs) || (strtotime($opt['arrival_time']) < strtotime($opt['departure_time']));
                            ?>
                            <label class="intl-leg-opt <?php echo $oIdx === 0 ? 'active' : ''; ?> <?php echo $isHiddenO ? ('intl-extra-o-' . $pIdx) : ''; ?>" style="<?php echo $isHiddenO ? 'display:none;' : ''; ?>">
                                <input type="radio" class="intl-leg-radio" name="intl_onward_<?php echo $pIdx; ?>" value="<?php echo htmlspecialchars($opt['opt_key']); ?>" <?php echo $oIdx === 0 ? 'checked' : ''; ?> onchange="onSelectIntlLeg(<?php echo $pIdx; ?>, 'onward', this)">
                                <div class="intl-leg-times">
                                    <div class="intl-time-pt">
                                        <strong><?php echo htmlspecialchars($opt['departure_time']); ?></strong>
                                        <span><?php echo htmlspecialchars($origCode); ?></span>
                                    </div>
                                    <div class="intl-leg-dur">
                                        <span><?php echo htmlspecialchars($opt['duration'] ?? '02h 15m'); ?></span>
                                        <div class="intl-dur-line"></div>
                                        <span style="color: <?php echo $oS === 0 ? '#16a34a' : '#d97706'; ?>;"><?php echo $oStopTxt; ?></span>
                                    </div>
                                    <div class="intl-time-pt" style="text-align:right;">
                                        <strong><?php echo htmlspecialchars($opt['arrival_time']); ?></strong>
                                        <span><?php echo htmlspecialchars($destCode); ?></span>
                                        <?php if ($isNextDayO): ?><small>Next Day</small><?php endif; ?>
                                    </div>
                                </div>
                                <?php if (!empty($opt['seats_left'])): ?>
                                <span class="intl-seats-pill"><?php echo (int)$opt['seats_left']; ?> LEFT</span>
                                <?php endif; ?>
                            </label>
                            <?php endforeach; ?>
                            <?php if (count($oOpts) > 2): ?>
                            <button type="button" class="intl-more-btn" onclick="toggleIntlExtraLegs('intl-extra-o-<?php echo $pIdx; ?>', this, <?php echo count($oOpts) - 2; ?>)">
                                <?php echo count($oOpts) - 2; ?> More Flights +
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Return Column -->
                    <div class="intl-sector-col">
                        <div class="intl-sector-bar">
                            <span>Return | <?php echo date('D, d M', strtotime($returnDate)); ?> | <?php echo htmlspecialchars($rFirst['airline_name']); ?></span>
                            <span><?php echo htmlspecialchars($destCode); ?> &rarr; <?php echo htmlspecialchars($origCode); ?></span>
                        </div>
                        <div class="intl-legs-list">
                            <?php foreach ($rOpts as $rIdx => $ropt):
                                $rS = (int)($ropt['stops'] ?? 0);
                                $rStopTxt = ($rS === 0) ? 'Non-Stop' : ($rS . ' stop' . (!empty($ropt['via']) ? (', Via ' . htmlspecialchars($ropt['via'])) : ''));
                                $isHiddenR = ($rIdx >= 2);
                                $rDepTs = strtotime($returnDate);
                                $rArrTs = !empty($ropt['arrival_date']) ? strtotime($ropt['arrival_date']) : $rDepTs;
                                $isNextDayR = ($rArrTs > $rDepTs) || (strtotime($ropt['arrival_time']) < strtotime($ropt['departure_time']));
                            ?>
                            <label class="intl-leg-opt <?php echo $rIdx === 0 ? 'active' : ''; ?> <?php echo $isHiddenR ? ('intl-extra-r-' . $pIdx) : ''; ?>" style="<?php echo $isHiddenR ? 'display:none;' : ''; ?>">
                                <input type="radio" class="intl-leg-radio" name="intl_return_<?php echo $pIdx; ?>" value="<?php echo htmlspecialchars($ropt['opt_key']); ?>" <?php echo $rIdx === 0 ? 'checked' : ''; ?> onchange="onSelectIntlLeg(<?php echo $pIdx; ?>, 'return', this)">
                                <div class="intl-leg-times">
                                    <div class="intl-time-pt">
                                        <strong><?php echo htmlspecialchars($ropt['departure_time']); ?></strong>
                                        <span><?php echo htmlspecialchars($destCode); ?></span>
                                    </div>
                                    <div class="intl-leg-dur">
                                        <span><?php echo htmlspecialchars($ropt['duration'] ?? '02h 15m'); ?></span>
                                        <div class="intl-dur-line"></div>
                                        <span style="color: <?php echo $rS === 0 ? '#16a34a' : '#d97706'; ?>;"><?php echo $rStopTxt; ?></span>
                                    </div>
                                    <div class="intl-time-pt" style="text-align:right;">
                                        <strong><?php echo htmlspecialchars($ropt['arrival_time']); ?></strong>
                                        <span><?php echo htmlspecialchars($origCode); ?></span>
                                        <?php if ($isNextDayR): ?><small>Next Day</small><?php endif; ?>
                                    </div>
                                </div>
                                <?php if (!empty($ropt['seats_left'])): ?>
                                <span class="intl-seats-pill"><?php echo (int)$ropt['seats_left']; ?> LEFT</span>
                                <?php endif; ?>
                            </label>
                            <?php endforeach; ?>
                            <?php if (count($rOpts) > 2): ?>
                            <button type="button" class="intl-more-btn" onclick="toggleIntlExtraLegs('intl-extra-r-<?php echo $pIdx; ?>', this, <?php echo count($rOpts) - 2; ?>)">
                                <?php echo count($rOpts) - 2; ?> More Flights +
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php if (!empty($card['notice'])): ?>
                <div class="intl-card-foot">
                    <i class="fa-solid fa-circle-info" style="color: #0284c7;"></i>
                    <span><?php echo htmlspecialchars($card['notice']); ?></span>
                </div>
                <?php endif; ?>

                <div class="intl-details-drawer" id="intlDetailsDrawer_<?php echo $pIdx; ?>">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div>
                            <strong style="color: #09204b;">Outbound Baggage &amp; Flight:</strong>
                            <div><?php echo htmlspecialchars($oFirst['flight_number'] . ' | Check-in: ' . ($oFirst['baggage'] ?? '15 Kg') . ' | Cabin: 7 Kg'); ?></div>
                        </div>
                        <div>
                            <strong style="color: #09204b;">Return Baggage &amp; Flight:</strong>
                            <div><?php echo htmlspecialchars($rFirst['flight_number'] . ' | Check-in: ' . ($rFirst['baggage'] ?? '15 Kg') . ' | Cabin: 7 Kg'); ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div id="noIntlFilterMatchMsg" style="display:none; background:#fff; border:1.5px solid #e2e8f0; border-radius:12px; padding:40px 20px; text-align:center; margin-bottom:24px;">
            <i class="fa-solid fa-plane-slash" style="font-size: 36px; color: #94a3b8; margin-bottom: 10px; display: block;"></i>
            <h4 style="font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 6px;">No flights match your filters</h4>
            <p style="color: #64748b; font-size: 13px; margin-bottom: 14px;">Try adjusting your selected stops, airlines, times or price range.</p>
            <button type="button" onclick="resetAllFilters();" style="background:#09204b; color:#fff; border:none; border-radius:6px; padding:8px 20px; font-weight:700; cursor:pointer;">Clear All Filters</button>
        </div>

        <form action="<?php echo site_url('franchise/flight_review'); ?>" method="POST" id="intlPairedBookingForm" style="display:none;">
            <input type="hidden" name="is_roundtrip" value="1">
            <input type="hidden" name="trip_type" value="roundtrip">
            <input type="hidden" name="flight_type" value="I">
            <input type="hidden" name="is_international" value="1">
            <input type="hidden" name="search_fare_type" id="ipf_search_fare_type" value="RS">
            <input type="hidden" name="paired_gross_fare" id="ipf_paired_gross_fare" value="">
            <input type="hidden" name="paired_net_fare" id="ipf_paired_net_fare" value="">
            <input type="hidden" name="net_fare" id="ipf_net_fare" value="">
            <input type="hidden" name="display_price" id="ipf_display_price" value="">
            <input type="hidden" name="markup_amount" id="ipf_markup_amount" value="0">
            <input type="hidden" name="markup_type" id="ipf_markup_type" value="pax">
            <input type="hidden" name="onward_sp_amount" id="ipf_onward_sp_amount" value="">
            <input type="hidden" name="return_sp_amount" id="ipf_return_sp_amount" value="">
            <input type="hidden" name="origin" value="<?php echo htmlspecialchars($origCode); ?>">
            <input type="hidden" name="destination" value="<?php echo htmlspecialchars($destCode); ?>">
            <input type="hidden" name="from_city" value="<?php echo htmlspecialchars($fromCity); ?>">
            <input type="hidden" name="to_city" value="<?php echo htmlspecialchars($toCity); ?>">
            <input type="hidden" name="tui" id="ipf_tui" value="">
            <input type="hidden" name="return_tui" id="ipf_return_tui" value="">
            <input type="hidden" name="flight_id" id="ipf_flight_id" value="">
            <input type="hidden" name="airline_name" id="ipf_airline_name" value="">
            <input type="hidden" name="airline_logo" id="ipf_airline_logo" value="">
            <input type="hidden" name="airline_code" id="ipf_airline_code" value="">
            <input type="hidden" name="flight_number" id="ipf_flight_number" value="">
            <input type="hidden" name="from_code" value="<?php echo htmlspecialchars($origCode); ?>">
            <input type="hidden" name="to_code" value="<?php echo htmlspecialchars($destCode); ?>">
            <input type="hidden" name="departure_time" id="ipf_departure_time" value="">
            <input type="hidden" name="arrival_time" id="ipf_arrival_time" value="">
            <input type="hidden" name="departure_date" value="<?php echo htmlspecialchars($departDate); ?>">
            <input type="hidden" name="price" id="ipf_price" value="">
            <input type="hidden" name="flight_index" id="ipf_flight_index" value="">
            <input type="hidden" name="duration" id="ipf_duration" value="">
            <input type="hidden" name="stops" id="ipf_stops" value="">
            <input type="hidden" name="via" id="ipf_via" value="">
            <input type="hidden" name="baggage" id="ipf_baggage" value="">
            <input type="hidden" name="aircraft" id="ipf_aircraft" value="">
            <input type="hidden" name="departure_terminal" id="ipf_departure_terminal" value="">
            <input type="hidden" name="arrival_terminal" id="ipf_arrival_terminal" value="">
            <input type="hidden" name="arrival_date" id="ipf_arrival_date" value="">
            <input type="hidden" name="segments" id="ipf_segments" value="">
            <input type="hidden" name="connections" id="ipf_connections" value="">
            <input type="hidden" name="return_airline_name" id="ipf_return_airline_name" value="">
            <input type="hidden" name="return_airline_logo" id="ipf_return_airline_logo" value="">
            <input type="hidden" name="return_airline_code" id="ipf_return_airline_code" value="">
            <input type="hidden" name="return_flight_number" id="ipf_return_flight_number" value="">
            <input type="hidden" name="return_from_code" value="<?php echo htmlspecialchars($destCode); ?>">
            <input type="hidden" name="return_to_code" value="<?php echo htmlspecialchars($origCode); ?>">
            <input type="hidden" name="return_departure_time" id="ipf_return_departure_time" value="">
            <input type="hidden" name="return_arrival_time" id="ipf_return_arrival_time" value="">
            <input type="hidden" name="return_date" value="<?php echo htmlspecialchars($returnDate); ?>">
            <input type="hidden" name="return_departure_date" value="<?php echo htmlspecialchars($returnDate); ?>">
            <input type="hidden" name="return_price" id="ipf_return_price" value="">
            <input type="hidden" name="return_flight_index" id="ipf_return_flight_index" value="">
            <input type="hidden" name="return_duration" id="ipf_return_duration" value="">
            <input type="hidden" name="return_stops" id="ipf_return_stops" value="">
            <input type="hidden" name="return_via" id="ipf_return_via" value="">
            <input type="hidden" name="return_baggage" id="ipf_return_baggage" value="">
            <input type="hidden" name="return_aircraft" id="ipf_return_aircraft" value="">
            <input type="hidden" name="return_departure_terminal" id="ipf_return_departure_terminal" value="">
            <input type="hidden" name="return_arrival_terminal" id="ipf_return_arrival_terminal" value="">
            <input type="hidden" name="return_arrival_date" id="ipf_return_arrival_date" value="">
            <input type="hidden" name="return_segments" id="ipf_return_segments" value="">
            <input type="hidden" name="return_connections" id="ipf_return_connections" value="">
            <input type="hidden" name="onward_fare_type" value="Retail">
            <input type="hidden" name="return_fare_type" value="Retail">
            <input type="hidden" name="adults" value="<?php echo (int)($search_query['adults'] ?? 1); ?>">
            <input type="hidden" name="children" value="<?php echo (int)($search_query['children'] ?? 0); ?>">
            <input type="hidden" name="infants" value="<?php echo (int)($search_query['infants'] ?? 0); ?>">
            <input type="hidden" name="cabin_class" value="<?php echo htmlspecialchars($cabinClass); ?>">
            <input type="hidden" name="refundable" id="ipf_refundable" value="1">
            <input type="hidden" name="is_refundable" id="ipf_is_refundable" value="1">
            <input type="hidden" name="onward_refundable" id="ipf_onward_refundable" value="1">
            <input type="hidden" name="return_refundable" id="ipf_return_refundable" value="1">
        </form>

        <script>
        const pairedIntlData = <?php echo json_encode($paired_itineraries); ?>;

        window.toggleIntlExtraLegs = function(cls, btn, count) {
            const els = document.querySelectorAll('.' + cls);
            if (!els.length) return;
            const open = (els[0].style.display === 'none' || els[0].style.display === '');
            els.forEach(el => el.style.display = open ? 'flex' : 'none');
            btn.textContent = open ? 'Show Less -' : (count + ' More Flights +');
        };

        window.toggleIntlCardDetails = function(cardIdx, link) {
            const drawer = document.getElementById('intlDetailsDrawer_' + cardIdx);
            if (!drawer) return;
            const open = (drawer.style.display === 'none' || drawer.style.display === '');
            drawer.style.display = open ? 'block' : 'none';
            if (link) link.textContent = open ? '- Details' : '+ Details';
        };

        function getActivePairMeta(cardIdx, sectorChanged) {
            const cardObj = pairedIntlData[cardIdx];
            if (!cardObj) return null;
            const cardEl = document.getElementById('intl_card_' + cardIdx);
            const oRadio = document.querySelector('input[name="intl_onward_' + cardIdx + '"]:checked');
            const rRadio = document.querySelector('input[name="intl_return_' + cardIdx + '"]:checked');
            if (!oRadio || !rRadio) return null;

            const pairKey = oRadio.value + '||' + rRadio.value;
            let pairMeta = cardObj.valid_pairs ? cardObj.valid_pairs[pairKey] : null;
            if (!pairMeta && cardObj.valid_pairs && sectorChanged) {
                const prefix = (sectorChanged === 'onward') ? (oRadio.value + '||') : ('||' + rRadio.value);
                const matchedKey = Object.keys(cardObj.valid_pairs).find(k => (sectorChanged === 'onward' ? k.startsWith(prefix) : k.endsWith(prefix)));
                if (matchedKey) {
                    pairMeta = cardObj.valid_pairs[matchedKey];
                    const parts = matchedKey.split('||');
                    const targetName = (sectorChanged === 'onward') ? ('intl_return_' + cardIdx) : ('intl_onward_' + cardIdx);
                    const targetVal = (sectorChanged === 'onward') ? parts[1] : parts[0];
                    const matchRadio = document.querySelector('input[name="' + targetName + '"][value="' + CSS.escape(targetVal) + '"]');
                    if (matchRadio) {
                        matchRadio.checked = true;
                        if (cardEl) {
                            cardEl.querySelectorAll('input[name="' + targetName + '"]').forEach(rb => {
                                const lbl = rb.closest('.intl-leg-opt');
                                if (lbl) lbl.classList.toggle('active', rb.checked);
                            });
                        }
                    }
                }
            }
            if (!pairMeta && cardObj.valid_pairs) {
                pairMeta = Object.values(cardObj.valid_pairs)[0] || null;
            }
            return { cardObj, cardEl, pairMeta };
        }

        window.onSelectIntlLeg = function(cardIdx, sector, radio) {
            const cardEl = document.getElementById('intl_card_' + cardIdx);
            if (cardEl) {
                const nameSel = (sector === 'onward') ? ('intl_onward_' + cardIdx) : ('intl_return_' + cardIdx);
                cardEl.querySelectorAll('input[name="' + nameSel + '"]').forEach(rb => {
                    const lbl = rb.closest('.intl-leg-opt');
                    if (lbl) lbl.classList.toggle('active', rb.checked);
                });
            }

            const ctx = getActivePairMeta(cardIdx, sector);
            if (!ctx) return;
            const { cardObj, pairMeta } = ctx;

            const activeO = (cardObj.onward_options || []).find(o => o.opt_key === (document.querySelector('input[name="intl_onward_' + cardIdx + '"]:checked') || {}).value) || cardObj.onward_options[0];
            const activeR = (cardObj.return_options || []).find(r => r.opt_key === (document.querySelector('input[name="intl_return_' + cardIdx + '"]:checked') || {}).value) || cardObj.return_options[0];
            const fnO = document.getElementById('intlCardOnwardFn_' + cardIdx);
            const fnR = document.getElementById('intlCardReturnFn_' + cardIdx);
            if (activeO && fnO) fnO.textContent = activeO.flight_number;
            if (activeR && fnR) fnR.textContent = activeR.flight_number;

            if (pairMeta) {
                const baseGross = Math.round(pairMeta.pair_gross);
                const netFare = Math.round(pairMeta.pair_net || baseGross);
                const add = (typeof getIntlMarkupAddition === 'function') ? getIntlMarkupAddition() : 0;
                const dispGross = Math.round(baseGross + add);
                const priceEl = document.getElementById('intlCardPrice_' + cardIdx);
                const netEl = document.getElementById('intlCardNet_' + cardIdx);
                if (priceEl) priceEl.innerHTML = '₹ <span class="intl-display-price">' + dispGross.toLocaleString('en-IN') + '</span>';
                if (netEl) netEl.textContent = 'Net: ₹ ' + netFare.toLocaleString('en-IN');
                if (cardEl) {
                    cardEl.setAttribute('data-original-price', baseGross);
                    cardEl.setAttribute('data-price', dispGross);
                    cardEl.setAttribute('data-net-fare', netFare);
                }
            }
        };

        window.bookIntlPairedCard = function(cardIdx) {
            const ctx = getActivePairMeta(cardIdx, '');
            if (!ctx) return;
            const { cardObj, pairMeta: foundMeta } = ctx;
            const oKey = (document.querySelector('input[name="intl_onward_' + cardIdx + '"]:checked') || {}).value || cardObj.onward_options[0].opt_key;
            const rKey = (document.querySelector('input[name="intl_return_' + cardIdx + '"]:checked') || {}).value || cardObj.return_options[0].opt_key;
            const activeO = (cardObj.onward_options || []).find(o => o.opt_key === oKey) || cardObj.onward_options[0];
            const activeR = (cardObj.return_options || []).find(r => r.opt_key === rKey) || cardObj.return_options[0];
            const pairMeta = foundMeta || {
                pair_gross: cardObj.pair_gross,
                pair_net: cardObj.pair_net,
                alloc_onward_gross: Math.round(cardObj.pair_gross / 2),
                alloc_return_gross: cardObj.pair_gross - Math.round(cardObj.pair_gross / 2),
                sp_onward_amount: Math.round(cardObj.pair_net / 2),
                sp_return_amount: cardObj.pair_net - Math.round(cardObj.pair_net / 2),
                onward_index: activeO.flight_index,
                return_index: activeR.flight_index,
                tui: activeO.tui || cardObj.tui,
                return_tui: activeR.tui || cardObj.return_tui
            };

            const add = (typeof getIntlMarkupAddition === 'function') ? getIntlMarkupAddition() : 0;
            const mAmt = (typeof currentMarkupAmount !== 'undefined') ? currentMarkupAmount : 0;
            const mType = (typeof currentMarkupType !== 'undefined') ? currentMarkupType : 'pax';

            const setVal = (id, v) => { const el = document.getElementById(id); if (el) el.value = v; };
            setVal('ipf_search_fare_type', cardObj.search_fare_type || 'RS');
            setVal('ipf_paired_gross_fare', pairMeta.pair_gross);
            setVal('ipf_paired_net_fare', pairMeta.pair_net);
            setVal('ipf_net_fare', pairMeta.pair_net);
            setVal('ipf_display_price', Math.round(pairMeta.pair_gross + add));
            setVal('ipf_markup_amount', mAmt);
            setVal('ipf_markup_type', mType);
            setVal('ipf_onward_sp_amount', pairMeta.sp_onward_amount);
            setVal('ipf_return_sp_amount', pairMeta.sp_return_amount);
            setVal('ipf_tui', pairMeta.tui || cardObj.tui || '');
            setVal('ipf_return_tui', pairMeta.return_tui || cardObj.return_tui || '');
            setVal('ipf_flight_id', pairMeta.tui || cardObj.tui || '');
            setVal('ipf_airline_name', activeO.airline_name);
            setVal('ipf_airline_logo', activeO.airline_logo);
            setVal('ipf_airline_code', activeO.airline_code || cardObj.airline_code || '');
            setVal('ipf_flight_number', activeO.flight_number);
            setVal('ipf_departure_time', activeO.departure_time);
            setVal('ipf_arrival_time', activeO.arrival_time);
            setVal('ipf_price', pairMeta.alloc_onward_gross);
            setVal('ipf_flight_index', pairMeta.onward_index || activeO.flight_index || '');
            setVal('ipf_duration', activeO.duration || '');
            setVal('ipf_stops', activeO.stops || 0);
            setVal('ipf_via', activeO.via || '');
            setVal('ipf_baggage', activeO.baggage || '');
            setVal('ipf_aircraft', activeO.aircraft || '');
            setVal('ipf_departure_terminal', activeO.departure_terminal || '');
            setVal('ipf_arrival_terminal', activeO.arrival_terminal || '');
            setVal('ipf_arrival_date', activeO.arrival_date || '');
            setVal('ipf_segments', JSON.stringify(activeO.segments || []));
            setVal('ipf_connections', JSON.stringify(activeO.connections || []));
            setVal('ipf_return_airline_name', activeR.airline_name);
            setVal('ipf_return_airline_logo', activeR.airline_logo);
            setVal('ipf_return_airline_code', activeR.airline_code || cardObj.return_airline_code || '');
            setVal('ipf_return_flight_number', activeR.flight_number);
            setVal('ipf_return_departure_time', activeR.departure_time);
            setVal('ipf_return_arrival_time', activeR.arrival_time);
            setVal('ipf_return_price', pairMeta.alloc_return_gross);
            setVal('ipf_return_flight_index', pairMeta.return_index || activeR.flight_index || '');
            setVal('ipf_return_duration', activeR.duration || '');
            setVal('ipf_return_stops', activeR.stops || 0);
            setVal('ipf_return_via', activeR.via || '');
            setVal('ipf_return_baggage', activeR.baggage || '');
            setVal('ipf_return_aircraft', activeR.aircraft || '');
            setVal('ipf_return_departure_terminal', activeR.departure_terminal || '');
            setVal('ipf_return_arrival_terminal', activeR.arrival_terminal || '');
            setVal('ipf_return_arrival_date', activeR.arrival_date || '');
            setVal('ipf_return_segments', JSON.stringify(activeR.segments || []));
            setVal('ipf_return_connections', JSON.stringify(activeR.connections || []));
            const refFlag = cardObj.refundable ? '1' : '0';
            setVal('ipf_refundable', refFlag);
            setVal('ipf_is_refundable', refFlag);
            setVal('ipf_onward_refundable', refFlag);
            setVal('ipf_return_refundable', refFlag);

            document.getElementById('intlPairedBookingForm').submit();
        };

        window.toggleIntlRtViewMode = function(mode) {
            const pairedWrap = document.getElementById('pairedIntlContainer');
            const splitWrap = document.getElementById('rtCustomSplitWrap');
            const stickyBar = document.getElementById('roundTripStickyBar');
            const btnP = document.getElementById('btnModePaired');
            const btnS = document.getElementById('btnModeSplit');
            if (!pairedWrap || !splitWrap) return;
            if (mode === 'split') {
                pairedWrap.style.display = 'none';
                splitWrap.style.display = 'block';
                if (stickyBar) stickyBar.style.display = '';
                if (btnP) btnP.classList.remove('active');
                if (btnS) btnS.classList.add('active');
            } else {
                pairedWrap.style.display = 'flex';
                splitWrap.style.display = 'none';
                if (stickyBar) stickyBar.style.display = 'none';
                if (btnS) btnS.classList.remove('active');
                if (btnP) btnP.classList.add('active');
            }
            applyFilters();
        };
        </script>
        <?php endif; ?>

        <div id="rtCustomSplitWrap" style="<?php echo !empty($isPairedIntlRt) ? 'display:none;' : ''; ?>">
        <!-- Mobile Dual Sector Switcher Tabs (Screenshot 3 Parity) -->
        <div class="f-rt-mobile-tabs">
            <div class="f-rt-tab active" id="fRtTabOnward" onclick="switchRtSector('onward')">
                <span class="f-rt-tab-badge"><i class="fa-solid fa-plane-departure"></i> DEPARTURE</span>
                <strong class="f-rt-tab-route"><?php echo htmlspecialchars($origCode); ?> &rarr; <?php echo htmlspecialchars($destCode); ?></strong>
                <span class="f-rt-tab-date"><?php echo date('d M, D', strtotime($departDate)); ?></span>
            </div>
            <div class="f-rt-tab" id="fRtTabReturn" onclick="switchRtSector('return')">
                <span class="f-rt-tab-badge"><i class="fa-solid fa-plane-arrival"></i> RETURN</span>
                <strong class="f-rt-tab-route"><?php echo htmlspecialchars($destCode); ?> &rarr; <?php echo htmlspecialchars($origCode); ?></strong>
                <span class="f-rt-tab-date"><?php echo date('d M, D', strtotime($returnDate)); ?></span>
            </div>
        </div>

        <!-- ================================================================ -->
        <!-- ROUND TRIP DUAL SECTOR LAYOUT (Onward Left + Return Right)       -->
        <!-- ================================================================ -->
        <div class="f-roundtrip-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 80px;">
            
            <!-- 1. Onward Flights Column -->
            <div id="rtColOnward" class="f-rt-sector-col f-mobile-active-col">
                <div style="background: #09204b; color: #ffffff; padding: 12px 16px; border-radius: 10px 10px 0 0; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <span style="font-size: 11px; text-transform: uppercase; color: #93c5fd; font-weight: 700; display: block;">DEPARTURE FLIGHT</span>
                        <strong style="font-size: 15px;"><?php echo htmlspecialchars($origCode); ?> &rarr; <?php echo htmlspecialchars($destCode); ?></strong>
                    </div>
                    <span style="font-size: 12px; background: rgba(255,255,255,0.15); padding: 3px 8px; border-radius: 4px; font-weight: 700;">
                        <?php echo date('d M, D', strtotime($departDate)); ?>
                    </span>
                </div>

                <div style="background: #ffffff; border: 1.5px solid #e2e8f0; border-top: none; border-radius: 0 0 10px 10px; padding: 12px; display: flex; flex-direction: column; gap: 12px;" id="onwardFlightGroup">
                    <?php foreach ($groupedOnward as $gIdx => $g): 
                        $gDepTime  = $g['departure_time'] ?? '';
                        $gArrTime  = $g['arrival_time'] ?? '';
                        $gDuration = $g['duration'] ?? '';
                        $gStops    = (int)($g['stops'] ?? 0);
                        $gAlCode   = strtoupper($g['airline_code'] ?? '6E');
                        $gMinPrice = (float)($g['min_price'] ?? 0);
                        $gMinNet   = (float)($g['min_net_fare'] ?? ($gMinPrice * 0.92));

                        $depHour = (int)substr($gDepTime, 0, 2);
                        $depSlot = 'night';
                        if ($depHour >= 5 && $depHour < 12) $depSlot = 'morning';
                        elseif ($depHour >= 12 && $depHour < 18) $depSlot = 'afternoon';
                        elseif ($depHour >= 18 && $depHour < 23) $depSlot = 'evening';

                        $arrHour = (int)substr($gArrTime, 0, 2);
                        $arrSlot = 'night';
                        if ($arrHour >= 5 && $arrHour < 12) $arrSlot = 'morning';
                        elseif ($arrHour >= 12 && $arrHour < 18) $arrSlot = 'afternoon';
                        elseif ($arrHour >= 18 && $arrHour < 23) $arrSlot = 'evening';

                        $viaAirport = !empty($g['via']) ? strtoupper($g['via']) : '';
                        $faresList  = !empty($g['fares']) ? $g['fares'] : array();
                        if (empty($faresList)) continue;
                    ?>
                    <div class="rt-group-card onward-group-card <?php echo ($gIdx === 0) ? 'active-flight' : ''; ?>" 
                         id="onward_group_<?php echo $gIdx; ?>"
                         data-idx="<?php echo $gIdx; ?>" 
                         data-original-price="<?php echo $gMinPrice; ?>"
                         data-price="<?php echo $gMinPrice; ?>" 
                         data-net-fare="<?php echo $gMinNet; ?>"
                         data-stops="<?php echo $gStops; ?>" 
                         data-airline="<?php echo htmlspecialchars($gAlCode); ?>" 
                         data-time="<?php echo htmlspecialchars($gDepTime); ?>"
                         data-depslot="<?php echo $depSlot; ?>"
                         data-arrslot="<?php echo $arrSlot; ?>"
                         data-refundable="<?php echo !empty($g['has_refundable']) ? '1' : '0'; ?>"
                         data-via="<?php echo htmlspecialchars($viaAirport); ?>">
                        
                        <!-- Flight Schedule Header (Akbar Travels layout) -->
                        <div class="rt-group-header">
                            <div class="rt-group-airline">
                                <img src="<?php echo htmlspecialchars($g['airline_logo']); ?>" alt="<?php echo htmlspecialchars($g['airline_name']); ?>" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($g['airline_name']); ?>&background=0d3470&color=fff';">
                                <div>
                                    <strong><?php echo htmlspecialchars($g['airline_name']); ?></strong>
                                    <span><?php echo htmlspecialchars($g['flight_number']); ?></span>
                                </div>
                            </div>
                            <div class="rt-group-schedule">
                                <div class="rt-sched-point">
                                    <span class="rt-sched-time"><?php echo htmlspecialchars($g['departure_time']); ?></span>
                                    <span class="rt-sched-code"><?php echo htmlspecialchars($g['from_code']); ?></span>
                                </div>
                                <div class="rt-sched-dur">
                                    <span><?php echo htmlspecialchars($g['duration']); ?></span>
                                    <div class="rt-sched-line"></div>
                                    <span class="rt-sched-stops" style="color: <?php echo ($gStops == 0) ? '#166534' : '#d97706'; ?>;">
                                        <?php echo ($gStops == 0) ? 'Non stop' : ($gStops . ' Stop'); ?>
                                    </span>
                                </div>
                                <div class="rt-sched-point">
                                    <span class="rt-sched-time"><?php echo htmlspecialchars($g['arrival_time']); ?></span>
                                    <span class="rt-sched-code"><?php echo htmlspecialchars($g['to_code']); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Fares List (Akbar Travels multi-fare brands) -->
                        <div class="rt-fares-list">
                            <?php 
                            foreach ($faresList as $fIdx => $f): 
                                $fGross    = (float)($f['price'] ?? 0);
                                if ($fGross <= 0) continue;
                                $fNet      = (float)($f['net_fare'] ?? ($f['base_fare'] ?? ($fGross * 0.92)));
                                $fLabel    = $f['fare_label'] ?? ($f['fare_name'] ?? ($f['fare_type'] ?? 'SAVER'));
                                $fCode     = $f['fare_code'] ?? ($f['fbc'] ?? ($f['FareBasisCode'] ?? ''));
                                $fBaggage  = $f['baggage'] ?? ($g['baggage'] ?? '');
                                $isRef     = !empty($f['refundable']);
                                $isExtra   = ($fIdx >= 2); // Show top 2 fares by default, collapse remaining
                                $rowFareId = 'o_' . $gIdx . '_' . $fIdx;
                                $isChecked = ($gIdx === 0 && $fIdx === 0);
                            ?>
                            <label class="rt-fare-row onward-fare-item <?php echo $isExtra ? 'rt-extra-fare rt-extra-fare-o-' . $gIdx : ''; ?> <?php echo $isChecked ? 'selected-fare' : ''; ?>" 
                                   id="fare_row_<?php echo $rowFareId; ?>"
                                   style="<?php echo $isExtra ? 'display: none;' : ''; ?>"
                                   data-original-price="<?php echo $fGross; ?>"
                                   data-price="<?php echo $fGross; ?>"
                                   data-net-fare="<?php echo $fNet; ?>"
                                   data-stops="<?php echo $gStops; ?>"
                                   data-airline="<?php echo htmlspecialchars($gAlCode); ?>"
                                   data-depslot="<?php echo $depSlot; ?>"
                                   data-refundable="<?php echo $isRef ? '1' : '0'; ?>">
                                
                                <input type="radio" 
                                       name="selected_onward_fare" 
                                       value="<?php echo $rowFareId; ?>" 
                                       <?php echo $isChecked ? 'checked' : ''; ?>
                                       onchange="updateRoundTripSelection(); onOnwardFlightSelectedMobile();"
                                       data-id="<?php echo htmlspecialchars($f['id'] ?? ('FL_' . $gAlCode . '_' . $fIdx)); ?>"
                                       data-airline-name="<?php echo htmlspecialchars($g['airline_name']); ?>"
                                       data-flight-number="<?php echo htmlspecialchars($g['flight_number']); ?>"
                                       data-airline-code="<?php echo htmlspecialchars($g['airline_code']); ?>"
                                       data-airline-logo="<?php echo htmlspecialchars($g['airline_logo']); ?>"
                                       data-flight-index="<?php echo htmlspecialchars($f['flight_index'] ?? ($gAlCode . '|1')); ?>"
                                       data-departure-time="<?php echo htmlspecialchars($g['departure_time']); ?>"
                                       data-arrival-time="<?php echo htmlspecialchars($g['arrival_time']); ?>"
                                       data-from-code="<?php echo htmlspecialchars($g['from_code']); ?>"
                                       data-to-code="<?php echo htmlspecialchars($g['to_code']); ?>"
                                       data-stops="<?php echo $g['stops']; ?>"
                                       data-duration="<?php echo htmlspecialchars($g['duration']); ?>"
                                       data-via="<?php echo htmlspecialchars($viaAirport); ?>"
                                       data-price="<?php echo $fGross; ?>"
                                       data-net-fare="<?php echo $fNet; ?>"
                                       data-fare-label="<?php echo htmlspecialchars($fLabel); ?>"
                                       data-fare-code="<?php echo htmlspecialchars($fCode); ?>"
                                       data-baggage="<?php echo htmlspecialchars($fBaggage); ?>"
                                       data-aircraft="<?php echo htmlspecialchars($f['aircraft'] ?? ($g['aircraft'] ?? '')); ?>"
                                       data-departure-terminal="<?php echo htmlspecialchars($f['departure_terminal'] ?? ($g['departure_terminal'] ?? '')); ?>"
                                       data-arrival-terminal="<?php echo htmlspecialchars($f['arrival_terminal'] ?? ($g['arrival_terminal'] ?? '')); ?>"
                                       data-arrival-date="<?php echo htmlspecialchars($f['arrival_date'] ?? ($g['arrival_date_raw'] ?? '')); ?>"
                                       data-segments="<?php echo htmlspecialchars(json_encode($f['segments'] ?? ($g['segments'] ?? array())), ENT_QUOTES, 'UTF-8'); ?>"
                                       data-connections="<?php echo htmlspecialchars(json_encode($f['connections'] ?? ($g['connections'] ?? array())), ENT_QUOTES, 'UTF-8'); ?>"
                                       data-refundable="<?php echo $isRef ? '1' : '0'; ?>"
                                       data-hold="<?php echo (!empty($f['hold']) && ($f['hold'] === true || $f['hold'] === '1' || $f['hold'] === 1 || $f['hold'] === 'true')) ? '1' : '0'; ?>"
                                       data-hold-info="<?php echo htmlspecialchars($f['hold_info'] ?? ''); ?>"
                                >

                                <div class="rt-fare-info">
                                    <div class="rt-fare-brand-line">
                                        <strong class="rt-fare-label"><?php echo htmlspecialchars($fLabel); ?></strong>
                                        <?php if (!empty($fCode)): ?>
                                            <span class="rt-fare-code">(<?php echo htmlspecialchars($fCode); ?>)</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="rt-fare-meta">
                                        <span title="Check-in Baggage"><i class="fa-solid fa-suitcase"></i> <?php echo htmlspecialchars($fBaggage); ?></span>
                                        <span title="Cabin Baggage"><i class="fa-solid fa-briefcase"></i> 7 Kg</span>
                                        <?php if ($isRef): ?>
                                            <span style="color: #166534; font-weight: 700;">● Refundable</span>
                                        <?php else: ?>
                                            <span style="color: #c2410c; font-weight: 700;">● Non-Refundable</span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="rt-fare-pricing">
                                    <strong class="rt-fare-gross">₹ <span class="rt-fare-gross-num card-display-price"><?php echo number_format($fGross); ?></span></strong>
                                    <span class="rt-fare-net">Net: ₹ <span class="rt-fare-net-num card-net-fare"><?php echo number_format($fNet); ?></span></span>
                                </div>
                            </label>
                            <?php endforeach; ?>
                        </div>

                        <!-- Flight Card Footer: View More Fares + Flight Details -->
                        <div class="rt-card-footer">
                            <?php if (count($faresList) > 2): ?>
                                <button type="button" 
                                        class="rt-btn-more-fares"
                                        onclick="toggleRtGroupFares('o-<?php echo $gIdx; ?>', this, <?php echo count($faresList) - 2; ?>)">
                                    <span>View More Fares (<?php echo count($faresList) - 2; ?> more)</span>
                                    <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
                                </button>
                            <?php else: ?>
                                <span></span>
                            <?php endif; ?>
                            
                            <span class="rt-link-details" onclick="toggleDetailsDrawer('rt_details_o_<?php echo $gIdx; ?>')">
                                Flight Details <i class="fa-solid fa-chevron-down" style="font-size: 9px;"></i>
                            </span>
                        </div>

                        <!-- Hidden Details Drawer -->
                        <div id="rt_details_o_<?php echo $gIdx; ?>" class="f-fare-details-drawer" style="display: none; padding: 12px 14px; background: #f8fafc; border-top: 1px dashed #cbd5e1; font-size: 11.5px; color: #334155;">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                                <div>
                                    <strong style="color: #09204b; display: block; margin-bottom: 2px;">Baggage Allowance</strong>
                                    <p style="margin: 0; color: #64748b;">Adult check-in: 15 Kg &bull; Cabin: 7 Kg</p>
                                </div>
                                <div>
                                    <strong style="color: #09204b; display: block; margin-bottom: 2px;">Cancellation Rules</strong>
                                    <p style="margin: 0; color: #64748b;"><?php echo !empty($g['has_refundable']) ? 'Refundable with standard airline fee.' : 'Non-refundable fare.'; ?></p>
                                </div>
                            </div>
                        </div>

                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- 2. Return Flights Column -->
            <div id="rtColReturn" class="f-rt-sector-col">
                <div style="background: #1e3a8a; color: #ffffff; padding: 12px 16px; border-radius: 10px 10px 0 0; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <span style="font-size: 11px; text-transform: uppercase; color: #93c5fd; font-weight: 700; display: block;">RETURN FLIGHT</span>
                        <strong style="font-size: 15px;"><?php echo htmlspecialchars($destCode); ?> &rarr; <?php echo htmlspecialchars($origCode); ?></strong>
                    </div>
                    <span style="font-size: 12px; background: rgba(255,255,255,0.15); padding: 3px 8px; border-radius: 4px; font-weight: 700;">
                        <?php echo date('d M, D', strtotime($returnDate)); ?>
                    </span>
                </div>

                <div style="background: #ffffff; border: 1.5px solid #e2e8f0; border-top: none; border-radius: 0 0 10px 10px; padding: 12px; display: flex; flex-direction: column; gap: 12px;" id="returnFlightGroup">
                    <?php foreach ($groupedReturn as $rIdx => $rg): 
                        $rgDepTime  = $rg['departure_time'] ?? '';
                        $rgArrTime  = $rg['arrival_time'] ?? '';
                        $rgDuration = $rg['duration'] ?? '';
                        $rgStops    = (int)($rg['stops'] ?? 0);
                        $rgAlCode   = strtoupper($rg['airline_code'] ?? '6E');
                        $rgMinPrice = (float)($rg['min_price'] ?? 0);
                        $rgMinNet   = (float)($rg['min_net_fare'] ?? ($rgMinPrice * 0.92));

                        $rDepHour = (int)substr($rgDepTime, 0, 2);
                        $rDepSlot = 'night';
                        if ($rDepHour >= 5 && $rDepHour < 12) $rDepSlot = 'morning';
                        elseif ($rDepHour >= 12 && $rDepHour < 18) $rDepSlot = 'afternoon';
                        elseif ($rDepHour >= 18 && $rDepHour < 23) $rDepSlot = 'evening';

                        $rArrHour = (int)substr($rgArrTime, 0, 2);
                        $rArrSlot = 'night';
                        if ($rArrHour >= 5 && $rArrHour < 12) $rArrSlot = 'morning';
                        elseif ($rArrHour >= 12 && $rArrHour < 18) $rArrSlot = 'afternoon';
                        elseif ($rArrHour >= 18 && $rArrHour < 23) $rArrSlot = 'evening';

                        $rViaAirport = !empty($rg['via']) ? strtoupper($rg['via']) : '';
                        $rFaresList  = !empty($rg['fares']) ? $rg['fares'] : array();
                        if (empty($rFaresList)) continue;
                    ?>
                    <div class="rt-group-card return-group-card <?php echo ($rIdx === 0) ? 'active-flight' : ''; ?>" 
                         id="return_group_<?php echo $rIdx; ?>"
                         data-idx="<?php echo $rIdx; ?>" 
                         data-original-price="<?php echo $rgMinPrice; ?>"
                         data-price="<?php echo $rgMinPrice; ?>" 
                         data-net-fare="<?php echo $rgMinNet; ?>"
                         data-stops="<?php echo $rgStops; ?>" 
                         data-airline="<?php echo htmlspecialchars($rgAlCode); ?>" 
                         data-time="<?php echo htmlspecialchars($rgDepTime); ?>"
                         data-depslot="<?php echo $rDepSlot; ?>"
                         data-arrslot="<?php echo $rArrSlot; ?>"
                         data-refundable="<?php echo !empty($rg['has_refundable']) ? '1' : '0'; ?>"
                         data-via="<?php echo htmlspecialchars($rViaAirport); ?>">
                        
                        <!-- Flight Schedule Header (Akbar Travels layout) -->
                        <div class="rt-group-header">
                            <div class="rt-group-airline">
                                <img src="<?php echo htmlspecialchars($rg['airline_logo']); ?>" alt="<?php echo htmlspecialchars($rg['airline_name']); ?>" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($rg['airline_name']); ?>&background=0d3470&color=fff';">
                                <div>
                                    <strong><?php echo htmlspecialchars($rg['airline_name']); ?></strong>
                                    <span><?php echo htmlspecialchars($rg['flight_number']); ?></span>
                                </div>
                            </div>
                            <div class="rt-group-schedule">
                                <div class="rt-sched-point">
                                    <span class="rt-sched-time"><?php echo htmlspecialchars($rg['departure_time']); ?></span>
                                    <span class="rt-sched-code"><?php echo htmlspecialchars($rg['from_code']); ?></span>
                                </div>
                                <div class="rt-sched-dur">
                                    <span><?php echo htmlspecialchars($rg['duration']); ?></span>
                                    <div class="rt-sched-line"></div>
                                    <span class="rt-sched-stops" style="color: <?php echo ($rgStops == 0) ? '#166534' : '#d97706'; ?>;">
                                        <?php echo ($rgStops == 0) ? 'Non stop' : ($rgStops . ' Stop'); ?>
                                    </span>
                                </div>
                                <div class="rt-sched-point">
                                    <span class="rt-sched-time"><?php echo htmlspecialchars($rg['arrival_time']); ?></span>
                                    <span class="rt-sched-code"><?php echo htmlspecialchars($rg['to_code']); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Fares List (Akbar Travels multi-fare brands) -->
                        <div class="rt-fares-list">
                            <?php 
                            foreach ($rFaresList as $rfIdx => $rf): 
                                $rfGross   = (float)($rf['price'] ?? 0);
                                if ($rfGross <= 0) continue;
                                $rfNet     = (float)($rf['net_fare'] ?? ($rf['base_fare'] ?? ($rfGross * 0.92)));
                                $rfLabel   = $rf['fare_label'] ?? ($rf['fare_name'] ?? ($rf['fare_type'] ?? 'SAVER'));
                                $rfCode    = $rf['fare_code'] ?? ($rf['fbc'] ?? ($rf['FareBasisCode'] ?? ''));
                                $rfBaggage = $rf['baggage'] ?? ($rg['baggage'] ?? '');
                                $isRfRef   = !empty($rf['refundable']);
                                $isRfExtra = ($rfIdx >= 2); // Show top 2 fares by default, collapse remaining
                                $rowRfId   = 'r_' . $rIdx . '_' . $rfIdx;
                                $isRfChecked = ($rIdx === 0 && $rfIdx === 0);
                            ?>
                            <label class="rt-fare-row return-fare-item <?php echo $isRfExtra ? 'rt-extra-fare rt-extra-fare-r-' . $rIdx : ''; ?> <?php echo $isRfChecked ? 'selected-fare' : ''; ?>" 
                                   id="fare_row_<?php echo $rowRfId; ?>"
                                   style="<?php echo $isRfExtra ? 'display: none;' : ''; ?>"
                                   data-original-price="<?php echo $rfGross; ?>"
                                   data-price="<?php echo $rfGross; ?>"
                                   data-net-fare="<?php echo $rfNet; ?>"
                                   data-stops="<?php echo $rgStops; ?>"
                                   data-airline="<?php echo htmlspecialchars($rgAlCode); ?>"
                                   data-depslot="<?php echo $rDepSlot; ?>"
                                   data-refundable="<?php echo $isRfRef ? '1' : '0'; ?>">
                                
                                <input type="radio" 
                                       name="selected_return_fare" 
                                       value="<?php echo $rowRfId; ?>" 
                                       <?php echo $isRfChecked ? 'checked' : ''; ?>
                                       onchange="updateRoundTripSelection();"
                                       data-id="<?php echo htmlspecialchars($rf['id'] ?? ('FL_RET_' . $rgAlCode . '_' . $rfIdx)); ?>"
                                       data-airline-name="<?php echo htmlspecialchars($rg['airline_name']); ?>"
                                       data-flight-number="<?php echo htmlspecialchars($rg['flight_number']); ?>"
                                       data-airline-code="<?php echo htmlspecialchars($rg['airline_code']); ?>"
                                       data-airline-logo="<?php echo htmlspecialchars($rg['airline_logo']); ?>"
                                       data-flight-index="<?php echo htmlspecialchars($rf['flight_index'] ?? ($rgAlCode . '|1')); ?>"
                                       data-departure-time="<?php echo htmlspecialchars($rg['departure_time']); ?>"
                                       data-arrival-time="<?php echo htmlspecialchars($rg['arrival_time']); ?>"
                                       data-from-code="<?php echo htmlspecialchars($rg['from_code']); ?>"
                                       data-to-code="<?php echo htmlspecialchars($rg['to_code']); ?>"
                                       data-stops="<?php echo $rg['stops']; ?>"
                                       data-duration="<?php echo htmlspecialchars($rg['duration']); ?>"
                                       data-via="<?php echo htmlspecialchars($rViaAirport); ?>"
                                       data-price="<?php echo $rfGross; ?>"
                                       data-net-fare="<?php echo $rfNet; ?>"
                                       data-fare-label="<?php echo htmlspecialchars($rfLabel); ?>"
                                       data-fare-code="<?php echo htmlspecialchars($rfCode); ?>"
                                       data-baggage="<?php echo htmlspecialchars($rfBaggage); ?>"
                                       data-aircraft="<?php echo htmlspecialchars($rf['aircraft'] ?? ($rg['aircraft'] ?? '')); ?>"
                                       data-departure-terminal="<?php echo htmlspecialchars($rf['departure_terminal'] ?? ($rg['departure_terminal'] ?? '')); ?>"
                                       data-arrival-terminal="<?php echo htmlspecialchars($rf['arrival_terminal'] ?? ($rg['arrival_terminal'] ?? '')); ?>"
                                       data-arrival-date="<?php echo htmlspecialchars($rf['arrival_date'] ?? ($rg['arrival_date_raw'] ?? '')); ?>"
                                       data-segments="<?php echo htmlspecialchars(json_encode($rf['segments'] ?? ($rg['segments'] ?? array())), ENT_QUOTES, 'UTF-8'); ?>"
                                       data-connections="<?php echo htmlspecialchars(json_encode($rf['connections'] ?? ($rg['connections'] ?? array())), ENT_QUOTES, 'UTF-8'); ?>"
                                       data-refundable="<?php echo $isRfRef ? '1' : '0'; ?>"
                                       data-hold="<?php echo (!empty($rf['hold']) && ($rf['hold'] === true || $rf['hold'] === '1' || $rf['hold'] === 1 || $rf['hold'] === 'true')) ? '1' : '0'; ?>"
                                       data-hold-info="<?php echo htmlspecialchars($rf['hold_info'] ?? ''); ?>"
                                >

                                <div class="rt-fare-info">
                                    <div class="rt-fare-brand-line">
                                        <strong class="rt-fare-label"><?php echo htmlspecialchars($rfLabel); ?></strong>
                                        <?php if (!empty($rfCode)): ?>
                                            <span class="rt-fare-code">(<?php echo htmlspecialchars($rfCode); ?>)</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="rt-fare-meta">
                                        <span title="Check-in Baggage"><i class="fa-solid fa-suitcase"></i> <?php echo htmlspecialchars($rfBaggage); ?></span>
                                        <span title="Cabin Baggage"><i class="fa-solid fa-briefcase"></i> 7 Kg</span>
                                        <?php if ($isRfRef): ?>
                                            <span style="color: #166534; font-weight: 700;">● Refundable</span>
                                        <?php else: ?>
                                            <span style="color: #c2410c; font-weight: 700;">● Non-Refundable</span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="rt-fare-pricing">
                                    <strong class="rt-fare-gross">₹ <span class="rt-fare-gross-num card-display-price"><?php echo number_format($rfGross); ?></span></strong>
                                    <span class="rt-fare-net">Net: ₹ <span class="rt-fare-net-num card-net-fare"><?php echo number_format($rfNet); ?></span></span>
                                </div>
                            </label>
                            <?php endforeach; ?>
                        </div>

                        <!-- Flight Card Footer: View More Fares + Flight Details -->
                        <div class="rt-card-footer">
                            <?php if (count($rFaresList) > 2): ?>
                                <button type="button" 
                                        class="rt-btn-more-fares"
                                        onclick="toggleRtGroupFares('r-<?php echo $rIdx; ?>', this, <?php echo count($rFaresList) - 2; ?>)">
                                    <span>View More Fares (<?php echo count($rFaresList) - 2; ?> more)</span>
                                    <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
                                </button>
                            <?php else: ?>
                                <span></span>
                            <?php endif; ?>
                            
                            <span class="rt-link-details" onclick="toggleDetailsDrawer('rt_details_r_<?php echo $rIdx; ?>')">
                                Flight Details <i class="fa-solid fa-chevron-down" style="font-size: 9px;"></i>
                            </span>
                        </div>

                        <!-- Hidden Details Drawer -->
                        <div id="rt_details_r_<?php echo $rIdx; ?>" class="f-fare-details-drawer" style="display: none; padding: 12px 14px; background: #f8fafc; border-top: 1px dashed #cbd5e1; font-size: 11.5px; color: #334155;">
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                                <div>
                                    <strong style="color: #09204b; display: block; margin-bottom: 2px;">Baggage Allowance</strong>
                                    <p style="margin: 0; color: #64748b;">Adult check-in: 15 Kg &bull; Cabin: 7 Kg</p>
                                </div>
                                <div>
                                    <strong style="color: #09204b; display: block; margin-bottom: 2px;">Cancellation Rules</strong>
                                    <p style="margin: 0; color: #64748b;"><?php echo !empty($rg['has_refundable']) ? 'Refundable with standard airline fee.' : 'Non-refundable fare.'; ?></p>
                                </div>
                            </div>
                        </div>

                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>

        </div><!-- /#rtCustomSplitWrap -->

        <!-- Sticky Bottom Action Bar for Round Trip (matching voyogos.com/flight) -->
        <div id="roundTripStickyBar" class="f-rt-sticky-bar" style="position: fixed; bottom: 0; left: 0; right: 0; background: #ffffff; border-top: 2px solid #78B722; box-shadow: 0 -8px 30px rgba(0,0,0,0.12); z-index: 9999; padding: 14px 24px;<?php echo !empty($isPairedIntlRt) ? ' display: none;' : ''; ?>">
            <div class="f-rt-sticky-inner" style="max-width: 1240px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center;">
                <div class="f-rt-flight-info" style="display: flex; gap: 30px; align-items: center;">
                    <!-- Onward Info -->
                    <div style="cursor: pointer;" onclick="switchRtSector('onward')" title="View Departure Flights">
                        <span style="background: #e8f5e9; color: #2e7d32; font-size: 11px; font-weight: 800; padding: 2px 8px; border-radius: 4px;">OUTBOUND</span>
                        <strong style="font-size: 14px; color: #0f172a; margin-left: 8px;" id="barOnwardAirline"></strong>
                        <div style="font-size: 12px; color: #64748b;" id="barOnwardTime"></div>
                        <div style="font-size: 11.5px; color: #166534; font-weight: 700; margin-top: 2px;" id="barOnwardFare"></div>
                    </div>
                    <div style="height: 35px; width: 1px; background: #e2e8f0;"></div>
                    <!-- Return Info -->
                    <div style="cursor: pointer;" onclick="switchRtSector('return')" title="View Return Flights">
                        <span style="background: #eff6ff; color: #1e40af; font-size: 11px; font-weight: 800; padding: 2px 8px; border-radius: 4px;">RETURN</span>
                        <strong style="font-size: 14px; color: #0f172a; margin-left: 8px;" id="barReturnAirline"></strong>
                        <div style="font-size: 12px; color: #64748b;" id="barReturnTime"></div>
                        <div style="font-size: 11.5px; color: #1e40af; font-weight: 700; margin-top: 2px;" id="barReturnFare"></div>
                    </div>
                </div>

                <div class="f-rt-price-cta" style="display: flex; align-items: center; gap: 24px;">
                    <div style="text-align: right;">
                        <span style="font-size: 11px; color: #64748b; font-weight: 700; text-transform: uppercase;">Total B2B Net Fare</span>
                        <strong style="font-size: 24px; color: #09204b; display: block; line-height: 1;" id="barTotalPrice">₹ 0</strong>
                    </div>

                    <form action="<?php echo site_url('franchise/flight_review'); ?>" method="POST" id="roundTripForm">
                        <input type="hidden" name="is_roundtrip" value="1">
                        <input type="hidden" name="tui" id="rt_tui" value="<?php echo htmlspecialchars($activeTui); ?>">
                        <input type="hidden" name="flight_id" id="rt_flight_id" value="">
                        <input type="hidden" name="airline_name" id="rt_airline_name" value="">
                        <input type="hidden" name="flight_number" id="rt_flight_number" value="">
                        <input type="hidden" name="airline_code" id="rt_airline_code" value="">
                        <input type="hidden" name="airline_logo" id="rt_airline_logo" value="">
                        <input type="hidden" name="flight_index" id="rt_flight_index" value="">
                        <input type="hidden" name="fare_type" id="rt_fare_type" value="">
                        <input type="hidden" name="onward_fare_type" id="rt_onward_fare_type" value="">
                        <input type="hidden" name="fare_name" id="rt_onward_fare_label" value="">
                        <input type="hidden" name="baggage" id="rt_baggage" value="">
                        <input type="hidden" name="duration" id="rt_duration" value="">
                        <input type="hidden" name="stops" id="rt_stops" value="">
                        <input type="hidden" name="via" id="rt_via" value="">
                        <input type="hidden" name="aircraft" id="rt_aircraft" value="">
                        <input type="hidden" name="departure_terminal" id="rt_departure_terminal" value="">
                        <input type="hidden" name="arrival_terminal" id="rt_arrival_terminal" value="">
                        <input type="hidden" name="arrival_date" id="rt_arrival_date" value="">
                        <input type="hidden" name="segments" id="rt_segments" value="">
                        <input type="hidden" name="connections" id="rt_connections" value="">
                        <input type="hidden" name="origin" value="<?php echo htmlspecialchars($origCode); ?>">
                        <input type="hidden" name="destination" value="<?php echo htmlspecialchars($destCode); ?>">
                        <input type="hidden" name="from_code" value="<?php echo htmlspecialchars($origCode); ?>">
                        <input type="hidden" name="to_code" value="<?php echo htmlspecialchars($destCode); ?>">
                        <input type="hidden" name="departure_time" id="rt_dep_time" value="">
                        <input type="hidden" name="arrival_time" id="rt_arr_time" value="">
                        <input type="hidden" name="departure_date" value="<?php echo htmlspecialchars($departDate); ?>">
                        <input type="hidden" name="price" id="rt_onward_price" value="">
                        
                        <!-- Return info -->
                        <input type="hidden" name="return_flight_id" id="rt_ret_flight_id" value="">
                        <input type="hidden" name="return_airline_name" id="rt_ret_airline_name" value="">
                        <input type="hidden" name="return_flight_number" id="rt_ret_flight_number" value="">
                        <input type="hidden" name="return_airline_code" id="rt_ret_airline_code" value="">
                        <input type="hidden" name="return_airline_logo" id="rt_ret_airline_logo" value="">
                        <input type="hidden" name="return_flight_index" id="rt_ret_flight_index" value="">
                        <input type="hidden" name="return_fare_type" id="rt_return_fare_type" value="">
                        <input type="hidden" name="return_fare_name" id="rt_return_fare_label" value="">
                        <input type="hidden" name="return_baggage" id="rt_return_baggage" value="">
                        <input type="hidden" name="return_duration" id="rt_return_duration" value="">
                        <input type="hidden" name="return_stops" id="rt_return_stops" value="">
                        <input type="hidden" name="return_via" id="rt_return_via" value="">
                        <input type="hidden" name="return_aircraft" id="rt_return_aircraft" value="">
                        <input type="hidden" name="return_departure_terminal" id="rt_return_departure_terminal" value="">
                        <input type="hidden" name="return_arrival_terminal" id="rt_return_arrival_terminal" value="">
                        <input type="hidden" name="return_arrival_date" id="rt_return_arrival_date" value="">
                        <input type="hidden" name="return_segments" id="rt_return_segments" value="">
                        <input type="hidden" name="return_connections" id="rt_return_connections" value="">
                        <input type="hidden" name="return_from_code" value="<?php echo htmlspecialchars($destCode); ?>">
                        <input type="hidden" name="return_to_code" value="<?php echo htmlspecialchars($origCode); ?>">
                        <input type="hidden" name="return_departure_time" id="rt_ret_dep_time" value="">
                        <input type="hidden" name="return_arrival_time" id="rt_ret_arr_time" value="">
                        <input type="hidden" name="return_departure_date" value="<?php echo htmlspecialchars($returnDate); ?>">
                        <input type="hidden" name="return_price" id="rt_ret_price" value="">
                        <input type="hidden" name="refundable" id="rt_refundable" value="1">
                        <input type="hidden" name="is_refundable" id="rt_is_refundable" value="1">
                        <input type="hidden" name="return_refundable" id="rt_return_refundable" value="1">
                        <input type="hidden" name="hold" id="rt_hold" value="0">
                        <input type="hidden" name="hold_info" id="rt_hold_info" value="">
                        <input type="hidden" name="return_hold" id="rt_return_hold" value="0">
                        <input type="hidden" name="return_hold_info" id="rt_return_hold_info" value="">
                        <input type="hidden" name="markup_amount" id="rt_markup_amount" value="0">
                        <input type="hidden" name="markup_type" id="rt_markup_type" value="pax">
                        <input type="hidden" name="net_fare" id="rt_net_fare" value="">

                        <!-- Pax -->
                        <input type="hidden" name="adults" value="<?php echo (int)($search_query['adults'] ?? 1); ?>">
                        <input type="hidden" name="children" value="<?php echo (int)($search_query['children'] ?? 0); ?>">
                        <input type="hidden" name="infants" value="<?php echo (int)($search_query['infants'] ?? 0); ?>">

                        <button type="submit" style="background: #78B722; color: #ffffff; border: none; padding: 12px 28px; border-radius: 8px; font-size: 15px; font-weight: 800; cursor: pointer; display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 15px rgba(120, 183, 34, 0.35);">
                            <span>BOOK ROUND TRIP</span> <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <?php else: ?>
        <!-- ================================================================ -->
        <!-- ONE WAY FLIGHT LIST                                              -->
        <!-- ================================================================ -->
        <div id="flightListContainer" style="display: flex; flex-direction: column; gap: 18px;">
            <?php foreach ($groupedOnward as $gIdx => $g): 
                $gMinPrice = (float)($g['min_price'] ?? 0);
                if ($gMinPrice <= 0 || $gMinPrice === PHP_FLOAT_MAX) continue;
                $gMinNet   = (float)($g['min_net_fare'] ?? ($gMinPrice * 0.92));
                $gStops    = (int)($g['stops'] ?? 0);
                $gAlCode   = strtoupper($g['airline_code'] ?? '6E');
                $gDepTime  = $g['departure_time'] ?? '';
                $gArrTime  = $g['arrival_time'] ?? '';
                $gDuration = $g['duration'] ?? '';

                $depHour = (int)substr($gDepTime, 0, 2);
                $depSlot = 'night';
                if ($depHour >= 5 && $depHour < 12) $depSlot = 'morning';
                elseif ($depHour >= 12 && $depHour < 18) $depSlot = 'afternoon';
                elseif ($depHour >= 18 && $depHour < 23) $depSlot = 'evening';

                $arrHour = (int)substr($gArrTime, 0, 2);
                $arrSlot = 'night';
                if ($arrHour >= 5 && $arrHour < 12) $arrSlot = 'morning';
                elseif ($arrHour >= 12 && $arrHour < 18) $arrSlot = 'afternoon';
                elseif ($arrHour >= 18 && $arrHour < 23) $arrSlot = 'evening';

                $viaAirport = !empty($g['via']) ? strtoupper($g['via']) : '';
            ?>
            <div class="f-flight-item" 
                 id="flight_group_<?php echo $gIdx; ?>"
                 data-original-price="<?php echo $gMinPrice; ?>"
                 data-price="<?php echo $gMinPrice; ?>" 
                 data-net-fare="<?php echo $gMinNet; ?>"
                 data-stops="<?php echo $gStops; ?>" 
                 data-airline="<?php echo htmlspecialchars($gAlCode); ?>" 
                 data-time="<?php echo htmlspecialchars($gDepTime); ?>"
                 data-depslot="<?php echo $depSlot; ?>"
                 data-arrslot="<?php echo $arrSlot; ?>"
                 data-refundable="<?php echo !empty($g['has_refundable']) ? '1' : '0'; ?>"
                 data-via="<?php echo htmlspecialchars($viaAirport); ?>">
                
                <!-- 1. Akbar Travels Parity Flight Schedule Header -->
                <div class="f-group-header" style="padding: 18px 24px; border-bottom: 1px solid #f1f5f9; display: grid; grid-template-columns: 240px 1fr; gap: 20px; align-items: center; background: #ffffff;">
                    
                    <!-- Airline Block -->
                    <div class="f-airline-info" style="display: flex; align-items: center; gap: 14px;">
                        <img src="<?php echo htmlspecialchars($g['airline_logo']); ?>" alt="<?php echo htmlspecialchars($g['airline_name']); ?>" style="width: 40px; height: 40px; object-fit: contain;">
                        <div>
                            <strong style="font-size: 15px; color: #0f172a; display: block; font-weight: 800;"><?php echo htmlspecialchars($g['airline_name']); ?></strong>
                            <span style="font-size: 12px; color: #64748b; font-weight: 600;"><?php echo htmlspecialchars($g['flight_number']); ?> &bull; <?php echo htmlspecialchars($cabinClass); ?></span>
                        </div>
                    </div>

                    <!-- Timings & Route Schedule (Akbar Travels layout) -->
                    <div class="f-route-schedule" style="display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 20px;">
                        <!-- Departure Info -->
                        <div class="f-dep-info" style="text-align: left;">
                            <div style="display: flex; align-items: baseline; gap: 8px;">
                                <strong style="font-size: 22px; color: #0f172a; font-weight: 800; line-height: 1;"><?php echo htmlspecialchars($g['departure_time']); ?></strong>
                                <span style="font-size: 11.5px; color: #64748b; font-weight: 600;"><?php echo htmlspecialchars($g['departure_date']); ?></span>
                            </div>
                            <div style="font-size: 12px; font-weight: 700; color: #334155; margin-top: 4px;">
                                <?php echo htmlspecialchars($g['dep_terminal']); ?>
                            </div>
                        </div>

                        <!-- Duration & Route Path -->
                        <div class="f-dur-info" style="display: flex; flex-direction: column; align-items: center; min-width: 130px;">
                            <span style="font-size: 11.5px; color: #64748b; font-weight: 600;"><?php echo htmlspecialchars($g['duration']); ?></span>
                            <div style="width: 100%; height: 2px; background: #cbd5e1; position: relative; margin: 6px 0;">
                                <i class="fa-solid fa-plane" style="position: absolute; top: -6px; left: 50%; transform: translateX(-50%); font-size: 11px; color: #78B722; background: #ffffff; padding: 0 4px;"></i>
                            </div>
                            <span style="font-size: 11px; font-weight: 700; color: <?php echo ($gStops == 0) ? '#166534' : '#d97706'; ?>;">
                                <?php echo ($gStops == 0) ? 'Non stop' : ($gStops . ' Stop' . ($viaAirport ? ' (' . $viaAirport . ')' : '')); ?>
                            </span>
                        </div>

                        <!-- Arrival Info -->
                        <div class="f-arr-info" style="text-align: right;">
                            <div style="display: flex; align-items: baseline; justify-content: flex-end; gap: 8px;">
                                <strong style="font-size: 22px; color: #0f172a; font-weight: 800; line-height: 1;"><?php echo htmlspecialchars($g['arrival_time']); ?></strong>
                                <span style="font-size: 11.5px; color: #64748b; font-weight: 600;"><?php echo htmlspecialchars($g['arrival_date']); ?></span>
                                <?php if (!empty($g['is_next_day'])): ?>
                                    <span style="background: #ffedd5; color: #c2410c; font-size: 10px; font-weight: 800; padding: 1px 6px; border-radius: 4px;">Next Day</span>
                                <?php endif; ?>
                            </div>
                            <div style="font-size: 12px; font-weight: 700; color: #334155; margin-top: 4px;">
                                <?php echo htmlspecialchars($g['arr_terminal']); ?>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- 2. Akbar Travels Multi-Fare Brand Rows -->
                <div class="f-fares-container">
                    <?php 
                    $faresList = $g['fares'];
                    foreach ($faresList as $fIdx => $f): 
                        $fGross    = (float)($f['price'] ?? 0);
                        if ($fGross <= 0) continue;
                        $fNet      = (float)($f['net_fare'] ?? ($f['base_fare'] ?? ($fGross * 0.92)));
                        $fTax      = max(0, $fGross - $fNet);
                        $fLabel    = $f['fare_label'] ?? 'ECO VALUE';
                        $fCode     = $f['fare_code'] ?? ($f['fbc'] ?? 'SU1YXRII');
                        $fBaggage  = $f['baggage'] ?? ($g['baggage'] ?? '');
                        $isExtra   = ($fIdx >= 1); // Extra fare collapsed by default
                        $fareRowId = 'fare_' . $gIdx . '_' . $fIdx;
                    ?>
                    <div class="f-fare-row <?php echo $isExtra ? 'f-extra-fare f-extra-fare-' . $gIdx : ''; ?>" 
                         id="<?php echo $fareRowId; ?>"
                         style="<?php echo $isExtra ? 'display: none;' : ''; ?> padding: 14px 24px; border-top: 1px solid #f1f5f9; background: <?php echo ($fIdx % 2 === 0) ? '#ffffff' : '#fcfdfe'; ?>; display: grid; grid-template-columns: 210px 140px 180px 1fr 180px; gap: 16px; align-items: center;"
                         data-original-price="<?php echo $fGross; ?>"
                         data-net-fare="<?php echo $fNet; ?>">
                        
                        <!-- Fare Brand & Fare Code -->
                        <div class="f-fare-col-brand">
                            <strong style="font-size: 13.5px; color: #0f172a; display: block; font-weight: 800; letter-spacing: 0.3px;"><?php echo htmlspecialchars($fLabel); ?></strong>
                            <span style="font-size: 11px; color: #94a3b8; font-weight: 600;">(<?php echo htmlspecialchars($fCode); ?>)</span>
                        </div>

                        <!-- Baggage Icons -->
                        <div class="f-fare-col-baggage" style="display: flex; align-items: center; gap: 14px; font-size: 12px; color: #475569;">
                            <span title="Check-in Baggage" style="display: inline-flex; align-items: center; gap: 5px;">
                                <i class="fa-solid fa-suitcase" style="color: #64748b; font-size: 13px;"></i> <strong><?php echo htmlspecialchars($fBaggage); ?></strong>
                            </span>
                            <span title="Cabin Baggage" style="display: inline-flex; align-items: center; gap: 5px;">
                                <i class="fa-solid fa-briefcase" style="color: #64748b; font-size: 13px;"></i> 7 Kg
                            </span>
                        </div>

                        <!-- Details & Policy Links -->
                        <div class="f-fare-col-details" style="font-size: 11.5px;">
                            <span style="color: #0284c7; cursor: pointer; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;" onclick="toggleDetailsDrawer('details_<?php echo $fareRowId; ?>')">
                                <span>Flight Details</span> <i class="fa-solid fa-chevron-down" style="font-size: 9px;"></i>
                            </span>
                            <div style="margin-top: 4px; display: flex; align-items: center; gap: 8px;">
                                <?php if (!empty($f['refundable'])): ?>
                                    <span style="color: #166534; font-weight: 700; font-size: 11px;">● Refundable</span>
                                <?php else: ?>
                                    <span style="color: #c2410c; font-weight: 700; font-size: 11px;">● Non-Refundable</span>
                                <?php endif; ?>
                                <?php if (!empty($f['hold']) && ($f['hold'] === true || $f['hold'] === '1' || $f['hold'] === 1 || $f['hold'] === 'true')): ?>
                                    <span style="color: #0284c7; font-weight: 700; font-size: 11px;">● Hold</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Price & Wholesale Net Fare -->
                        <div class="f-fare-col-price" style="text-align: right;">
                            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 5px;">
                                <div style="font-size: 21px; font-weight: 800; color: #09204b; line-height: 1;">
                                    ₹ <span class="fare-display-price card-display-price"><?php echo number_format($fGross); ?></span>
                                </div>
                                <span style="color: #94a3b8; font-size: 12px; cursor: pointer;" title="Fare Details">ⓘ</span>
                            </div>
                            <?php if ($showNetFare): ?>
                            <div style="font-size: 11.5px; color: #475569; font-weight: 700; margin-top: 3px;">
                                Net Fare: ₹ <span class="fare-net-price card-net-fare"><?php echo number_format($fNet); ?></span>
                            </div>
                            <?php endif; ?>
                        </div>

                        <!-- Action: Book Now Button -->
                        <div class="f-fare-col-action" style="text-align: right;">
                            <form method="post" action="<?php echo site_url('franchise/flight_review'); ?>" class="flight-book-form">
                                <input type="hidden" name="flight_id" value="<?php echo htmlspecialchars($f['id'] ?? ('FL_' . $gAlCode . '_' . rand(100, 999))); ?>">
                                <input type="hidden" name="airline_name" value="<?php echo htmlspecialchars($g['airline_name']); ?>">
                                <input type="hidden" name="flight_number" value="<?php echo htmlspecialchars($g['raw_flight_number']); ?>">
                                <input type="hidden" name="airline_code" value="<?php echo htmlspecialchars($gAlCode); ?>">
                                <input type="hidden" name="airline_logo" value="<?php echo htmlspecialchars($g['airline_logo']); ?>">
                                <input type="hidden" name="from_code" value="<?php echo htmlspecialchars($g['from_code']); ?>">
                                <input type="hidden" name="to_code" value="<?php echo htmlspecialchars($g['to_code']); ?>">
                                <input type="hidden" name="departure_time" value="<?php echo htmlspecialchars($g['departure_time']); ?>">
                                <input type="hidden" name="arrival_time" value="<?php echo htmlspecialchars($g['arrival_time']); ?>">
                                <input type="hidden" name="duration" value="<?php echo htmlspecialchars($g['duration']); ?>">
                                <input type="hidden" name="stops" value="<?php echo (int)$gStops; ?>">
                                <input type="hidden" name="base_fare" value="<?php echo $fNet; ?>">
                                <input type="hidden" name="net_fare" class="input-form-net-fare" value="<?php echo $fNet; ?>">
                                <input type="hidden" name="markup_amount" class="input-form-markup-amount" value="0">
                                <input type="hidden" name="markup_type" class="input-form-markup-type" value="pax">
                                <input type="hidden" name="display_price" class="input-form-display-price" value="<?php echo $fGross; ?>">
                                <input type="hidden" name="tax" value="<?php echo $fTax; ?>">
                                <input type="hidden" name="price" class="input-form-price" value="<?php echo $fGross; ?>">
                                <input type="hidden" name="total_fare" class="input-form-total-fare" value="<?php echo $fGross; ?>">
                                <input type="hidden" name="adults" value="<?php echo (int)($search_query['adults'] ?? 1); ?>">
                                <input type="hidden" name="children" value="<?php echo (int)($search_query['children'] ?? 0); ?>">
                                <input type="hidden" name="infants" value="<?php echo (int)($search_query['infants'] ?? 0); ?>">
                                <input type="hidden" name="refundable" value="<?php echo !empty($f['refundable']) ? '1' : '0'; ?>">
                                <input type="hidden" name="is_refundable" value="<?php echo !empty($f['refundable']) ? '1' : '0'; ?>">
                                <input type="hidden" name="hold" value="<?php echo (!empty($f['hold']) && ($f['hold'] === true || $f['hold'] === '1' || $f['hold'] === 1 || $f['hold'] === 'true')) ? '1' : '0'; ?>">
                                <input type="hidden" name="hold_info" value="<?php echo htmlspecialchars($f['hold_info'] ?? ''); ?>">
                                <input type="hidden" name="flight_index" value="<?php echo htmlspecialchars($f['flight_index'] ?? ($f['Index'] ?? '')); ?>">
                                <input type="hidden" name="fare_class" value="<?php echo htmlspecialchars($f['fare_class'] ?? ($f['FareClass'] ?? '')); ?>">
                                <input type="hidden" name="fbc" value="<?php echo htmlspecialchars($f['fbc'] ?? ($f['FBC'] ?? '')); ?>">
                                <input type="hidden" name="fare_type" value="<?php echo htmlspecialchars($f['fare_type'] ?? ($f['FareType'] ?? '')); ?>">
                                <input type="hidden" name="fare_name" value="<?php echo htmlspecialchars($fLabel); ?>">
                                <input type="hidden" name="baggage" value="<?php echo htmlspecialchars($fBaggage); ?>">
                                <input type="hidden" name="via" value="<?php echo htmlspecialchars($viaAirport); ?>">
                                <input type="hidden" name="aircraft" value="<?php echo htmlspecialchars($f['aircraft'] ?? ($g['aircraft'] ?? '')); ?>">
                                <input type="hidden" name="departure_terminal" value="<?php echo htmlspecialchars($f['departure_terminal'] ?? ($g['departure_terminal'] ?? '')); ?>">
                                <input type="hidden" name="arrival_terminal" value="<?php echo htmlspecialchars($f['arrival_terminal'] ?? ($g['arrival_terminal'] ?? '')); ?>">
                                <input type="hidden" name="arrival_date" value="<?php echo htmlspecialchars($f['arrival_date'] ?? ($g['arrival_date_raw'] ?? '')); ?>">
                                <input type="hidden" name="segments" value="<?php echo htmlspecialchars(json_encode($f['segments'] ?? ($g['segments'] ?? array())), ENT_QUOTES, 'UTF-8'); ?>">
                                <input type="hidden" name="connections" value="<?php echo htmlspecialchars(json_encode($f['connections'] ?? ($g['connections'] ?? array())), ENT_QUOTES, 'UTF-8'); ?>">

                                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 8px;">
                                    <button type="submit" class="f-book-btn" style="background: #8ac33e; color: #ffffff; padding: 7px 16px; font-weight: 800; font-size: 13px; border-radius: 6px; border: none; cursor: pointer;">
                                        Book Now
                                    </button>
                                    <span style="display: inline-flex; flex-direction: column; gap: 3px; color: #64748b; font-size: 11px; cursor: pointer;">
                                        <i class="fa-regular fa-copy" title="Copy Fare"></i>
                                        <i class="fa-solid fa-print" title="Print Fare Quote"></i>
                                    </span>
                                </div>
                            </form>
                        </div>

                    </div>

                    <!-- Hidden Collapsible Detail Drawer for this fare -->
                    <div id="details_<?php echo $fareRowId; ?>" class="f-fare-details-drawer" style="display: none; padding: 14px 24px; background: #f8fafc; border-top: 1px dashed #cbd5e1; font-size: 12px; color: #334155;">
                        <div class="f-fare-details-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div>
                                <strong style="color: #09204b; display: block; margin-bottom: 4px;">Baggage Allowance</strong>
                                <p style="margin: 0; color: #64748b;">Adult check-in baggage: <?php echo htmlspecialchars($fBaggage); ?> (1 piece) &bull; Hand baggage: 7 Kg. Excess baggage can be purchased at airline check-in.</p>
                            </div>
                            <div>
                                <strong style="color: #09204b; display: block; margin-bottom: 4px;">B2B Cancellation Rules</strong>
                                <p style="margin: 0; color: #64748b;">
                                    <?php echo !empty($f['refundable']) ? 'Standard airline cancellation fee applies up to 2 hours before departure. Refund credited back directly to your Store Float.' : 'Non-refundable fare. Only statutory airline passenger taxes refundable upon cancellation.'; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- 3. Multi-fare Expand/Collapse Bar matching Akbar Travels Screenshot 1 -->
                <?php if (count($faresList) > 1): ?>
                <div style="background: #f8fafc; border-top: 1px solid #e2e8f0; text-align: center; padding: 7px 16px;">
                    <button type="button" 
                            class="btn-fare-toggle"
                            data-group-id="<?php echo $gIdx; ?>"
                            data-count="<?php echo count($faresList) - 1; ?>"
                            onclick="toggleFlightFares(<?php echo $gIdx; ?>, this)"
                            style="background: transparent; border: none; color: #0284c7; font-weight: 700; font-size: 12px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                        <span>View More Fares (<?php echo count($faresList) - 1; ?> more)</span>
                        <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
                    </button>
                </div>
                <?php endif; ?>

            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

    </div>

</div>

<!-- ========================================================================= -->
<!-- MODIFY SEARCH POPUP MODAL (Parity with Customer voyogos.com/flight)      -->
<!-- ========================================================================= -->
<div class="modify-search-overlay" id="modifySearchOverlay" style="display: none;">
    <div class="modify-search-modal" id="modifySearchModal">
        <button type="button" class="ms-close-btn" id="closeModifySearchBtn" title="Close"><i class="fa-solid fa-xmark"></i></button>
        
        <!-- Top Bar: Trip Type Pills & Title -->
        <div class="ms-top-bar">
            <div class="ms-trip-tabs">
                <label class="ms-trip-tab <?php echo empty($is_roundtrip) ? 'active' : ''; ?>" id="tabOneway">
                    <input type="radio" name="ms_trip_type" value="oneway" <?php echo empty($is_roundtrip) ? 'checked' : ''; ?>>
                    <span class="ms-radio-indicator"><span class="ms-radio-dot"></span></span>
                    <span>One Way</span>
                </label>
                <label class="ms-trip-tab <?php echo !empty($is_roundtrip) ? 'active' : ''; ?>" id="tabRoundtrip">
                    <input type="radio" name="ms_trip_type" value="roundtrip" <?php echo !empty($is_roundtrip) ? 'checked' : ''; ?>>
                    <span class="ms-radio-indicator"><span class="ms-radio-dot"></span></span>
                    <span>Round Trip</span>
                </label>
                <label class="ms-trip-tab" id="tabMulticity">
                    <input type="radio" name="ms_trip_type" value="multicity">
                    <span class="ms-radio-indicator"><span class="ms-radio-dot"></span></span>
                    <span>Multi City</span>
                </label>
            </div>

            <div class="ms-header-title">
                <i class="fa-solid fa-plane" style="transform: rotate(-35deg); font-size: 20px;"></i>
                <span>Book Flight Tickets</span>
            </div>
        </div>

        <!-- Inner White Card -->
        <div class="ms-card-inner">
            <form action="<?php echo site_url('franchise/flight_search'); ?>" method="GET" id="modifySearchForm">
                <input type="hidden" name="trip_type" id="ms_tripType" value="<?php echo !empty($is_roundtrip) ? 'roundtrip' : 'oneway'; ?>">
                <input type="hidden" name="from_code" id="ms_from_code" value="<?php echo htmlspecialchars($origCode); ?>">
                <input type="hidden" name="to_code" id="ms_to_code" value="<?php echo htmlspecialchars($destCode); ?>">
                <input type="hidden" name="origin" id="ms_origin" value="<?php echo htmlspecialchars($fromCity); ?>">
                <input type="hidden" name="destination" id="ms_destination" value="<?php echo htmlspecialchars($toCity); ?>">

                <!-- 1. Standard Search Grid (One Way & Round Trip) -->
                <div class="ms-form-grid" id="msStandardGrid">
                    <!-- From -->
                    <div class="ms-field ms-field-from" id="msFromBox">
                        <div class="ms-field-label">From</div>
                        <input type="text" name="from_city" id="ms_from_city" class="ms-city-input" value="<?php echo htmlspecialchars($fromCity); ?>" placeholder="City or Airport" autocomplete="off">
                        <div class="ms-field-sub" id="ms_from_sub"><?php echo htmlspecialchars($origCode); ?>, Airport</div>
                        <!-- Dropdown Suggestion Box -->
                        <div class="ms-airport-suggest" id="msFromSuggest"></div>
                    </div>

                    <!-- Swap Button -->
                    <button type="button" class="ms-swap-btn" id="msSwapBtn" title="Swap Cities">
                        <i class="fa-solid fa-arrow-right-arrow-left"></i>
                    </button>

                    <!-- To -->
                    <div class="ms-field ms-field-to" id="msToBox">
                        <div class="ms-field-label">To</div>
                        <input type="text" name="to_city" id="ms_to_city" class="ms-city-input" value="<?php echo htmlspecialchars($toCity); ?>" placeholder="City or Airport" autocomplete="off">
                        <div class="ms-field-sub" id="ms_to_sub"><?php echo htmlspecialchars($destCode); ?>, Airport</div>
                        <!-- Dropdown Suggestion Box -->
                        <div class="ms-airport-suggest" id="msToSuggest"></div>
                    </div>

                    <!-- Departure -->
                    <div class="ms-field ms-field-date" id="msDepartureBox">
                        <div class="ms-field-label"><i class="fa-regular fa-calendar-days" style="color: #0ea5e9; margin-right: 4px;"></i> Departure <i class="fa-solid fa-chevron-down ms-chevron" id="msDepChevron"></i></div>
                        <div class="ms-date-value" id="ms_dep_disp"><?php echo date('d M\'y', strtotime($departDate)); ?></div>
                        <div class="ms-field-sub" id="ms_dep_sub"><?php echo date('l', strtotime($departDate)); ?></div>
                        <input type="hidden" name="depart_date" id="ms_departure_date" value="<?php echo htmlspecialchars($departDate); ?>">
                    </div>

                    <!-- Return -->
                    <div class="ms-field ms-field-date ms-return-field" id="msReturnField" style="<?php echo empty($is_roundtrip) ? 'opacity:0.4; cursor:not-allowed;' : 'cursor:pointer;'; ?>">
                        <div class="ms-field-label"><i class="fa-regular fa-calendar-days" style="color: #0ea5e9; margin-right: 4px;"></i> Return <i class="fa-solid fa-chevron-down ms-chevron" id="msRetChevron"></i> <i class="fa-solid fa-circle-xmark ms-clear-return" id="msClearReturn" title="Clear return date" style="display: <?php echo !empty($is_roundtrip) ? 'inline-block' : 'none'; ?>; margin-left: 4px;"></i></div>
                        <div class="ms-date-value" id="ms_ret_disp"><?php echo !empty($is_roundtrip) ? date('d M\'y', strtotime($returnDate)) : '-- --\'--'; ?></div>
                        <div class="ms-field-sub" id="ms_ret_sub"><?php echo !empty($is_roundtrip) ? date('l', strtotime($returnDate)) : 'Select round trip'; ?></div>
                        <input type="hidden" name="return_date" id="ms_return_date" value="<?php echo htmlspecialchars($returnDate); ?>" <?php echo empty($is_roundtrip) ? 'disabled' : ''; ?>>
                    </div>

                    <!-- Travellers & Class -->
                    <div class="ms-field ms-field-pax ms-traveller-field" id="msTravellerBox">
                        <div class="ms-field-label">Travellers & Class</div>
                        <div class="ms-traveller-display" id="msTravellerDisplay">
                            <?php echo sprintf('%02d', $paxCount); ?> Traveller<?php echo $paxCount > 1 ? 's' : ''; ?>
                        </div>
                        <div class="ms-field-sub" id="ms_cabin_sub"><?php echo htmlspecialchars($cabinClass); ?></div>
                    </div>

                    <!-- Search Button -->
                    <div class="ms-action-wrap">
                        <button type="submit" class="ms-search-btn"><span>SEARCH</span> <i class="fa-solid fa-magnifying-glass"></i></button>
                    </div>
                </div>

                <!-- 2. Multi-City Grid (Multi City) -->
                <div class="ms-multicity-grid" id="msMulticityGrid">
                    <!-- Leg 1 -->
                    <div class="ms-multi-row" id="msLegRow1">
                        <div class="ms-field">
                            <div class="ms-field-label">From</div>
                            <input type="text" name="multi_from[]" id="msMultiFrom1" class="ms-city-input" value="<?php echo htmlspecialchars($fromCity); ?>" autocomplete="off">
                            <div class="ms-field-sub" id="msMultiFromSub1"><?php echo htmlspecialchars($origCode); ?>, Airport</div>
                            <div class="ms-airport-suggest" id="msMultiFromSuggest1"></div>
                        </div>
                        <div class="ms-field">
                            <div class="ms-field-label">To</div>
                            <input type="text" name="multi_to[]" id="msMultiTo1" class="ms-city-input" value="<?php echo htmlspecialchars($toCity); ?>" autocomplete="off">
                            <div class="ms-field-sub" id="msMultiToSub1"><?php echo htmlspecialchars($destCode); ?>, Airport</div>
                            <div class="ms-airport-suggest" id="msMultiToSuggest1"></div>
                        </div>
                        <div class="ms-field ms-field-date ms-multi-dep-box" data-leg="1" id="msMultiDepBox1">
                            <div class="ms-field-label">Departure <i class="fa-solid fa-chevron-down ms-chevron"></i></div>
                            <div class="ms-date-value" id="msMultiDepDisp1"><?php echo date('d M\'y', strtotime($departDate)); ?></div>
                            <div class="ms-field-sub" id="msMultiDepSub1"><?php echo date('l', strtotime($departDate)); ?></div>
                            <input type="hidden" name="multi_date[]" id="msMultiDate1" value="<?php echo htmlspecialchars($departDate); ?>">
                        </div>
                        <div class="ms-field ms-field-pax ms-traveller-field" id="msMultiTravellerBox" style="cursor: pointer;">
                            <div class="ms-field-label">Travellers & Class</div>
                            <div class="ms-traveller-display" id="msMultiTravellerDisplay"><?php echo sprintf('%02d', $paxCount); ?> Traveller<?php echo $paxCount > 1 ? 's' : ''; ?></div>
                            <div class="ms-field-sub" id="msMultiCabinSub"><?php echo htmlspecialchars($cabinClass); ?></div>
                        </div>
                    </div>

                    <!-- Leg 2 -->
                    <div class="ms-multi-row" id="msLegRow2">
                        <div class="ms-field">
                            <div class="ms-field-label">From</div>
                            <input type="text" name="multi_from[]" id="msMultiFrom2" class="ms-city-input" value="<?php echo htmlspecialchars($toCity); ?>" autocomplete="off">
                            <div class="ms-field-sub" id="msMultiFromSub2"><?php echo htmlspecialchars($destCode); ?>, Airport</div>
                            <div class="ms-airport-suggest" id="msMultiFromSuggest2"></div>
                        </div>
                        <div class="ms-field">
                            <div class="ms-field-label">To</div>
                            <input type="text" name="multi_to[]" id="msMultiTo2" class="ms-city-input" placeholder="Select a City" value="" autocomplete="off">
                            <div class="ms-field-sub" id="msMultiToSub2" style="display: none;">Destination Airport</div>
                            <div class="ms-airport-suggest" id="msMultiToSuggest2"></div>
                        </div>
                        <div class="ms-field ms-field-date ms-multi-dep-box" data-leg="2" id="msMultiDepBox2">
                            <div class="ms-field-label"><i class="fa-regular fa-calendar-days" style="color: #0ea5e9; margin-right: 4px;"></i> Departure <i class="fa-solid fa-chevron-down ms-chevron"></i></div>
                            <div class="ms-date-value" id="msMultiDepDisp2"><?php echo date('d M\'y', strtotime($departDate . ' +3 days')); ?></div>
                            <div class="ms-field-sub" id="msMultiDepSub2"><?php echo date('l', strtotime($departDate . ' +3 days')); ?></div>
                            <input type="hidden" name="multi_date[]" id="msMultiDate2" value="<?php echo date('Y-m-d', strtotime($departDate . ' +3 days')); ?>">
                        </div>
                        <div class="ms-multi-actions" id="msMultiActionsCell">
                            <button type="button" class="ms-btn-add-city" id="msAddCityBtn">+ ADD CITY</button>
                            <button type="submit" class="ms-search-btn"><span>SEARCH</span> <i class="fa-solid fa-magnifying-glass"></i></button>
                        </div>
                    </div>

                    <!-- Dynamic Extra Legs Container -->
                    <div id="msExtraLegsContainer"></div>
                </div>

                <!-- Shared Hidden Traveller Inputs -->
                <input type="hidden" name="adults" id="ms_adults" value="<?php echo $search_query['adults'] ?? 1; ?>">
                <input type="hidden" name="children" id="ms_children" value="<?php echo $search_query['children'] ?? 0; ?>">
                <input type="hidden" name="infants" id="ms_infants" value="<?php echo $search_query['infants'] ?? 0; ?>">
                <input type="hidden" name="cabin" id="ms_cabin" value="<?php echo htmlspecialchars($cabinClass); ?>">
                <input type="hidden" name="cabin_class" id="ms_cabin_class" value="<?php echo htmlspecialchars($cabinClass); ?>">

                <!-- Shared Traveller Popup -->
                <div class="ms-traveller-popup" id="msTravellerPopup">
                    <div class="ms-pax-row">
                        <div><strong>Adults</strong><small>12+ years</small></div>
                        <div class="ms-pax-controls">
                            <button type="button" onclick="event.stopPropagation(); msPaxUpdate('adult',-1);">−</button>
                            <span id="ms_adultCount"><?php echo $search_query['adults'] ?? 1; ?></span>
                            <button type="button" onclick="event.stopPropagation(); msPaxUpdate('adult',1);">+</button>
                        </div>
                    </div>
                    <div class="ms-pax-row">
                        <div><strong>Children</strong><small>2-12 years</small></div>
                        <div class="ms-pax-controls">
                            <button type="button" onclick="event.stopPropagation(); msPaxUpdate('child',-1);">−</button>
                            <span id="ms_childCount"><?php echo $search_query['children'] ?? 0; ?></span>
                            <button type="button" onclick="event.stopPropagation(); msPaxUpdate('child',1);">+</button>
                        </div>
                    </div>
                    <div class="ms-pax-row">
                        <div><strong>Infants</strong><small>Below 2 years</small></div>
                        <div class="ms-pax-controls">
                            <button type="button" onclick="event.stopPropagation(); msPaxUpdate('infant',-1);">−</button>
                            <span id="ms_infantCount"><?php echo $search_query['infants'] ?? 0; ?></span>
                            <button type="button" onclick="event.stopPropagation(); msPaxUpdate('infant',1);">+</button>
                        </div>
                    </div>
                    <div class="ms-pax-row" style="border:none; padding-bottom:0;">
                        <div><strong>Cabin Class</strong></div>
                        <select id="ms_cabinSelect" onchange="document.getElementById('ms_cabin').value=this.value; document.getElementById('ms_cabin_class').value=this.value; msUpdateTravellerText();" style="border:1.5px solid #0d3470; border-radius:6px; padding:6px 10px; font-weight:600; font-size:13px;">
                            <option value="Economy" <?php echo ($cabinClass == 'Economy') ? 'selected' : ''; ?>>Economy</option>
                            <option value="Premium Economy" <?php echo ($cabinClass == 'Premium Economy') ? 'selected' : ''; ?>>Premium Economy</option>
                            <option value="Business" <?php echo ($cabinClass == 'Business') ? 'selected' : ''; ?>>Business</option>
                            <option value="First Class" <?php echo ($cabinClass == 'First Class') ? 'selected' : ''; ?>>First Class</option>
                        </select>
                    </div>
                    <button type="button" class="ms-pax-done" onclick="event.stopPropagation(); document.getElementById('msTravellerPopup').style.display='none';">Apply</button>
                </div>

                <!-- Dual Month Interactive Calendar Popup -->
                <div class="ms-calendar-popup" id="msCalendarPopup">
                    <div class="ms-cal-header-tabs">
                        <div class="ms-cal-tab active" id="msCalTabDep">
                            <span class="ms-cal-tab-label">DEPARTURE</span>
                            <span class="ms-cal-tab-date" id="msCalDepText"><?php echo date('M d, Y', strtotime($departDate)); ?></span>
                        </div>
                        <div class="ms-cal-tab" id="msCalTabRet">
                            <span class="ms-cal-tab-label">RETURN</span>
                            <span class="ms-cal-tab-date" id="msCalRetText"><?php echo !empty($is_roundtrip) ? date('M d, Y', strtotime($returnDate)) : 'Select Return'; ?> <i class="fa-solid fa-circle-xmark ms-cal-clear-ret" id="msCalClearRet" title="Clear return date" style="display: <?php echo !empty($is_roundtrip) ? 'inline-block' : 'none'; ?>;"></i></span>
                        </div>
                    </div>
                    <div class="ms-cal-months-grid" id="msCalMonthsGrid">
                        <!-- Dynamically rendered 2 months -->
                    </div>
                    <div class="ms-cal-bottom-note">* All fares are in INR</div>
                </div>

                <!-- Bottom Bar: Special Fares -->
                <div class="ms-bottom-bar" id="msBottomBar">
                    <label class="ms-fare-checkbox ms-fare-direct" id="msFareDirect"><input type="checkbox" name="direct_only"> Direct Flights</label>
                    <label class="ms-fare-checkbox"><input type="checkbox" name="defence_fare"> Defence Fare</label>
                    <label class="ms-fare-checkbox"><input type="checkbox" name="student_fare"> Student Fare</label>
                    <label class="ms-fare-checkbox"><input type="checkbox" name="senior_fare"> Senior Citizen Fare</label>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Full Screen Flight Search Loading Overlay -->
<div id="flightSearchLoadingOverlay" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(9, 32, 75, 0.94); z-index: 9999999; justify-content: center; align-items: center; flex-direction: column; color: #ffffff; backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);">
    <div style="text-align: center; max-width: 480px; padding: 32px; background: rgba(255, 255, 255, 0.05); border-radius: 20px; border: 1px solid rgba(255, 255, 255, 0.12); box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);">
        <div style="width: 70px; height: 70px; margin: 0 auto 20px auto; background: rgba(120, 183, 34, 0.15); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
            <i class="fa-solid fa-plane-departure" style="font-size: 32px; color: #78B722; animation: flightPulse 1.8s infinite ease-in-out;"></i>
        </div>
        <h3 style="font-size: 22px; font-weight: 800; margin-bottom: 8px; color: #ffffff; letter-spacing: -0.3px;">Searching Flights...</h3>
        <p style="font-size: 13.5px; color: #93c5fd; margin-bottom: 24px; line-height: 1.5;" id="loaderRouteText">Fetching real-time wholesale fares from SpiceJet, IndiGo, Air India & partners</p>
        <div style="width: 100%; height: 5px; background: rgba(255,255,255,0.12); border-radius: 10px; overflow: hidden; position: relative;">
            <div style="position: absolute; left: 0; top: 0; height: 100%; width: 45%; background: linear-gradient(90deg, #78B722, #a3e635); border-radius: 10px; animation: flightProgress 1.5s infinite ease-in-out;"></div>
        </div>
        <div style="font-size: 11.5px; color: #cbd5e1; margin-top: 14px; font-weight: 500;">
            <i class="fa-solid fa-shield-halved" style="color: #78B722; margin-right: 4px;"></i> B2B Franchise Net Guarantee
        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- JAVASCRIPT: FILTER ENGINE + MODIFY SEARCH POPUP CONTROLS + CALENDAR      -->
<!-- ========================================================================= -->
<script>
const onwardFlightsData = <?php echo json_encode($onwardList); ?>;
const returnFlightsData = <?php echo json_encode($returnList); ?>;

// Comprehensive Domestic & International Airports Database for Autocomplete & Search
const msAirportsList = [
    // Popular Domestic (India)
    { city: "Delhi", code: "DEL", airport: "Indira Gandhi International Airport", country: "India", popular: true },
    { city: "Mumbai", code: "BOM", airport: "Chhatrapati Shivaji Maharaj Intl", country: "India", popular: true },
    { city: "Bengaluru", code: "BLR", airport: "Kempegowda Intl Airport", country: "India", popular: true },
    { city: "Hyderabad", code: "HYD", airport: "Rajiv Gandhi Intl Airport", country: "India", popular: true },
    { city: "Chennai", code: "MAA", airport: "Chennai International Airport", country: "India", popular: true },
    { city: "Kolkata", code: "CCU", airport: "Netaji Subhash Chandra Bose Intl", country: "India", popular: true },
    { city: "Goa (Dabolim)", code: "GOI", airport: "Dabolim Airport", country: "India", popular: true },
    { city: "Goa (Mopa)", code: "GOX", airport: "Manohar International Airport", country: "India", popular: true },
    { city: "Ahmedabad", code: "AMD", airport: "Sardar Vallabhbhai Patel Intl", country: "India", popular: true },
    { city: "Kochi", code: "COK", airport: "Cochin International Airport", country: "India", popular: true },
    { city: "Pune", code: "PNQ", airport: "Pune Airport", country: "India", popular: true },
    { city: "Jaipur", code: "JAI", airport: "Jaipur International Airport", country: "India", popular: false },
    { city: "Lucknow", code: "LKO", airport: "Chaudhary Charan Singh Intl", country: "India", popular: false },
    { city: "Chandigarh", code: "IXC", airport: "Shaheed Bhagat Singh Intl", country: "India", popular: false },
    { city: "Srinagar", code: "SXR", airport: "Sheikh ul-Alam Intl Airport", country: "India", popular: false },
    { city: "Amritsar", code: "ATQ", airport: "Sri Guru Ram Dass Jee Intl", country: "India", popular: false },
    { city: "Varanasi", code: "VNS", airport: "Lal Bahadur Shastri Intl", country: "India", popular: false },
    { city: "Patna", code: "PAT", airport: "Jay Prakash Narayan Airport", country: "India", popular: false },
    { city: "Guwahati", code: "GAU", airport: "Lokpriya Gopinath Bordoloi Intl", country: "India", popular: false },
    { city: "Bhubaneswar", code: "BBI", airport: "Biju Patnaik International Airport", country: "India", popular: false },
    { city: "Indore", code: "IDR", airport: "Devi Ahilyabai Holkar Airport", country: "India", popular: false },
    { city: "Bhopal", code: "BHO", airport: "Raja Bhoj Airport", country: "India", popular: false },
    { city: "Nagpur", code: "NAG", airport: "Dr. Babasaheb Ambedkar Intl", country: "India", popular: false },
    { city: "Vadodara", code: "BDQ", airport: "Vadodara Airport", country: "India", popular: false },
    { city: "Surat", code: "STV", airport: "Surat International Airport", country: "India", popular: false },
    { city: "Visakhapatnam", code: "VTZ", airport: "Visakhapatnam International Airport", country: "India", popular: false },
    { city: "Vijayawada", code: "VGA", airport: "Vijayawada International Airport", country: "India", popular: false },
    { city: "Tiruchirappalli", code: "TRZ", airport: "Tiruchirappalli Intl Airport", country: "India", popular: false },
    { city: "Coimbatore", code: "CJB", airport: "Coimbatore International Airport", country: "India", popular: false },
    { city: "Madurai", code: "IXM", airport: "Madurai Airport", country: "India", popular: false },
    { city: "Mangaluru", code: "IXE", airport: "Mangaluru International Airport", country: "India", popular: false },
    { city: "Kozhikode", code: "CCJ", airport: "Calicut International Airport", country: "India", popular: false },
    { city: "Thiruvananthapuram", code: "TRV", airport: "Trivandrum International Airport", country: "India", popular: false },
    { city: "Kannur", code: "CNN", airport: "Kannur International Airport", country: "India", popular: false },
    { city: "Ranchi", code: "IXR", airport: "Birsa Munda Airport", country: "India", popular: false },
    { city: "Raipur", code: "RPR", airport: "Swami Vivekananda Airport", country: "India", popular: false },
    { city: "Dehradun", code: "DED", airport: "Jolly Grant Airport", country: "India", popular: false },
    { city: "Bagdogra", code: "IXB", airport: "Bagdogra International Airport", country: "India", popular: false },
    { city: "Udaipur", code: "UDR", airport: "Maharana Pratap Airport", country: "India", popular: false },
    { city: "Jodhpur", code: "JDH", airport: "Jodhpur Airport", country: "India", popular: false },
    { city: "Ayodhya", code: "AYJ", airport: "Maharishi Valmiki Intl Airport", country: "India", popular: false },
    { city: "Prayagraj", code: "IXD", airport: "Prayagraj Airport", country: "India", popular: false },
    { city: "Port Blair", code: "IXZ", airport: "Veer Savarkar Intl Airport", country: "India", popular: false },

    // Middle East & Gulf (Saudi Arabia, UAE, Qatar, Oman, Kuwait, Bahrain)
    { city: "Dubai", code: "DXB", airport: "Dubai International Airport", country: "UAE", popular: true },
    { city: "Dubai (Al Maktoum)", code: "DWC", airport: "Al Maktoum International Airport", country: "UAE", popular: false },
    { city: "Abu Dhabi", code: "AUH", airport: "Zayed International Airport", country: "UAE", popular: true },
    { city: "Sharjah", code: "SHJ", airport: "Sharjah International Airport", country: "UAE", popular: true },
    { city: "Doha", code: "DOH", airport: "Hamad International Airport", country: "Qatar", popular: true },
    { city: "Riyadh", code: "RUH", airport: "King Khalid International Airport", country: "Saudi Arabia", popular: true },
    { city: "Jeddah", code: "JED", airport: "King Abdulaziz Intl Airport", country: "Saudi Arabia", popular: true },
    { city: "Dammam", code: "DMM", airport: "King Fahd International Airport", country: "Saudi Arabia", popular: true },
    { city: "Medina", code: "MED", airport: "Prince Mohammad bin Abdulaziz Airport", country: "Saudi Arabia", popular: true },
    { city: "Abha", code: "AHB", airport: "Abha International Airport", country: "Saudi Arabia", popular: false },
    { city: "Gassim", code: "ELQ", airport: "Prince Naif bin Abdulaziz Airport", country: "Saudi Arabia", popular: false },
    { city: "Taif", code: "TIF", airport: "Taif Regional Airport", country: "Saudi Arabia", popular: false },
    { city: "Tabuk", code: "TUU", airport: "Tabuk Regional Airport", country: "Saudi Arabia", popular: false },
    { city: "Yanbu", code: "YNB", airport: "Yanbu Airport", country: "Saudi Arabia", popular: false },
    { city: "Jizan", code: "GIZ", airport: "King Abdullah bin Abdulaziz Airport", country: "Saudi Arabia", popular: false },
    { city: "Muscat", code: "MCT", airport: "Muscat International Airport", country: "Oman", popular: true },
    { city: "Salalah", code: "SLL", airport: "Salalah Airport", country: "Oman", popular: false },
    { city: "Kuwait", code: "KWI", airport: "Kuwait International Airport", country: "Kuwait", popular: true },
    { city: "Bahrain", code: "BAH", airport: "Bahrain International Airport", country: "Bahrain", popular: true },

    // Southeast Asia, East Asia & Indian Subcontinent
    { city: "Singapore", code: "SIN", airport: "Singapore Changi Airport", country: "Singapore", popular: true },
    { city: "Bangkok", code: "BKK", airport: "Suvarnabhumi International Airport", country: "Thailand", popular: true },
    { city: "Bangkok (Don Mueang)", code: "DMK", airport: "Don Mueang International Airport", country: "Thailand", popular: false },
    { city: "Phuket", code: "HKT", airport: "Phuket International Airport", country: "Thailand", popular: true },
    { city: "Krabi", code: "KBV", airport: "Krabi International Airport", country: "Thailand", popular: false },
    { city: "Kuala Lumpur", code: "KUL", airport: "Kuala Lumpur Intl Airport", country: "Malaysia", popular: true },
    { city: "Penang", code: "PEN", airport: "Penang International Airport", country: "Malaysia", popular: false },
    { city: "Bali (Denpasar)", code: "DPS", airport: "Ngurah Rai International Airport", country: "Indonesia", popular: true },
    { city: "Jakarta", code: "CGK", airport: "Soekarno-Hatta International Airport", country: "Indonesia", popular: false },
    { city: "Colombo", code: "CMB", airport: "Bandaranaike International Airport", country: "Sri Lanka", popular: true },
    { city: "Male (Maldives)", code: "MLE", airport: "Velana International Airport", country: "Maldives", popular: true },
    { city: "Kathmandu", code: "KTM", airport: "Tribhuvan International Airport", country: "Nepal", popular: true },
    { city: "Dhaka", code: "DAC", airport: "Hazrat Shahjalal Intl Airport", country: "Bangladesh", popular: false },
    { city: "Hong Kong", code: "HKG", airport: "Hong Kong International Airport", country: "Hong Kong", popular: true },
    { city: "Tokyo (Narita)", code: "NRT", airport: "Narita International Airport", country: "Japan", popular: true },
    { city: "Tokyo (Haneda)", code: "HND", airport: "Tokyo Haneda Airport", country: "Japan", popular: false },
    { city: "Osaka", code: "KIX", airport: "Kansai International Airport", country: "Japan", popular: false },
    { city: "Seoul", code: "ICN", airport: "Incheon International Airport", country: "South Korea", popular: true },
    { city: "Manila", code: "MNL", airport: "Ninoy Aquino International Airport", country: "Philippines", popular: false },
    { city: "Ho Chi Minh City", code: "SGN", airport: "Tan Son Nhat International Airport", country: "Vietnam", popular: true },
    { city: "Hanoi", code: "HAN", airport: "Noi Bai International Airport", country: "Vietnam", popular: false },

    // Europe & UK
    { city: "London (Heathrow)", code: "LHR", airport: "Heathrow Airport", country: "UK", popular: true },
    { city: "London (Gatwick)", code: "LGW", airport: "Gatwick Airport", country: "UK", popular: false },
    { city: "London (Stansted)", code: "STN", airport: "Stansted Airport", country: "UK", popular: false },
    { city: "Manchester", code: "MAN", airport: "Manchester Airport", country: "UK", popular: false },
    { city: "Birmingham", code: "BHX", airport: "Birmingham Airport", country: "UK", popular: false },
    { city: "Paris (Charles de Gaulle)", code: "CDG", airport: "Charles de Gaulle Airport", country: "France", popular: true },
    { city: "Frankfurt", code: "FRA", airport: "Frankfurt am Main Airport", country: "Germany", popular: true },
    { city: "Munich", code: "MUC", airport: "Munich International Airport", country: "Germany", popular: false },
    { city: "Amsterdam", code: "AMS", airport: "Amsterdam Schiphol Airport", country: "Netherlands", popular: true },
    { city: "Zurich", code: "ZRH", airport: "Zurich Airport", country: "Switzerland", popular: true },
    { city: "Geneva", code: "GVA", airport: "Geneva Airport", country: "Switzerland", popular: false },
    { city: "Rome", code: "FCO", airport: "Leonardo da Vinci–Fiumicino", country: "Italy", popular: true },
    { city: "Milan", code: "MXP", airport: "Milan Malpensa Airport", country: "Italy", popular: false },
    { city: "Madrid", code: "MAD", airport: "Adolfo Suárez Madrid–Barajas", country: "Spain", popular: false },
    { city: "Barcelona", code: "BCN", airport: "Josep Tarradellas Barcelona-El Prat", country: "Spain", popular: false },
    { city: "Vienna", code: "VIE", airport: "Vienna International Airport", country: "Austria", popular: false },
    { city: "Brussels", code: "BRU", airport: "Brussels Airport", country: "Belgium", popular: false },
    { city: "Istanbul", code: "IST", airport: "Istanbul Airport", country: "Turkey", popular: true },
    { city: "Dublin", code: "DUB", airport: "Dublin Airport", country: "Ireland", popular: false },

    // North America
    { city: "New York (JFK)", code: "JFK", airport: "John F. Kennedy Intl Airport", country: "USA", popular: true },
    { city: "New York (Newark)", code: "EWR", airport: "Newark Liberty Intl Airport", country: "USA", popular: false },
    { city: "San Francisco", code: "SFO", airport: "San Francisco Intl Airport", country: "USA", popular: true },
    { city: "Los Angeles", code: "LAX", airport: "Los Angeles Intl Airport", country: "USA", popular: true },
    { city: "Chicago", code: "ORD", airport: "O'Hare International Airport", country: "USA", popular: true },
    { city: "Washington", code: "IAD", airport: "Washington Dulles Intl Airport", country: "USA", popular: false },
    { city: "Dallas", code: "DFW", airport: "Dallas/Fort Worth Intl Airport", country: "USA", popular: false },
    { city: "Houston", code: "IAH", airport: "George Bush Intercontinental", country: "USA", popular: false },
    { city: "Boston", code: "BOS", airport: "Boston Logan Intl Airport", country: "USA", popular: false },
    { city: "Seattle", code: "SEA", airport: "Seattle-Tacoma Intl Airport", country: "USA", popular: false },
    { city: "Atlanta", code: "ATL", airport: "Hartsfield-Jackson Atlanta Intl", country: "USA", popular: false },
    { city: "Toronto", code: "YYZ", airport: "Toronto Pearson Intl Airport", country: "Canada", popular: true },
    { city: "Vancouver", code: "YVR", airport: "Vancouver International Airport", country: "Canada", popular: true },
    { city: "Montreal", code: "YUL", airport: "Montréal–Trudeau Intl Airport", country: "Canada", popular: false },

    // Australia, New Zealand & Africa
    { city: "Sydney", code: "SYD", airport: "Sydney Kingsford Smith Airport", country: "Australia", popular: true },
    { city: "Melbourne", code: "MEL", airport: "Melbourne Airport", country: "Australia", popular: true },
    { city: "Brisbane", code: "BNE", airport: "Brisbane Airport", country: "Australia", popular: false },
    { city: "Perth", code: "PER", airport: "Perth Airport", country: "Australia", popular: false },
    { city: "Auckland", code: "AKL", airport: "Auckland Airport", country: "New Zealand", popular: false },
    { city: "Johannesburg", code: "JNB", airport: "O. R. Tambo Intl Airport", country: "South Africa", popular: false },
    { city: "Cape Town", code: "CPT", airport: "Cape Town International Airport", country: "South Africa", popular: false },
    { city: "Nairobi", code: "NBO", airport: "Jomo Kenyatta Intl Airport", country: "Kenya", popular: false },
    { city: "Cairo", code: "CAI", airport: "Cairo International Airport", country: "Egypt", popular: false },
    { city: "Mauritius", code: "MRU", airport: "Sir Seewoosagur Ramgoolam Intl", country: "Mauritius", popular: true }
];

// 0. B2B Franchise Markup Calculation Engine (Exact match to Akbar Travels Screenshots 2 & 3)
let currentMarkupAmount = 0;
let currentMarkupType = 'pax';
const totalPaxCount = <?php echo max(1, $paxCount); ?>;

function applyMarkup() {
    const inputEl = document.getElementById('markupAmountInput');
    const amountVal = inputEl ? inputEl.value.trim() : '';
    if (amountVal === '') {
        alert('Please enter a markup amount.');
        return;
    }
    const amount = parseFloat(amountVal);
    if (isNaN(amount) || amount < 0) {
        alert('Please enter a valid markup amount.');
        return;
    }

    const selectedTypeEl = document.querySelector('input[name="markup_type"]:checked');
    const markupType = selectedTypeEl ? selectedTypeEl.value : 'pax';

    currentMarkupAmount = amount;
    currentMarkupType = markupType;

    // Unit addition per flight card:
    // If Journey/Pax: markup is applied per passenger leg (e.g. +100)
    // If Itinerary: flat markup for the total booking divided among passengers
    let unitAddition = amount;
    if (markupType === 'itinerary') {
        unitAddition = Math.round(amount / totalPaxCount);
    }

    // 1. Update One-Way Flight Cards & Fares
    document.querySelectorAll('.f-flight-item').forEach(card => {
        const origPrice = parseFloat(card.getAttribute('data-original-price') || card.getAttribute('data-price') || 0);
        if (origPrice <= 0) return;
        const newPrice = Math.round(origPrice + unitAddition);

        card.setAttribute('data-price', newPrice);

        // Update all individual fare rows inside this flight card
        card.querySelectorAll('.f-fare-row').forEach(row => {
            const rowOrigPrice = parseFloat(row.getAttribute('data-original-price') || 0);
            if (rowOrigPrice <= 0) return;
            const newRowPrice = Math.round(rowOrigPrice + unitAddition);
            row.setAttribute('data-price', newRowPrice);

            const rowDispEl = row.querySelector('.fare-display-price') || row.querySelector('.card-display-price');
            if (rowDispEl) {
                rowDispEl.textContent = newRowPrice.toLocaleString('en-IN');
            }

            const form = row.querySelector('form');
            if (form) {
                const pInput = form.querySelector('.input-form-price') || form.querySelector('input[name="price"]');
                if (pInput) pInput.value = newRowPrice;
                const tfInput = form.querySelector('.input-form-total-fare') || form.querySelector('input[name="total_fare"]');
                if (tfInput) tfInput.value = newRowPrice;
                const mAmtInput = form.querySelector('.input-form-markup-amount');
                if (mAmtInput) mAmtInput.value = amount;
                const mTypeInput = form.querySelector('.input-form-markup-type');
                if (mTypeInput) mTypeInput.value = markupType;
                const dispInput = form.querySelector('.input-form-display-price');
                if (dispInput) dispInput.value = newRowPrice;
            }
        });
    });

    // 2. Update Round-Trip Cards
    document.querySelectorAll('.onward-card, .return-card').forEach(card => {
        const origPrice = parseFloat(card.getAttribute('data-original-price') || card.getAttribute('data-price') || 0);
        if (origPrice <= 0) return;
        const newPrice = Math.round(origPrice + unitAddition);
        card.setAttribute('data-price', newPrice);
        const priceDisplayEl = card.querySelector('.card-display-price');
        if (priceDisplayEl) {
            priceDisplayEl.textContent = newPrice.toLocaleString('en-IN');
        }
    });

    // 3. Update Paired International Round-Trip Cards
    document.querySelectorAll('.intl-rt-card').forEach(card => {
        const origPrice = parseFloat(card.getAttribute('data-original-price') || card.getAttribute('data-price') || 0);
        if (origPrice <= 0) return;
        const newPrice = Math.round(origPrice + unitAddition);
        card.setAttribute('data-price', newPrice);
        const dispEl = card.querySelector('.intl-display-price');
        if (dispEl) dispEl.textContent = newPrice.toLocaleString('en-IN');
    });

    // Update in-memory objects for round trip
    if (typeof onwardFlightsData !== 'undefined' && Array.isArray(onwardFlightsData)) {
        onwardFlightsData.forEach((f, i) => {
            const card = document.querySelector(`.onward-card[data-idx="${i}"]`);
            if (card) {
                f.display_price = parseFloat(card.getAttribute('data-price'));
            }
        });
    }
    if (typeof returnFlightsData !== 'undefined' && Array.isArray(returnFlightsData)) {
        returnFlightsData.forEach((f, i) => {
            const card = document.querySelector(`.return-card[data-idx="${i}"]`);
            if (card) {
                f.display_price = parseFloat(card.getAttribute('data-price'));
            }
        });
    }

    if (typeof updateRoundTripSelection === 'function') {
        updateRoundTripSelection();
    }

    // Show Reset link next to Markup
    const resetBtn = document.getElementById('btnResetMarkup');
    if (resetBtn) resetBtn.style.display = (amount > 0) ? 'inline-block' : 'none';

    // Re-apply filters with new price values
    applyFilters();
}

function resetMarkup() {
    const inputEl = document.getElementById('markupAmountInput');
    if (inputEl) inputEl.value = '';

    const paxRadio = document.getElementById('markupTypePax');
    if (paxRadio) paxRadio.checked = true;

    currentMarkupAmount = 0;
    currentMarkupType = 'pax';

    // 1. Revert One-Way Cards & Fares
    document.querySelectorAll('.f-flight-item').forEach(card => {
        const origPrice = parseFloat(card.getAttribute('data-original-price') || 0);
        if (origPrice <= 0) return;

        card.setAttribute('data-price', origPrice);

        card.querySelectorAll('.f-fare-row').forEach(row => {
            const rowOrigPrice = parseFloat(row.getAttribute('data-original-price') || 0);
            if (rowOrigPrice <= 0) return;
            row.setAttribute('data-price', rowOrigPrice);

            const rowDispEl = row.querySelector('.fare-display-price') || row.querySelector('.card-display-price');
            if (rowDispEl) {
                rowDispEl.textContent = rowOrigPrice.toLocaleString('en-IN');
            }

            const form = row.querySelector('form');
            if (form) {
                const pInput = form.querySelector('.input-form-price') || form.querySelector('input[name="price"]');
                if (pInput) pInput.value = rowOrigPrice;
                const tfInput = form.querySelector('.input-form-total-fare') || form.querySelector('input[name="total_fare"]');
                if (tfInput) tfInput.value = rowOrigPrice;
                const mAmtInput = form.querySelector('.input-form-markup-amount');
                if (mAmtInput) mAmtInput.value = '0';
                const dispInput = form.querySelector('.input-form-display-price');
                if (dispInput) dispInput.value = rowOrigPrice;
            }
        });
    });

    // 2. Revert Round-Trip Cards
    document.querySelectorAll('.onward-card, .return-card').forEach(card => {
        const origPrice = parseFloat(card.getAttribute('data-original-price') || 0);
        if (origPrice <= 0) return;
        card.setAttribute('data-price', origPrice);
        const priceDisplayEl = card.querySelector('.card-display-price');
        if (priceDisplayEl) {
            priceDisplayEl.textContent = origPrice.toLocaleString('en-IN');
        }
    });

    // 3. Revert Paired International Round-Trip Cards
    document.querySelectorAll('.intl-rt-card').forEach(card => {
        const origPrice = parseFloat(card.getAttribute('data-original-price') || 0);
        if (origPrice <= 0) return;
        card.setAttribute('data-price', origPrice);
        const dispEl = card.querySelector('.intl-display-price');
        if (dispEl) dispEl.textContent = Math.round(origPrice).toLocaleString('en-IN');
    });

    if (typeof onwardFlightsData !== 'undefined' && Array.isArray(onwardFlightsData)) {
        onwardFlightsData.forEach(f => { delete f.display_price; });
    }
    if (typeof returnFlightsData !== 'undefined' && Array.isArray(returnFlightsData)) {
        returnFlightsData.forEach(f => { delete f.display_price; });
    }

    if (typeof updateRoundTripSelection === 'function') {
        updateRoundTripSelection();
    }

    const resetBtn = document.getElementById('btnResetMarkup');
    if (resetBtn) resetBtn.style.display = 'none';

    applyFilters();
}

// 1. Sidebar Interactive Filter State & Engine (Exact match to Screenshot 1)
let selectedStopFilter = 'all';
let selectedDepSlots = [];
let selectedArrSlots = [];

function toggleStopFilter(elem, filterVal) {
    if (elem.classList.contains('active')) {
        elem.classList.remove('active');
        selectedStopFilter = 'all';
    } else {
        document.querySelectorAll('.stop-box').forEach(b => b.classList.remove('active'));
        elem.classList.add('active');
        selectedStopFilter = filterVal;
    }
    applyFilters();
}

function toggleTimeSlot(elem, type) {
    elem.classList.toggle('active');
    const slot = elem.getAttribute(type === 'dep' ? 'data-dep-slot' : 'data-arr-slot');
    let targetArr = (type === 'dep') ? selectedDepSlots : selectedArrSlots;

    if (elem.classList.contains('active')) {
        if (!targetArr.includes(slot)) targetArr.push(slot);
    } else {
        const idx = targetArr.indexOf(slot);
        if (idx > -1) targetArr.splice(idx, 1);
    }
    applyFilters();
}

function updatePriceSlider(val) {
    const label = document.getElementById('priceRangeMax');
    if (label) label.textContent = '₹ ' + parseInt(val).toLocaleString('en-IN');
    applyFilters();
}

function toggleMoreAirports() {
    const extras = document.querySelectorAll('.connect-airport-item.extra-airport');
    const btn = document.getElementById('toggleMoreAirportsBtn');
    if (!extras.length || !btn) return;
    const isCurrentlyHidden = (extras[0].style.display === 'none');
    extras.forEach(el => {
        el.style.display = isCurrentlyHidden ? 'flex' : 'none';
    });
    btn.textContent = isCurrentlyHidden ? '- Less Airports' : '+ ' + extras.length + ' Airports';
}

function resetAllFilters() {
    // 1. Reset Stops
    document.querySelectorAll('.stop-box').forEach(b => b.classList.remove('active'));
    selectedStopFilter = 'all';

    // 2. Reset Fare Type
    const refCb = document.getElementById('filterRefundable');
    if (refCb) refCb.checked = false;
    const nonRefCb = document.getElementById('filterNonRefundable');
    if (nonRefCb) nonRefCb.checked = false;

    // 3. Reset Departure & Arrival Times
    document.querySelectorAll('.time-box').forEach(b => b.classList.remove('active'));
    selectedDepSlots = [];
    selectedArrSlots = [];

    // 4. Reset Airlines (All unchecked by default to show all results)
    document.querySelectorAll('.airline-checkbox').forEach(cb => cb.checked = false);
    const multiCb = document.getElementById('filterMultiAirline');
    if (multiCb) multiCb.checked = true;

    // 5. Reset Price Range Slider
    const slider = document.getElementById('priceRangeSlider');
    if (slider) {
        slider.value = slider.max;
        updatePriceSlider(slider.max);
    }

    // 6. Reset Connecting Airports
    document.querySelectorAll('.connect-airport-cb').forEach(cb => cb.checked = false);

    applyFilters();
}

// Master Client-side Filter Function
function applyFilters() {
    const filterRef = document.getElementById('filterRefundable') ? document.getElementById('filterRefundable').checked : false;
    const filterNonRef = document.getElementById('filterNonRefundable') ? document.getElementById('filterNonRefundable').checked : false;
    const slider = document.getElementById('priceRangeSlider');
    const maxPrice = slider ? parseFloat(slider.value) : Infinity;

    const checkRefMatch = function(isRef) {
        if (filterRef && !filterNonRef) return isRef === true;
        if (filterNonRef && !filterRef) return isRef === false;
        return true;
    };

    // Selected Airlines (If none selected, show all airlines!)
    const selectedAirlines = Array.from(document.querySelectorAll('.airline-checkbox:checked')).map(cb => cb.value.toUpperCase());
    
    // Selected Connecting Airports (If none selected, show all connecting flights!)
    const selectedAirports = Array.from(document.querySelectorAll('.connect-airport-cb:checked')).map(cb => cb.value.toUpperCase());

    let visibleCount = 0;

    // Filter One-Way Flight Cards
    const oneWayCards = document.querySelectorAll('.f-flight-item');
    const hasMultiStops = Array.from(oneWayCards).some(c => parseInt(c.getAttribute('data-stops') || 0) >= 2);

    oneWayCards.forEach(card => {
        const stops   = parseInt(card.getAttribute('data-stops') || 0);
        const price   = parseFloat(card.getAttribute('data-price') || 0);
        if (price <= 0) {
            card.style.display = 'none';
            return;
        }
        const airline = (card.getAttribute('data-airline') || '').toUpperCase();
        const depSlot = card.getAttribute('data-depslot') || 'morning';
        const arrSlot = card.getAttribute('data-arrslot') || 'morning';
        const isRef   = card.getAttribute('data-refundable') === '1';
        const via     = (card.getAttribute('data-via') || '').toUpperCase();

        // 1. Stops check
        let matchStops = true;
        if (selectedStopFilter === '0') matchStops = (stops === 0);
        else if (selectedStopFilter === '1') matchStops = (stops === 1);
        else if (selectedStopFilter === '1+' || selectedStopFilter === '2+') {
            matchStops = hasMultiStops ? (stops >= 2) : (stops >= 1);
        }

        // 2. Fare Type check
        let matchRef = checkRefMatch(isRef);

        // 3. Departure Slot check
        let matchDep = true;
        if (selectedDepSlots.length > 0 && !selectedDepSlots.includes(depSlot)) matchDep = false;

        // 4. Arrival Slot check
        let matchArr = true;
        if (selectedArrSlots.length > 0 && !selectedArrSlots.includes(arrSlot)) matchArr = false;

        // 5. Airline check
        let matchAirline = (selectedAirlines.length === 0) || selectedAirlines.includes(airline);

        // 6. Price Slider check
        let matchPrice = (price <= maxPrice);

        // 7. Connecting Airport check
        let matchAirport = true;
        if (selectedAirports.length > 0) {
            if (stops === 0) {
                matchAirport = false;
            } else {
                matchAirport = selectedAirports.includes(via);
            }
        }

        const isMatch = matchStops && matchRef && matchDep && matchArr && matchAirline && matchPrice && matchAirport;

        card.style.display = isMatch ? 'block' : 'none';
        if (isMatch) visibleCount++;
    });

    const countEl = document.getElementById('resultsCountText');
    if (countEl) countEl.innerText = `Showing ${visibleCount} Flights`;

    // Filter Round-Trip Sector Cards
    const onwardCards = document.querySelectorAll('.onward-group-card, .onward-card');
    const returnCards = document.querySelectorAll('.return-group-card, .return-card');

    if (onwardCards.length > 0 || returnCards.length > 0) {
        let firstVisibleOnward = null;
        let firstVisibleReturn = null;

        onwardCards.forEach(card => {
            const stops   = parseInt(card.getAttribute('data-stops') || 0);
            const price   = parseFloat(card.getAttribute('data-price') || 0);
            if (price <= 0) {
                card.style.display = 'none';
                return;
            }
            const airline = (card.getAttribute('data-airline') || '').toUpperCase();
            const depSlot = card.getAttribute('data-depslot') || 'morning';
            const isRef   = card.getAttribute('data-refundable') === '1';

            let matchStops = (selectedStopFilter === 'all') || (selectedStopFilter === '0' && stops === 0) || (selectedStopFilter === '1' && stops === 1) || (selectedStopFilter === '1+' && stops >= 1);
            let matchDep = (selectedDepSlots.length === 0) || selectedDepSlots.includes(depSlot);
            let matchAirline = (selectedAirlines.length === 0) || selectedAirlines.includes(airline);
            let matchPrice = (price <= maxPrice);
            let matchRef = checkRefMatch(isRef);

            const isMatch = matchStops && matchDep && matchAirline && matchPrice && matchRef;
            card.style.display = isMatch ? 'block' : 'none';
            if (isMatch && !firstVisibleOnward) {
                firstVisibleOnward = card.querySelector('input[type="radio"]');
            }
        });

        returnCards.forEach(card => {
            const stops   = parseInt(card.getAttribute('data-stops') || 0);
            const price   = parseFloat(card.getAttribute('data-price') || 0);
            if (price <= 0) {
                card.style.display = 'none';
                return;
            }
            const airline = (card.getAttribute('data-airline') || '').toUpperCase();
            const depSlot = card.getAttribute('data-depslot') || 'morning';
            const isRef   = card.getAttribute('data-refundable') === '1';

            let matchStops = (selectedStopFilter === 'all') || (selectedStopFilter === '0' && stops === 0) || (selectedStopFilter === '1' && stops === 1) || (selectedStopFilter === '1+' && stops >= 1);
            let matchDep = (selectedDepSlots.length === 0) || selectedDepSlots.includes(depSlot);
            let matchAirline = (selectedAirlines.length === 0) || selectedAirlines.includes(airline);
            let matchPrice = (price <= maxPrice);
            let matchRef = checkRefMatch(isRef);

            const isMatch = matchStops && matchDep && matchAirline && matchPrice && matchRef;
            card.style.display = isMatch ? 'block' : 'none';
            if (isMatch && !firstVisibleReturn) {
                firstVisibleReturn = card.querySelector('input[type="radio"]');
            }
        });

        // If currently selected radio button is hidden by filters, pick first visible
        const currentCheckedOnward = document.querySelector('input[name="selected_onward_fare"]:checked') || document.querySelector('input[name="selected_onward_idx"]:checked');
        if (currentCheckedOnward) {
            const parentCard = currentCheckedOnward.closest('.onward-group-card, .onward-card');
            if (parentCard && parentCard.style.display === 'none' && firstVisibleOnward) {
                firstVisibleOnward.checked = true;
            }
        }

        const currentCheckedReturn = document.querySelector('input[name="selected_return_fare"]:checked') || document.querySelector('input[name="selected_return_idx"]:checked');
        if (currentCheckedReturn) {
            const parentCard = currentCheckedReturn.closest('.return-group-card, .return-card');
            if (parentCard && parentCard.style.display === 'none' && firstVisibleReturn) {
                firstVisibleReturn.checked = true;
            }
        }

        if (typeof updateRoundTripSelection === 'function') {
            updateRoundTripSelection();
        }
    }

    // Filter Paired International Round-Trip Cards
    const pairedWrap = document.getElementById('pairedIntlContainer');
    const intlCards = document.querySelectorAll('.intl-rt-card');
    if (intlCards.length > 0 && pairedWrap && pairedWrap.style.display !== 'none') {
        const multiCb = document.getElementById('filterMultiAirline');
        const showMultiAirline = multiCb ? multiCb.checked : true;
        const hasIntlMultiStops = Array.from(intlCards).some(c => parseInt(c.getAttribute('data-stops') || 0) >= 2);
        let intlVisibleCount = 0;

        intlCards.forEach(card => {
            const stops = parseInt(card.getAttribute('data-stops') || 0);
            const price = parseFloat(card.getAttribute('data-price') || 0);
            if (price <= 0) {
                card.style.display = 'none';
                return;
            }
            const airlines = (card.getAttribute('data-airlines') || '').toUpperCase().split(',').map(s => s.trim()).filter(Boolean);
            const isMulti = card.getAttribute('data-multi-airline') === '1';
            const depSlot = card.getAttribute('data-depslot') || 'morning';
            const arrSlot = card.getAttribute('data-arrslot') || 'morning';
            const isRef = card.getAttribute('data-refundable') === '1';
            const vias = (card.getAttribute('data-via') || '').toUpperCase().split(',').map(s => s.trim()).filter(Boolean);

            const matchMulti = showMultiAirline || !isMulti;
            let matchStops = true;
            if (selectedStopFilter === '0') matchStops = (stops === 0);
            else if (selectedStopFilter === '1') matchStops = (stops === 1);
            else if (selectedStopFilter === '1+' || selectedStopFilter === '2+') {
                matchStops = hasIntlMultiStops ? (stops >= 2) : (stops >= 1);
            }
            const matchRef = checkRefMatch(isRef);
            const matchDep = (selectedDepSlots.length === 0) || selectedDepSlots.includes(depSlot);
            const matchArr = (selectedArrSlots.length === 0) || selectedArrSlots.includes(arrSlot);
            const matchAirline = (selectedAirlines.length === 0) || airlines.some(a => selectedAirlines.includes(a));
            const matchPrice = (price <= maxPrice);
            const matchAirport = (selectedAirports.length === 0) || (stops > 0 && vias.some(v => selectedAirports.includes(v)));

            const isMatch = matchMulti && matchStops && matchRef && matchDep && matchArr && matchAirline && matchPrice && matchAirport;
            card.style.display = isMatch ? '' : 'none';
            if (isMatch) intlVisibleCount++;
        });

        visibleCount = intlVisibleCount;
        const noIntlMsg = document.getElementById('noIntlFilterMatchMsg');
        if (noIntlMsg) {
            noIntlMsg.style.display = (intlVisibleCount === 0) ? 'block' : 'none';
        }
    } else if (document.querySelectorAll('.onward-group-card').length > 0 && oneWayCards.length === 0) {
        visibleCount = Array.from(document.querySelectorAll('.onward-group-card')).filter(c => c.style.display !== 'none').length;
    }

    const finalCountEl = document.getElementById('resultsCountText');
    if (finalCountEl) finalCountEl.innerText = `Showing ${visibleCount} Flights`;
}

// Helper for paired card price preview with current Franchise markup
function getIntlMarkupAddition() {
    if (typeof currentMarkupAmount === 'undefined' || !currentMarkupAmount || currentMarkupAmount <= 0) return 0;
    if (typeof currentMarkupType !== 'undefined' && currentMarkupType === 'itinerary') {
        const pax = (typeof totalPaxCount !== 'undefined' && totalPaxCount > 0) ? totalPaxCount : 1;
        return Math.round(currentMarkupAmount / pax);
    }
    return currentMarkupAmount;
}

// Sorting handler
function sortFlights(type, elem) {
    document.querySelectorAll('.f-sort-tab').forEach(t => t.classList.remove('active'));
    if (elem) elem.classList.add('active');

    const containers = [
        document.getElementById('flightListContainer'),
        document.getElementById('pairedIntlContainer'),
        document.getElementById('onwardFlightGroup'),
        document.getElementById('returnFlightGroup')
    ];

    containers.forEach(container => {
        if (!container) return;
        const cards = Array.from(container.querySelectorAll('.f-flight-item, .intl-rt-card, .onward-group-card, .return-group-card'));
        if (cards.length === 0) return;

        cards.sort((a, b) => {
            const priceA = parseFloat(a.getAttribute('data-price') || 0);
            const priceB = parseFloat(b.getAttribute('data-price') || 0);
            const stopsA = parseInt(a.getAttribute('data-stops') || 0);
            const stopsB = parseInt(b.getAttribute('data-stops') || 0);
            const timeA  = a.getAttribute('data-time') || '00:00';
            const timeB  = b.getAttribute('data-time') || '00:00';

            if (priceA <= 0 && priceB > 0) return 1;
            if (priceB <= 0 && priceA > 0) return -1;

            if (type === 'cheapest') {
                return priceA - priceB;
            } else if (type === 'fastest') {
                return (stopsA - stopsB) || (priceA - priceB);
            } else if (type === 'earliest') {
                return timeA.localeCompare(timeB);
            }
            return 0;
        });

        cards.forEach(c => container.appendChild(c));
    });
}

function toggleDetailsDrawer(drawerId) {
    const el = document.getElementById(drawerId);
    if (el) {
        el.style.display = (el.style.display === 'none' || el.style.display === '') ? 'block' : 'none';
    }
}

function toggleFilterDrawer(open) {
    const sidebar = document.querySelector('.flight-filters-sidebar');
    const backdrop = document.getElementById('filterDrawerBackdrop');
    if (!sidebar || !backdrop) return;

    if (open) {
        sidebar.classList.add('active');
        backdrop.classList.add('active');
        document.body.style.overflow = 'hidden';
    } else {
        sidebar.classList.remove('active');
        backdrop.classList.remove('active');
        document.body.style.overflow = '';
    }
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        toggleFilterDrawer(false);
    }
});

function switchRtSector(sector) {
    const tabOnward = document.getElementById('fRtTabOnward');
    const tabReturn = document.getElementById('fRtTabReturn');
    const colOnward = document.getElementById('rtColOnward');
    const colReturn = document.getElementById('rtColReturn');

    if (!tabOnward || !tabReturn || !colOnward || !colReturn) return;

    if (sector === 'onward') {
        tabOnward.classList.add('active');
        tabReturn.classList.remove('active');
        colOnward.classList.add('f-mobile-active-col');
        colReturn.classList.remove('f-mobile-active-col');
    } else {
        tabReturn.classList.add('active');
        tabOnward.classList.remove('active');
        colReturn.classList.add('f-mobile-active-col');
        colOnward.classList.remove('f-mobile-active-col');
    }

    if (window.innerWidth <= 991) {
        const topTabs = document.querySelector('.f-rt-mobile-tabs');
        if (topTabs) {
            topTabs.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }
}

function onOnwardFlightSelectedMobile() {
    if (window.innerWidth <= 991) {
        setTimeout(function() {
            switchRtSector('return');
        }, 350);
    }
}

function toggleFlightFares(groupId, btn) {
    const extraRows = document.querySelectorAll('.f-extra-fare-' + groupId);
    if (!extraRows || extraRows.length === 0) return;
    
    const firstRow = extraRows[0];
    const isHidden = (firstRow.style.display === 'none' || firstRow.style.display === '');
    const count = btn.getAttribute('data-count') || extraRows.length;
    
    extraRows.forEach(row => {
        row.style.display = isHidden ? 'grid' : 'none';
    });

    if (isHidden) {
        btn.innerHTML = '<span>Show less fare</span> <i class="fa-solid fa-chevron-up" style="font-size: 10px;"></i>';
    } else {
        btn.innerHTML = `<span>View More Fares (${count} more)</span> <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>`;
    }
}

function toggleRtGroupFares(groupKey, btn, count) {
    const extraRows = document.querySelectorAll('.rt-extra-fare-' + groupKey);
    if (!extraRows || extraRows.length === 0) return;
    
    const firstRow = extraRows[0];
    const isHidden = (firstRow.style.display === 'none' || firstRow.style.display === '');
    
    extraRows.forEach(row => {
        row.style.display = isHidden ? 'grid' : 'none';
    });

    if (isHidden) {
        btn.innerHTML = '<span>Show less fare</span> <i class="fa-solid fa-chevron-up" style="font-size: 10px;"></i>';
    } else {
        btn.innerHTML = `<span>View More Fares (${count} more)</span> <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>`;
    }
}

// Round-trip sticky bar update (Supports Grouped Live Benz API Fare Brands)
function updateRoundTripSelection() {
    const onwardRadio = document.querySelector('input[name="selected_onward_fare"]:checked') || document.querySelector('input[name="selected_onward_idx"]:checked');
    const returnRadio = document.querySelector('input[name="selected_return_fare"]:checked') || document.querySelector('input[name="selected_return_idx"]:checked');

    if (!onwardRadio || !returnRadio) return;

    // Highlight selected onward fare row and active flight card
    document.querySelectorAll('.onward-fare-item').forEach(el => el.classList.remove('selected-fare'));
    document.querySelectorAll('.onward-group-card').forEach(el => el.classList.remove('active-flight'));
    const onwardRow = onwardRadio.closest('.onward-fare-item');
    if (onwardRow) {
        onwardRow.classList.add('selected-fare');
        const card = onwardRow.closest('.onward-group-card');
        if (card) card.classList.add('active-flight');
    }

    // Highlight selected return fare row and active flight card
    document.querySelectorAll('.return-fare-item').forEach(el => el.classList.remove('selected-fare'));
    document.querySelectorAll('.return-group-card').forEach(el => el.classList.remove('active-flight'));
    const returnRow = returnRadio.closest('.return-fare-item');
    if (returnRow) {
        returnRow.classList.add('selected-fare');
        const card = returnRow.closest('.return-group-card');
        if (card) card.classList.add('active-flight');
    }

    // Read attributes from dataset
    const oAirName = onwardRadio.dataset.airlineName || 'Airline';
    const oFlNum   = onwardRadio.dataset.flightNumber || '';
    const oDepTime = onwardRadio.dataset.departureTime || '';
    const oArrTime = onwardRadio.dataset.arrivalTime || '';
    const oFrom    = onwardRadio.dataset.fromCode || 'DEL';
    const oTo      = onwardRadio.dataset.toCode || 'BOM';
    const oPrice   = parseFloat(onwardRadio.dataset.price || 0);
    const oNet     = parseFloat(onwardRadio.dataset.netFare || oPrice);
    const oLabel   = onwardRadio.dataset.fareLabel || 'SAVER';

    const rAirName = returnRadio.dataset.airlineName || 'Airline';
    const rFlNum   = returnRadio.dataset.flightNumber || '';
    const rDepTime = returnRadio.dataset.departureTime || '';
    const rArrTime = returnRadio.dataset.arrivalTime || '';
    const rFrom    = returnRadio.dataset.fromCode || 'BOM';
    const rTo      = returnRadio.dataset.toCode || 'DEL';
    const rPrice   = parseFloat(returnRadio.dataset.price || 0);
    const rNet     = parseFloat(returnRadio.dataset.netFare || rPrice);
    const rLabel   = returnRadio.dataset.fareLabel || 'SAVER';

    // Update Bottom Sticky Bar
    const barOAir = document.getElementById('barOnwardAirline');
    const barOTime = document.getElementById('barOnwardTime');
    const barOFare = document.getElementById('barOnwardFare');
    if (barOAir) barOAir.textContent = oAirName + ' ' + oFlNum;
    if (barOTime) barOTime.textContent = oDepTime + ' - ' + oArrTime + ' (' + oFrom + ' → ' + oTo + ')';
    const showNetFare = <?php echo $showNetFare ? 'true' : 'false'; ?>;
    if (barOFare) barOFare.textContent = oLabel + ' • ₹ ' + Math.round(oPrice).toLocaleString('en-IN') + (showNetFare ? ' (Net: ₹ ' + Math.round(oNet).toLocaleString('en-IN') + ')' : '');

    const barRAir = document.getElementById('barReturnAirline');
    const barRTime = document.getElementById('barReturnTime');
    const barRFare = document.getElementById('barReturnFare');
    if (barRAir) barRAir.textContent = rAirName + ' ' + rFlNum;
    if (barRTime) barRTime.textContent = rDepTime + ' - ' + rArrTime + ' (' + rFrom + ' → ' + rTo + ')';
    if (barRFare) barRFare.textContent = rLabel + ' • ₹ ' + Math.round(rPrice).toLocaleString('en-IN') + (showNetFare ? ' (Net: ₹ ' + Math.round(rNet).toLocaleString('en-IN') + ')' : '');

    // Total Net Fare
    const totalNet = oNet + rNet;
    const barTotal = document.getElementById('barTotalPrice');
    if (barTotal) barTotal.textContent = '₹ ' + Math.round(totalNet).toLocaleString('en-IN');

    // Update Hidden Form Inputs
    const setVal = (id, val) => { const el = document.getElementById(id); if (el) el.value = val; };
    
    // Onward form fields
    setVal('rt_flight_id', onwardRadio.dataset.id || 'FL_101');
    setVal('rt_airline_name', oAirName);
    setVal('rt_flight_number', oFlNum);
    setVal('rt_airline_code', onwardRadio.dataset.airlineCode || '');
    setVal('rt_airline_logo', onwardRadio.dataset.airlineLogo || '');
    setVal('rt_dep_time', oDepTime);
    setVal('rt_arr_time', oArrTime);
    setVal('rt_onward_price', oPrice);
    setVal('rt_flight_index', onwardRadio.dataset.flightIndex || '');
    setVal('rt_refundable', onwardRadio.dataset.refundable || '1');
    setVal('rt_is_refundable', onwardRadio.dataset.refundable || '1');
    setVal('rt_hold', onwardRadio.dataset.hold || '0');
    setVal('rt_hold_info', onwardRadio.dataset.holdInfo || '');
    setVal('rt_onward_fare_label', oLabel);
    setVal('rt_fare_type', oLabel);
    setVal('rt_onward_fare_type', oLabel);
    setVal('rt_baggage', onwardRadio.dataset.baggage || '');
    setVal('rt_duration', onwardRadio.dataset.duration || '');
    setVal('rt_stops', onwardRadio.dataset.stops || '0');
    setVal('rt_via', onwardRadio.dataset.via || '');
    setVal('rt_aircraft', onwardRadio.dataset.aircraft || '');
    setVal('rt_departure_terminal', onwardRadio.dataset.departureTerminal || '');
    setVal('rt_arrival_terminal', onwardRadio.dataset.arrivalTerminal || '');
    setVal('rt_arrival_date', onwardRadio.dataset.arrivalDate || '');
    setVal('rt_segments', onwardRadio.dataset.segments || '[]');
    setVal('rt_connections', onwardRadio.dataset.connections || '[]');

    // Return form fields
    setVal('rt_ret_flight_id', returnRadio.dataset.id || 'FL_RET_101');
    setVal('rt_ret_airline_name', rAirName);
    setVal('rt_ret_flight_number', rFlNum);
    setVal('rt_ret_airline_code', returnRadio.dataset.airlineCode || '');
    setVal('rt_ret_airline_logo', returnRadio.dataset.airlineLogo || '');
    setVal('rt_ret_dep_time', rDepTime);
    setVal('rt_ret_arr_time', rArrTime);
    setVal('rt_ret_price', rPrice);
    setVal('rt_ret_flight_index', returnRadio.dataset.flightIndex || '');
    setVal('rt_return_refundable', returnRadio.dataset.refundable || '1');
    setVal('rt_return_hold', returnRadio.dataset.hold || '0');
    setVal('rt_return_hold_info', returnRadio.dataset.holdInfo || '');
    setVal('rt_return_fare_label', rLabel);
    setVal('rt_return_fare_type', rLabel);
    setVal('rt_return_baggage', returnRadio.dataset.baggage || '');
    setVal('rt_return_duration', returnRadio.dataset.duration || '');
    setVal('rt_return_stops', returnRadio.dataset.stops || '0');
    setVal('rt_return_via', returnRadio.dataset.via || '');
    setVal('rt_return_aircraft', returnRadio.dataset.aircraft || '');
    setVal('rt_return_departure_terminal', returnRadio.dataset.departureTerminal || '');
    setVal('rt_return_arrival_terminal', returnRadio.dataset.arrivalTerminal || '');
    setVal('rt_return_arrival_date', returnRadio.dataset.arrivalDate || '');
    setVal('rt_return_segments', returnRadio.dataset.segments || '[]');
    setVal('rt_return_connections', returnRadio.dataset.connections || '[]');

    setVal('rt_markup_amount', currentMarkupAmount);
    setVal('rt_markup_type', currentMarkupType);
    setVal('rt_net_fare', totalNet);
}

// =========================================================================
// 2. MODIFY SEARCH POPUP CONTROLS & DUAL-MONTH INTERACTIVE CALENDAR ENGINE  
// =========================================================================
document.addEventListener('DOMContentLoaded', function() {
    <?php if ($is_roundtrip): ?>
    updateRoundTripSelection();
    <?php endif; ?>

    const openBtn = document.getElementById('openModifySearchBtn');
    const closeBtn = document.getElementById('closeModifySearchBtn');
    const overlay = document.getElementById('modifySearchOverlay');

    function formatShortDate(dateStr) {
        if (!dateStr) return '';
        const d = new Date(dateStr + 'T00:00:00');
        if (isNaN(d.getTime())) return dateStr;
        const day = String(d.getDate()).padStart(2, '0');
        const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        const month = months[d.getMonth()];
        const year = String(d.getFullYear()).slice(-2);
        return `${day} ${month}'${year}`;
    }

    function formatFullDate(dateStr) {
        if (!dateStr) return '';
        const d = new Date(dateStr + 'T00:00:00');
        if (isNaN(d.getTime())) return dateStr;
        const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        return `${months[d.getMonth()]} ${d.getDate()}, ${d.getFullYear()}`;
    }

    function getDayName(dateStr) {
        if (!dateStr) return '';
        const d = new Date(dateStr + 'T00:00:00');
        if (isNaN(d.getTime())) return '';
        const days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
        return days[d.getDay()];
    }

    function formatYMD(d) {
        const year = d.getFullYear();
        const month = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    // Modal Open/Close Handlers
    function closeModifyModal() {
        if (!overlay) return;
        overlay.classList.remove('active');
        overlay.style.display = 'none';
        document.body.style.overflow = '';
        closeCalendar();
        closeAllCitySuggest();
    }

    if (openBtn && overlay) {
        openBtn.addEventListener('click', function(e) {
            e.preventDefault();
            overlay.style.display = 'flex';
            overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', closeModifyModal);
    }

    if (overlay) {
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) {
                closeModifyModal();
            }
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && overlay && overlay.classList.contains('active')) {
            closeModifyModal();
        }
    });

    // Flight Search Loading Overlay trigger on Modify Search Form submit
    function showFlightSearchLoader() {
        const loader = document.getElementById('flightSearchLoadingOverlay');
        if (loader) {
            const fromCity = document.getElementById('ms_from_city') ? document.getElementById('ms_from_city').value : '';
            const toCity = document.getElementById('ms_to_city') ? document.getElementById('ms_to_city').value : '';
            const routeText = (fromCity && toCity) ? `Searching flights from ${fromCity} to ${toCity}...` : 'Fetching real-time wholesale fares from SpiceJet, IndiGo, Air India & partners';
            const txt = document.getElementById('loaderRouteText');
            if (txt) txt.textContent = routeText;
            loader.style.display = 'flex';
        }
    }
    const msForm = document.getElementById('modifySearchForm');
    if (msForm) {
        msForm.addEventListener('submit', function() {
            closeModifyModal();
            showFlightSearchLoader();
        });
    }

    // Swap Cities
    const swapBtn = document.getElementById('msSwapBtn');
    if (swapBtn) {
        swapBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const fromInput = document.getElementById('ms_from_city');
            const toInput   = document.getElementById('ms_to_city');
            const fromSub   = document.getElementById('ms_from_sub');
            const toSub     = document.getElementById('ms_to_sub');
            const fromCode  = document.getElementById('ms_from_code');
            const toCode    = document.getElementById('ms_to_code');
            const origin    = document.getElementById('ms_origin');
            const dest      = document.getElementById('ms_destination');

            if (fromInput && toInput) {
                const tempVal = fromInput.value;
                fromInput.value = toInput.value;
                toInput.value = tempVal;

                if (fromSub && toSub) {
                    const tempSub = fromSub.textContent;
                    fromSub.textContent = toSub.textContent;
                    toSub.textContent = tempSub;
                }

                if (fromCode && toCode) {
                    const tempCode = fromCode.value;
                    fromCode.value = toCode.value;
                    toCode.value = tempCode;
                }

                if (origin && dest) {
                    const tempOrg = origin.value;
                    origin.value = dest.value;
                    dest.value = tempOrg;
                }
            }
        });
    }

    // City Suggestion Dropdown Handling with Live Fetching & Master List
    function setupCitySuggest(inputId, suggestId, codeId, subId, paramId) {
        const inp = typeof inputId === 'string' ? document.getElementById(inputId) : inputId;
        const sug = typeof suggestId === 'string' ? document.getElementById(suggestId) : suggestId;
        const cod = codeId ? (typeof codeId === 'string' ? document.getElementById(codeId) : codeId) : null;
        const sub = subId ? (typeof subId === 'string' ? document.getElementById(subId) : subId) : null;
        const par = paramId ? (typeof paramId === 'string' ? document.getElementById(paramId) : paramId) : null;

        if (!inp || !sug) return;

        let activeIndex = -1;
        let fetchTimer = null;

        function filterAirports(query) {
            const rawQ = (query || '').trim();
            const cleanQ = rawQ.replace(/[(),]/g, ' ').replace(/\s+/g, ' ').trim().toLowerCase();

            if (!cleanQ) {
                return msAirportsList.filter(a => a.popular || a.code === 'DEL' || a.code === 'BOM' || a.code === 'DXB' || a.code === 'DMM').slice(0, 30);
            }

            const words = cleanQ.split(' ').filter(Boolean);
            const matches = msAirportsList.filter(a => {
                const city = (a.city || '').toLowerCase();
                const code = (a.code || '').toLowerCase();
                const airport = (a.airport || '').toLowerCase();
                const country = (a.country || '').toLowerCase();
                const haystack = `${city} ${code} ${airport} ${country}`;
                return words.every(w => haystack.includes(w));
            });

            matches.sort((a, b) => {
                const aCode = (a.code || '').toLowerCase();
                const bCode = (b.code || '').toLowerCase();
                const aCity = (a.city || '').toLowerCase();
                const bCity = (b.city || '').toLowerCase();

                if (aCode === cleanQ) return -1;
                if (bCode === cleanQ) return 1;
                if (aCode.startsWith(cleanQ) && !bCode.startsWith(cleanQ)) return -1;
                if (bCode.startsWith(cleanQ) && !aCode.startsWith(cleanQ)) return 1;
                if (aCity.startsWith(cleanQ) && !bCity.startsWith(cleanQ)) return -1;
                if (bCity.startsWith(cleanQ) && !aCity.startsWith(cleanQ)) return 1;
                return 0;
            });

            if (matches.length <= 1) {
                const populars = msAirportsList.filter(a => a.popular && !matches.some(m => m.code === a.code));
                return matches.concat(populars.slice(0, 20));
            }

            return matches.slice(0, 30);
        }

        function renderList(items) {
            activeIndex = -1;
            if (!items || items.length === 0) {
                sug.innerHTML = '<div style="padding:12px 14px; text-align:center; color:#94a3b8; font-size:12px;"><i class="fa-solid fa-plane-slash" style="margin-right:6px;"></i>No matching airports found</div>';
                sug.style.display = 'block';
                return;
            }

            sug.innerHTML = items.map((item, idx) => `
                <div class="ms-suggest-item" data-index="${idx}" data-city="${item.city}" data-code="${item.code}" data-airport="${item.airport || ''}">
                    <div style="flex:1; min-width:0; padding-right:8px;">
                        <div style="font-weight:700; color:#0f172a; font-size:13px; line-height:1.3; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                            ${item.city} ${item.country ? `<span style="font-weight:500; font-size:11px; color:#64748b;">· ${item.country}</span>` : ''}
                        </div>
                        <div style="font-size:11px; color:#64748b; line-height:1.2; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin-top:2px;">
                            ${item.airport || (item.city + ' Airport')}
                        </div>
                    </div>
                    <span class="ms-airport-badge">${item.code}</span>
                </div>
            `).join('');
            sug.style.display = 'block';

            sug.querySelectorAll('.ms-suggest-item').forEach(el => {
                el.addEventListener('click', function(ev) {
                    ev.stopPropagation();
                    selectAirportItem(this);
                });
            });
        }

        function selectAirportItem(el) {
            const cCity = el.getAttribute('data-city');
            const cCode = el.getAttribute('data-code');
            const label = `${cCity} (${cCode})`;

            inp.value = label;
            if (cod) cod.value = cCode;
            if (par) par.value = label;
            if (sub) sub.textContent = `${cCode}, Airport`;

            inp.dataset.selectedCode = cCode;
            inp.dataset.selectedCity = cCity;
            sug.style.display = 'none';
        }

        function fetchLiveAirports(cleanQ) {
            if (!cleanQ || cleanQ.length < 2) return;
            const endpoint = '<?php echo site_url("franchise/ajax_airports"); ?>';
            fetch(endpoint + '?q=' + encodeURIComponent(cleanQ))
                .then(res => res.json())
                .then(data => {
                    if (Array.isArray(data) && data.length > 0) {
                        data.forEach(item => {
                            if (!msAirportsList.some(a => a.code === item.code)) {
                                msAirportsList.push(item);
                            }
                        });
                        const curQ = (inp.value || '').replace(/[(),]/g, ' ').replace(/\s+/g, ' ').trim().toLowerCase();
                        if (curQ === cleanQ) {
                            const updated = filterAirports(inp.value);
                            renderList(updated);
                        }
                    }
                })
                .catch(() => {});
        }

        inp.addEventListener('focus', function() {
            closeAllCitySuggest();
            setTimeout(() => {
                try { inp.select(); } catch(e) {}
            }, 50);
            const filtered = filterAirports(this.value);
            renderList(filtered);
        });

        inp.addEventListener('click', function(e) {
            e.stopPropagation();
            if (sug.style.display !== 'block') {
                closeAllCitySuggest();
                const filtered = filterAirports(this.value);
                renderList(filtered);
            }
        });

        inp.addEventListener('input', function() {
            const val = this.value;
            const filtered = filterAirports(val);
            renderList(filtered);

            clearTimeout(fetchTimer);
            const cleanQ = val.replace(/[(),]/g, ' ').replace(/\s+/g, ' ').trim().toLowerCase();
            if (cleanQ.length >= 2) {
                fetchTimer = setTimeout(() => {
                    fetchLiveAirports(cleanQ);
                }, 200);
            }
        });

        inp.addEventListener('keydown', function(e) {
            const items = sug.querySelectorAll('.ms-suggest-item');
            if (!items || items.length === 0 || sug.style.display === 'none') return;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                activeIndex = (activeIndex + 1) % items.length;
                updateActive(items);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                activeIndex = (activeIndex - 1 + items.length) % items.length;
                updateActive(items);
            } else if (e.key === 'Enter') {
                if (activeIndex >= 0 && activeIndex < items.length) {
                    e.preventDefault();
                    selectAirportItem(items[activeIndex]);
                }
            } else if (e.key === 'Escape') {
                sug.style.display = 'none';
            }
        });

        function updateActive(items) {
            items.forEach((it, i) => {
                if (i === activeIndex) {
                    it.classList.add('active');
                    it.scrollIntoView({ block: 'nearest' });
                } else {
                    it.classList.remove('active');
                }
            });
        }
    }

    setupCitySuggest('ms_from_city', 'msFromSuggest', 'ms_from_code', 'ms_from_sub', 'ms_origin');
    setupCitySuggest('ms_to_city', 'msToSuggest', 'ms_to_code', 'ms_to_sub', 'ms_destination');
    setupCitySuggest('msMultiFrom1', 'msMultiFromSuggest1', null, 'msMultiFromSub1', null);
    setupCitySuggest('msMultiTo1', 'msMultiToSuggest1', null, 'msMultiToSub1', null);
    setupCitySuggest('msMultiFrom2', 'msMultiFromSuggest2', null, 'msMultiFromSub2', null);
    setupCitySuggest('msMultiTo2', 'msMultiToSuggest2', null, 'msMultiToSub2', null);

    function closeAllCitySuggest() {
        document.querySelectorAll('.ms-airport-suggest').forEach(s => s.style.display = 'none');
    }

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.ms-field')) {
            closeAllCitySuggest();
        }
    });

    // Trip Type Pills Switching (One Way, Round Trip, Multi City)
    const tripRadios = document.querySelectorAll('input[name="ms_trip_type"]');
    const tabOW = document.getElementById('tabOneway');
    const tabRT = document.getElementById('tabRoundtrip');
    const tabMC = document.getElementById('tabMulticity');
    const standardGrid = document.getElementById('msStandardGrid');
    const multicityGrid = document.getElementById('msMulticityGrid');
    const bottomBar = document.getElementById('msBottomBar');

    function applyTripType(type) {
        document.getElementById('ms_tripType').value = type;

        const isOW = (type === 'oneway');
        const isRT = (type === 'roundtrip');
        const isMC = (type === 'multicity');

        if (tabOW) tabOW.classList.toggle('active', isOW);
        if (tabRT) tabRT.classList.toggle('active', isRT);
        if (tabMC) tabMC.classList.toggle('active', isMC);

        const retField = document.getElementById('msReturnField');
        const retInput = document.getElementById('ms_return_date');
        const retDisp  = document.getElementById('ms_ret_disp');
        const retSub   = document.getElementById('ms_ret_sub');
        const clearRet = document.getElementById('msClearReturn');

        if (isMC) {
            if (standardGrid) standardGrid.style.display = 'none';
            if (multicityGrid) multicityGrid.classList.add('active');
            if (bottomBar) bottomBar.classList.add('is-multicity');
        } else {
            if (standardGrid) standardGrid.style.display = 'grid';
            if (multicityGrid) multicityGrid.classList.remove('active');
            if (bottomBar) bottomBar.classList.remove('is-multicity');

            if (retField && retInput) {
                if (isRT) {
                    retField.style.opacity = '1';
                    retField.style.cursor = 'pointer';
                    retInput.disabled = false;
                    if (clearRet) clearRet.style.display = 'inline-block';
                    if (retInput.value) {
                        if (retDisp) retDisp.textContent = formatShortDate(retInput.value);
                        if (retSub) retSub.textContent = getDayName(retInput.value);
                    }
                } else {
                    retField.style.opacity = '0.4';
                    retField.style.cursor = 'not-allowed';
                    retInput.disabled = true;
                    if (clearRet) clearRet.style.display = 'none';
                    if (retDisp) retDisp.textContent = '-- --\'--';
                    if (retSub) retSub.textContent = 'Select round trip';
                }
            }
        }
        closeCalendar();
    }

    tripRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            applyTripType(this.value);
        });
    });

    // Multi-City Leg Sync (Leg 1 To -> Leg 2 From)
    const multiTo1 = document.getElementById('msMultiTo1');
    const multiFrom2 = document.getElementById('msMultiFrom2');
    const multiFromSub2 = document.getElementById('msMultiFromSub2');
    if (multiTo1 && multiFrom2) {
        multiTo1.addEventListener('input', function() {
            multiFrom2.value = this.value;
            if (multiFromSub2) multiFromSub2.textContent = 'Airport';
        });
    }

    // Add City / Leg functionality in Multi-City
    const addCityBtn = document.getElementById('msAddCityBtn');
    const extraLegsContainer = document.getElementById('msExtraLegsContainer');
    let extraLegCount = 0;

    if (addCityBtn && extraLegsContainer) {
        addCityBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (extraLegCount >= 3) return;
            extraLegCount++;
            const legNum = 2 + extraLegCount;

            const prevLegToInput = document.getElementById(`msMultiTo${legNum - 1}`) || document.getElementById('msMultiTo2');
            const prevCity = prevLegToInput ? prevLegToInput.value : '';

            const row = document.createElement('div');
            row.className = 'ms-multi-row';
            row.id = `msLegRow${legNum}`;
            row.innerHTML = `
                <div class="ms-field">
                    <div class="ms-field-label">From</div>
                    <input type="text" name="multi_from[]" id="msMultiFrom${legNum}" class="ms-city-input" value="${prevCity}" autocomplete="off">
                    <div class="ms-field-sub">Airport</div>
                    <div class="ms-airport-suggest" id="msMultiFromSuggest${legNum}"></div>
                </div>
                <div class="ms-field">
                    <div class="ms-field-label">To</div>
                    <input type="text" name="multi_to[]" id="msMultiTo${legNum}" class="ms-city-input" placeholder="Select a City" autocomplete="off">
                    <div class="ms-field-sub" style="display:none;">Destination Airport</div>
                    <div class="ms-airport-suggest" id="msMultiToSuggest${legNum}"></div>
                </div>
                <div class="ms-field ms-field-date ms-multi-dep-box" data-leg="${legNum}" id="msMultiDepBox${legNum}">
                    <div class="ms-field-label"><i class="fa-regular fa-calendar-days" style="color: #0ea5e9; margin-right: 4px;"></i> Departure <i class="fa-solid fa-chevron-down ms-chevron"></i></div>
                    <div class="ms-date-value" id="msMultiDepDisp${legNum}">29 Sep'26</div>
                    <div class="ms-field-sub" id="msMultiDepSub${legNum}">Tuesday</div>
                    <input type="hidden" name="multi_date[]" id="msMultiDate${legNum}" value="2026-09-29">
                </div>
                <div class="ms-multi-actions">
                    <button type="button" class="ms-remove-leg-btn" title="Remove leg" onclick="this.closest('.ms-multi-row').remove(); extraLegCount--;">&times;</button>
                </div>
            `;
            extraLegsContainer.appendChild(row);

            setupCitySuggest(`msMultiFrom${legNum}`, `msMultiFromSuggest${legNum}`, null, null, null);
            setupCitySuggest(`msMultiTo${legNum}`, `msMultiToSuggest${legNum}`, null, null, null);

            const newDateBox = row.querySelector('.ms-multi-dep-box');
            if (newDateBox) {
                newDateBox.addEventListener('click', function(evt) {
                    evt.stopPropagation();
                    openCalendarForLeg(legNum);
                });
            }
        });
    }

    // Dual-Month Interactive Calendar Engine
    const calPopup = document.getElementById('msCalendarPopup');
    const calMonthsGrid = document.getElementById('msCalMonthsGrid');
    const calTabDep = document.getElementById('msCalTabDep');
    const calTabRet = document.getElementById('msCalTabRet');
    const calDepText = document.getElementById('msCalDepText');
    const calRetText = document.getElementById('msCalRetText');
    const depChevron = document.getElementById('msDepChevron');
    const retChevron = document.getElementById('msRetChevron');
    const depInput = document.getElementById('ms_departure_date');
    const retInput = document.getElementById('ms_return_date');

    let calMode = 'departure';
    let activeMultiLeg = 1;

    const initialDate = depInput && depInput.value ? new Date(depInput.value + 'T00:00:00') : new Date();
    let calViewYear = !isNaN(initialDate.getFullYear()) ? initialDate.getFullYear() : (new Date()).getFullYear();
    let calViewMonth = !isNaN(initialDate.getMonth()) ? initialDate.getMonth() : (new Date()).getMonth();

    function positionCalendarPopup(legNum) {
        if (!calPopup) return;
        const cardInner = document.querySelector('.ms-card-inner');
        if (!cardInner) return;
        const cardRect = cardInner.getBoundingClientRect();

        if (window.innerWidth <= 992) {
            calPopup.style.left = '50%';
            calPopup.style.transform = 'translateX(-50%)';
            calPopup.style.top = '100%';
            return;
        }

        calPopup.style.transform = 'none';

        if (calMode === 'multi' && legNum) {
            const legBox = document.getElementById(`msMultiDepBox${legNum}`);
            if (legBox) {
                const boxRect = legBox.getBoundingClientRect();
                const leftPos = Math.max(10, Math.min(cardRect.width - 600, boxRect.left - cardRect.left - 40));
                calPopup.style.left = leftPos + 'px';
                calPopup.style.top = (boxRect.bottom - cardRect.top + 6) + 'px';
            }
        } else {
            const depBox = document.getElementById('msDepartureBox');
            if (depBox) {
                const boxRect = depBox.getBoundingClientRect();
                calPopup.style.left = (boxRect.left - cardRect.left) + 'px';
                calPopup.style.top = (boxRect.top - cardRect.top + 34) + 'px';
            }
        }
    }

    function getDayFare(year, month, day) {
        const seed = (year * 372 + (month + 1) * 31 + day) % 100;
        const prices = [5716, 5849, 5876, 5928, 5944, 6039, 6076, 6085, 6098, 6500, 6516, 5716, 5850, 5716];
        return prices[seed % prices.length];
    }

    function buildMonthHTML(year, month, isLeft) {
        const monthNames = ["JANUARY", "FEBRUARY", "MARCH", "APRIL", "MAY", "JUNE", "JULY", "AUGUST", "SEPTEMBER", "OCTOBER", "NOVEMBER", "DECEMBER"];
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        const currentDepYMD = depInput ? depInput.value : '';
        const currentRetYMD = retInput ? retInput.value : '';
        const isRT = document.getElementById('ms_tripType').value === 'roundtrip';

        let depDate = currentDepYMD ? new Date(currentDepYMD + 'T00:00:00') : null;
        let retDate = (isRT && currentRetYMD) ? new Date(currentRetYMD + 'T00:00:00') : null;

        if (calMode === 'multi') {
            const multiDateInput = document.getElementById(`msMultiDate${activeMultiLeg}`);
            depDate = multiDateInput && multiDateInput.value ? new Date(multiDateInput.value + 'T00:00:00') : null;
            retDate = null;
        }

        let html = `<div class="ms-cal-month-box">`;
        html += `<div class="ms-cal-month-header">`;
        if (isLeft) {
            html += `<button type="button" class="ms-cal-nav-btn" id="msCalPrevBtn" title="Previous Month"><i class="fa-solid fa-arrow-left"></i></button>`;
        } else {
            html += `<div></div>`;
        }
        html += `<div class="ms-cal-month-title">${monthNames[month]} ${year}</div>`;
        if (!isLeft) {
            html += `<button type="button" class="ms-cal-nav-btn" id="msCalNextBtn" title="Next Month"><i class="fa-solid fa-arrow-right"></i></button>`;
        } else {
            html += `<div></div>`;
        }
        html += `</div>`;

        html += `<table class="ms-cal-table">
            <thead>
                <tr>
                    <th>Su</th><th>Mo</th><th>Tu</th><th>We</th><th>Th</th><th>Fr</th><th>Sa</th>
                </tr>
            </thead>
            <tbody>`;

        let dateNum = 1;
        for (let row = 0; row < 6; row++) {
            if (dateNum > daysInMonth) break;
            html += `<tr>`;
            for (let col = 0; col < 7; col++) {
                if (row === 0 && col < firstDay) {
                    html += `<td></td>`;
                } else if (dateNum > daysInMonth) {
                    html += `<td></td>`;
                } else {
                    const thisDate = new Date(year, month, dateNum);
                    thisDate.setHours(0, 0, 0, 0);
                    const ymd = formatYMD(thisDate);
                    const isPast = thisDate < today;
                    const isToday = (thisDate.getTime() === today.getTime());

                    const isDep = depDate && thisDate.getTime() === depDate.getTime();
                    const isRet = retDate && thisDate.getTime() === retDate.getTime();
                    const inRange = depDate && retDate && thisDate > depDate && thisDate < retDate;

                    const fare = (!isPast || isToday) ? getDayFare(year, month, dateNum) : null;
                    const isLowest = (fare === 5716);

                    let classes = ['ms-cal-day-btn'];
                    if (isPast && !isToday) classes.push('disabled');
                    if (isToday) classes.push('is-today');
                    if (isDep) classes.push('selected-dep');
                    if (isRet) classes.push('selected-ret');
                    if (inRange) classes.push('in-range');

                    html += `<td>
                        <button type="button" class="${classes.join(' ')}" data-date="${ymd}" ${(isPast && !isToday) ? 'disabled' : ''}>
                            <span class="ms-cal-day-num">${dateNum}</span>
                            ${fare ? `<span class="ms-cal-day-fare ${isLowest ? 'lowest' : ''}">${fare}</span>` : ''}
                        </button>
                    </td>`;
                    dateNum++;
                }
            }
            html += `</tr>`;
        }

        html += `</tbody></table></div>`;
        return html;
    }

    function renderDualCalendar() {
        if (!calMonthsGrid) return;

        let m1Year = calViewYear;
        let m1Month = calViewMonth;
        let m2Year = m1Year;
        let m2Month = m1Month + 1;
        if (m2Month > 11) {
            m2Month = 0;
            m2Year++;
        }

        const html1 = buildMonthHTML(m1Year, m1Month, true);
        const html2 = buildMonthHTML(m2Year, m2Month, false);
        calMonthsGrid.innerHTML = html1 + html2;

        if (calMode === 'multi') {
            const multiDateInput = document.getElementById(`msMultiDate${activeMultiLeg}`);
            const val = multiDateInput ? multiDateInput.value : '';
            if (calTabDep) {
                const label = calTabDep.querySelector('.ms-cal-tab-label');
                if (label) label.textContent = `LEG ${activeMultiLeg} DEPARTURE`;
            }
            if (calDepText) calDepText.textContent = formatFullDate(val);
            if (calTabRet) calTabRet.style.display = 'none';
        } else {
            if (calTabRet) calTabRet.style.display = 'flex';
            if (calTabDep) {
                const label = calTabDep.querySelector('.ms-cal-tab-label');
                if (label) label.textContent = 'DEPARTURE';
            }
            if (depInput && depInput.value && calDepText) {
                calDepText.textContent = formatFullDate(depInput.value);
            }
            if (calRetText) {
                const isRT = document.getElementById('ms_tripType').value === 'roundtrip';
                if (isRT && retInput && retInput.value) {
                    calRetText.innerHTML = `${formatFullDate(retInput.value)} <i class="fa-solid fa-circle-xmark ms-cal-clear-ret" id="msCalClearRet" title="Clear return date"></i>`;
                } else {
                    calRetText.innerHTML = `Select Return`;
                }
            }
        }

        if (calTabDep && calTabRet) {
            calTabDep.classList.toggle('active', calMode === 'departure' || calMode === 'multi');
            calTabRet.classList.toggle('active', calMode === 'return');
        }

        const prevBtn = document.getElementById('msCalPrevBtn');
        const nextBtn = document.getElementById('msCalNextBtn');

        if (prevBtn) {
            prevBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                calViewMonth--;
                if (calViewMonth < 0) {
                    calViewMonth = 11;
                    calViewYear--;
                }
                renderDualCalendar();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                calViewMonth++;
                if (calViewMonth > 11) {
                    calViewMonth = 0;
                    calViewYear++;
                }
                renderDualCalendar();
            });
        }

        const clearRetIcon = document.getElementById('msCalClearRet');
        if (clearRetIcon) {
            clearRetIcon.addEventListener('click', function(e) {
                e.stopPropagation();
                applyTripType('oneway');
                const radioOW = tabOW ? tabOW.querySelector('input') : null;
                if (radioOW) radioOW.checked = true;
                calMode = 'departure';
                renderDualCalendar();
            });
        }

        const dayBtns = calMonthsGrid.querySelectorAll('.ms-cal-day-btn:not(.disabled)');
        dayBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const selectedYMD = this.getAttribute('data-date');
                if (!selectedYMD) return;

                if (calMode === 'multi') {
                    const dateInput = document.getElementById(`msMultiDate${activeMultiLeg}`);
                    const disp = document.getElementById(`msMultiDepDisp${activeMultiLeg}`);
                    const sub  = document.getElementById(`msMultiDepSub${activeMultiLeg}`);
                    if (dateInput) dateInput.value = selectedYMD;
                    if (disp) disp.textContent = formatShortDate(selectedYMD);
                    if (sub) sub.textContent = getDayName(selectedYMD);
                    closeCalendar();
                    return;
                }

                const isRT = document.getElementById('ms_tripType').value === 'roundtrip';
                const clickedDate = new Date(selectedYMD + 'T00:00:00');

                if (calMode === 'departure') {
                    if (depInput) depInput.value = selectedYMD;
                    const depDisp = document.getElementById('ms_dep_disp');
                    const depSub  = document.getElementById('ms_dep_sub');
                    if (depDisp) depDisp.textContent = formatShortDate(selectedYMD);
                    if (depSub) depSub.textContent = getDayName(selectedYMD);

                    if (isRT) {
                        if (retInput && retInput.value) {
                            const curRet = new Date(retInput.value + 'T00:00:00');
                            if (curRet < clickedDate) {
                                const newRet = new Date(clickedDate);
                                newRet.setDate(newRet.getDate() + 1);
                                const newRetYMD = formatYMD(newRet);
                                retInput.value = newRetYMD;
                                const retDisp = document.getElementById('ms_ret_disp');
                                const retSub  = document.getElementById('ms_ret_sub');
                                if (retDisp) retDisp.textContent = formatShortDate(newRetYMD);
                                if (retSub) retSub.textContent = getDayName(newRetYMD);
                            }
                        }
                        calMode = 'return';
                        renderDualCalendar();
                    } else {
                        calMode = 'return';
                        renderDualCalendar();
                        setTimeout(() => {
                            if (document.getElementById('ms_tripType').value === 'oneway') {
                                closeCalendar();
                            }
                        }, 500);
                    }
                } else if (calMode === 'return') {
                    const curDep = depInput && depInput.value ? new Date(depInput.value + 'T00:00:00') : new Date();

                    if (clickedDate < curDep) {
                        if (depInput) depInput.value = selectedYMD;
                        const depDisp = document.getElementById('ms_dep_disp');
                        const depSub  = document.getElementById('ms_dep_sub');
                        if (depDisp) depDisp.textContent = formatShortDate(selectedYMD);
                        if (depSub) depSub.textContent = getDayName(selectedYMD);
                        calMode = 'return';
                        renderDualCalendar();
                    } else {
                        if (retInput) retInput.value = selectedYMD;
                        const retDisp = document.getElementById('ms_ret_disp');
                        const retSub  = document.getElementById('ms_ret_sub');
                        if (retDisp) retDisp.textContent = formatShortDate(selectedYMD);
                        if (retSub) retSub.textContent = getDayName(selectedYMD);

                        applyTripType('roundtrip');
                        const radioRT = tabRT ? tabRT.querySelector('input') : null;
                        if (radioRT) radioRT.checked = true;

                        renderDualCalendar();
                        setTimeout(() => {
                            closeCalendar();
                        }, 300);
                    }
                }
            });
        });
    }

    function openCalendar(mode) {
        calMode = mode || 'departure';
        if (calPopup) {
            calPopup.classList.add('open');
            positionCalendarPopup();
            renderDualCalendar();
        }
        if (depChevron) {
            depChevron.className = (calMode === 'departure') ? 'fa-solid fa-chevron-up ms-chevron' : 'fa-solid fa-chevron-down ms-chevron';
            depChevron.style.color = (calMode === 'departure') ? '#0284c7' : '#94a3b8';
        }
        if (retChevron) {
            retChevron.className = (calMode === 'return') ? 'fa-solid fa-chevron-up ms-chevron' : 'fa-solid fa-chevron-down ms-chevron';
            retChevron.style.color = (calMode === 'return') ? '#0284c7' : '#94a3b8';
        }
    }

    function openCalendarForLeg(legNum) {
        calMode = 'multi';
        activeMultiLeg = legNum;
        if (calPopup) {
            calPopup.classList.add('open');
            positionCalendarPopup(legNum);
            renderDualCalendar();
        }
    }

    function closeCalendar() {
        if (calPopup) calPopup.classList.remove('open');
        if (depChevron) {
            depChevron.className = 'fa-solid fa-chevron-down ms-chevron';
            depChevron.style.color = '#94a3b8';
        }
        if (retChevron) {
            retChevron.className = 'fa-solid fa-chevron-down ms-chevron';
            retChevron.style.color = '#94a3b8';
        }
    }

    const depBox = document.getElementById('msDepartureBox');
    if (depBox) {
        depBox.addEventListener('click', function(e) {
            e.stopPropagation();
            if (calPopup && calPopup.classList.contains('open') && calMode === 'departure') {
                closeCalendar();
            } else {
                openCalendar('departure');
            }
        });
    }

    const retBox = document.getElementById('msReturnField');
    if (retBox) {
        retBox.addEventListener('click', function(e) {
            if (e.target.closest('#msClearReturn')) return;
            e.stopPropagation();
            const currentTrip = document.getElementById('ms_tripType').value;
            if (currentTrip !== 'roundtrip') {
                applyTripType('roundtrip');
                const radioRT = tabRT ? tabRT.querySelector('input') : null;
                if (radioRT) radioRT.checked = true;
            }
            if (calPopup && calPopup.classList.contains('open') && calMode === 'return') {
                closeCalendar();
            } else {
                openCalendar('return');
            }
        });
    }

    document.querySelectorAll('.ms-multi-dep-box').forEach(box => {
        box.addEventListener('click', function(e) {
            e.stopPropagation();
            const leg = parseInt(this.getAttribute('data-leg') || 1);
            openCalendarForLeg(leg);
        });
    });

    if (calTabDep) {
        calTabDep.addEventListener('click', function(e) {
            e.stopPropagation();
            calMode = 'departure';
            renderDualCalendar();
        });
    }

    if (calTabRet) {
        calTabRet.addEventListener('click', function(e) {
            e.stopPropagation();
            const currentTrip = document.getElementById('ms_tripType').value;
            if (currentTrip !== 'roundtrip') {
                applyTripType('roundtrip');
                const radioRT = tabRT ? tabRT.querySelector('input') : null;
                if (radioRT) radioRT.checked = true;
            }
            calMode = 'return';
            renderDualCalendar();
        });
    }

    const clearRetBtn = document.getElementById('msClearReturn');
    if (clearRetBtn) {
        clearRetBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            e.preventDefault();
            applyTripType('oneway');
            const radioOW = tabOW ? tabOW.querySelector('input') : null;
            if (radioOW) radioOW.checked = true;
            closeCalendar();
        });
    }

    document.addEventListener('click', function(e) {
        if (calPopup && calPopup.classList.contains('open') && !e.target.closest('#msCalendarPopup') && !e.target.closest('#msDepartureBox') && !e.target.closest('#msReturnField') && !e.target.closest('.ms-multi-dep-box')) {
            closeCalendar();
        }
    });

    window.addEventListener('resize', function() {
        if (calPopup && calPopup.classList.contains('open')) {
            positionCalendarPopup(activeMultiLeg);
        }
    });

    // Shared Traveller Popup Handlers
    const travPopup = document.getElementById('msTravellerPopup');
    const travBox = document.getElementById('msTravellerBox');
    const multiTravBox = document.getElementById('msMultiTravellerBox');

    function toggleTravellerPopup(e) {
        e.stopPropagation();
        if (!travPopup) return;
        travPopup.style.display = (travPopup.style.display === 'block') ? 'none' : 'block';
    }

    if (travBox) travBox.addEventListener('click', toggleTravellerPopup);
    if (multiTravBox) multiTravBox.addEventListener('click', toggleTravellerPopup);

    document.addEventListener('click', function(e) {
        if (travPopup && !e.target.closest('#msTravellerPopup') && !e.target.closest('#msTravellerBox') && !e.target.closest('#msMultiTravellerBox')) {
            travPopup.style.display = 'none';
        }
    });
});

// Passenger counter update helper
function msPaxUpdate(type, delta) {
    let adults   = parseInt(document.getElementById('ms_adults').value || 1);
    let children = parseInt(document.getElementById('ms_children').value || 0);
    let infants  = parseInt(document.getElementById('ms_infants').value || 0);

    if (type === 'adult') {
        adults = Math.max(1, Math.min(9, adults + delta));
        document.getElementById('ms_adults').value = adults;
        document.getElementById('ms_adultCount').textContent = adults;
    } else if (type === 'child') {
        children = Math.max(0, Math.min(9, children + delta));
        document.getElementById('ms_children').value = children;
        document.getElementById('ms_childCount').textContent = children;
    } else if (type === 'infant') {
        infants = Math.max(0, Math.min(4, infants + delta));
        document.getElementById('ms_infants').value = infants;
        document.getElementById('ms_infantCount').textContent = infants;
    }

    msUpdateTravellerText();
}

function msUpdateTravellerText() {
    const adults   = parseInt(document.getElementById('ms_adults').value || 1);
    const children = parseInt(document.getElementById('ms_children').value || 0);
    const infants  = parseInt(document.getElementById('ms_infants').value || 0);
    const total    = adults + children + infants;
    const cabin    = document.getElementById('ms_cabin_class').value || 'Economy';

    const disp      = document.getElementById('msTravellerDisplay');
    const multiDisp = document.getElementById('msMultiTravellerDisplay');
    const sub       = document.getElementById('ms_cabin_sub');
    const multiSub  = document.getElementById('msMultiCabinSub');

    const formattedText = (total < 10 ? '0' + total : total) + ' Traveller' + (total > 1 ? 's' : '');

    if (disp) disp.textContent = formattedText;
    if (multiDisp) multiDisp.textContent = formattedText;
    if (sub) sub.textContent = cabin;
    if (multiSub) multiSub.textContent = cabin;
}
</script>

<style>
@media (max-width: 991px) {
    .flight-results-layout {
        grid-template-columns: 1fr !important;
    }
}
/* ------------------------------------------------------------- */
/* Akbar Travels Sidebar Styling (Exact Parity with Screenshot 1) */
/* ------------------------------------------------------------- */
.flight-filters-sidebar {
    background: #ffffff;
    border: 1.5px solid #e2e8f0;
    border-radius: 14px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    overflow: hidden;
}
.filter-header-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 20px;
    border-bottom: 1.5px solid #e2e8f0;
}
.filter-main-title {
    font-size: 16px;
    font-weight: 800;
    color: #0f172a;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}
.filter-reset-btn {
    font-size: 13px;
    color: #dc2626;
    font-weight: 700;
    cursor: pointer;
    transition: color 0.15s;
}
.filter-reset-btn:hover {
    color: #b91c1c;
    text-decoration: underline;
}
.filter-section {
    padding: 16px 20px;
    border-bottom: 1.5px solid #e2e8f0;
}
.filter-section:last-child {
    border-bottom: none;
}
.filter-title {
    font-size: 15px !important;
    font-weight: 800 !important;
    margin-bottom: 12px !important;
    color: #000000 !important;
    letter-spacing: -0.2px;
}
.filter-subtitle {
    font-size: 12.5px !important;
    font-weight: 700 !important;
    color: #000000 !important;
    margin-bottom: 10px !important;
}

/* Stops Grid 3 (Screenshot 1: Non Stop, 1, 1+) */
.stops-grid-3 {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
}
.stops-grid-3 .stop-box {
    border: 1.5px solid #cbd5e1;
    border-radius: 6px;
    padding: 10px 4px;
    text-align: center;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    gap: 4px;
    background: #ffffff;
    transition: all 0.15s ease;
    user-select: none;
}
.stops-grid-3 .stop-box:hover {
    border-color: #94a3b8;
    background: #f8fafc;
}
.stops-grid-3 .stop-box.active {
    border-color: #0d3470 !important;
    background: #eff6ff !important;
}
.stops-grid-3 .stop-box .stop-name {
    font-size: 13px !important;
    font-weight: 700 !important;
    color: #000000 !important;
}
.stops-grid-3 .stop-box .stop-price {
    font-size: 12px !important;
    font-weight: 600 !important;
    color: #000000 !important;
}
.stops-grid-3 .stop-box.active .stop-name,
.stops-grid-3 .stop-box.active .stop-price {
    color: #0d3470 !important;
    font-weight: 800 !important;
}

/* Time Grid (Morning, Afternoon, Evening, Night) */
.time-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}
.time-box {
    border: 1.5px solid #cbd5e1;
    border-radius: 6px;
    padding: 10px 8px;
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-size: 12px !important;
    font-weight: 700 !important;
    color: #000000 !important;
    background: #ffffff;
    cursor: pointer;
    transition: all 0.15s ease;
    user-select: none;
}
.time-box:hover {
    border-color: #94a3b8;
    background: #f8fafc;
}
.time-box i {
    font-size: 14px !important;
    color: #000000 !important;
    flex-shrink: 0;
}
.time-box.active {
    border-color: #0d3470 !important;
    background: #eff6ff !important;
    color: #0d3470 !important;
    font-weight: 800 !important;
}
.time-box.active i {
    color: #0d3470 !important;
}

/* Airlines Row */
.airline-filter-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 11px;
    cursor: pointer;
    padding: 4px 6px;
    border-radius: 6px;
    transition: background 0.15s;
}
.airline-filter-row:hover {
    background: #f8fafc;
}
.airline-filter-info {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px !important;
    font-weight: 700 !important;
    color: #000000 !important;
}
.airline-filter-logo {
    width: 22px;
    height: 22px;
    object-fit: contain;
    border-radius: 4px;
    flex-shrink: 0;
}
.airline-filter-price {
    font-size: 13px !important;
    color: #000000 !important;
    font-weight: 800 !important;
    margin-right: 4px;
}

/* Price Range Slider */
.price-range-labels span, #priceRangeMax {
    color: #000000 !important;
    font-weight: 800 !important;
    font-size: 13px !important;
}

/* Connecting Airports */
.connecting-airports-list {
    display: flex;
    flex-direction: column;
}
.btn-more-airports {
    background: none;
    border: none;
    color: #2563eb;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    padding: 4px 0;
    margin-top: 4px;
    text-align: left;
}
.btn-more-airports:hover {
    text-decoration: underline;
}

/* Modify Search Header Button */
.btn-modify-search {
    background: #ffffff;
    color: #09204b;
    border: none;
    padding: 10px 18px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    cursor: pointer;
    transition: all 0.2s;
}
.btn-modify-search:hover {
    background: #f8fafc;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* ------------------------------------------------------------- */
/* Modify Search Modal Overlay & Styling (Screenshot 3 Parity)   */
/* ------------------------------------------------------------- */
.modify-search-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(15, 23, 42, 0.72);
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
    z-index: 99999;
    justify-content: center;
    align-items: center;
    padding: 20px;
    box-sizing: border-box;
    overflow-y: auto;
}
.modify-search-overlay.active {
    display: flex !important;
    animation: fadeInModal 0.25s ease-out forwards;
}
@keyframes fadeInModal {
    from { opacity: 0; transform: scale(0.97); }
    to { opacity: 1; transform: scale(1); }
}
.modify-search-modal {
    background: linear-gradient(90deg, #1ea5f2 0%, rgba(30, 165, 242, 0.96) 32%, rgba(30, 165, 242, 0.65) 65%, rgba(30, 165, 242, 0.15) 100%), 
                url('<?php echo base_url("assets/images/modify-search-bg.jpg"); ?>') right center / cover no-repeat;
    border-radius: 22px;
    padding: 24px 28px 26px 28px;
    width: 100%;
    max-width: 1140px;
    box-shadow: 0 25px 60px -10px rgba(0, 0, 0, 0.45);
    position: relative;
    box-sizing: border-box;
}
.ms-close-btn {
    position: absolute;
    top: -14px;
    right: -14px;
    background: #ffffff;
    border: 2px solid #e2e8f0;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    font-size: 16px;
    color: #334155;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
    transition: all 0.2s ease;
    z-index: 100;
}
.ms-close-btn:hover {
    background: #ff3b30;
    border-color: #ff3b30;
    color: #ffffff;
    transform: scale(1.1);
}
.ms-top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
    position: relative;
}
.ms-trip-tabs {
    display: flex;
    gap: 10px;
    align-items: center;
}
.ms-trip-tab {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 18px;
    background: #ffffff;
    border: none;
    border-radius: 30px;
    font-size: 13.5px;
    font-weight: 700;
    color: #334155;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
    transition: all 0.2s ease;
    user-select: none;
}
.ms-trip-tab:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
}
.ms-trip-tab input {
    display: none;
}
.ms-radio-indicator {
    width: 15px;
    height: 15px;
    border: 2px solid #94a3b8;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #ffffff;
    transition: all 0.2s;
    box-sizing: border-box;
}
.ms-trip-tab.active .ms-radio-indicator,
.ms-trip-tab:has(input:checked) .ms-radio-indicator {
    border-color: #ff3b30;
}
.ms-radio-dot {
    width: 7px;
    height: 7px;
    background: #ff3b30;
    border-radius: 50%;
    opacity: 0;
    transform: scale(0);
    transition: all 0.2s;
}
.ms-trip-tab.active .ms-radio-dot,
.ms-trip-tab:has(input:checked) .ms-radio-dot {
    opacity: 1;
    transform: scale(1);
}
.ms-header-title {
    font-size: 20px;
    font-weight: 800;
    color: #ffffff;
    display: flex;
    align-items: center;
    gap: 10px;
    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
    letter-spacing: -0.2px;
}

/* Inner White Card */
.ms-card-inner {
    background: #ffffff;
    border-radius: 14px;
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.18);
    overflow: visible;
    position: relative;
}
.ms-form-grid {
    display: grid;
    grid-template-columns: 1.8fr auto 1.8fr 1.3fr 1.3fr 1.5fr auto;
    gap: 0;
    align-items: center;
    padding: 6px 10px;
}
.ms-field {
    padding: 10px 14px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    position: relative;
    border-right: 1px solid #f1f5f9;
    min-height: 64px;
    box-sizing: border-box;
}
.ms-field:last-of-type {
    border-right: none;
}
.ms-field-label {
    font-size: 11px;
    color: #64748b;
    font-weight: 700;
    display: flex;
    align-items: center;
    margin-bottom: 2px;
    user-select: none;
}
.ms-chevron {
    font-size: 9px;
    color: #94a3b8;
    margin-left: 4px;
}
.ms-city-input {
    border: none;
    outline: none;
    font-size: 19px;
    font-weight: 800;
    color: #0f172a;
    background: transparent;
    width: 100%;
    padding: 0;
    font-family: inherit;
    line-height: 1.2;
}
.ms-field-sub {
    font-size: 11px;
    color: #94a3b8;
    margin-top: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.ms-swap-btn {
    background: #0ea5e9;
    border: none;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    color: #ffffff;
    font-size: 13px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 3px 8px rgba(14, 165, 233, 0.45);
    transition: all 0.25s ease;
    margin: 0 -18px;
    z-index: 5;
}
.ms-swap-btn:hover {
    background: #0284c7;
    transform: rotate(180deg) scale(1.05);
}
.ms-field-to {
    padding-left: 26px;
}
.ms-field-date {
    position: relative;
    cursor: pointer;
}
.ms-date-value {
    font-size: 19px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.2;
}
.ms-clear-return {
    cursor: pointer;
    transition: color 0.2s;
}
.ms-clear-return:hover {
    color: #ef4444 !important;
}
.ms-field-pax {
    cursor: pointer;
}
.ms-traveller-display {
    font-size: 18px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.2;
}
.ms-action-wrap {
    padding: 6px 8px 6px 12px;
    display: flex;
    align-items: center;
}
.ms-search-btn {
    background: #ff3b30;
    color: #ffffff;
    border: none;
    border-radius: 8px;
    padding: 14px 26px;
    font-size: 15px;
    font-weight: 800;
    letter-spacing: 0.5px;
    cursor: pointer;
    white-space: nowrap;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 14px rgba(255, 59, 48, 0.4);
    transition: all 0.2s ease;
    font-family: inherit;
}
.ms-search-btn:hover {
    background: #e0281c;
    transform: translateY(-1px);
    box-shadow: 0 6px 18px rgba(255, 59, 48, 0.5);
}

/* Airport suggestion dropdown inside Modify Search */
.ms-airport-suggest {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    width: 330px;
    min-width: 280px;
    max-height: 290px;
    overflow-y: auto;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.18);
    z-index: 10000;
    margin-top: 6px;
}
.ms-airport-suggest::-webkit-scrollbar {
    width: 5px;
}
.ms-airport-suggest::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}
.ms-suggest-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 14px;
    cursor: pointer;
    border-bottom: 1px solid #f1f5f9;
    transition: background 0.15s;
}
.ms-suggest-item:hover,
.ms-suggest-item.active {
    background: #f0f9ff;
}
.ms-airport-badge {
    background: #e0f2fe;
    color: #0369a1;
    padding: 3px 8px;
    border-radius: 5px;
    font-weight: 800;
    font-size: 11px;
    letter-spacing: 0.5px;
    border: 1px solid #bae6fd;
    flex-shrink: 0;
}

/* Travellers popup */
.ms-traveller-popup {
    display: none;
    position: absolute;
    top: 100%;
    right: 80px;
    min-width: 270px;
    background: #fff;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    padding: 16px;
    z-index: 10000;
    margin-top: 6px;
}
.ms-pax-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px solid #f1f5f9;
}
.ms-pax-row small { display: block; color: #94a3b8; font-size: 10px; }
.ms-pax-controls {
    display: flex;
    align-items: center;
    gap: 8px;
}
.ms-pax-controls button {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    border: 1px solid #cbd5e1;
    background: #f8fafc;
    font-weight: 700;
    cursor: pointer;
}
.ms-pax-controls button:hover {
    background: #0d3470;
    color: #fff;
    border-color: #0d3470;
}
.ms-pax-done {
    width: 100%;
    background: #0d3470;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 8px;
    font-weight: 700;
    margin-top: 10px;
    cursor: pointer;
}

/* Bottom Bar: Special Fares */
.ms-bottom-bar {
    border-top: 1px solid #f1f5f9;
    padding: 10px 18px;
    display: flex;
    align-items: center;
    gap: 22px;
    flex-wrap: wrap;
    background: #ffffff;
    border-bottom-left-radius: 14px;
    border-bottom-right-radius: 14px;
}
.ms-bottom-bar.is-multicity .ms-fare-direct {
    display: none !important;
}
.ms-fare-checkbox {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12.5px;
    font-weight: 600;
    color: #475569;
    cursor: pointer;
    user-select: none;
}
.ms-fare-checkbox input {
    width: 15px;
    height: 15px;
    border-radius: 4px;
    accent-color: #0ea5e9;
    cursor: pointer;
}

/* Dual Month Interactive Calendar Popup */
.ms-calendar-popup {
    display: none;
    position: absolute;
    top: 36px;
    left: 42%;
    background: #ffffff;
    border-radius: 14px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.22);
    border: 1px solid #cbd5e1;
    padding: 0;
    z-index: 999999;
    width: 590px;
    max-width: 96vw;
    box-sizing: border-box;
    animation: fadeInModal 0.18s ease-out forwards;
    overflow: hidden;
}
.ms-calendar-popup.open {
    display: block !important;
}
.ms-cal-header-tabs {
    display: flex;
    border-bottom: 1px solid #e2e8f0;
    background: #ffffff;
    border-top-left-radius: 14px;
    border-top-right-radius: 14px;
    margin-bottom: 0;
}
.ms-cal-tab {
    flex: 1;
    padding: 8px 18px 10px 18px;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    border-bottom: 3px solid transparent;
    transition: all 0.15s ease;
    position: relative;
}
.ms-cal-tab:first-child {
    border-right: 1px solid #e2e8f0;
    border-top-left-radius: 14px;
}
.ms-cal-tab:last-child {
    border-top-right-radius: 14px;
}
.ms-cal-tab.active {
    border-bottom-color: #ff3b30;
}
.ms-cal-tab-label {
    font-size: 10px;
    font-weight: 700;
    color: #64748b;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    margin-bottom: 2px;
}
.ms-cal-tab-date {
    font-size: 14px;
    font-weight: 800;
    color: #0f172a;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.ms-cal-clear-ret {
    font-size: 13px;
    color: #94a3b8;
    cursor: pointer;
    transition: color 0.15s;
}
.ms-cal-clear-ret:hover {
    color: #ef4444;
}
.ms-cal-months-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    padding: 14px 18px 6px 18px;
    gap: 0;
}
.ms-cal-month-box:first-child {
    border-right: 1px solid #f1f5f9;
    padding-right: 16px;
}
.ms-cal-month-box:last-child {
    padding-left: 16px;
}
.ms-cal-month-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 8px;
    min-height: 28px;
}
.ms-cal-month-title {
    font-size: 13px;
    font-weight: 800;
    color: #ea580c;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    text-align: center;
    flex: 1;
}
.ms-cal-nav-btn {
    background: transparent;
    border: none;
    color: #475569;
    font-size: 16px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2px 6px;
    transition: all 0.2s;
}
.ms-cal-nav-btn:hover:not(:disabled) {
    color: #0ea5e9;
    transform: scale(1.15);
}
.ms-cal-nav-btn:disabled {
    opacity: 0.25;
    cursor: not-allowed;
}
.ms-cal-table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}
.ms-cal-table th {
    font-size: 11px;
    font-weight: 700;
    color: #0f172a;
    text-align: center;
    padding-bottom: 6px;
}
.ms-cal-table td {
    padding: 1.5px 1px;
    text-align: center;
    height: 38px;
}
.ms-cal-day-btn {
    width: 100%;
    height: 100%;
    border: none;
    background: transparent;
    border-radius: 4px;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 1px 0;
    font-family: inherit;
    transition: background 0.15s, color 0.15s;
    box-sizing: border-box;
}
.ms-cal-day-num {
    font-size: 12px;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.1;
}
.ms-cal-table tr td:first-child .ms-cal-day-num {
    color: #dc2626;
}
.ms-cal-day-fare {
    font-size: 9px;
    font-weight: 600;
    color: #64748b;
    line-height: 1;
    margin-top: 2px;
}
.ms-cal-day-fare.lowest {
    color: #16a34a !important;
    font-weight: 800;
}
.ms-cal-day-btn:hover:not(:disabled) {
    background: #e0f2fe;
}
.ms-cal-day-btn.disabled {
    cursor: default;
}
.ms-cal-day-btn.disabled .ms-cal-day-num {
    color: #94a3b8;
}
.ms-cal-day-btn.is-today {
    background: #e2e8f0;
    border-radius: 4px;
}
.ms-cal-day-btn.selected-dep,
.ms-cal-day-btn.selected-ret {
    background: #0d3470 !important;
    color: #ffffff !important;
    border-radius: 4px;
}
.ms-cal-day-btn.selected-dep .ms-cal-day-num,
.ms-cal-day-btn.selected-ret .ms-cal-day-num,
.ms-cal-day-btn.selected-dep .ms-cal-day-fare,
.ms-cal-day-btn.selected-ret .ms-cal-day-fare {
    color: #ffffff !important;
}
.ms-cal-day-btn.in-range {
    background: #dbeafe !important;
    border-radius: 0;
}
.ms-cal-day-btn.in-range .ms-cal-day-num {
    color: #1e3a8a;
}
.ms-cal-bottom-note {
    text-align: right;
    font-size: 11px;
    color: #ef4444;
    font-weight: 600;
    padding: 4px 18px 8px 18px;
}

/* Multi-City Form Grid */
.ms-multicity-grid {
    display: none;
}
.ms-multicity-grid.active {
    display: block !important;
}
.ms-multi-row {
    display: grid;
    grid-template-columns: 1.8fr 1.8fr 1.3fr 1.6fr;
    gap: 0;
    align-items: center;
    border-bottom: 1px solid #f1f5f9;
    padding: 4px 10px;
    position: relative;
}
.ms-multi-row:last-child {
    border-bottom: none;
}
.ms-multi-actions {
    display: flex;
    align-items: center;
    gap: 12px;
    justify-content: flex-end;
    padding: 8px 14px;
    height: 100%;
    box-sizing: border-box;
}
.ms-btn-add-city {
    background: #ffffff;
    color: #0099ff;
    border: 1.5px solid #0099ff;
    border-radius: 6px;
    padding: 11px 18px;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    transition: all 0.2s;
}
.ms-btn-add-city:hover {
    background: #f0f9ff;
    border-color: #0284c7;
    color: #0284c7;
}
.ms-remove-leg-btn {
    position: absolute;
    right: -8px;
    top: 50%;
    transform: translateY(-50%);
    background: #fee2e2;
    color: #ef4444;
    border: none;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    font-size: 11px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
    z-index: 10;
}
.ms-remove-leg-btn:hover {
    background: #ef4444;
    color: #ffffff;
}

@media (max-width: 992px) {
    .modify-search-modal {
        padding: 20px 16px;
    }
    .ms-form-grid, .ms-multi-row {
        grid-template-columns: 1fr;
        gap: 8px;
        padding: 10px;
    }
    .ms-field {
        border-right: none;
        border-bottom: 1px solid #f1f5f9;
        padding: 8px 10px;
    }
    .ms-swap-btn {
        margin: 4px auto;
    }
    .ms-field-to {
        padding-left: 10px;
    }
    .ms-search-btn {
        width: 100%;
        justify-content: center;
    }
    .ms-header-title {
        display: none;
    }
    .ms-close-btn {
        top: 10px;
        right: 10px;
    }
    .ms-calendar-popup {
        left: 50% !important;
        transform: translateX(-50%) !important;
        width: 95% !important;
    }
    .ms-cal-months-grid {
        grid-template-columns: 1fr;
    }
}

/* Sort tabs */
.f-sort-tab {
    padding: 7px 14px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    color: #475569;
    background: #f1f5f9;
    cursor: pointer;
    transition: all 0.15s;
    display: flex;
    align-items: center;
    gap: 6px;
}
.f-sort-tab.active {
    background: #78B722;
    color: #ffffff;
}

/* Flight Item Card */
.f-flight-item {
    background: #ffffff;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.02);
    overflow: hidden;
    transition: transform 0.15s, box-shadow 0.15s;
}
.f-flight-item:hover {
    box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    border-color: #cbd5e1;
}

/* Booking button */
.f-book-btn {
    background: #78B722;
    color: #ffffff;
    border: none;
    padding: 9px 20px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 800;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.15s;
    box-shadow: 0 2px 6px rgba(120, 183, 34, 0.25);
}
.f-book-btn:hover {
    background: #6aa31e;
}

/* Round Trip Cards & Grouped Live Benz Fares (Akbar Travels Parity) */
.rt-card {
    display: block;
    cursor: pointer;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    padding: 12px;
    transition: all 0.2s;
    background: #ffffff;
}
.rt-card.selected-rt-card {
    border-color: #78B722;
    background: #f0fdf4;
}

.rt-group-card {
    display: block;
    background: #ffffff;
    border: 1.5px solid #e2e8f0;
    border-radius: 8px;
    transition: all 0.2s ease;
    overflow: hidden;
}
.rt-group-card.active-flight {
    border-color: #78B722;
    box-shadow: 0 3px 12px rgba(120, 183, 34, 0.15);
}
.rt-group-header {
    padding: 10px 14px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}
.rt-group-airline {
    display: flex;
    align-items: center;
    gap: 8px;
}
.rt-group-airline img {
    width: 26px;
    height: 26px;
    object-fit: contain;
}
.rt-group-airline strong {
    font-size: 13px;
    color: #0f172a;
    display: block;
    line-height: 1.2;
}
.rt-group-airline span {
    font-size: 11px;
    color: #64748b;
    font-weight: 600;
}
.rt-group-schedule {
    display: flex;
    align-items: center;
    gap: 12px;
    text-align: center;
}
.rt-sched-point {
    text-align: center;
}
.rt-sched-time {
    font-size: 14.5px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.1;
    display: block;
}
.rt-sched-code {
    font-size: 11px;
    color: #64748b;
    font-weight: 600;
}
.rt-sched-dur {
    font-size: 10.5px;
    color: #64748b;
    font-weight: 600;
    min-width: 55px;
}
.rt-sched-line {
    height: 1px;
    background: #cbd5e1;
    width: 40px;
    margin: 2px auto;
}
.rt-sched-stops {
    font-size: 10px;
    font-weight: 700;
    display: block;
}
.rt-fares-list {
    display: flex;
    flex-direction: column;
}
.rt-fare-row {
    display: grid;
    grid-template-columns: 20px 1fr auto;
    align-items: center;
    gap: 10px;
    padding: 9px 14px;
    border-bottom: 1px solid #f1f5f9;
    cursor: pointer;
    transition: background 0.15s ease;
    margin: 0;
}
.rt-fare-row:last-child {
    border-bottom: none;
}
.rt-fare-row:hover {
    background: #f8fafc;
}
.rt-fare-row.selected-fare {
    background: #f0fdf4;
}
.rt-fare-row input[type="radio"] {
    width: 16px;
    height: 16px;
    accent-color: #78B722;
    cursor: pointer;
    margin: 0;
}
.rt-fare-info {
    display: flex;
    flex-direction: column;
    gap: 2px;
    min-width: 0;
}
.rt-fare-brand-line {
    display: flex;
    align-items: baseline;
    gap: 6px;
    flex-wrap: wrap;
}
.rt-fare-label {
    font-size: 12px;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: 0.2px;
}
.rt-fare-code {
    font-size: 10.5px;
    color: #94a3b8;
    font-weight: 600;
}
.rt-fare-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 10.5px;
    color: #64748b;
}
.rt-fare-pricing {
    text-align: right;
    white-space: nowrap;
}
.rt-fare-gross {
    font-size: 14.5px;
    font-weight: 800;
    color: #09204b;
    display: block;
    line-height: 1.2;
}
.rt-fare-net {
    font-size: 10.5px;
    font-weight: 700;
    color: #475569;
    display: block;
}
.rt-card-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 7px 14px;
    background: #fcfdfe;
    border-top: 1px solid #f1f5f9;
    font-size: 11px;
}
.rt-btn-more-fares {
    background: none;
    border: none;
    color: #0284c7;
    font-weight: 700;
    cursor: pointer;
    padding: 0;
    font-size: 11px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.rt-btn-more-fares:hover {
    text-decoration: underline;
}
.rt-link-details {
    color: #64748b;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 11px;
}
.rt-link-details:hover {
    color: #0f172a;
}

/* Base desktop defaults for filter drawer elements */
.f-filter-backdrop {
    display: none;
}
.f-filter-close-btn {
    display: none;
}
.f-filter-drawer-footer {
    display: none;
}
.btn-open-filter-drawer {
    display: none;
}

/* Mobile Round Trip Sector Switcher Tabs (Screenshot 3 Parity) */
.f-rt-mobile-tabs {
    display: none;
}
.f-rt-tab {
    cursor: pointer;
    border-radius: 10px;
    padding: 10px 14px;
    background: #ffffff;
    border: 1.5px solid #cbd5e1;
    color: #475569;
    transition: all 0.2s ease;
    display: flex;
    flex-direction: column;
    gap: 3px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.04);
}
.f-rt-tab.active {
    background: #09204b;
    border-color: #09204b;
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(9, 32, 75, 0.2);
}
.f-rt-tab-badge {
    font-size: 10.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    gap: 5px;
    color: #64748b;
}
.f-rt-tab.active .f-rt-tab-badge {
    color: #93c5fd;
}
.f-rt-tab.active .f-rt-tab-badge i {
    color: #78B722;
}
.f-rt-tab-route {
    font-size: 15px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.2;
}
.f-rt-tab.active .f-rt-tab-route {
    color: #ffffff;
}
.f-rt-tab-date {
    font-size: 11.5px;
    font-weight: 600;
    color: #64748b;
}
.f-rt-tab.active .f-rt-tab-date {
    color: #cbd5e1;
}

/* ============================================================== */
/* MOBILE RESPONSIVE UI RULES (Viewport <= 991px and <= 768px)    */
/* ============================================================== */
@media (max-width: 991px) {
    .flight-results-layout {
        grid-template-columns: 1fr !important;
        gap: 16px !important;
    }
    .f-rt-mobile-tabs {
        display: grid !important;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 16px;
    }
    .f-roundtrip-grid {
        display: block !important;
        grid-template-columns: none !important;
        gap: 0 !important;
        margin-bottom: 120px !important;
    }
    .f-rt-sector-col {
        display: none !important;
    }
    .f-rt-sector-col.f-mobile-active-col {
        display: block !important;
    }

    /* Mobile Filter Button */
    .btn-open-filter-drawer {
        display: inline-flex !important;
        align-items: center;
        gap: 6px;
        background: #09204b;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 7px 14px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(9, 32, 75, 0.2);
        transition: all 0.15s;
        white-space: nowrap;
    }
    .btn-open-filter-drawer:hover, .btn-open-filter-drawer:active {
        background: #0d3470;
        transform: scale(0.97);
    }
    .btn-open-filter-drawer i {
        font-size: 12px;
        color: #78B722;
    }

    /* Filter Drawer Overlay Backdrop */
    .f-filter-backdrop {
        display: block !important;
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(6, 22, 51, 0.65);
        backdrop-filter: blur(3px);
        -webkit-backdrop-filter: blur(3px);
        z-index: 99998;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.25s ease;
    }
    .f-filter-backdrop.active {
        opacity: 1;
        pointer-events: auto;
    }

    /* Right-side Off-Canvas Filter Drawer */
    .flight-filters-sidebar {
        position: fixed !important;
        top: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        width: 320px !important;
        max-width: 86vw !important;
        height: 100vh !important;
        background: #ffffff !important;
        z-index: 99999 !important;
        box-shadow: -6px 0 25px rgba(0, 0, 0, 0.25) !important;
        border: none !important;
        border-radius: 16px 0 0 16px !important;
        transform: translateX(105%) !important;
        transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1) !important;
        overflow-y: auto !important;
        display: flex !important;
        flex-direction: column !important;
        margin-bottom: 0 !important;
    }
    .flight-filters-sidebar.active {
        transform: translateX(0) !important;
    }

    /* Drawer Header */
    .filter-header-row {
        position: sticky;
        top: 0;
        background: #ffffff;
        z-index: 10;
        border-bottom: 1.5px solid #e2e8f0;
        padding: 14px 18px !important;
    }
    .f-filter-close-btn {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #f1f5f9;
        border: none;
        color: #64748b;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .f-filter-close-btn:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    /* Drawer Sections */
    .flight-filters-sidebar .filter-section {
        padding: 14px 18px !important;
    }

    /* Drawer Sticky Footer */
    .f-filter-drawer-footer {
        display: block !important;
        position: sticky;
        bottom: 0;
        background: #ffffff;
        border-top: 1.5px solid #e2e8f0;
        padding: 12px 18px;
        z-index: 10;
        box-shadow: 0 -4px 12px rgba(0,0,0,0.05);
        margin-top: auto;
    }
    .btn-apply-filters {
        width: 100%;
        background: #78B722;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 11px 16px;
        font-size: 14px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(120, 183, 34, 0.3);
        transition: background 0.15s;
    }
    .btn-apply-filters:hover {
        background: #6aa31e;
    }
}

@media (max-width: 768px) {
    html, body {
        max-width: 100vw;
        overflow-x: hidden;
    }

    /* Top Search Summary Card */
    .f-top-summary-card {
        padding: 14px 16px !important;
        border-radius: 12px !important;
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 12px !important;
    }
    .f-top-summary-info {
        display: grid !important;
        grid-template-columns: 1fr auto 1fr !important;
        gap: 10px 8px !important;
        width: 100% !important;
        align-items: center !important;
    }
    .f-summary-divider {
        display: none !important;
    }
    .btn-modify-search {
        width: 100% !important;
        justify-content: center !important;
        padding: 10px 14px !important;
        font-size: 13px !important;
    }

    /* Results Top Bar Count & Filter Button Row */
    .f-results-count-wrap {
        width: 100% !important;
        justify-content: space-between !important;
    }

    /* Results Count & Sort Tabs Bar */
    .f-results-top-bar {
        padding: 12px 14px !important;
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 10px !important;
        border-radius: 12px !important;
    }
    .f-results-top-bar > div:first-child {
        justify-content: space-between !important;
        width: 100% !important;
    }
    .f-sort-tabs-wrap {
        width: 100% !important;
        justify-content: space-between !important;
    }
    .f-sort-label {
        display: none !important;
    }
    .f-sort-tab {
        flex: 1 !important;
        justify-content: center !important;
        padding: 8px 4px !important;
        font-size: 11px !important;
        text-align: center !important;
    }

    /* Flight Item Card */
    .f-flight-item {
        border-radius: 12px !important;
        overflow: hidden !important;
        margin-bottom: 14px !important;
    }

    /* Schedule Header: Airline Info & Route Timings */
    .f-group-header {
        padding: 12px 14px !important;
        grid-template-columns: 1fr !important;
        gap: 12px !important;
    }
    .f-airline-info {
        gap: 10px !important;
    }
    .f-airline-info img {
        width: 32px !important;
        height: 32px !important;
    }
    .f-airline-info strong {
        font-size: 14px !important;
    }
    .f-route-schedule {
        display: grid !important;
        grid-template-columns: 1fr auto 1fr !important;
        gap: 6px !important;
        align-items: center !important;
        width: 100% !important;
        padding-top: 10px !important;
        border-top: 1px dashed #e2e8f0 !important;
    }
    .f-dep-info strong, .f-arr-info strong {
        font-size: 18px !important;
        line-height: 1.1 !important;
    }
    .f-dur-info {
        min-width: 80px !important;
    }
    .f-dur-info span {
        font-size: 10.5px !important;
    }

    /* Fare Rows: 2-Column Mobile Grid Area Layout (Brand, Baggage, Details, Price, Action) */
    .f-fare-row {
        padding: 12px 14px !important;
        grid-template-columns: 1fr auto !important;
        grid-template-areas: 
            "brand price"
            "baggage price"
            "details action" !important;
        gap: 6px 10px !important;
        align-items: center !important;
    }
    .f-fare-row[style*="display: none"],
    .f-extra-fare[style*="display: none"] {
        display: none !important;
    }
    .f-fare-col-brand {
        grid-area: brand !important;
    }
    .f-fare-col-brand strong {
        font-size: 13px !important;
    }
    .f-fare-col-baggage {
        grid-area: baggage !important;
        font-size: 11px !important;
        gap: 8px !important;
    }
    .f-fare-col-details {
        grid-area: details !important;
        font-size: 11px !important;
        margin-top: 2px !important;
    }
    .f-fare-col-price {
        grid-area: price !important;
        text-align: right !important;
        align-self: center !important;
    }
    .f-fare-col-price .fare-display-price {
        font-size: 18px !important;
    }
    .f-fare-col-price div:last-child {
        font-size: 11px !important;
    }
    .f-fare-col-action {
        grid-area: action !important;
        text-align: right !important;
        margin-top: 2px !important;
    }
    .f-book-btn {
        padding: 7px 16px !important;
        font-size: 12.5px !important;
    }

    /* Fare Details Drawer */
    .f-fare-details-drawer {
        padding: 12px 14px !important;
    }
    .f-fare-details-grid {
        grid-template-columns: 1fr !important;
        gap: 10px !important;
    }

    /* Round Trip Sticky Bottom Action Bar */
    .f-rt-sticky-bar {
        padding: 10px 14px !important;
    }
    .f-rt-sticky-inner {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 8px !important;
    }
    .f-rt-flight-info {
        gap: 12px !important;
        justify-content: space-between !important;
        width: 100% !important;
    }
    .f-rt-flight-info > div:nth-child(2) {
        height: 25px !important;
    }
    .f-rt-price-cta {
        justify-content: space-between !important;
        gap: 12px !important;
        width: 100% !important;
        border-top: 1px solid #f1f5f9 !important;
        padding-top: 6px !important;
    }

    /* Round Trip Grouped Cards Mobile Layout */
    .rt-group-header {
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 8px !important;
    }
    .rt-group-schedule {
        justify-content: space-between !important;
        width: 100% !important;
        padding-top: 8px !important;
        border-top: 1px dashed #e2e8f0 !important;
    }
    .rt-fare-row {
        grid-template-columns: 20px 1fr !important;
        grid-template-areas: 
            "radio info"
            "radio price" !important;
        gap: 6px 10px !important;
    }
    .rt-fare-info {
        grid-area: info !important;
    }
    .rt-fare-pricing {
        grid-area: price !important;
        text-align: left !important;
        display: flex !important;
        align-items: baseline !important;
        gap: 8px !important;
    }
    .f-rt-price-cta #barTotalPrice {
        font-size: 20px !important;
    }
    .f-rt-price-cta button {
        padding: 10px 18px !important;
        font-size: 13.5px !important;
    }
}
</style>
