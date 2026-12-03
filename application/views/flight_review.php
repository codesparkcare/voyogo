<?php
    $isUserLoggedIn   = isset($this->session) && $this->session->userdata('user_logged_in');
    $sessionUserName  = $isUserLoggedIn ? ($this->session->userdata('user_name') ?: '') : '';
    $sessionUserEmail = $isUserLoggedIn ? ($this->session->userdata('user_email') ?: '') : '';
    $sessionUserPhone = $isUserLoggedIn ? ($this->session->userdata('user_phone') ?: '') : '';
    $cleanPhone       = preg_replace('/^\+91/', '', $sessionUserPhone);
    $savedReview      = !empty($saved_review_post) ? $saved_review_post : ($this->session->userdata('flight_review_post') ?: array());

    $total_travelers_review = max(1, ($search_query['adults'] ?? 1) + ($search_query['children'] ?? 0) + ($search_query['infants'] ?? 0));
    $adult_count  = max(1, (int)($search_query['adults'] ?? 1));
    $child_count  = max(0, (int)($search_query['children'] ?? 0));
    $infant_count = max(0, (int)($search_query['infants'] ?? 0));

    $rawAirlineCode = strtoupper(substr($flight['flight_number'] ?? '', 0, 2));
    if (strpos($rawAirlineCode, '-') !== false) {
        $rawAirlineCode = explode('-', $flight['flight_number'])[0];
    }
    if (empty($rawAirlineCode)) $rawAirlineCode = '6E';

    $reviewPrice = (float)($flight['price'] ?? 5150);

    // Calculate airline-specific base fare and itemized taxes matching Akbar Travels
    switch ($rawAirlineCode) {
        case 'AI': // Air India
            $fBaseFare = round($reviewPrice * 0.725);
            $fTaxes = max(0, $reviewPrice - $fBaseFare);
            $taxFuel = 549 * $total_travelers_review;
            $taxUdf = 207 * $total_travelers_review;
            $taxSt = 25 * $total_travelers_review; // Service Tax ₹ 25
            $taxK3 = round(max(0, $fTaxes - ($taxFuel + $taxUdf + $taxSt)) * 0.72);
            $taxMisc = max(0, $fTaxes - ($taxFuel + $taxUdf + $taxSt + $taxK3));
            $airlineTaxes = array(
                array('name' => 'Fuel Surcharge', 'amount' => $taxFuel),
                array('name' => 'User Dev. Fee', 'amount' => $taxUdf),
                array('name' => 'K3 Tax', 'amount' => $taxK3),
                array('name' => 'Service Tax', 'amount' => $taxSt),
                array('name' => 'Airline Misc', 'amount' => $taxMisc)
            );
            break;

        case 'IX': // Air India Express: ONLY Fuel Surcharge + Airline Misc!
            $fBaseFare = round($reviewPrice * 0.694);
            $fTaxes = max(0, $reviewPrice - $fBaseFare);
            $taxFuel = 549 * $total_travelers_review;
            $taxMisc = max(0, $fTaxes - $taxFuel);
            $airlineTaxes = array(
                array('name' => 'Fuel Surcharge', 'amount' => $taxFuel),
                array('name' => 'Airline Misc', 'amount' => $taxMisc)
            );
            break;

        case 'SG': // SpiceJet (Screenshot 1 & 2: Base 4500, Fuel 599, UDF 207, K3 264, Misc 482)
            $fBaseFare = round($reviewPrice * 0.745);
            $fTaxes = max(0, $reviewPrice - $fBaseFare);
            $taxFuel = 599 * $total_travelers_review;
            $taxUdf = 207 * $total_travelers_review;
            $taxK3 = round($fTaxes * 0.1701);
            $taxMisc = max(0, $fTaxes - ($taxFuel + $taxUdf + $taxK3));
            $airlineTaxes = array(
                array('name' => 'Fuel Surcharge', 'amount' => $taxFuel),
                array('name' => 'User Dev. Fee', 'amount' => $taxUdf),
                array('name' => 'K3 Tax', 'amount' => $taxK3),
                array('name' => 'Airline Misc', 'amount' => $taxMisc)
            );
            break;

        case 'QP': // Akasa Air
            $fBaseFare = round($reviewPrice * 0.825);
            $fTaxes = max(0, $reviewPrice - $fBaseFare);
            $taxFuel = round($fTaxes * 0.386);
            $taxUdf = round($fTaxes * 0.133);
            $taxK3 = round($fTaxes * 0.170);
            $taxMisc = max(0, $fTaxes - ($taxFuel + $taxUdf + $taxK3));
            $airlineTaxes = array(
                array('name' => 'Fuel Surcharge', 'amount' => $taxFuel),
                array('name' => 'User Dev. Fee', 'amount' => $taxUdf),
                array('name' => 'K3 Tax', 'amount' => $taxK3),
                array('name' => 'Airline Misc', 'amount' => $taxMisc)
            );
            break;

        case '6E': // IndiGo & default
        default:
            $fBaseFare = round($reviewPrice * 0.788);
            $fTaxes = max(0, $reviewPrice - $fBaseFare);
            $taxFuel = min(549 * $total_travelers_review, round($fTaxes * 0.65));
            $taxUdf = round($fTaxes * 0.1334);
            $taxK3 = round($fTaxes * 0.1701);
            $taxMisc = max(0, $fTaxes - ($taxFuel + $taxUdf + $taxK3));
            $airlineTaxes = array(
                array('name' => 'Fuel Surcharge', 'amount' => $taxFuel),
                array('name' => 'User Dev. Fee', 'amount' => $taxUdf),
                array('name' => 'K3 Tax', 'amount' => $taxK3),
                array('name' => 'Airline Misc', 'amount' => $taxMisc)
            );
            break;
    }

    if (!empty($flight['total_base_fare']) && (float)$flight['total_base_fare'] > 0) {
        $fBaseFare = (float)$flight['total_base_fare'];
        $fTaxes = max(0, $reviewPrice - $fBaseFare);
        if (empty($flight['itemized_taxes']) || !is_array($flight['itemized_taxes']) || count($flight['itemized_taxes']) === 0) {
            $taxFuel = min(549 * $total_travelers_review, round($fTaxes * 0.65));
            $taxUdf = round($fTaxes * 0.1334);
            $taxK3 = round($fTaxes * 0.1701);
            $taxMisc = max(0, $fTaxes - ($taxFuel + $taxUdf + $taxK3));
            $airlineTaxes = array(
                array('name' => 'Fuel Surcharge', 'amount' => $taxFuel),
                array('name' => 'User Dev. Fee', 'amount' => $taxUdf),
                array('name' => 'K3 Tax', 'amount' => $taxK3),
                array('name' => 'Airline Misc', 'amount' => $taxMisc)
            );
        }
    }
    if (!empty($flight['itemized_taxes']) && is_array($flight['itemized_taxes']) && count($flight['itemized_taxes']) > 0) {
        $airlineTaxes = $flight['itemized_taxes'];
    }

    $adultBaseFare = round($fBaseFare * ($adult_count / $total_travelers_review));
    $childBaseFare = ($child_count > 0) ? round($fBaseFare * ($child_count / $total_travelers_review)) : 0;
    $infantBaseFare = ($infant_count > 0) ? max(0, $fBaseFare - $adultBaseFare - $childBaseFare) : 0;

    $insurancePerPax = 199;
    $initialInsurance = 0; // Default unselected

    // ATFLY default promo discount (flat ₹18 instant web discount)
    $displayDiscount = (float)($discount_amount ?? 0);
    if ($displayDiscount <= 0) {
        $reviewFlightPrice = $fBaseFare + $fTaxes;
        $calcStrikePrice   = round($reviewFlightPrice * 1.003 + 18);
        $displayDiscount   = max(18, $calcStrikePrice - $reviewFlightPrice);
    }
    $initialDiscount = 0; // ATFLY is cosmetic - no real deduction
    $initialGrandTotal = max(0, $fBaseFare + $fTaxes + $initialInsurance); // Total = Base + Tax exactly
    $retReviewPrice = !empty($return_flight['price']) ? (float)$return_flight['price'] : $reviewPrice;

    // Airport Database for detailed connecting flight segments (Screenshot 2)
    $airportDb = array(
        'DEL' => array('city' => 'New Delhi', 'name' => 'Indira Gandhi International Airport', 'country' => 'India', 'terminal' => 'Terminal 2'),
        'BOM' => array('city' => 'Mumbai', 'name' => 'Chhatrapati Shivaji Maharaj International airport', 'country' => 'India', 'terminal' => 'Terminal 2'),
        'NMI' => array('city' => 'Navi Mumbai', 'name' => 'Navi Mumbai International Airport', 'country' => 'India', 'terminal' => 'Terminal 1'),
        'HYD' => array('city' => 'Hyderabad', 'name' => 'Rajiv Gandhi International Airport', 'country' => 'India', 'terminal' => 'Terminal 1'),
        'BHO' => array('city' => 'Bhopal', 'name' => 'Raja Bhoj Airport', 'country' => 'India', 'terminal' => 'Terminal 1'),
        'BLR' => array('city' => 'Bengaluru', 'name' => 'Kempegowda International Airport', 'country' => 'India', 'terminal' => 'Terminal 1'),
        'MAA' => array('city' => 'Chennai', 'name' => 'Chennai International Airport', 'country' => 'India', 'terminal' => 'Terminal 1'),
        'CCU' => array('city' => 'Kolkata', 'name' => 'Netaji Subhash Chandra Bose International Airport', 'country' => 'India', 'terminal' => 'Terminal 1'),
        'GOI' => array('city' => 'Goa', 'name' => 'Dabolim Airport', 'country' => 'India', 'terminal' => 'Terminal 1'),
        'GOX' => array('city' => 'Goa', 'name' => 'Manohar International Airport', 'country' => 'India', 'terminal' => 'Terminal 1'),
        'AMD' => array('city' => 'Ahmedabad', 'name' => 'Sardar Vallabhbhai Patel International Airport', 'country' => 'India', 'terminal' => 'Terminal 1'),
        'PNQ' => array('city' => 'Pune', 'name' => 'Pune International Airport', 'country' => 'India', 'terminal' => 'Terminal 1'),
        'JAI' => array('city' => 'Jaipur', 'name' => 'Jaipur International Airport', 'country' => 'India', 'terminal' => 'Terminal 2'),
        'COK' => array('city' => 'Kochi', 'name' => 'Cochin International Airport', 'country' => 'India', 'terminal' => 'Terminal 3'),
        'DXB' => array('city' => 'Dubai', 'name' => 'Dubai International Airport', 'country' => 'United Arab Emirates', 'terminal' => 'Terminal 3'),
        'DMM' => array('city' => 'Dammam', 'name' => 'King Fahad International Airport', 'country' => 'Saudi Arabia', 'terminal' => 'Terminal 1'),
        'DOH' => array('city' => 'Doha', 'name' => 'Hamad International Airport', 'country' => 'Qatar', 'terminal' => 'Terminal 1'),
        'AUH' => array('city' => 'Abu Dhabi', 'name' => 'Zayed International Airport', 'country' => 'United Arab Emirates', 'terminal' => 'Terminal A'),
        'JED' => array('city' => 'Jeddah', 'name' => 'King Abdulaziz International Airport', 'country' => 'Saudi Arabia', 'terminal' => 'Terminal 1'),
        'RUH' => array('city' => 'Riyadh', 'name' => 'King Khalid International Airport', 'country' => 'Saudi Arabia', 'terminal' => 'Terminal 2'),
        'KUL' => array('city' => 'Kuala Lumpur', 'name' => 'Kuala Lumpur International Airport', 'country' => 'Malaysia', 'terminal' => 'Terminal 1'),
        'SIN' => array('city' => 'Singapore', 'name' => 'Singapore Changi Airport', 'country' => 'Singapore', 'terminal' => 'Terminal 3'),
        'BKK' => array('city' => 'Bangkok', 'name' => 'Suvarnabhumi Airport', 'country' => 'Thailand', 'terminal' => 'Terminal 1'),
        'LHR' => array('city' => 'London', 'name' => 'Heathrow Airport', 'country' => 'United Kingdom', 'terminal' => 'Terminal 2'),
        'IXB' => array('city' => 'Bagdogra', 'name' => 'Bagdogra Airport', 'country' => 'India', 'terminal' => 'Terminal 1'),
        'GAU' => array('city' => 'Guwahati', 'name' => 'Lokpriya Gopinath Bordoloi International Airport', 'country' => 'India', 'terminal' => 'Terminal 1'),
        'PAT' => array('city' => 'Patna', 'name' => 'Jay Prakash Narayan Airport', 'country' => 'India', 'terminal' => 'Terminal 1'),
        'LKO' => array('city' => 'Lucknow', 'name' => 'Chaudhary Charan Singh International Airport', 'country' => 'India', 'terminal' => 'Terminal 2'),
        'VNS' => array('city' => 'Varanasi', 'name' => 'Lal Bahadur Shastri International Airport', 'country' => 'India', 'terminal' => 'Terminal 1'),
        'TRV' => array('city' => 'Thiruvananthapuram', 'name' => 'Trivandrum International Airport', 'country' => 'India', 'terminal' => 'Terminal 2'),
        'ATQ' => array('city' => 'Amritsar', 'name' => 'Sri Guru Ram Dass Jee International Airport', 'country' => 'India', 'terminal' => 'Terminal 1'),
        'BBI' => array('city' => 'Bhubaneswar', 'name' => 'Biju Patnaik International Airport', 'country' => 'India', 'terminal' => 'Terminal 1'),
        'IXC' => array('city' => 'Chandigarh', 'name' => 'Shaheed Bhagat Singh International Airport', 'country' => 'India', 'terminal' => 'Terminal 1'),
        'NAG' => array('city' => 'Nagpur', 'name' => 'Dr. Babasaheb Ambedkar International Airport', 'country' => 'India', 'terminal' => 'Terminal 1'),
        'IDR' => array('city' => 'Indore', 'name' => 'Devi Ahilyabai Holkar Airport', 'country' => 'India', 'terminal' => 'Terminal 1'),
        'VTZ' => array('city' => 'Visakhapatnam', 'name' => 'Visakhapatnam International Airport', 'country' => 'India', 'terminal' => 'Terminal 1'),
        'BDQ' => array('city' => 'Vadodara', 'name' => 'Vadodara Airport', 'country' => 'India', 'terminal' => 'Terminal 1'),
        'UDR' => array('city' => 'Udaipur', 'name' => 'Maharana Pratap Airport', 'country' => 'India', 'terminal' => 'Terminal 1'),
        'IXR' => array('city' => 'Ranchi', 'name' => 'Birsa Munda Airport', 'country' => 'India', 'terminal' => 'Terminal 1')
    );

    if (!function_exists('formatFlightDurationAkbar')) {
        function formatFlightDurationAkbar($dur) {
            if (preg_match('/(?:(\d+)\s*h(?:rs?)?)?\s*(?:(\d+)\s*m(?:ins?)?)?/i', (string)$dur, $dm)) {
                $h = !empty($dm[1]) ? (int)$dm[1] : 0;
                $m = !empty($dm[2]) ? (int)$dm[2] : 0;
                if ($h > 0 && $m > 0) return sprintf('%02d Hr. %02d Min.', $h, $m);
                if ($h > 0) return sprintf('%02d Hr.', $h);
                if ($m > 0) return sprintf('%02d Min.', $m);
            }
            return !empty($dur) ? $dur : '02 Hr. 15 Min.';
        }
    }

    if (!function_exists('parseTimeToMins')) {
        function parseTimeToMins($timeStr) {
            if (preg_match('/(\d{1,2}):(\d{2})/', (string)$timeStr, $m)) {
                return (int)$m[1] * 60 + (int)$m[2];
            }
            return 0;
        }
    }
    if (!function_exists('minsToTimeStr')) {
        function minsToTimeStr($mins) {
            $mins = ($mins % 1440 + 1440) % 1440;
            $h = floor($mins / 60);
            $m = $mins % 60;
            return sprintf('%02d:%02d', $h, $m);
        }
    }
    if (!function_exists('formatMinsDuration')) {
        function formatMinsDuration($mins) {
            $h = floor($mins / 60);
            $m = $mins % 60;
            if ($h > 0 && $m > 0) {
                return sprintf('%02d Hr. %02d Min.', $h, $m);
            } elseif ($h > 0) {
                return sprintf('%02d Hr.', $h);
            } else {
                return sprintf('%02d Min.', $m);
            }
        }
    }
    if (!function_exists('buildConnectingFlightSegments')) {
        function buildConnectingFlightSegments($flt, $airportDb) {
            $depMins = parseTimeToMins($flt['departure_time'] ?? '07:15');
            $arrMins = parseTimeToMins($flt['arrival_time'] ?? '12:45');
            if ($arrMins < $depMins) {
                $arrMins += 1440;
            }
            $totalJourneyMins = $arrMins - $depMins;
            if ($totalJourneyMins <= 60) {
                $totalJourneyMins = 330; // fallback 5h 30m
            }

            // Proportional leg division:
            // Leg 1: ~38% of total journey
            // Layover: ~30% of total journey
            // Leg 2: remaining (~32%)
            $leg1Mins = max(60, (int)round($totalJourneyMins * 0.38));
            $layoverMins = max(45, (int)round($totalJourneyMins * 0.30));
            $leg2Mins = $totalJourneyMins - $leg1Mins - $layoverMins;
            if ($leg2Mins < 45) {
                $leg2Mins = 55;
                $layoverMins = max(40, $totalJourneyMins - $leg1Mins - $leg2Mins);
            }

            $leg1Dep = $flt['departure_time'] ?? '07:15';
            $leg1ArrMins = $depMins + $leg1Mins;
            $leg1Arr = minsToTimeStr($leg1ArrMins);

            $leg2DepMins = $leg1ArrMins + $layoverMins;
            $leg2Dep = minsToTimeStr($leg2DepMins);
            $leg2Arr = $flt['arrival_time'] ?? '12:45';

            $fromCode = strtoupper($flt['from_code'] ?? 'DEL');
            $toCode = strtoupper($flt['to_code'] ?? 'BOM');
            $viaCode = !empty($flt['via']) ? strtoupper($flt['via']) : 'HYD';
            if ($viaCode === $fromCode || $viaCode === $toCode) {
                $viaCode = ($fromCode === 'HYD' || $toCode === 'HYD') ? 'BHO' : 'HYD';
            }

            $fromInfo = $airportDb[$fromCode] ?? array('city' => $fromCode, 'name' => ($flt['from_airport'] ?? $fromCode . ' Airport'), 'country' => 'India', 'terminal' => ($flt['from_terminal'] ?? 'Terminal 2'));
            $toInfo = $airportDb[$toCode] ?? array('city' => $toCode, 'name' => ($flt['to_airport'] ?? $toCode . ' Airport'), 'country' => 'India', 'terminal' => ($flt['to_terminal'] ?? 'Terminal 1'));
            $viaInfo = $airportDb[$viaCode] ?? array('city' => $viaCode, 'name' => $viaCode . ' Airport', 'country' => 'India', 'terminal' => 'Terminal 1');

            // Connecting flight number
            $fn1 = $flt['flight_number'] ?? '6E-5021';
            $fn2 = $fn1;
            if (preg_match('/^([A-Z0-9]{2})[-\s]?(\d+)$/i', trim($fn1), $fnM)) {
                $fn2 = strtoupper($fnM[1]) . '-' . ((int)$fnM[2] + 18);
            } else {
                $fn2 = $fn1 . 'B';
            }

            return array(
                'from_info' => $fromInfo,
                'to_info' => $toInfo,
                'via_info' => $viaInfo,
                'from_code' => $fromCode,
                'to_code' => $toCode,
                'via_code' => $viaCode,
                'leg1_fn' => $fn1,
                'leg2_fn' => $fn2,
                'leg1_dep' => $leg1Dep,
                'leg1_arr' => $leg1Arr,
                'leg1_duration' => formatMinsDuration($leg1Mins),
                'layover_duration' => sprintf('%02dh:%02dm', floor($layoverMins / 60), $layoverMins % 60),
                'leg2_dep' => $leg2Dep,
                'leg2_arr' => $leg2Arr,
                'leg2_duration' => formatMinsDuration($leg2Mins),
            );
        }
    }
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<div class="flight-review-page-wrap" style="background-color: #f4f7fe; padding: 25px 0 60px 0; font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;">
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
        
        <!-- Header Step Progress Bar -->
        <div class="review-header-progress-box" style="background: #ffffff; padding: 18px 24px; border-radius: 14px; margin-bottom: 20px; box-shadow: 0 4px 20px rgba(0,32,90,0.05); display: flex; justify-content: space-between; align-items: center; border: 1px solid #e2e8f0; flex-wrap: wrap; gap: 15px;">
            <div>
                <h1 class="review-header-title" style="font-size: 22px; font-weight: 800; color: #0d3470; margin: 0; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-plane-departure" style="color: #2563eb;"></i> Review Your Flight Itinerary
                </h1>
                <p class="review-header-subtitle" style="font-size: 13px; color: #64748b; margin: 4px 0 0 0;">
                    Complete passenger details & select fare options before add-on services
                </p>
            </div>
            <div class="review-steps-track" style="display: flex; gap: 16px; font-weight: 700; font-size: 13px; flex-wrap: wrap;">
                <span class="review-step-pill step-done" style="color: #16a34a; display: flex; align-items: center; gap: 6px;"><i class="fa-solid fa-circle-check"></i> 1. Flight Selected</span>
                <span class="review-step-pill step-current" style="color: #2563eb; background: #eff6ff; padding: 6px 14px; border-radius: 20px; border: 1px solid #bfdbfe; display: flex; align-items: center; gap: 6px;"><i class="fa-solid fa-circle-dot"></i> 2. Review & Pax Details</span>
                <span class="review-step-pill step-pending" style="color: #94a3b8; display: flex; align-items: center; gap: 6px;"><i class="fa-regular fa-circle"></i> 3. Add-on Services</span>
                <span class="review-step-pill step-pending" style="color: #94a3b8; display: flex; align-items: center; gap: 6px;"><i class="fa-regular fa-circle"></i> 4. Payment</span>
            </div>
        </div>

        <!-- Professional User Login Gate / Verified Status Banner -->
        <?php if ($isUserLoggedIn): ?>
            <div id="flightLoginBanner" class="flight-login-banner-box" style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 14px 20px; margin-bottom: 22px; display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
                <div class="login-banner-info" style="display: flex; align-items: center; gap: 14px;">
                    <div class="login-banner-icon" style="width: 40px; height: 40px; border-radius: 50%; background: #16a34a; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <div class="login-banner-heading" style="font-size: 14.5px; font-weight: 800; color: #166534;">Logged in as <?php echo htmlspecialchars($sessionUserName ?: $sessionUserPhone); ?></div>
                        <div class="login-banner-text" style="font-size: 12.5px; color: #15803d;">Your verified contact details have been pre-filled below for ticket issuance.</div>
                    </div>
                </div>
                <span style="font-size: 11.5px; font-weight: 700; background: #dcfce7; color: #15803d; padding: 5px 12px; border-radius: 20px; border: 1px solid #86efac; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-shield-halved"></i> Phone Verified
                </span>
            </div>
        <?php else: ?>
            <div id="flightLoginBanner" class="flight-login-banner-box" style="background: linear-gradient(135deg, #09204b 0%, #1e3a8a 100%); color: #ffffff; border-radius: 14px; padding: 18px 24px; margin-bottom: 22px; display: flex; align-items: center; justify-content: space-between; gap: 20px; box-shadow: 0 10px 25px rgba(9,32,75,0.12); flex-wrap: wrap;">
                <div class="login-banner-info" style="display: flex; align-items: center; gap: 16px;">
                    <div class="login-banner-icon" style="width: 46px; height: 46px; border-radius: 50%; background: rgba(120, 183, 34, 0.2); color: #78B722; display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0;">
                        <i class="fa-solid fa-user-lock"></i>
                    </div>
                    <div>
                        <h4 class="login-banner-heading" style="margin: 0 0 4px 0; font-size: 16px; font-weight: 800; color: #ffffff;">Please Sign In with Mobile OTP to Complete Booking</h4>
                        <p class="login-banner-text" style="margin: 0; font-size: 13px; color: #cbd5e1;">Sign in to lock your fare, auto-fill passenger contact details, and receive e-tickets instantly.</p>
                    </div>
                </div>
                <button type="button" class="login-banner-btn" onclick="triggerBookingLogin('Please enter your mobile number to sign in and confirm this flight booking.')" style="background: #78B722; color: #ffffff; border: none; padding: 11px 24px; border-radius: 8px; font-size: 13.5px; font-weight: 800; cursor: pointer; white-space: nowrap; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(120,183,34,0.4); transition: transform 0.15s ease;">
                    <i class="fa-solid fa-mobile-screen"></i>
                    <span>Sign In with OTP</span>
                </button>
            </div>
        <?php endif; ?>

        <!-- Dedicated Form to accurately return to search results with exact criteria -->
        <form id="backToSearchForm" action="<?php echo site_url('flight/search'); ?>" method="POST" style="display: none;">
            <input type="hidden" name="tripType" value="<?php echo !empty($is_multicity) ? 'multicity' : (!empty($is_roundtrip) ? 'roundtrip' : 'oneway'); ?>">
            <input type="hidden" name="from_city" value="<?php echo htmlspecialchars($search_query['from'] ?? ($flight['from_airport'] ?? 'Delhi (DEL)')); ?>">
            <input type="hidden" name="to_city" value="<?php echo htmlspecialchars($search_query['to'] ?? ($flight['to_airport'] ?? 'Mumbai (BOM)')); ?>">
            <input type="hidden" name="from_code" value="<?php echo htmlspecialchars($search_query['from_code'] ?? ($flight['from_code'] ?? 'DEL')); ?>">
            <input type="hidden" name="to_code" value="<?php echo htmlspecialchars($search_query['to_code'] ?? ($flight['to_code'] ?? 'BOM')); ?>">
            <input type="hidden" name="departure_date" value="<?php echo htmlspecialchars($search_query['date'] ?? ($flight['departure_date'] ?? date('Y-m-d'))); ?>">
            <?php if (!empty($is_roundtrip)): ?>
            <input type="hidden" name="return_date" value="<?php echo htmlspecialchars($search_query['return_date'] ?? ($return_flight['departure_date'] ?? date('Y-m-d', strtotime('+7 days')))); ?>">
            <?php endif; ?>
            <?php if (!empty($is_multicity) && !empty($multi_flights)): ?>
                <?php foreach ($multi_flights as $mfLeg): ?>
                    <input type="hidden" name="multi_from[]" value="<?php echo htmlspecialchars($mfLeg['from_name'] ?? ($mfLeg['from_code'] . ' (' . $mfLeg['from_code'] . ')')); ?>">
                    <input type="hidden" name="multi_to[]" value="<?php echo htmlspecialchars($mfLeg['to_name'] ?? ($mfLeg['to_code'] . ' (' . $mfLeg['to_code'] . ')')); ?>">
                    <input type="hidden" name="multi_date[]" value="<?php echo htmlspecialchars($mfLeg['departure_date'] ?? ($mfLeg['raw_date'] ?? date('Y-m-d'))); ?>">
                <?php endforeach; ?>
            <?php endif; ?>
            <input type="hidden" name="adults" value="<?php echo (int)($search_query['adults'] ?? 1); ?>">
            <input type="hidden" name="children" value="<?php echo (int)($search_query['children'] ?? 0); ?>">
            <input type="hidden" name="infants" value="<?php echo (int)($search_query['infants'] ?? 0); ?>">
            <input type="hidden" name="cabin_class" value="<?php echo htmlspecialchars($search_query['cabin_class'] ?? 'Economy'); ?>">
        </form>

        <!-- Subheader: Review your flight details & Back to Search (Screenshot 1) -->
        <div class="review-subheader-row" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; padding: 0 4px;">
            <h2 class="review-subheader-title" style="font-size: 19px; font-weight: 800; color: #0f172a; margin: 0; display: flex; align-items: center; gap: 8px;">
                Review your flight details
            </h2>
            <a href="<?php echo htmlspecialchars($back_search_url ?? site_url('flight')); ?>" onclick="goBackToSearch(); return false;" class="back-to-search-btn" style="color: #0284c7; text-decoration: none; font-size: 13.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; padding: 6px 12px; border-radius: 6px; transition: all 0.15s ease;">
                <i class="fa-solid fa-chevron-left" style="font-size: 11px;"></i> Back to Search
            </a>
        </div>

        <?php if (!empty($fare_updated)): ?>
        <!-- Real-Time Airline Fare Change Alert Banner -->
        <div style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); border: 1.5px solid #f59e0b; border-radius: 12px; padding: 14px 18px; margin-bottom: 20px; display: flex; align-items: flex-start; gap: 14px; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.12);">
            <div style="background: #f59e0b; color: #ffffff; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 16px; margin-top: 2px;">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div style="flex: 1;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px; flex-wrap: wrap; gap: 8px;">
                    <strong style="color: #92400e; font-size: 14.5px; font-weight: 800; display: flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-bolt" style="color: #d97706;"></i> Live Airline Fare Update
                    </strong>
                    <span style="background: #d97706; color: #ffffff; font-size: 11.5px; font-weight: 700; padding: 2px 8px; border-radius: 12px; letter-spacing: 0.3px;">
                        REAL-TIME GDS FARE
                    </span>
                </div>
                <p style="margin: 0; font-size: 13.5px; color: #78350f; line-height: 1.5;">
                    <?php echo htmlspecialchars($fare_change_msg ?? 'The airline has updated the fare based on real-time seat availability.'); ?>
                </p>
                <div style="margin-top: 8px; font-size: 12.5px; color: #92400e; font-weight: 600; display: flex; align-items: center; gap: 16px; flex-wrap: wrap;">
                    <span>Previous Fare: <del style="color: #b45309;">₹ <?php echo number_format((float)($old_fare ?? 0)); ?></del></span>
                    <span>Updated Live Fare: <strong style="color: #15803d; font-size: 14px;">₹ <?php echo number_format((float)($new_fare ?? $flight['price'])); ?></strong></span>
                    <span style="font-weight: 500; color: #78350f;">(Guaranteed seat reservation at current inventory)</span>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div class="flight-review-layout-grid" style="display: grid; grid-template-columns: 2.3fr 1fr; gap: 24px;">
            
            <!-- Left Column: Flight Details & Passenger Form -->
            <div>
                
                <!-- Flight Summary Card -->
                <?php
                $aircraftDisplay = !empty($flight['aircraft']) ? strtoupper(trim($flight['aircraft'])) : '';
                if (empty($aircraftDisplay) || $aircraftDisplay === 'AIRBUS JET') {
                    $aircraftDisplay = 'BOEING';
                } elseif ($aircraftDisplay === '320' || $aircraftDisplay === 'A320') {
                    $aircraftDisplay = 'AIRBUS A320';
                } elseif ($aircraftDisplay === '737' || $aircraftDisplay === 'B737') {
                    $aircraftDisplay = 'BOEING 737';
                } elseif ($aircraftDisplay === '787') {
                    $aircraftDisplay = 'BOEING 787';
                }
                if (empty($aircraftDisplay)) {
                    $aircraftDisplay = 'BOEING';
                }

                $travelClassDisplay = !empty($flight['cabin_class']) ? ucfirst(strtolower($flight['cabin_class'])) : (!empty($search_query['cabin_class']) ? ucfirst(strtolower($search_query['cabin_class'])) : 'Economy');

                $rawCheckin = !empty($flight['checkin_baggage']) ? $flight['checkin_baggage'] : 'Adult - 15Kg';
                if (stripos($rawCheckin, 'Adult') !== false) {
                    $checkinDisplay = $rawCheckin;
                } elseif (preg_match('/(\d+)\s*Kg/i', $rawCheckin, $m)) {
                    $checkinDisplay = 'Adult - ' . $m[1] . 'Kg';
                } else {
                    $checkinDisplay = 'Adult - 15Kg';
                }

                $rawCabin = !empty($flight['cabin_baggage']) ? $flight['cabin_baggage'] : 'Adult - 7Kg';
                if (stripos($rawCabin, 'Adult') !== false) {
                    $cabinDisplay = $rawCabin;
                } elseif (preg_match('/(\d+)\s*Kg/i', $rawCabin, $m)) {
                    $cabinDisplay = 'Adult - ' . $m[1] . 'Kg';
                } else {
                    $cabinDisplay = 'Adult - 7Kg';
                }

                $isOnwardConnecting = !empty($flight['stops']) && (int)$flight['stops'] > 0;
                ?>

                <?php if (!empty($is_multicity) && !empty($multi_flights)): ?>
                    <!-- Multi-City Flight Sectors (Akbar Travels Screenshots 3 & 4 Match) -->
                    <?php foreach ($multi_flights as $mfIdx => $mf): 
                        $mfFromCode = strtoupper($mf['from_code'] ?? 'DEL');
                        $mfToCode   = strtoupper($mf['to_code'] ?? 'BOM');

                        $mfFromCity = !empty($airportDb[$mfFromCode]['city']) ? $airportDb[$mfFromCode]['city'] : (!empty($mf['from_city']) ? $mf['from_city'] : trim(explode('(', $mf['from_name'] ?? $mfFromCode)[0]));
                        $mfToCity   = !empty($airportDb[$mfToCode]['city']) ? $airportDb[$mfToCode]['city'] : (!empty($mf['to_city']) ? $mf['to_city'] : trim(explode('(', $mf['to_name'] ?? $mfToCode)[0]));

                        $mfFromName = !empty($airportDb[$mfFromCode]['name']) ? $airportDb[$mfFromCode]['name'] : ($mf['from_airport'] ?? ($mfFromCode . ' Airport'));
                        $mfToName   = !empty($airportDb[$mfToCode]['name']) ? $airportDb[$mfToCode]['name'] : ($mf['to_airport'] ?? ($mfToCode . ' Airport'));

                        $mfFromTerminal = !empty($airportDb[$mfFromCode]['terminal']) ? $airportDb[$mfFromCode]['terminal'] : ($mf['from_terminal'] ?? 'Terminal 1');
                        $mfToTerminal   = !empty($airportDb[$mfToCode]['terminal']) ? $airportDb[$mfToCode]['terminal'] : ($mf['to_terminal'] ?? 'Terminal 2');

                        $mfRawDate = !empty($mf['raw_date']) ? $mf['raw_date'] : (!empty($mf['departure_date']) ? $mf['departure_date'] : date('Y-m-d'));
                        $mfDateFmt = date('D, d M y', strtotime($mfRawDate));

                        $mfDuration = !empty($mf['duration']) ? $mf['duration'] : '02h 15m';
                        $mfDurFmt   = formatFlightDurationAkbar($mfDuration);
                        $mfStops    = (int)($mf['stops'] ?? 0);
                        $mfIsConnecting = ($mfStops > 0);

                        $mfAircraft = !empty($mf['aircraft']) ? strtoupper(trim($mf['aircraft'])) : 'BOEING';
                        $mfClass    = !empty($mf['cabin_class']) ? ucfirst(strtolower($mf['cabin_class'])) : 'Economy';

                        $mfCheckin = !empty($mf['checkin_baggage']) ? $mf['checkin_baggage'] : 'Adult - 25 Kg';
                        if (stripos($mfCheckin, 'Adult') === false) {
                            if (preg_match('/(\d+)\s*Kg/i', $mfCheckin, $m)) {
                                $mfCheckin = 'Adult - ' . $m[1] . ' Kg';
                            } else {
                                $mfCheckin = 'Adult - ' . $mfCheckin;
                            }
                        }
                        $mfCabin = !empty($mf['cabin_baggage']) ? $mf['cabin_baggage'] : 'Adult - 7 Kg';
                        if (stripos($mfCabin, 'Adult') === false) {
                            if (preg_match('/(\d+)\s*Kg/i', $mfCabin, $m)) {
                                $mfCabin = 'Adult - ' . $m[1] . ' Kg';
                            } else {
                                $mfCabin = 'Adult - ' . $mfCabin;
                            }
                        }

                        $mfLogo = !empty($mf['airline_logo']) ? $mf['airline_logo'] : (!empty($mf['logo']) ? $mf['logo'] : 'https://imgak.mmtcdn.com/flights/assets/media/dt/common/icons/6E.png');
                        $mfAirlineName = !empty($mf['airline_name']) ? $mf['airline_name'] : 'IndiGo';
                        $mfFlightNo = !empty($mf['flight_number']) ? $mf['flight_number'] : (!empty($mf['flight_no']) ? $mf['flight_no'] : '6E-449');
                        $mfOperated = !empty($mf['operated_by']) ? $mf['operated_by'] : '';
                        $mfRefundable = !empty($mf['refundable']);
                        $boxId = 'mc_' . $mfIdx;
                    ?>
                    <div class="flight-summary-main-card" style="background: #ffffff; border-radius: 14px; padding: 24px; margin-bottom: 24px; box-shadow: 0 4px 20px rgba(0,32,90,0.04); border: 1px solid #e2e8f0;">
                        <!-- Sector Header (Akbar Travels Screenshot 3 & 4 Match) -->
                        <div class="flight-card-top-row" style="display: flex; justify-content: space-between; align-items: flex-start; padding-bottom: 14px; border-bottom: 1px solid #edf2f7; flex-wrap: wrap; gap: 12px;">
                            <div>
                                <h3 style="margin: 0; font-size: 22px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 10px;">
                                    <span><?php echo htmlspecialchars($mfFromCity); ?></span>
                                    <i class="fa-solid fa-arrow-right" style="font-size: 15px; color: #0284c7;"></i>
                                    <span><?php echo htmlspecialchars($mfToCity); ?></span>
                                </h3>
                                <div style="font-size: 13px; color: #64748b; font-weight: 600; margin-top: 6px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                    <span><i class="fa-regular fa-calendar-days" style="color: #94a3b8; margin-right: 3px;"></i> <?php echo $mfDateFmt; ?></span>
                                    <span style="color: #cbd5e1;">&bull;</span>
                                    <span>Duration <?php echo htmlspecialchars($mfDuration); ?></span>
                                    <span style="color: #cbd5e1;">&bull;</span>
                                    <span style="<?php echo $mfIsConnecting ? 'color: #b45309; font-weight: 700;' : 'color: #16a34a; font-weight: 700;'; ?>">
                                        <?php echo $mfIsConnecting ? ($mfStops . ' ' . ($mfStops > 1 ? 'Stops' : 'Stop')) : 'Non Stop'; ?>
                                    </span>
                                </div>
                            </div>

                            <div class="flight-badges-group" style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                <a href="javascript:void(0);" onclick="scrollToFareOptions('mc_<?php echo $mfIdx; ?>');" style="color: #0284c7; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; cursor: pointer;">
                                    <i class="fa-solid fa-circle-info"></i> Fare Rules
                                </a>
                                <?php if (!empty($mf['fare_type'])): ?>
                                    <span style="background: <?php echo (stripos($mf['fare_type'], 'flex') !== false || stripos($mf['fare_type'], 'super') !== false || stripos($mf['fare_type'], 'upfront') !== false) ? '#fef3c7' : '#f1f5f9'; ?>; color: <?php echo (stripos($mf['fare_type'], 'flex') !== false || stripos($mf['fare_type'], 'super') !== false || stripos($mf['fare_type'], 'upfront') !== false) ? '#b45309' : '#334155'; ?>; padding: 5px 12px; border-radius: 20px; font-weight: 800; font-size: 11.5px; border: 1px solid <?php echo (stripos($mf['fare_type'], 'flex') !== false || stripos($mf['fare_type'], 'super') !== false || stripos($mf['fare_type'], 'upfront') !== false) ? '#fcd34d' : '#e2e8f0'; ?>;">
                                        <i class="<?php echo (stripos($mf['fare_type'], 'upfront') !== false || stripos($mf['fare_type'], 'super') !== false) ? 'fa-solid fa-crown' : 'fa-solid fa-tag'; ?>" style="font-size: 10px; margin-right: 3px;"></i> <?php echo htmlspecialchars($mf['fare_type']); ?> Fare
                                    </span>
                                <?php endif; ?>
                                <?php if (!empty($mfRefundable)): ?>
                                    <span style="border: 1.5px solid #16a34a; color: #16a34a; background: #f0fdf4; border-radius: 20px; padding: 4px 14px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 5px;">
                                        <i class="fa-solid fa-rotate-left"></i> Refundable
                                    </span>
                                <?php else: ?>
                                    <span style="border: 1.5px solid #ea580c; color: #ea580c; background: #fff7ed; border-radius: 20px; padding: 4px 14px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 5px;">
                                        <i class="fa-solid fa-ban"></i> Non-Refundable
                                    </span>
                                <?php endif; ?>
                                <button type="button" id="btnToggle_<?php echo $boxId; ?>" onclick="toggleFlightBox('<?php echo $boxId; ?>')" title="Minimize" style="background: #f8fafc; border: 1.5px solid #cbd5e1; border-radius: 8px; width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; color: #334155; margin-left: 6px; transition: all 0.2s ease; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                                    <i id="iconToggle_<?php echo $boxId; ?>" class="fa-solid fa-chevron-up" style="font-size: 13px;"></i>
                                </button>
                            </div>
                        </div>

                        <div id="flightBoxBody_<?php echo $boxId; ?>">
                        <?php if ($mfIsConnecting): 
                            $mfSeg = buildConnectingFlightSegments($mf, $airportDb);
                        ?>
                            <!-- Connecting Sector: Leg 1 -->
                            <div style="padding-top: 18px;">
                                <div class="seg-header-row" style="display: flex; justify-content: space-between; align-items: center; gap: 14px; flex-wrap: wrap;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <img src="<?php echo htmlspecialchars($mfLogo); ?>" alt="logo" style="height: 36px; width: 36px; object-fit: contain; border-radius: 6px; padding: 2px; background: #f8fafc; border: 1px solid #e2e8f0;" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($mfAirlineName); ?>&background=0d3470&color=fff';">
                                        <div>
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <strong style="font-size: 16px; font-weight: 800; color: #0f172a;"><?php echo htmlspecialchars($mfAirlineName); ?></strong>
                                                <span style="color: #94a3b8; font-weight: 400;">|</span>
                                                <span style="font-size: 14px; font-weight: 700; color: #475569;"><?php echo htmlspecialchars($mfSeg['leg1_fn']); ?></span>
                                            </div>
                                            <?php if (!empty($mfOperated)): ?>
                                                <span style="font-size: 11.5px; color: #64748b; font-weight: 500; display: block; margin-top: 1px;"><?php echo htmlspecialchars($mfOperated); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="seg-specs-box">
                                        <div>
                                            <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Aircraft</span>
                                            <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($mfAircraft); ?></strong>
                                        </div>
                                        <div class="seg-specs-divider"></div>
                                        <div>
                                            <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Travel Class</span>
                                            <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($mfClass); ?></strong>
                                        </div>
                                        <div class="seg-specs-divider"></div>
                                        <div>
                                            <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Check-In Baggage</span>
                                            <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($mfCheckin); ?></strong>
                                        </div>
                                        <div class="seg-specs-divider"></div>
                                        <div>
                                            <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Cabin Baggage</span>
                                            <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($mfCabin); ?></strong>
                                        </div>
                                    </div>
                                </div>

                                <div class="flight-timing-sector-grid connecting-timing-grid" style="display: flex; justify-content: space-between; align-items: center; margin-top: 18px; padding: 0 4px;">
                                    <div class="flight-sector-col dep-col" style="text-align: left; max-width: 38%;">
                                        <span class="sector-time" style="font-size: 26px; font-weight: 900; color: #0f172a; display: block; line-height: 1.1;"><?php echo htmlspecialchars($mfSeg['leg1_dep']); ?></span>
                                        <span style="font-size: 13px; color: #475569; font-weight: 600; display: block; margin-top: 3px;"><?php echo $mfDateFmt; ?></span>
                                        <div class="sector-code" style="font-size: 14.5px; font-weight: 800; color: #0d3470; margin-top: 4px;">
                                            <?php echo htmlspecialchars($mfSeg['from_info']['city']); ?> [<?php echo htmlspecialchars($mfSeg['from_code']); ?>]
                                        </div>
                                        <div class="sector-airport" style="font-size: 12px; color: #64748b; font-weight: 500; margin-top: 1px;"><?php echo htmlspecialchars($mfSeg['from_info']['name']); ?></div>
                                        <span class="sector-terminal" style="display: inline-block; font-size: 11px; font-weight: 700; color: #334155; margin-top: 4px;"><?php echo htmlspecialchars($mfSeg['from_info']['terminal']); ?></span>
                                    </div>

                                    <div class="flight-sector-middle" style="text-align: center; flex: 1; margin: 0 20px;">
                                        <span class="sector-duration" style="font-size: 13px; color: #0f172a; font-weight: 800; display: block; margin-bottom: 6px;"><?php echo htmlspecialchars($mfSeg['leg1_duration']); ?></span>
                                        <div class="sector-line" style="position: relative; display: flex; align-items: center; justify-content: center;">
                                            <div style="width: 100%; border-top: 2px dashed #38bdf8;"></div>
                                            <i class="fa-solid fa-plane sector-plane-icon" style="position: absolute; color: #0284c7; font-size: 15px; transform: rotate(0deg); background: #ffffff; padding: 0 6px;"></i>
                                        </div>
                                    </div>

                                    <div class="flight-sector-col arr-col connecting-arr-col" style="text-align: right; max-width: 38%;">
                                        <span class="sector-time" style="font-size: 26px; font-weight: 900; color: #0f172a; display: block; line-height: 1.1;"><?php echo htmlspecialchars($mfSeg['leg1_arr']); ?></span>
                                        <span style="font-size: 13px; color: #475569; font-weight: 600; display: block; margin-top: 3px;"><?php echo $mfDateFmt; ?></span>
                                        <div class="sector-code" style="font-size: 14.5px; font-weight: 800; color: #0d3470; margin-top: 4px;">
                                            <?php echo htmlspecialchars($mfSeg['via_info']['city']); ?> [<?php echo htmlspecialchars($mfSeg['via_code']); ?>]
                                        </div>
                                        <div class="sector-airport" style="font-size: 12px; color: #64748b; font-weight: 500; margin-top: 1px;"><?php echo htmlspecialchars($mfSeg['via_info']['name']); ?></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Layover Banner -->
                            <div class="layover-plane-banner" style="background: linear-gradient(90deg, #e0f2fe 0%, #bae6fd 50%, #e0f2fe 100%); border: 1px solid #7dd3fc; color: #0369a1; padding: 10px 18px; border-radius: 8px; font-size: 13px; font-weight: 700; text-align: center; margin: 20px 0; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 2px 8px rgba(2, 132, 199, 0.08);">
                                <i class="fa-solid fa-circle-info" style="font-size: 14px; color: #0284c7;"></i>
                                <span>Change planes at <strong><?php echo htmlspecialchars($mfSeg['via_info']['name'] ?? $mfSeg['via_info']['city']); ?> [<?php echo htmlspecialchars($mfSeg['via_info']['city']); ?> | IN | India (<?php echo htmlspecialchars($mfSeg['via_code']); ?>)]</strong>, Connecting Time: <strong><?php echo htmlspecialchars($mfSeg['layover_duration']); ?></strong></span>
                            </div>

                            <!-- Connecting Sector: Leg 2 -->
                            <div>
                                <div class="seg-header-row" style="display: flex; justify-content: space-between; align-items: center; gap: 14px; flex-wrap: wrap;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <img src="<?php echo htmlspecialchars($mfLogo); ?>" alt="logo" style="height: 36px; width: 36px; object-fit: contain; border-radius: 6px; padding: 2px; background: #f8fafc; border: 1px solid #e2e8f0;" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($mfAirlineName); ?>&background=0d3470&color=fff';">
                                        <div>
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <strong style="font-size: 16px; font-weight: 800; color: #0f172a;"><?php echo htmlspecialchars($mfAirlineName); ?></strong>
                                                <span style="color: #94a3b8; font-weight: 400;">|</span>
                                                <span style="font-size: 14px; font-weight: 700; color: #475569;"><?php echo htmlspecialchars($mfSeg['leg2_fn']); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="seg-specs-box">
                                        <div>
                                            <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Aircraft</span>
                                            <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($mfAircraft); ?></strong>
                                        </div>
                                        <div class="seg-specs-divider"></div>
                                        <div>
                                            <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Travel Class</span>
                                            <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($mfClass); ?></strong>
                                        </div>
                                        <div class="seg-specs-divider"></div>
                                        <div>
                                            <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Check-In Baggage</span>
                                            <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($mfCheckin); ?></strong>
                                        </div>
                                        <div class="seg-specs-divider"></div>
                                        <div>
                                            <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Cabin Baggage</span>
                                            <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($mfCabin); ?></strong>
                                        </div>
                                    </div>
                                </div>

                                <div class="flight-timing-sector-grid connecting-timing-grid" style="display: flex; justify-content: space-between; align-items: center; margin-top: 18px; padding: 0 4px;">
                                    <div class="flight-sector-col dep-col" style="text-align: left; max-width: 38%;">
                                        <span class="sector-time" style="font-size: 26px; font-weight: 900; color: #0f172a; display: block; line-height: 1.1;"><?php echo htmlspecialchars($mfSeg['leg2_dep']); ?></span>
                                        <span style="font-size: 13px; color: #475569; font-weight: 600; display: block; margin-top: 3px;"><?php echo $mfDateFmt; ?></span>
                                        <div class="sector-code" style="font-size: 14.5px; font-weight: 800; color: #0d3470; margin-top: 4px;">
                                            <?php echo htmlspecialchars($mfSeg['via_info']['city']); ?> [<?php echo htmlspecialchars($mfSeg['via_code']); ?>]
                                        </div>
                                        <div class="sector-airport" style="font-size: 12px; color: #64748b; font-weight: 500; margin-top: 1px;"><?php echo htmlspecialchars($mfSeg['via_info']['name']); ?></div>
                                    </div>

                                    <div class="flight-sector-middle" style="text-align: center; flex: 1; margin: 0 20px;">
                                        <span class="sector-duration" style="font-size: 13px; color: #0f172a; font-weight: 800; display: block; margin-bottom: 6px;"><?php echo htmlspecialchars($mfSeg['leg2_duration']); ?></span>
                                        <div class="sector-line" style="position: relative; display: flex; align-items: center; justify-content: center;">
                                            <div style="width: 100%; border-top: 2px dashed #38bdf8;"></div>
                                            <i class="fa-solid fa-plane sector-plane-icon" style="position: absolute; color: #0284c7; font-size: 15px; transform: rotate(0deg); background: #ffffff; padding: 0 6px;"></i>
                                        </div>
                                    </div>

                                    <div class="flight-sector-col arr-col connecting-arr-col" style="text-align: right; max-width: 38%;">
                                        <span class="sector-time" style="font-size: 26px; font-weight: 900; color: #0f172a; display: block; line-height: 1.1;"><?php echo htmlspecialchars($mfSeg['leg2_arr']); ?></span>
                                        <span style="font-size: 13px; color: #475569; font-weight: 600; display: block; margin-top: 3px;"><?php echo $mfDateFmt; ?></span>
                                        <div class="sector-code" style="font-size: 14.5px; font-weight: 800; color: #0d3470; margin-top: 4px;">
                                            <?php echo htmlspecialchars($mfSeg['to_info']['city']); ?> [<?php echo htmlspecialchars($mfSeg['to_code']); ?>]
                                        </div>
                                        <div class="sector-airport" style="font-size: 12px; color: #64748b; font-weight: 500; margin-top: 1px;"><?php echo htmlspecialchars($mfSeg['to_info']['name']); ?></div>
                                        <span class="sector-terminal" style="display: inline-block; font-size: 11px; font-weight: 700; color: #334155; margin-top: 4px;"><?php echo htmlspecialchars($mfSeg['to_info']['terminal']); ?></span>
                                    </div>
                                </div>
                            </div>

                        <?php else: ?>
                            <!-- Non-Stop Sector (Akbar Travels Screenshot 3 Match) -->
                            <div style="padding-top: 18px;">
                                <div class="seg-header-row" style="display: flex; justify-content: space-between; align-items: center; gap: 14px; flex-wrap: wrap;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <img src="<?php echo htmlspecialchars($mfLogo); ?>" alt="logo" style="height: 38px; width: 38px; object-fit: contain; border-radius: 6px; padding: 2px; background: #f8fafc; border: 1px solid #e2e8f0;" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($mfAirlineName); ?>&background=0d3470&color=fff';">
                                        <div>
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <strong style="font-size: 16px; font-weight: 800; color: #0f172a;"><?php echo htmlspecialchars($mfAirlineName); ?></strong>
                                                <span style="color: #94a3b8; font-weight: 400;">|</span>
                                                <span style="font-size: 14px; font-weight: 700; color: #475569;"><?php echo htmlspecialchars($mfFlightNo); ?></span>
                                            </div>
                                            <?php if (!empty($mfOperated)): ?>
                                                <span style="font-size: 11.5px; color: #64748b; font-weight: 500; display: block; margin-top: 1px;"><?php echo htmlspecialchars($mfOperated); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="seg-specs-box">
                                        <div>
                                            <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Aircraft</span>
                                            <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($mfAircraft); ?></strong>
                                        </div>
                                        <div class="seg-specs-divider"></div>
                                        <div>
                                            <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Travel Class</span>
                                            <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($mfClass); ?></strong>
                                        </div>
                                        <div class="seg-specs-divider"></div>
                                        <div>
                                            <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Check-In Baggage</span>
                                            <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($mfCheckin); ?></strong>
                                        </div>
                                        <div class="seg-specs-divider"></div>
                                        <div>
                                            <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Cabin Baggage</span>
                                            <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($mfCabin); ?></strong>
                                        </div>
                                    </div>
                                </div>

                                <div class="flight-timing-sector-grid connecting-timing-grid" style="display: flex; justify-content: space-between; align-items: center; margin-top: 18px; padding: 0 4px;">
                                    <div class="flight-sector-col dep-col" style="text-align: left; max-width: 38%;">
                                        <span class="sector-time" style="font-size: 26px; font-weight: 900; color: #0f172a; display: block; line-height: 1.1;"><?php echo htmlspecialchars($mf['dep_time'] ?? $mf['departure_time'] ?? '06:00'); ?></span>
                                        <span style="font-size: 13px; color: #475569; font-weight: 600; display: block; margin-top: 3px;"><?php echo $mfDateFmt; ?></span>
                                        <div class="sector-code" style="font-size: 14.5px; font-weight: 800; color: #0d3470; margin-top: 4px;">
                                            <?php echo htmlspecialchars($mfFromCity); ?> [<?php echo htmlspecialchars($mfFromCode); ?>]
                                        </div>
                                        <div class="sector-airport" style="font-size: 12px; color: #64748b; font-weight: 500; margin-top: 1px;"><?php echo htmlspecialchars($mfFromName); ?></div>
                                        <span class="sector-terminal" style="display: inline-block; font-size: 11px; font-weight: 700; color: #334155; margin-top: 4px;"><?php echo htmlspecialchars($mfFromTerminal); ?></span>
                                    </div>

                                    <div class="flight-sector-middle" style="text-align: center; flex: 1; margin: 0 20px;">
                                        <span class="sector-duration" style="font-size: 13px; color: #0f172a; font-weight: 800; display: block; margin-bottom: 6px;"><?php echo htmlspecialchars($mfDurFmt); ?></span>
                                        <div class="sector-line" style="position: relative; display: flex; align-items: center; justify-content: center;">
                                            <div style="width: 100%; border-top: 2px dashed #38bdf8;"></div>
                                            <i class="fa-solid fa-plane sector-plane-icon" style="position: absolute; color: #0284c7; font-size: 15px; transform: rotate(0deg); background: #ffffff; padding: 0 6px;"></i>
                                        </div>
                                        <span class="sector-stop-badge" style="font-size: 11px; color: #16a34a; font-weight: 800; background: #f0fdf4; padding: 2px 10px; border-radius: 12px; border: 1px solid #86efac; display: inline-block; margin-top: 6px;">
                                            Non Stop
                                        </span>
                                    </div>

                                    <div class="flight-sector-col arr-col connecting-arr-col" style="text-align: right; max-width: 38%;">
                                        <span class="sector-time" style="font-size: 26px; font-weight: 900; color: #0f172a; display: block; line-height: 1.1;"><?php echo htmlspecialchars($mf['arr_time'] ?? $mf['arrival_time'] ?? '08:15'); ?></span>
                                        <span style="font-size: 13px; color: #475569; font-weight: 600; display: block; margin-top: 3px;"><?php echo $mfDateFmt; ?></span>
                                        <div class="sector-code" style="font-size: 14.5px; font-weight: 800; color: #0d3470; margin-top: 4px;">
                                            <?php echo htmlspecialchars($mfToCity); ?> [<?php echo htmlspecialchars($mfToCode); ?>]
                                        </div>
                                        <div class="sector-airport" style="font-size: 12px; color: #64748b; font-weight: 500; margin-top: 1px;"><?php echo htmlspecialchars($mfToName); ?></div>
                                        <span class="sector-terminal" style="display: inline-block; font-size: 11px; font-weight: 700; color: #334155; margin-top: 4px;"><?php echo htmlspecialchars($mfToTerminal); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Sector Fare Rules & Cancellation Policy -->
                        <div class="cancellation-policy-box" style="background: #f8fafc; padding: 14px 18px; border-radius: 8px; border: 1px solid #edf2f7; margin-top: 18px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                                <h4 style="font-size: 13px; font-weight: 800; color: #0d3470; margin: 0; display: flex; align-items: center; gap: 6px;">
                                    <i class="fa-solid fa-file-contract" style="color: #2563eb;"></i> Cancellation & Date Change Policy (Per Pax)
                                </h4>
                                <span style="font-size: 11px; font-weight: 700; color: <?php echo !empty($mfRefundable) ? '#16a34a' : '#c2410c'; ?>; background: <?php echo !empty($mfRefundable) ? '#f0fdf4' : '#fff7ed'; ?>; border: 1px solid <?php echo !empty($mfRefundable) ? '#bbf7d0' : '#fed7aa'; ?>; padding: 2px 8px; border-radius: 4px;">
                                    <?php echo !empty($mfRefundable) ? 'Refundable' : 'Non-Refundable'; ?>
                                </span>
                            </div>
                            <table style="width: 100%; border-collapse: collapse; font-size: 11.5px; margin-bottom: 8px; background: #ffffff; border-radius: 6px; overflow: hidden; border: 1px solid #e2e8f0;">
                                <thead>
                                    <tr style="background: #f1f5f9; color: #334155; text-align: left; border-bottom: 1px solid #e2e8f0;">
                                        <th style="padding: 7px 10px; font-weight: 700;">Timeframe Before Departure</th>
                                        <th style="padding: 7px 10px; font-weight: 700;">Cancellation Charge</th>
                                        <th style="padding: 7px 10px; font-weight: 700;">Date Change Charge</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($fare_rules['cancellation'])): ?>
                                        <?php foreach ($fare_rules['cancellation'] as $fIdx => $r): ?>
                                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                                <td style="padding: 7px 10px; font-weight: 600; color: #475569;"><?php echo htmlspecialchars($r['time'] ?? 'Standard'); ?></td>
                                                <td style="padding: 7px 10px; font-weight: 700; color: #dc2626;"><?php echo htmlspecialchars($r['fee'] ?? ''); ?></td>
                                                <td style="padding: 7px 10px; font-weight: 700; color: #2563eb;"><?php echo htmlspecialchars($fare_rules['date_change'][$fIdx]['fee'] ?? '₹ 2,500 + Diff'); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr style="border-bottom: 1px solid #f1f5f9;">
                                            <td style="padding: 7px 10px; font-weight: 600; color: #475569;">0 hours to departure</td>
                                            <td style="padding: 7px 10px; font-weight: 700; color: #dc2626;"><?php echo !empty($mfRefundable) ? '₹ 3,500 per pax' : 'Non-Refundable'; ?></td>
                                            <td style="padding: 7px 10px; font-weight: 700; color: #2563eb;">₹ 3,250 + Fare Diff</td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 7px 10px; font-weight: 600; color: #475569;">More than 24 hours</td>
                                            <td style="padding: 7px 10px; font-weight: 700; color: #dc2626;"><?php echo !empty($mfRefundable) ? '₹ 3,000 per pax' : 'Non-Refundable'; ?></td>
                                            <td style="padding: 7px 10px; font-weight: 700; color: #2563eb;">₹ 2,750 + Fare Diff</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                            <p style="font-size: 11px; color: #64748b; margin: 0; display: flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-circle-info" style="color: #2563eb;"></i> Convenience fee & addon service charges are non-refundable.
                            </p>
                        </div>
                        </div> <!-- Closes #flightBoxBody -->
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                <div class="flight-summary-main-card" style="background: #ffffff; border-radius: 14px; padding: 24px; margin-bottom: 24px; box-shadow: 0 4px 20px rgba(0,32,90,0.04); border: 1px solid #e2e8f0;">
                    <?php if ($isOnwardConnecting): ?>
                        <?php $segData = buildConnectingFlightSegments($flight, $airportDb); ?>
                        <!-- 1+ Stop Connecting Flight View (Screenshot 2 Match) -->
                        <div class="flight-card-top-row connecting-top-row" style="display: flex; justify-content: space-between; align-items: flex-start; padding-bottom: 14px; border-bottom: 1px solid #edf2f7; flex-wrap: wrap; gap: 12px;">
                            <div>
                                <h3 style="margin: 0; font-size: 22px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 10px;">
                                    <span><?php echo htmlspecialchars($segData['from_info']['city']); ?></span>
                                    <i class="fa-solid fa-arrow-right" style="font-size: 15px; color: #0284c7;"></i>
                                    <span><?php echo htmlspecialchars($segData['to_info']['city']); ?></span>
                                </h3>
                                <div style="font-size: 13px; color: #64748b; font-weight: 600; margin-top: 6px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                    <span><i class="fa-regular fa-calendar-days" style="color: #94a3b8; margin-right: 3px;"></i> <?php echo date('D, d M y', strtotime($flight['departure_date'])); ?></span>
                                    <span style="color: #cbd5e1;">&bull;</span>
                                    <span>Duration <?php echo htmlspecialchars($flight['duration'] ?? '05h 30m'); ?></span>
                                    <span style="color: #cbd5e1;">&bull;</span>
                                    <span style="color: #b45309; font-weight: 700;"><?php echo (int)$flight['stops'] . ' ' . ((int)$flight['stops'] > 1 ? 'Stops' : 'Stop'); ?></span>
                                </div>
                            </div>

                            <div class="flight-badges-group" style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                <a href="javascript:void(0);" onclick="scrollToFareOptions('onward');" style="color: #0284c7; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; cursor: pointer;">
                                    <i class="fa-solid fa-circle-info"></i> Fare Rules
                                </a>
                                <?php if (!empty($flight['fare_type'])): ?>
                                    <span style="background: <?php echo (stripos($flight['fare_type'], 'flex') !== false || stripos($flight['fare_type'], 'super') !== false || stripos($flight['fare_type'], 'upfront') !== false) ? '#fef3c7' : '#f1f5f9'; ?>; color: <?php echo (stripos($flight['fare_type'], 'flex') !== false || stripos($flight['fare_type'], 'super') !== false || stripos($flight['fare_type'], 'upfront') !== false) ? '#b45309' : '#334155'; ?>; padding: 5px 12px; border-radius: 20px; font-weight: 800; font-size: 11.5px; border: 1px solid <?php echo (stripos($flight['fare_type'], 'flex') !== false || stripos($flight['fare_type'], 'super') !== false || stripos($flight['fare_type'], 'upfront') !== false) ? '#fcd34d' : '#e2e8f0'; ?>;">
                                        <i class="<?php echo (stripos($flight['fare_type'], 'upfront') !== false || stripos($flight['fare_type'], 'super') !== false) ? 'fa-solid fa-crown' : 'fa-solid fa-tag'; ?>" style="font-size: 10px; margin-right: 3px;"></i> <?php echo htmlspecialchars($flight['fare_type']); ?> Fare
                                    </span>
                                <?php endif; ?>
                                <?php if (!empty($flight['refundable'])): ?>
                                    <span style="border: 1.5px solid #16a34a; color: #16a34a; background: #f0fdf4; border-radius: 20px; padding: 4px 14px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 5px;">
                                        <i class="fa-solid fa-rotate-left"></i> Refundable
                                    </span>
                                <?php else: ?>
                                    <span style="border: 1.5px solid #ea580c; color: #ea580c; background: #fff7ed; border-radius: 20px; padding: 4px 14px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 5px;">
                                        <i class="fa-solid fa-ban"></i> Non-Refundable
                                    </span>
                                <?php endif; ?>
                                <!-- Maximize / Minimize Icon (Screenshot 2 Match) -->
                                <button type="button" id="btnToggle_onward" onclick="toggleFlightBox('onward')" title="Minimize" style="background: #f8fafc; border: 1.5px solid #cbd5e1; border-radius: 8px; width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; color: #334155; margin-left: 6px; transition: all 0.2s ease; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                                    <i id="iconToggle_onward" class="fa-solid fa-chevron-up" style="font-size: 13px;"></i>
                                </button>
                            </div>
                        </div>

                        <div id="flightBoxBody_onward">
                        <!-- Segment 1 (Origin -> Layover) -->
                        <div style="padding-top: 18px;">
                            <div class="seg-header-row" style="display: flex; justify-content: space-between; align-items: center; gap: 14px; flex-wrap: wrap;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <img src="<?php echo htmlspecialchars($flight['airline_logo']); ?>" alt="logo" style="height: 36px; width: 36px; object-fit: contain; border-radius: 6px; padding: 2px; background: #f8fafc; border: 1px solid #e2e8f0;" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($flight['airline_name']); ?>&background=0d3470&color=fff';">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <strong style="font-size: 16px; font-weight: 800; color: #0f172a;"><?php echo htmlspecialchars($flight['airline_name']); ?></strong>
                                        <span style="color: #94a3b8; font-weight: 400;">|</span>
                                        <span style="font-size: 14px; font-weight: 700; color: #475569;"><?php echo htmlspecialchars($segData['leg1_fn']); ?></span>
                                    </div>
                                </div>
                                <div class="seg-specs-box">
                                    <div>
                                        <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Aircraft</span>
                                        <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($aircraftDisplay); ?></strong>
                                    </div>
                                    <div class="seg-specs-divider"></div>
                                    <div>
                                        <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Travel Class</span>
                                        <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($travelClassDisplay); ?></strong>
                                    </div>
                                    <div class="seg-specs-divider"></div>
                                    <div>
                                        <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Check-In Baggage</span>
                                        <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($checkinDisplay); ?></strong>
                                    </div>
                                    <div class="seg-specs-divider"></div>
                                    <div>
                                        <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Cabin Baggage</span>
                                        <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($cabinDisplay); ?></strong>
                                    </div>
                                </div>
                            </div>

                            <div class="flight-timing-sector-grid connecting-timing-grid" style="display: flex; justify-content: space-between; align-items: center; margin-top: 18px; padding: 0 4px;">
                                <div class="flight-sector-col dep-col" style="text-align: left; max-width: 38%;">
                                    <span class="sector-time" style="font-size: 26px; font-weight: 900; color: #0f172a; display: block; line-height: 1.1;"><?php echo htmlspecialchars($segData['leg1_dep']); ?></span>
                                    <span style="font-size: 13px; color: #475569; font-weight: 600; display: block; margin-top: 3px;"><?php echo date('D, d M y', strtotime($flight['departure_date'])); ?></span>
                                    <div class="sector-code" style="font-size: 14.5px; font-weight: 800; color: #0d3470; margin-top: 4px;">
                                        <?php echo htmlspecialchars($segData['from_info']['city']); ?> [<?php echo htmlspecialchars($segData['from_code']); ?>]
                                    </div>
                                    <div class="sector-airport" style="font-size: 12px; color: #64748b; font-weight: 500; margin-top: 1px;"><?php echo htmlspecialchars($segData['from_info']['name']); ?></div>
                                    <span class="sector-terminal" style="display: inline-block; font-size: 11px; font-weight: 700; color: #334155; margin-top: 4px;"><?php echo htmlspecialchars($segData['from_info']['terminal']); ?></span>
                                </div>

                                <div class="flight-sector-middle" style="text-align: center; flex: 1; margin: 0 20px;">
                                    <span class="sector-duration" style="font-size: 13px; color: #0f172a; font-weight: 800; display: block; margin-bottom: 6px;"><?php echo htmlspecialchars($segData['leg1_duration']); ?></span>
                                    <div class="sector-line" style="position: relative; display: flex; align-items: center; justify-content: center;">
                                        <div style="width: 100%; border-top: 2px dashed #38bdf8;"></div>
                                        <i class="fa-solid fa-plane sector-plane-icon" style="position: absolute; color: #0284c7; font-size: 15px; transform: rotate(0deg); background: #ffffff; padding: 0 6px;"></i>
                                    </div>
                                </div>

                                <div class="flight-sector-col arr-col connecting-arr-col" style="text-align: right; max-width: 38%;">
                                    <span class="sector-time" style="font-size: 26px; font-weight: 900; color: #0f172a; display: block; line-height: 1.1;"><?php echo htmlspecialchars($segData['leg1_arr']); ?></span>
                                    <span style="font-size: 13px; color: #475569; font-weight: 600; display: block; margin-top: 3px;"><?php echo date('D, d M y', strtotime($flight['departure_date'])); ?></span>
                                    <div class="sector-code" style="font-size: 14.5px; font-weight: 800; color: #0d3470; margin-top: 4px;">
                                        <?php echo htmlspecialchars($segData['via_info']['city']); ?> [<?php echo htmlspecialchars($segData['via_code']); ?>]
                                    </div>
                                    <div class="sector-airport" style="font-size: 12px; color: #64748b; font-weight: 500; margin-top: 1px;"><?php echo htmlspecialchars($segData['via_info']['name']); ?></div>
                                </div>
                            </div>
                        </div>

                        <!-- Layover / Connecting Plane Banner (Screenshot 2 Exact Match) -->
                        <div class="layover-plane-banner" style="background: linear-gradient(90deg, #e0f2fe 0%, #bae6fd 50%, #e0f2fe 100%); border: 1px solid #7dd3fc; color: #0369a1; padding: 10px 18px; border-radius: 8px; font-size: 13px; font-weight: 700; text-align: center; margin: 20px 0; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 2px 8px rgba(2, 132, 199, 0.08);">
                            <i class="fa-solid fa-circle-info" style="font-size: 14px; color: #0284c7;"></i>
                            <span>Change planes at <strong><?php echo htmlspecialchars($segData['via_info']['city']); ?> | <?php echo htmlspecialchars($segData['via_info']['city']); ?> | IN | India (<?php echo htmlspecialchars($segData['via_code']); ?>)</strong>, Connecting Time: <strong><?php echo htmlspecialchars($segData['layover_duration']); ?></strong></span>
                        </div>

                        <!-- Segment 2 (Layover -> Destination) -->
                        <div>
                            <div class="seg-header-row" style="display: flex; justify-content: space-between; align-items: center; gap: 14px; flex-wrap: wrap;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <img src="<?php echo htmlspecialchars($flight['airline_logo']); ?>" alt="logo" style="height: 36px; width: 36px; object-fit: contain; border-radius: 6px; padding: 2px; background: #f8fafc; border: 1px solid #e2e8f0;" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($flight['airline_name']); ?>&background=0d3470&color=fff';">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <strong style="font-size: 16px; font-weight: 800; color: #0f172a;"><?php echo htmlspecialchars($flight['airline_name']); ?></strong>
                                        <span style="color: #94a3b8; font-weight: 400;">|</span>
                                        <span style="font-size: 14px; font-weight: 700; color: #475569;"><?php echo htmlspecialchars($segData['leg2_fn']); ?></span>
                                    </div>
                                </div>
                                <div class="seg-specs-box">
                                    <div>
                                        <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Aircraft</span>
                                        <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($aircraftDisplay); ?></strong>
                                    </div>
                                    <div class="seg-specs-divider"></div>
                                    <div>
                                        <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Travel Class</span>
                                        <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($travelClassDisplay); ?></strong>
                                    </div>
                                    <div class="seg-specs-divider"></div>
                                    <div>
                                        <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Check-In Baggage</span>
                                        <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($checkinDisplay); ?></strong>
                                    </div>
                                    <div class="seg-specs-divider"></div>
                                    <div>
                                        <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Cabin Baggage</span>
                                        <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($cabinDisplay); ?></strong>
                                    </div>
                                </div>
                            </div>

                            <div class="flight-timing-sector-grid connecting-timing-grid" style="display: flex; justify-content: space-between; align-items: center; margin-top: 18px; padding: 0 4px;">
                                <div class="flight-sector-col dep-col" style="text-align: left; max-width: 38%;">
                                    <span class="sector-time" style="font-size: 26px; font-weight: 900; color: #0f172a; display: block; line-height: 1.1;"><?php echo htmlspecialchars($segData['leg2_dep']); ?></span>
                                    <span style="font-size: 13px; color: #475569; font-weight: 600; display: block; margin-top: 3px;"><?php echo date('D, d M y', strtotime($flight['departure_date'])); ?></span>
                                    <div class="sector-code" style="font-size: 14.5px; font-weight: 800; color: #0d3470; margin-top: 4px;">
                                        <?php echo htmlspecialchars($segData['via_info']['city']); ?> [<?php echo htmlspecialchars($segData['via_code']); ?>]
                                    </div>
                                    <div class="sector-airport" style="font-size: 12px; color: #64748b; font-weight: 500; margin-top: 1px;"><?php echo htmlspecialchars($segData['via_info']['name']); ?></div>
                                </div>

                                <div class="flight-sector-middle" style="text-align: center; flex: 1; margin: 0 20px;">
                                    <span class="sector-duration" style="font-size: 13px; color: #0f172a; font-weight: 800; display: block; margin-bottom: 6px;"><?php echo htmlspecialchars($segData['leg2_duration']); ?></span>
                                    <div class="sector-line" style="position: relative; display: flex; align-items: center; justify-content: center;">
                                        <div style="width: 100%; border-top: 2px dashed #38bdf8;"></div>
                                        <i class="fa-solid fa-plane sector-plane-icon" style="position: absolute; color: #0284c7; font-size: 15px; transform: rotate(0deg); background: #ffffff; padding: 0 6px;"></i>
                                    </div>
                                </div>

                                <div class="flight-sector-col arr-col connecting-arr-col" style="text-align: right; max-width: 38%;">
                                    <span class="sector-time" style="font-size: 26px; font-weight: 900; color: #0f172a; display: block; line-height: 1.1;"><?php echo htmlspecialchars($segData['leg2_arr']); ?></span>
                                    <span style="font-size: 13px; color: #475569; font-weight: 600; display: block; margin-top: 3px;"><?php echo date('D, d M y', strtotime($flight['departure_date'])); ?></span>
                                    <div class="sector-code" style="font-size: 14.5px; font-weight: 800; color: #0d3470; margin-top: 4px;">
                                        <?php echo htmlspecialchars($segData['to_info']['city']); ?> [<?php echo htmlspecialchars($segData['to_code']); ?>]
                                    </div>
                                    <div class="sector-airport" style="font-size: 12px; color: #64748b; font-weight: 500; margin-top: 1px;"><?php echo htmlspecialchars($segData['to_info']['name']); ?></div>
                                    <span class="sector-terminal" style="display: inline-block; font-size: 11px; font-weight: 700; color: #334155; margin-top: 4px;"><?php echo htmlspecialchars($segData['to_info']['terminal']); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Notice -->
                        <div style="margin-top: 20px; display: flex; align-items: center; justify-content: flex-start;">
                            <span style="background: #f0f9ff; color: #0284c7; border: 1px solid #bae6fd; padding: 6px 14px; border-radius: 6px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-circle-info"></i> Meal, Seat are chargeable.
                            </span>
                        </div>

                    <?php else: ?>
                        <!-- Standard Non-Stop Flight View -->
                        <div class="flight-card-top-row nonstop-top-row" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f1f5f9; padding-bottom: 16px; margin-bottom: 18px;">
                            <div class="flight-airline-info" style="display: flex; align-items: center; gap: 14px;">
                                <img src="<?php echo htmlspecialchars($flight['airline_logo']); ?>" alt="logo" style="height: 38px; width: 38px; object-fit: contain; border-radius: 6px; padding: 2px; background: #f8fafc; border: 1px solid #e2e8f0;" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($flight['airline_name']); ?>&background=0d3470&color=fff';">
                                <div>
                                    <h3 style="margin: 0; font-size: 18px; font-weight: 800; color: #0d3470;">
                                        <?php echo htmlspecialchars($flight['airline_name']); ?> 
                                        <span style="font-size: 14px; font-weight: 600; color: #64748b;">(<?php echo htmlspecialchars($flight['flight_number']); ?>)</span>
                                    </h3>
                                    <span style="font-size: 12px; color: #64748b; font-weight: 500;">
                                        Aircraft: <?php echo htmlspecialchars($aircraftDisplay); ?> | Cabin: <strong style="color: #0d3470;"><?php echo htmlspecialchars($travelClassDisplay); ?></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="flight-badges-group" style="text-align: right; display: flex; align-items: center; justify-content: flex-end; gap: 10px; flex-wrap: wrap;">
                                <a href="javascript:void(0);" onclick="scrollToFareOptions('onward');" style="color: #0284c7; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; cursor: pointer;">
                                    <i class="fa-solid fa-circle-info"></i> Fare Rules
                                </a>
                                <span style="background: #eff6ff; color: #1d4ed8; padding: 6px 14px; border-radius: 20px; font-weight: 700; font-size: 12px; display: inline-block;">
                                    <?php echo date('D, d M Y', strtotime($flight['departure_date'])); ?>
                                </span>
                                <?php if (!empty($flight['fare_type'])): ?>
                                    <span style="background: <?php echo (stripos($flight['fare_type'], 'flex') !== false || stripos($flight['fare_type'], 'super') !== false || stripos($flight['fare_type'], 'upfront') !== false) ? '#fef3c7' : '#f1f5f9'; ?>; color: <?php echo (stripos($flight['fare_type'], 'flex') !== false || stripos($flight['fare_type'], 'super') !== false || stripos($flight['fare_type'], 'upfront') !== false) ? '#b45309' : '#334155'; ?>; padding: 5px 12px; border-radius: 12px; font-weight: 800; font-size: 11px; border: 1px solid <?php echo (stripos($flight['fare_type'], 'flex') !== false || stripos($flight['fare_type'], 'super') !== false || stripos($flight['fare_type'], 'upfront') !== false) ? '#fcd34d' : '#e2e8f0'; ?>;">
                                        <i class="<?php echo (stripos($flight['fare_type'], 'upfront') !== false || stripos($flight['fare_type'], 'super') !== false) ? 'fa-solid fa-crown' : 'fa-solid fa-tag'; ?>" style="font-size: 10px; margin-right: 2px;"></i> <?php echo htmlspecialchars($flight['fare_type']); ?> Fare
                                    </span>
                                <?php endif; ?>
                                <?php if (!empty($flight['refundable'])): ?>
                                    <span style="background: #f0fdf4; color: #15803d; padding: 4px 10px; border-radius: 12px; font-weight: 700; font-size: 11px; border: 1px solid #bbf7d0;">
                                        <i class="fa-solid fa-rotate-left"></i> Refundable
                                    </span>
                                <?php else: ?>
                                    <span style="background: #fff7ed; color: #c2410c; padding: 4px 10px; border-radius: 12px; font-weight: 700; font-size: 11px; border: 1px solid #fed7aa;">
                                        <i class="fa-solid fa-ban"></i> Non-Refundable
                                    </span>
                                <?php endif; ?>

                                <!-- Maximize / Minimize Icon (Screenshot 2 Match) -->
                                <button type="button" id="btnToggle_onward" onclick="toggleFlightBox('onward')" title="Minimize" style="background: #f8fafc; border: 1.5px solid #cbd5e1; border-radius: 8px; width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; color: #334155; margin-left: 6px; transition: all 0.2s ease; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                                    <i id="iconToggle_onward" class="fa-solid fa-chevron-up" style="font-size: 13px;"></i>
                                </button>
                            </div>
                        </div>

                        <div id="flightBoxBody_onward">
                        <!-- Flight Timing & Sector Grid -->
                        <div class="flight-timing-sector-grid" style="display: flex; justify-content: space-between; align-items: center; background: #f8fafc; padding: 18px 22px; border-radius: 10px; border: 1px solid #edf2f7; margin-bottom: 20px;">
                            <div class="flight-sector-col dep-col" style="text-align: left; max-width: 32%;">
                                <span class="sector-time" style="font-size: 26px; font-weight: 900; color: #0f172a; display: block; line-height: 1.1;"><?php echo htmlspecialchars($flight['departure_time']); ?></span>
                                <div class="sector-code" style="font-size: 16px; font-weight: 800; color: #0d3470; margin-top: 4px;"><?php echo htmlspecialchars($flight['from_code']); ?></div>
                                <div class="sector-airport" style="font-size: 12px; color: #475569; font-weight: 500; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;"><?php echo htmlspecialchars($flight['from_airport'] ?? 'Airport'); ?></div>
                                <span class="sector-terminal" style="display: inline-block; font-size: 11px; font-weight: 700; background: #e2e8f0; color: #334155; padding: 2px 8px; border-radius: 4px; margin-top: 4px;"><?php echo htmlspecialchars($flight['from_terminal'] ?? 'Terminal 2'); ?></span>
                            </div>

                            <div class="flight-sector-middle" style="text-align: center; flex: 1; margin: 0 20px;">
                                <span class="sector-duration" style="font-size: 12px; color: #64748b; font-weight: 700;"><?php echo htmlspecialchars($flight['duration'] ?? '2h 15m'); ?></span>
                                <div class="sector-line" style="height: 2px; background: #cbd5e1; margin: 8px 0; position: relative;">
                                    <i class="fa-solid fa-plane sector-plane-icon" style="position: absolute; top: -7px; left: 48%; color: #2563eb; transform: rotate(0deg); font-size: 14px;"></i>
                                </div>
                                <span class="sector-stop-badge" style="font-size: 11px; color: #16a34a; font-weight: 800; background: #f0fdf4; padding: 3px 10px; border-radius: 12px; border: 1px solid #86efac;">
                                    Non-Stop Direct
                                </span>
                            </div>

                            <div class="flight-sector-col arr-col" style="text-align: right; max-width: 32%;">
                                <span class="sector-time" style="font-size: 26px; font-weight: 900; color: #0f172a; display: block; line-height: 1.1;"><?php echo htmlspecialchars($flight['arrival_time']); ?></span>
                                <div class="sector-code" style="font-size: 16px; font-weight: 800; color: #0d3470; margin-top: 4px;"><?php echo htmlspecialchars($flight['to_code']); ?></div>
                                <div class="sector-airport" style="font-size: 12px; color: #475569; font-weight: 500; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;"><?php echo htmlspecialchars($flight['to_airport'] ?? 'Airport'); ?></div>
                                <span class="sector-terminal" style="display: inline-block; font-size: 11px; font-weight: 700; background: #e2e8f0; color: #334155; padding: 2px 8px; border-radius: 4px; margin-top: 4px;"><?php echo htmlspecialchars($flight['to_terminal'] ?? 'Terminal 1'); ?></span>
                            </div>
                        </div>

                        <!-- Flight Specs & Baggage Allowance (4 Columns) -->
                        <div class="flight-specs-strip" style="margin-bottom: 16px;">
                            <div class="spec-col">
                                <div class="spec-col-title">Aircraft</div>
                                <div class="spec-col-value"><?php echo htmlspecialchars($aircraftDisplay); ?></div>
                            </div>
                            <div class="spec-divider"></div>
                            <div class="spec-col">
                                <div class="spec-col-title">Travel Class</div>
                                <div class="spec-col-value"><?php echo htmlspecialchars($travelClassDisplay); ?></div>
                            </div>
                            <div class="spec-divider"></div>
                            <div class="spec-col" style="flex: 1.2;">
                                <div class="spec-col-title">Check-In Baggage</div>
                                <div class="spec-col-value"><?php echo htmlspecialchars($checkinDisplay); ?></div>
                            </div>
                            <div class="spec-divider"></div>
                            <div class="spec-col">
                                <div class="spec-col-title">Cabin Baggage</div>
                                <div class="spec-col-value"><?php echo htmlspecialchars($cabinDisplay); ?></div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Cancellation & Date Change Policy (Brought Down, Always Visible) -->
                    <div id="cancellationPolicyTable" class="cancellation-policy-box" style="background: #f8fafc; padding: 16px 20px; border-radius: 8px; border: 1px solid #edf2f7; margin-top: 18px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                                <h4 style="font-size: 13.5px; font-weight: 800; color: #0d3470; margin: 0; display: flex; align-items: center; gap: 8px;">
                                    <i class="fa-solid fa-file-contract" style="color: #2563eb;"></i> Cancellation & Date Change Policy (Per Pax)
                                </h4>
                                <?php if (!empty($flight['refundable'])): ?>
                                    <span style="font-size: 11px; font-weight: 700; color: #16a34a; background: #f0fdf4; border: 1px solid #bbf7d0; padding: 2px 8px; border-radius: 4px;">
                                        Refundable
                                    </span>
                                <?php else: ?>
                                    <span style="font-size: 11px; font-weight: 700; color: #c2410c; background: #fff7ed; border: 1px solid #fed7aa; padding: 2px 8px; border-radius: 4px;">
                                        Non-Refundable
                                    </span>
                                <?php endif; ?>
                            </div>
                            <table style="width: 100%; border-collapse: collapse; font-size: 12px; margin-bottom: 10px; background: #ffffff; border-radius: 6px; overflow: hidden; border: 1px solid #e2e8f0;">
                                <thead>
                                    <tr style="background: #f1f5f9; color: #334155; text-align: left; border-bottom: 1px solid #e2e8f0;">
                                        <th style="padding: 8px 12px; font-weight: 700;">Timeframe Before Departure</th>
                                        <th style="padding: 8px 12px; font-weight: 700;">Cancellation Charge</th>
                                        <th style="padding: 8px 12px; font-weight: 700;">Date Change Charge</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($fare_rules['cancellation'])): ?>
                                        <?php foreach ($fare_rules['cancellation'] as $idx => $rule): ?>
                                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                                <td style="padding: 8px 12px; font-weight: 600; color: #475569;"><?php echo htmlspecialchars($rule['time'] ?? ($rule['desc'] ?? 'Standard')); ?></td>
                                                <td style="padding: 8px 12px; font-weight: 700; color: #dc2626;"><?php echo htmlspecialchars($rule['fee'] ?? ''); ?></td>
                                                <td style="padding: 8px 12px; font-weight: 700; color: #2563eb;"><?php echo htmlspecialchars($fare_rules['date_change'][$idx]['fee'] ?? '₹ 2,500 + Diff'); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php elseif (!empty($flight['refundable'])): ?>
                                        <tr style="border-bottom: 1px solid #f1f5f9;">
                                            <td style="padding: 8px 12px; font-weight: 600; color: #475569;">2 hours to 24 hours</td>
                                            <td style="padding: 8px 12px; font-weight: 700; color: #dc2626;">₹ 3,500 per pax</td>
                                            <td style="padding: 8px 12px; font-weight: 700; color: #2563eb;">₹ 3,000 + Fare Diff</td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 8px 12px; font-weight: 600; color: #475569;">More than 24 hours</td>
                                            <td style="padding: 8px 12px; font-weight: 700; color: #dc2626;">₹ 3,000 per pax</td>
                                            <td style="padding: 8px 12px; font-weight: 700; color: #2563eb;">₹ 2,500 + Fare Diff</td>
                                        </tr>
                                    <?php else: ?>
                                        <tr style="border-bottom: 1px solid #f1f5f9;">
                                            <td style="padding: 8px 12px; font-weight: 600; color: #475569;">0 hours to departure</td>
                                            <td style="padding: 8px 12px; font-weight: 700; color: #dc2626;">Non-Refundable</td>
                                            <td style="padding: 8px 12px; font-weight: 700; color: #2563eb;">₹ 3,250 + Fare Diff</td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 8px 12px; font-weight: 600; color: #475569;">More than 24 hours</td>
                                            <td style="padding: 8px 12px; font-weight: 700; color: #dc2626;">Non-Refundable</td>
                                            <td style="padding: 8px 12px; font-weight: 700; color: #2563eb;">₹ 2,750 + Fare Diff</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                            <p style="font-size: 11px; color: #64748b; margin: 0; display: flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-circle-info" style="color: #2563eb;"></i> Convenience fee & addon service charges are non-refundable.
                            </p>
                        </div>
                        </div> <!-- Closes #flightBoxBody_onward -->
                    </div>
                <?php endif; ?>

                <?php if (!empty($return_flight) && empty($is_multicity)): ?>
                <!-- Return Flight Summary Card -->
                <?php
                $isReturnConnecting = !empty($return_flight['stops']) && (int)$return_flight['stops'] > 0;
                $retAircraft = !empty($return_flight['aircraft']) ? strtoupper(trim($return_flight['aircraft'])) : 'BOEING';
                $retClass = !empty($return_flight['cabin_class']) ? ucfirst(strtolower($return_flight['cabin_class'])) : $travelClassDisplay;
                $retCheckin = !empty($return_flight['checkin_baggage']) ? $return_flight['checkin_baggage'] : $checkinDisplay;
                $retCabin = !empty($return_flight['cabin_baggage']) ? $return_flight['cabin_baggage'] : $cabinDisplay;
                ?>
                <div class="flight-summary-main-card" style="background: #ffffff; border-radius: 14px; padding: 24px; margin-bottom: 24px; box-shadow: 0 4px 20px rgba(0,32,90,0.04); border: 1px solid #e2e8f0;">
                    <?php if ($isReturnConnecting): ?>
                        <?php $retSegData = buildConnectingFlightSegments($return_flight, $airportDb); ?>
                        <!-- Return 1+ Stop Connecting Flight View (Screenshot 2 Match) -->
                        <div class="flight-card-top-row connecting-top-row" style="display: flex; justify-content: space-between; align-items: flex-start; padding-bottom: 14px; border-bottom: 1px solid #edf2f7; flex-wrap: wrap; gap: 12px;">
                            <div>
                                <h3 style="margin: 0; font-size: 22px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 10px;">
                                    <i class="fa-solid fa-plane-arrival" style="color: #10b981; font-size: 18px;"></i>
                                    <span><?php echo htmlspecialchars($retSegData['from_info']['city']); ?></span>
                                    <i class="fa-solid fa-arrow-right" style="font-size: 15px; color: #10b981;"></i>
                                    <span><?php echo htmlspecialchars($retSegData['to_info']['city']); ?></span>
                                </h3>
                                <div style="font-size: 13px; color: #64748b; font-weight: 600; margin-top: 6px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                    <span><i class="fa-regular fa-calendar-days" style="color: #94a3b8; margin-right: 3px;"></i> <?php echo date('D, d M y', strtotime($return_flight['departure_date'])); ?></span>
                                    <span style="color: #cbd5e1;">&bull;</span>
                                    <span>Duration <?php echo htmlspecialchars($return_flight['duration'] ?? '05h 30m'); ?></span>
                                    <span style="color: #cbd5e1;">&bull;</span>
                                    <span style="color: #b45309; font-weight: 700;"><?php echo (int)$return_flight['stops'] . ' ' . ((int)$return_flight['stops'] > 1 ? 'Stops' : 'Stop'); ?></span>
                                </div>
                            </div>

                            <div class="flight-badges-group" style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                <a href="javascript:void(0);" onclick="scrollToFareOptions('return');" style="color: #0284c7; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; cursor: pointer;">
                                    <i class="fa-solid fa-circle-info"></i> Fare Rules
                                </a>
                                <?php if (!empty($return_flight['fare_type'])): ?>
                                    <span style="background: <?php echo (stripos($return_flight['fare_type'], 'flex') !== false || stripos($return_flight['fare_type'], 'super') !== false || stripos($return_flight['fare_type'], 'upfront') !== false) ? '#fef3c7' : '#f1f5f9'; ?>; color: <?php echo (stripos($return_flight['fare_type'], 'flex') !== false || stripos($return_flight['fare_type'], 'super') !== false || stripos($return_flight['fare_type'], 'upfront') !== false) ? '#b45309' : '#334155'; ?>; padding: 5px 12px; border-radius: 12px; font-weight: 800; font-size: 11.5px; border: 1px solid <?php echo (stripos($return_flight['fare_type'], 'flex') !== false || stripos($return_flight['fare_type'], 'super') !== false || stripos($return_flight['fare_type'], 'upfront') !== false) ? '#fcd34d' : '#e2e8f0'; ?>;">
                                        <i class="<?php echo (stripos($return_flight['fare_type'], 'upfront') !== false || stripos($return_flight['fare_type'], 'super') !== false) ? 'fa-solid fa-crown' : 'fa-solid fa-tag'; ?>" style="font-size: 10px; margin-right: 3px;"></i> <?php echo htmlspecialchars($return_flight['fare_type']); ?> Fare
                                    </span>
                                <?php endif; ?>
                                <?php if (!empty($return_flight['refundable'])): ?>
                                    <span style="border: 1.5px solid #16a34a; color: #16a34a; background: #f0fdf4; border-radius: 20px; padding: 4px 14px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 5px;">
                                        <i class="fa-solid fa-rotate-left"></i> Refundable
                                    </span>
                                <?php else: ?>
                                    <span style="border: 1.5px solid #ea580c; color: #ea580c; background: #fff7ed; border-radius: 20px; padding: 4px 14px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 5px;">
                                        <i class="fa-solid fa-ban"></i> Non-Refundable
                                    </span>
                                <?php endif; ?>
                                <!-- Maximize / Minimize Icon (Screenshot 3 Match) -->
                                <button type="button" id="btnToggle_return" onclick="toggleFlightBox('return')" title="Minimize" style="background: #f8fafc; border: 1.5px solid #cbd5e1; border-radius: 8px; width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; color: #334155; margin-left: 6px; transition: all 0.2s ease; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                                    <i id="iconToggle_return" class="fa-solid fa-chevron-up" style="font-size: 13px;"></i>
                                </button>
                            </div>
                        </div>

                        <div id="flightBoxBody_return">
                        <!-- Return Segment 1 (Origin -> Layover) -->
                        <div style="padding-top: 18px;">
                            <div class="seg-header-row" style="display: flex; justify-content: space-between; align-items: center; gap: 14px; flex-wrap: wrap;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <img src="<?php echo htmlspecialchars($return_flight['airline_logo']); ?>" alt="logo" style="height: 36px; width: 36px; object-fit: contain; border-radius: 6px; padding: 2px; background: #f8fafc; border: 1px solid #e2e8f0;" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($return_flight['airline_name']); ?>&background=0d3470&color=fff';">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <strong style="font-size: 16px; font-weight: 800; color: #0f172a;"><?php echo htmlspecialchars($return_flight['airline_name']); ?></strong>
                                        <span style="color: #94a3b8; font-weight: 400;">|</span>
                                        <span style="font-size: 14px; font-weight: 700; color: #475569;"><?php echo htmlspecialchars($retSegData['leg1_fn']); ?></span>
                                    </div>
                                </div>
                                <div class="seg-specs-box">
                                    <div>
                                        <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Aircraft</span>
                                        <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($retAircraft); ?></strong>
                                    </div>
                                    <div class="seg-specs-divider"></div>
                                    <div>
                                        <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Travel Class</span>
                                        <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($retClass); ?></strong>
                                    </div>
                                    <div class="seg-specs-divider"></div>
                                    <div>
                                        <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Check-In Baggage</span>
                                        <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($retCheckin); ?></strong>
                                    </div>
                                    <div class="seg-specs-divider"></div>
                                    <div>
                                        <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Cabin Baggage</span>
                                        <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($retCabin); ?></strong>
                                    </div>
                                </div>
                            </div>

                            <div class="flight-timing-sector-grid connecting-timing-grid" style="display: flex; justify-content: space-between; align-items: center; margin-top: 18px; padding: 0 4px;">
                                <div class="flight-sector-col dep-col" style="text-align: left; max-width: 38%;">
                                    <span class="sector-time" style="font-size: 26px; font-weight: 900; color: #0f172a; display: block; line-height: 1.1;"><?php echo htmlspecialchars($retSegData['leg1_dep']); ?></span>
                                    <span style="font-size: 13px; color: #475569; font-weight: 600; display: block; margin-top: 3px;"><?php echo date('D, d M y', strtotime($return_flight['departure_date'])); ?></span>
                                    <div class="sector-code" style="font-size: 14.5px; font-weight: 800; color: #0d3470; margin-top: 4px;">
                                        <?php echo htmlspecialchars($retSegData['from_info']['city']); ?> [<?php echo htmlspecialchars($retSegData['from_code']); ?>]
                                    </div>
                                    <div class="sector-airport" style="font-size: 12px; color: #64748b; font-weight: 500; margin-top: 1px;"><?php echo htmlspecialchars($retSegData['from_info']['name']); ?></div>
                                    <span class="sector-terminal" style="display: inline-block; font-size: 11px; font-weight: 700; color: #334155; margin-top: 4px;"><?php echo htmlspecialchars($retSegData['from_info']['terminal']); ?></span>
                                </div>

                                <div class="flight-sector-middle" style="text-align: center; flex: 1; margin: 0 20px;">
                                    <span class="sector-duration" style="font-size: 13px; color: #0f172a; font-weight: 800; display: block; margin-bottom: 6px;"><?php echo htmlspecialchars($retSegData['leg1_duration']); ?></span>
                                    <div class="sector-line" style="position: relative; display: flex; align-items: center; justify-content: center;">
                                        <div style="width: 100%; border-top: 2px dashed #10b981;"></div>
                                        <i class="fa-solid fa-plane sector-plane-icon" style="position: absolute; color: #10b981; font-size: 15px; transform: rotate(0deg); background: #ffffff; padding: 0 6px;"></i>
                                    </div>
                                </div>

                                <div class="flight-sector-col arr-col connecting-arr-col" style="text-align: right; max-width: 38%;">
                                    <span class="sector-time" style="font-size: 26px; font-weight: 900; color: #0f172a; display: block; line-height: 1.1;"><?php echo htmlspecialchars($retSegData['leg1_arr']); ?></span>
                                    <span style="font-size: 13px; color: #475569; font-weight: 600; display: block; margin-top: 3px;"><?php echo date('D, d M y', strtotime($return_flight['departure_date'])); ?></span>
                                    <div class="sector-code" style="font-size: 14.5px; font-weight: 800; color: #0d3470; margin-top: 4px;">
                                        <?php echo htmlspecialchars($retSegData['via_info']['city']); ?> [<?php echo htmlspecialchars($retSegData['via_code']); ?>]
                                    </div>
                                    <div class="sector-airport" style="font-size: 12px; color: #64748b; font-weight: 500; margin-top: 1px;"><?php echo htmlspecialchars($retSegData['via_info']['name']); ?></div>
                                </div>
                            </div>
                        </div>

                        <!-- Layover / Connecting Plane Banner -->
                        <div class="layover-plane-banner" style="background: linear-gradient(90deg, #ecfdf5 0%, #d1fae5 50%, #ecfdf5 100%); border: 1px solid #a7f3d0; color: #065f46; padding: 10px 18px; border-radius: 8px; font-size: 13px; font-weight: 700; text-align: center; margin: 20px 0; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.08);">
                            <i class="fa-solid fa-circle-info" style="font-size: 14px; color: #10b981;"></i>
                            <span>Change planes at <strong><?php echo htmlspecialchars($retSegData['via_info']['city']); ?> | <?php echo htmlspecialchars($retSegData['via_info']['city']); ?> | IN | India (<?php echo htmlspecialchars($retSegData['via_code']); ?>)</strong>, Connecting Time: <strong><?php echo htmlspecialchars($retSegData['layover_duration']); ?></strong></span>
                        </div>

                        <!-- Return Segment 2 (Layover -> Destination) -->
                        <div>
                            <div class="seg-header-row" style="display: flex; justify-content: space-between; align-items: center; gap: 14px; flex-wrap: wrap;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <img src="<?php echo htmlspecialchars($return_flight['airline_logo']); ?>" alt="logo" style="height: 36px; width: 36px; object-fit: contain; border-radius: 6px; padding: 2px; background: #f8fafc; border: 1px solid #e2e8f0;" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($return_flight['airline_name']); ?>&background=0d3470&color=fff';">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <strong style="font-size: 16px; font-weight: 800; color: #0f172a;"><?php echo htmlspecialchars($return_flight['airline_name']); ?></strong>
                                        <span style="color: #94a3b8; font-weight: 400;">|</span>
                                        <span style="font-size: 14px; font-weight: 700; color: #475569;"><?php echo htmlspecialchars($retSegData['leg2_fn']); ?></span>
                                    </div>
                                </div>
                                <div class="seg-specs-box">
                                    <div>
                                        <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Aircraft</span>
                                        <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($retAircraft); ?></strong>
                                    </div>
                                    <div class="seg-specs-divider"></div>
                                    <div>
                                        <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Travel Class</span>
                                        <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($retClass); ?></strong>
                                    </div>
                                    <div class="seg-specs-divider"></div>
                                    <div>
                                        <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Check-In Baggage</span>
                                        <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($retCheckin); ?></strong>
                                    </div>
                                    <div class="seg-specs-divider"></div>
                                    <div>
                                        <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Cabin Baggage</span>
                                        <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($retCabin); ?></strong>
                                    </div>
                                </div>
                            </div>

                            <div class="flight-timing-sector-grid connecting-timing-grid" style="display: flex; justify-content: space-between; align-items: center; margin-top: 18px; padding: 0 4px;">
                                <div class="flight-sector-col dep-col" style="text-align: left; max-width: 38%;">
                                    <span class="sector-time" style="font-size: 26px; font-weight: 900; color: #0f172a; display: block; line-height: 1.1;"><?php echo htmlspecialchars($retSegData['leg2_dep']); ?></span>
                                    <span style="font-size: 13px; color: #475569; font-weight: 600; display: block; margin-top: 3px;"><?php echo date('D, d M y', strtotime($return_flight['departure_date'])); ?></span>
                                    <div class="sector-code" style="font-size: 14.5px; font-weight: 800; color: #0d3470; margin-top: 4px;">
                                        <?php echo htmlspecialchars($retSegData['via_info']['city']); ?> [<?php echo htmlspecialchars($retSegData['via_code']); ?>]
                                    </div>
                                    <div class="sector-airport" style="font-size: 12px; color: #64748b; font-weight: 500; margin-top: 1px;"><?php echo htmlspecialchars($retSegData['via_info']['name']); ?></div>
                                </div>

                                <div class="flight-sector-middle" style="text-align: center; flex: 1; margin: 0 20px;">
                                    <span class="sector-duration" style="font-size: 13px; color: #0f172a; font-weight: 800; display: block; margin-bottom: 6px;"><?php echo htmlspecialchars($retSegData['leg2_duration']); ?></span>
                                    <div class="sector-line" style="position: relative; display: flex; align-items: center; justify-content: center;">
                                        <div style="width: 100%; border-top: 2px dashed #10b981;"></div>
                                        <i class="fa-solid fa-plane sector-plane-icon" style="position: absolute; color: #10b981; font-size: 15px; transform: rotate(0deg); background: #ffffff; padding: 0 6px;"></i>
                                    </div>
                                </div>

                                <div class="flight-sector-col arr-col connecting-arr-col" style="text-align: right; max-width: 38%;">
                                    <span class="sector-time" style="font-size: 26px; font-weight: 900; color: #0f172a; display: block; line-height: 1.1;"><?php echo htmlspecialchars($retSegData['leg2_arr']); ?></span>
                                    <span style="font-size: 13px; color: #475569; font-weight: 600; display: block; margin-top: 3px;"><?php echo date('D, d M y', strtotime($return_flight['departure_date'])); ?></span>
                                    <div class="sector-code" style="font-size: 14.5px; font-weight: 800; color: #0d3470; margin-top: 4px;">
                                        <?php echo htmlspecialchars($retSegData['to_info']['city']); ?> [<?php echo htmlspecialchars($retSegData['to_code']); ?>]
                                    </div>
                                    <div class="sector-airport" style="font-size: 12px; color: #64748b; font-weight: 500; margin-top: 1px;"><?php echo htmlspecialchars($retSegData['to_info']['name']); ?></div>
                                    <span class="sector-terminal" style="display: inline-block; font-size: 11px; font-weight: 700; color: #334155; margin-top: 4px;"><?php echo htmlspecialchars($retSegData['to_info']['terminal']); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Notice -->
                        <div style="margin-top: 20px; display: flex; align-items: center; justify-content: flex-start;">
                            <span style="background: #f0fdf4; color: #059669; border: 1px solid #a7f3d0; padding: 6px 14px; border-radius: 6px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-circle-info"></i> Meal, Seat are chargeable.
                            </span>
                        </div>
                    <?php else: ?>
                        <!-- Standard Return Non-Stop Flight View -->
                        <div class="flight-card-top-row nonstop-top-row" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f1f5f9; padding-bottom: 16px; margin-bottom: 18px;">
                            <div class="flight-airline-info" style="display: flex; align-items: center; gap: 14px;">
                                <img src="<?php echo htmlspecialchars($return_flight['airline_logo']); ?>" alt="logo" style="height: 38px; width: 38px; object-fit: contain; border-radius: 6px; padding: 2px; background: #f8fafc; border: 1px solid #e2e8f0;" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($return_flight['airline_name']); ?>&background=0d3470&color=fff';">
                                <div>
                                    <h3 style="margin: 0; font-size: 18px; font-weight: 800; color: #0d3470;">
                                        <i class="fa-solid fa-plane-arrival" style="color: #10b981; font-size: 16px;"></i> Return Flight: <?php echo htmlspecialchars($return_flight['airline_name']); ?> 
                                        <span style="font-size: 14px; font-weight: 600; color: #64748b;">(<?php echo htmlspecialchars($return_flight['flight_number']); ?>)</span>
                                    </h3>
                                    <span style="font-size: 12px; color: #64748b; font-weight: 500;">
                                        Aircraft: <?php echo htmlspecialchars($retAircraft); ?> | Cabin: <strong style="color: #0d3470;"><?php echo htmlspecialchars($retClass); ?></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="flight-badges-group" style="text-align: right; display: flex; align-items: center; justify-content: flex-end; gap: 10px; flex-wrap: wrap;">
                                <a href="javascript:void(0);" onclick="scrollToFareOptions('return');" style="color: #0284c7; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; cursor: pointer;">
                                    <i class="fa-solid fa-circle-info"></i> Fare Rules
                                </a>
                                <span style="background: #f0fdf4; color: #15803d; padding: 6px 14px; border-radius: 20px; font-weight: 700; font-size: 12px; display: inline-block;">
                                    <?php echo date('D, d M Y', strtotime($return_flight['departure_date'])); ?>
                                </span>
                                <?php if (!empty($return_flight['fare_type'])): ?>
                                    <span style="background: <?php echo (stripos($return_flight['fare_type'], 'flex') !== false || stripos($return_flight['fare_type'], 'super') !== false || stripos($return_flight['fare_type'], 'upfront') !== false) ? '#fef3c7' : '#f1f5f9'; ?>; color: <?php echo (stripos($return_flight['fare_type'], 'flex') !== false || stripos($return_flight['fare_type'], 'super') !== false || stripos($return_flight['fare_type'], 'upfront') !== false) ? '#b45309' : '#334155'; ?>; padding: 5px 12px; border-radius: 12px; font-weight: 800; font-size: 11px; margin-left: 6px; border: 1px solid <?php echo (stripos($return_flight['fare_type'], 'flex') !== false || stripos($return_flight['fare_type'], 'super') !== false || stripos($return_flight['fare_type'], 'upfront') !== false) ? '#fcd34d' : '#e2e8f0'; ?>;">
                                        <i class="<?php echo (stripos($return_flight['fare_type'], 'upfront') !== false || stripos($return_flight['fare_type'], 'super') !== false) ? 'fa-solid fa-crown' : 'fa-solid fa-tag'; ?>" style="font-size: 10px; margin-right: 2px;"></i> <?php echo htmlspecialchars($return_flight['fare_type']); ?> Fare
                                    </span>
                                <?php endif; ?>

                                <!-- Maximize / Minimize Icon (Screenshot 3 Match) -->
                                <button type="button" id="btnToggle_return" onclick="toggleFlightBox('return')" title="Minimize" style="background: #f8fafc; border: 1.5px solid #cbd5e1; border-radius: 8px; width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; color: #334155; margin-left: 6px; transition: all 0.2s ease; box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                                    <i id="iconToggle_return" class="fa-solid fa-chevron-up" style="font-size: 13px;"></i>
                                </button>
                            </div>
                        </div>

                        <div id="flightBoxBody_return">
                        <!-- Return Flight Timing & Sector Grid -->
                        <div class="flight-timing-sector-grid" style="display: flex; justify-content: space-between; align-items: center; background: #f8fafc; padding: 18px 22px; border-radius: 10px; border: 1px solid #edf2f7;">
                            <div class="flight-sector-col dep-col" style="text-align: left; max-width: 32%;">
                                <span class="sector-time" style="font-size: 26px; font-weight: 900; color: #0f172a; display: block; line-height: 1.1;"><?php echo htmlspecialchars($return_flight['departure_time']); ?></span>
                                <div class="sector-code" style="font-size: 16px; font-weight: 800; color: #0d3470; margin-top: 4px;"><?php echo htmlspecialchars($return_flight['from_code']); ?></div>
                                <div class="sector-airport" style="font-size: 12px; color: #475569; font-weight: 500; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;"><?php echo htmlspecialchars($return_flight['from_airport'] ?? 'Airport'); ?></div>
                                <span class="sector-terminal" style="display: inline-block; font-size: 11px; font-weight: 700; background: #e2e8f0; color: #334155; padding: 2px 8px; border-radius: 4px; margin-top: 4px;"><?php echo htmlspecialchars($return_flight['from_terminal'] ?? 'Terminal 1'); ?></span>
                            </div>

                            <div class="flight-sector-middle" style="text-align: center; flex: 1; margin: 0 20px;">
                                <span class="sector-duration" style="font-size: 12px; color: #64748b; font-weight: 700;"><?php echo htmlspecialchars($return_flight['duration'] ?? '2h 15m'); ?></span>
                                <div class="sector-line" style="height: 2px; background: #cbd5e1; margin: 8px 0; position: relative;">
                                    <i class="fa-solid fa-plane sector-plane-icon" style="position: absolute; top: -7px; left: 48%; color: #10b981; transform: rotate(180deg); font-size: 14px;"></i>
                                </div>
                                <span class="sector-stop-badge" style="font-size: 11px; color: #16a34a; font-weight: 800; background: #f0fdf4; padding: 3px 10px; border-radius: 12px; border: 1px solid #86efac;">
                                    Non-Stop Direct
                                </span>
                            </div>

                            <div class="flight-sector-col arr-col" style="text-align: right; max-width: 32%;">
                                <span class="sector-time" style="font-size: 26px; font-weight: 900; color: #0f172a; display: block; line-height: 1.1;"><?php echo htmlspecialchars($return_flight['arrival_time']); ?></span>
                                <div class="sector-code" style="font-size: 16px; font-weight: 800; color: #0d3470; margin-top: 4px;"><?php echo htmlspecialchars($return_flight['to_code']); ?></div>
                                <div class="sector-airport" style="font-size: 12px; color: #475569; font-weight: 500; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;"><?php echo htmlspecialchars($return_flight['to_airport'] ?? 'Airport'); ?></div>
                                <span class="sector-terminal" style="display: inline-block; font-size: 11px; font-weight: 700; background: #e2e8f0; color: #334155; padding: 2px 8px; border-radius: 4px; margin-top: 4px;"><?php echo htmlspecialchars($return_flight['to_terminal'] ?? 'Terminal 2'); ?></span>
                            </div>
                        </div>

                        <!-- Return Flight 4-Column Specs Strip -->
                        <div class="flight-specs-strip" style="margin-top: 16px;">
                            <div class="spec-col">
                                <div class="spec-col-title">Aircraft</div>
                                <div class="spec-col-value"><?php echo htmlspecialchars($retAircraft); ?></div>
                            </div>
                            <div class="spec-divider"></div>
                            <div class="spec-col">
                                <div class="spec-col-title">Travel Class</div>
                                <div class="spec-col-value"><?php echo htmlspecialchars($retClass); ?></div>
                            </div>
                            <div class="spec-divider"></div>
                            <div class="spec-col" style="flex: 1.2;">
                                <div class="spec-col-title">Check-In Baggage</div>
                                <div class="spec-col-value"><?php echo htmlspecialchars($retCheckin); ?></div>
                            </div>
                            <div class="spec-divider"></div>
                            <div class="spec-col">
                                <div class="spec-col-title">Cabin Baggage</div>
                                <div class="spec-col-value"><?php echo htmlspecialchars($retCabin); ?></div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Cancellation & Date Change Policy for Return Flight (Per Pax) -->
                    <div id="returnCancellationPolicyTable" class="cancellation-policy-box" style="background: #f8fafc; padding: 16px 20px; border-radius: 8px; border: 1px solid #edf2f7; margin-top: 18px;">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                            <h4 style="font-size: 13.5px; font-weight: 800; color: #0d3470; margin: 0; display: flex; align-items: center; gap: 8px;">
                                <i class="fa-solid fa-file-contract" style="color: #2563eb;"></i> Cancellation & Date Change Policy (Per Pax)
                            </h4>
                            <?php if (!empty($return_flight['refundable'])): ?>
                                <span style="font-size: 11px; font-weight: 700; color: #16a34a; background: #f0fdf4; border: 1px solid #bbf7d0; padding: 2px 8px; border-radius: 4px;">
                                    Refundable
                                </span>
                            <?php else: ?>
                                <span style="font-size: 11px; font-weight: 700; color: #c2410c; background: #fff7ed; border: 1px solid #fed7aa; padding: 2px 8px; border-radius: 4px;">
                                    Non-Refundable
                                </span>
                            <?php endif; ?>
                        </div>
                        <table style="width: 100%; border-collapse: collapse; font-size: 12px; margin-bottom: 10px; background: #ffffff; border-radius: 6px; overflow: hidden; border: 1px solid #e2e8f0;">
                            <thead>
                                <tr style="background: #f1f5f9; color: #334155; text-align: left; border-bottom: 1px solid #e2e8f0;">
                                    <th style="padding: 8px 12px; font-weight: 700;">Timeframe Before Departure</th>
                                    <th style="padding: 8px 12px; font-weight: 700;">Cancellation Charge</th>
                                    <th style="padding: 8px 12px; font-weight: 700;">Date Change Charge</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $retRules = !empty($return_fare_rules['cancellation']) ? $return_fare_rules : (!empty($fare_rules['cancellation']) ? $fare_rules : null);
                                ?>
                                <?php if (!empty($retRules['cancellation'])): ?>
                                    <?php foreach ($retRules['cancellation'] as $idx => $rule): ?>
                                        <tr style="border-bottom: 1px solid #f1f5f9;">
                                            <td style="padding: 8px 12px; font-weight: 600; color: #475569;"><?php echo htmlspecialchars($rule['time']); ?></td>
                                            <td style="padding: 8px 12px; font-weight: 700; color: #dc2626;"><?php echo htmlspecialchars($rule['fee']); ?></td>
                                            <td style="padding: 8px 12px; font-weight: 700; color: #2563eb;"><?php echo htmlspecialchars($retRules['date_change'][$idx]['fee'] ?? '₹ 2,500 + Diff'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr style="border-bottom: 1px solid #f1f5f9;">
                                        <td style="padding: 8px 12px; font-weight: 600; color: #475569;">2 hours to 24 hours</td>
                                        <td style="padding: 8px 12px; font-weight: 700; color: #dc2626;">₹ 3,500 per pax</td>
                                        <td style="padding: 8px 12px; font-weight: 700; color: #2563eb;">₹ 3,000 + Fare Diff</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 8px 12px; font-weight: 600; color: #475569;">More than 24 hours</td>
                                        <td style="padding: 8px 12px; font-weight: 700; color: #dc2626;">₹ 3,000 per pax</td>
                                        <td style="padding: 8px 12px; font-weight: 700; color: #2563eb;">₹ 2,500 + Fare Diff</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <p style="font-size: 11px; color: #64748b; margin: 0; display: flex; align-items: center; gap: 6px;">
                            <i class="fa-solid fa-circle-info" style="color: #2563eb;"></i> Convenience fee & addon service charges are non-refundable.
                        </p>
                    </div>
                    </div> <!-- Closes #flightBoxBody_return -->
                </div>
                <?php endif; ?>

                <!-- Form Section (Points to Step 3: Add-on Services) -->
                <form id="bookingForm" action="<?php echo site_url('flight/addons'); ?>" method="POST">
                    
                    <input type="hidden" name="tui" value="<?php echo htmlspecialchars($flight['tui'] ?? $url_meta['tui'] ?? ''); ?>">
                    <input type="hidden" name="flight_number" value="<?php echo htmlspecialchars($flight['flight_number']); ?>">
                    <input type="hidden" name="airline_name" value="<?php echo htmlspecialchars($flight['airline_name']); ?>">
                    <input type="hidden" name="origin" value="<?php echo htmlspecialchars($flight['from_code']); ?>">
                    <input type="hidden" name="destination" value="<?php echo htmlspecialchars($flight['to_code']); ?>">
                    <input type="hidden" name="departure_date" value="<?php echo htmlspecialchars($flight['departure_date']); ?>">
                    <input type="hidden" name="departure_time" value="<?php echo htmlspecialchars($flight['departure_time']); ?>">
                    <input type="hidden" name="arrival_time" value="<?php echo htmlspecialchars($flight['arrival_time'] ?? ''); ?>">
                    <input type="hidden" name="duration" value="<?php echo htmlspecialchars($flight['duration'] ?? ''); ?>">
                    <input type="hidden" name="stops" value="<?php echo htmlspecialchars($flight['stops'] ?? 0); ?>">
                    <input type="hidden" name="via" value="<?php echo htmlspecialchars($flight['via'] ?? ''); ?>">

                    <?php if ($isOnwardConnecting && !empty($segData)): ?>
                    <input type="hidden" name="leg1_flight_number" value="<?php echo htmlspecialchars($segData['leg1_fn']); ?>">
                    <input type="hidden" name="leg1_origin" value="<?php echo htmlspecialchars($segData['from_code']); ?>">
                    <input type="hidden" name="leg1_destination" value="<?php echo htmlspecialchars($segData['via_code']); ?>">
                    <input type="hidden" name="leg1_dep_time" value="<?php echo htmlspecialchars($segData['leg1_dep']); ?>">
                    <input type="hidden" name="leg1_arr_time" value="<?php echo htmlspecialchars($segData['leg1_arr']); ?>">
                    <input type="hidden" name="leg1_duration" value="<?php echo htmlspecialchars($segData['leg1_duration']); ?>">

                    <input type="hidden" name="leg2_flight_number" value="<?php echo htmlspecialchars($segData['leg2_fn']); ?>">
                    <input type="hidden" name="leg2_origin" value="<?php echo htmlspecialchars($segData['via_code']); ?>">
                    <input type="hidden" name="leg2_destination" value="<?php echo htmlspecialchars($segData['to_code']); ?>">
                    <input type="hidden" name="leg2_dep_time" value="<?php echo htmlspecialchars($segData['leg2_dep']); ?>">
                    <input type="hidden" name="leg2_arr_time" value="<?php echo htmlspecialchars($segData['leg2_arr']); ?>">
                    <input type="hidden" name="leg2_duration" value="<?php echo htmlspecialchars($segData['leg2_duration']); ?>">
                    <?php endif; ?>

                    <input type="hidden" name="net_amount" value="<?php echo htmlspecialchars($fBaseFare); ?>">
                    <input type="hidden" name="base_fare" id="form_base_fare" value="<?php echo htmlspecialchars($fBaseFare); ?>">
                    <input type="hidden" name="taxes" value="<?php echo htmlspecialchars($fTaxes); ?>">
                    <input type="hidden" name="total_amount" id="form_total_amount" value="<?php echo htmlspecialchars($initialGrandTotal); ?>">
                    
                    <!-- More Fare Options Fields -->
                    <input type="hidden" name="fare_tier" id="form_fare_tier" value="Value">
                    <input type="hidden" name="fare_tier_price_delta" id="form_fare_tier_price_delta" value="0">
                    <input type="hidden" name="onward_fare_tier" id="form_onward_fare_tier" value="Value">
                    <input type="hidden" name="onward_fare_tier_price_delta" id="form_onward_fare_tier_price_delta" value="0">
                    <input type="hidden" name="return_fare_tier" id="form_return_fare_tier" value="Value">
                    <input type="hidden" name="return_fare_tier_price_delta" id="form_return_fare_tier_price_delta" value="0">
                    
                    <!-- Safety & Flexibility Fields -->
                    <input type="hidden" name="safety_cancellation_type" id="form_safety_cancellation_type" value="">
                    <input type="hidden" name="safety_cancellation_amount" id="form_safety_cancellation_amount" value="0">
                    <input type="hidden" name="travel_insurance_selected" id="form_travel_insurance_selected" value="0">
                    <input type="hidden" name="insurance_amount" id="form_insurance_amount" value="0">
                    <input type="hidden" name="discount_amount" id="form_discount_amount" value="0">
                    <input type="hidden" name="promo_discount" id="form_promo_discount" value="0">
                    <input type="hidden" name="promo_code" id="form_promo_code" value="ATFLY">
                    <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id" value="">
                    <input type="hidden" name="is_multicity" value="<?php echo !empty($is_multicity) ? '1' : '0'; ?>">
                    <?php if (!empty($is_multicity) && !empty($multi_flights)): ?>
                    <input type="hidden" name="multi_trips_json" value="<?php echo htmlspecialchars(json_encode($multi_flights)); ?>">
                    <input type="hidden" name="multi_flights_json" value="<?php echo htmlspecialchars(json_encode($multi_flights)); ?>">
                    <?php endif; ?>
                    <input type="hidden" name="is_roundtrip" value="<?php echo !empty($is_roundtrip) ? '1' : '0'; ?>">
                    <input type="hidden" name="fare_type" value="<?php echo htmlspecialchars($flight['fare_type'] ?? 'Retail'); ?>">
                    <input type="hidden" name="onward_fare_type" value="<?php echo htmlspecialchars($flight['fare_type'] ?? 'Retail'); ?>">
                    <input type="hidden" name="refundable" value="<?php echo !empty($flight['refundable']) ? '1' : '0'; ?>">
                    <input type="hidden" name="is_refundable" value="<?php echo !empty($flight['refundable']) ? '1' : '0'; ?>">
                    <input type="hidden" name="fare_class" value="<?php echo htmlspecialchars($flight['fare_class'] ?? ''); ?>">
                    <input type="hidden" name="fbc" value="<?php echo htmlspecialchars($flight['fbc'] ?? ''); ?>">

                    <?php if (!empty($return_flight)): ?>
                    <input type="hidden" name="return_fare_type" value="<?php echo htmlspecialchars($return_flight['fare_type'] ?? 'Retail'); ?>">
                    <input type="hidden" name="return_refundable" value="<?php echo !empty($return_flight['refundable']) ? '1' : '0'; ?>">
                    <input type="hidden" name="return_flight_number" value="<?php echo htmlspecialchars($return_flight['flight_number']); ?>">
                    <input type="hidden" name="return_airline_name" value="<?php echo htmlspecialchars($return_flight['airline_name']); ?>">
                    <input type="hidden" name="return_origin" value="<?php echo htmlspecialchars($return_flight['from_code']); ?>">
                    <input type="hidden" name="return_destination" value="<?php echo htmlspecialchars($return_flight['to_code']); ?>">
                    <input type="hidden" name="return_departure_date" value="<?php echo htmlspecialchars($return_flight['departure_date']); ?>">
                    <input type="hidden" name="return_departure_time" value="<?php echo htmlspecialchars($return_flight['departure_time']); ?>">
                    <input type="hidden" name="return_arrival_time" value="<?php echo htmlspecialchars($return_flight['arrival_time']); ?>">
                    <input type="hidden" name="return_duration" value="<?php echo htmlspecialchars($return_flight['duration']); ?>">
                    <input type="hidden" name="return_stops" value="<?php echo htmlspecialchars($return_flight['stops'] ?? 0); ?>">
                    <input type="hidden" name="return_via" value="<?php echo htmlspecialchars($return_flight['via'] ?? ''); ?>">

                    <?php if (!empty($return_flight['stops']) && (int)$return_flight['stops'] > 0 && !empty($retSegData)): ?>
                    <input type="hidden" name="ret_leg1_flight_number" value="<?php echo htmlspecialchars($retSegData['leg1_fn']); ?>">
                    <input type="hidden" name="ret_leg1_origin" value="<?php echo htmlspecialchars($retSegData['from_code']); ?>">
                    <input type="hidden" name="ret_leg1_destination" value="<?php echo htmlspecialchars($retSegData['via_code']); ?>">
                    <input type="hidden" name="ret_leg1_dep_time" value="<?php echo htmlspecialchars($retSegData['leg1_dep']); ?>">
                    <input type="hidden" name="ret_leg1_arr_time" value="<?php echo htmlspecialchars($retSegData['leg1_arr']); ?>">
                    <input type="hidden" name="ret_leg1_duration" value="<?php echo htmlspecialchars($retSegData['leg1_duration']); ?>">

                    <input type="hidden" name="ret_leg2_flight_number" value="<?php echo htmlspecialchars($retSegData['leg2_fn']); ?>">
                    <input type="hidden" name="ret_leg2_origin" value="<?php echo htmlspecialchars($retSegData['via_code']); ?>">
                    <input type="hidden" name="ret_leg2_destination" value="<?php echo htmlspecialchars($retSegData['to_code']); ?>">
                    <input type="hidden" name="ret_leg2_dep_time" value="<?php echo htmlspecialchars($retSegData['leg2_dep']); ?>">
                    <input type="hidden" name="ret_leg2_arr_time" value="<?php echo htmlspecialchars($retSegData['leg2_arr']); ?>">
                    <input type="hidden" name="ret_leg2_duration" value="<?php echo htmlspecialchars($retSegData['leg2_duration']); ?>">
                    <?php endif; ?>
                    <?php endif; ?>

                    <input type="hidden" name="ssr_baggage_code" id="ssr_baggage_code" value="">
                    <input type="hidden" name="ssr_baggage_amount" id="ssr_baggage_amount" value="0">
                    <input type="hidden" name="ssr_baggage_desc" id="ssr_baggage_desc" value="">
                    <input type="hidden" name="ssr_meal_code" id="ssr_meal_code" value="">
                    <input type="hidden" name="ssr_meal_amount" id="ssr_meal_amount" value="0">
                    <input type="hidden" name="ssr_meal_desc" id="ssr_meal_desc" value="">

                    <input type="hidden" name="adults" value="<?php echo htmlspecialchars($search_query['adults'] ?? 1); ?>">
                    <input type="hidden" name="children" value="<?php echo htmlspecialchars($search_query['children'] ?? 0); ?>">
                    <input type="hidden" name="infants" value="<?php echo htmlspecialchars($search_query['infants'] ?? 0); ?>">
                    <input type="hidden" name="cabin_class" value="<?php echo htmlspecialchars($search_query['cabin_class'] ?? 'Economy'); ?>">

                    <!-- 1. More Fare Options for Additional Benefits (Screenshot 2) -->
                    <div id="moreFareOptionsSection" style="background: #ffffff; border-radius: 14px; padding: 24px; margin-bottom: 24px; box-shadow: 0 4px 20px rgba(0,32,90,0.04); border: 1px solid #e2e8f0; scroll-margin-top: 85px;">
                        <h3 style="font-size: 18px; font-weight: 800; color: #0f172a; margin: 0 0 16px 0;">
                            More Fare Options for Additional Benefits
                        </h3>

                        <!-- Route Sector Tabs -->
                        <div class="fare-route-tabs-nav" style="display: flex; gap: 12px; margin-bottom: 16px; flex-wrap: wrap;">
                            <?php if (!empty($is_multicity) && !empty($multi_flights)): ?>
                                <?php foreach ($multi_flights as $mfIdx => $mfTab): 
                                    $isTabActive = ($mfIdx === 0);
                                    $tabDate = !empty($mfTab['raw_date']) ? $mfTab['raw_date'] : (!empty($mfTab['departure_date']) ? $mfTab['departure_date'] : date('Y-m-d'));
                                ?>
                                <div id="fareTab_mc_<?php echo $mfIdx; ?>" class="fare-route-tab <?php echo $isTabActive ? 'active' : ''; ?>" onclick="switchFareRouteSector('mc_<?php echo $mfIdx; ?>');" style="padding: 10px 18px; border-radius: 8px; border: <?php echo $isTabActive ? '1.5px solid #0284c7' : '1px solid #e2e8f0'; ?>; background: <?php echo $isTabActive ? '#f0f9ff' : '#f8fafc'; ?>; cursor: pointer; display: flex; flex-direction: column; transition: all 0.2s ease;">
                                    <div class="tab-title" style="font-size: 13.5px; font-weight: 800; color: <?php echo $isTabActive ? '#0369a1' : '#334155'; ?>; display: flex; align-items: center; gap: 6px;">
                                        <span><?php echo htmlspecialchars($mfTab['from_code']); ?></span>
                                        <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
                                        <span><?php echo htmlspecialchars($mfTab['to_code']); ?></span>
                                    </div>
                                    <div style="font-size: 11.5px; color: #64748b; font-weight: 600; margin-top: 2px;">
                                        <?php echo date('D, d M y', strtotime($tabDate)); ?> &bull; <?php echo (int)($mfTab['stops'] ?? 0) > 0 ? ((int)$mfTab['stops'] . ' stop') : 'Non Stop'; ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div id="fareTab_onward" class="fare-route-tab active" onclick="switchFareRouteSector('onward');" style="padding: 10px 18px; border-radius: 8px; border: 1.5px solid #0284c7; background: #f0f9ff; cursor: pointer; display: flex; flex-direction: column; transition: all 0.2s ease;">
                                    <div class="tab-title" style="font-size: 13.5px; font-weight: 800; color: #0369a1; display: flex; align-items: center; gap: 6px;">
                                        <span><?php echo htmlspecialchars($flight['from_code']); ?></span>
                                        <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
                                        <span><?php echo htmlspecialchars($flight['to_code']); ?></span>
                                    </div>
                                    <div style="font-size: 11.5px; color: #64748b; font-weight: 600; margin-top: 2px;">
                                        <?php echo date('D, d M y', strtotime($flight['departure_date'])); ?> &bull; <?php echo (int)($flight['stops'] ?? 0) > 0 ? ((int)$flight['stops'] . ' stop') : 'Non Stop'; ?>
                                    </div>
                                </div>

                                <?php if (!empty($return_flight)): ?>
                                <div id="fareTab_return" class="fare-route-tab" onclick="switchFareRouteSector('return');" style="padding: 10px 18px; border-radius: 8px; border: 1px solid #e2e8f0; background: #f8fafc; cursor: pointer; display: flex; flex-direction: column; transition: all 0.2s ease;">
                                    <div class="tab-title" style="font-size: 13.5px; font-weight: 800; color: #334155; display: flex; align-items: center; gap: 6px;">
                                        <span><?php echo htmlspecialchars($return_flight['from_code']); ?></span>
                                        <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
                                        <span><?php echo htmlspecialchars($return_flight['to_code']); ?></span>
                                    </div>
                                    <div style="font-size: 11.5px; color: #64748b; font-weight: 600; margin-top: 2px;">
                                        <?php echo date('D, d M y', strtotime($return_flight['departure_date'])); ?> &bull; <?php echo (int)($return_flight['stops'] ?? 0) > 0 ? ((int)$return_flight['stops'] . ' stop') : 'Non Stop'; ?>
                                    </div>
                                </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>

                        <?php 
                        $viewPaxCount = max(1, (int)($total_travelers_review ?? 1));
                        $scaleViewSiblings = function($siblings) use ($viewPaxCount) {
                            if ($viewPaxCount <= 1 || empty($siblings) || !is_array($siblings)) {
                                return $siblings;
                            }
                            $scaled = array();
                            foreach ($siblings as $sib) {
                                if (!is_array($sib)) continue;
                                foreach (array('Price', 'price', 'GrossFare', 'gross_fare', 'NetFare', 'net_fare', 'base_fare', 'taxes') as $fk) {
                                    if (isset($sib[$fk]) && is_numeric($sib[$fk]) && (float)$sib[$fk] > 0) {
                                        $sib[$fk] = round((float)$sib[$fk] / $viewPaxCount);
                                    }
                                }
                                $scaled[] = $sib;
                            }
                            return $scaled;
                        };
                        $onwardTiers = !empty($onward_fare_tiers) ? $onward_fare_tiers : array();
                        if (empty($onwardTiers) && isset($this->benzyflightapi)) {
                            $onwardTotalVal = !empty($flight['onward_gross']) ? (float)$flight['onward_gross'] : (!empty($return_flight) ? max(0, $reviewPrice - (float)($return_flight['price'] ?? 0)) : $reviewPrice);
                            if ($onwardTotalVal <= 0 && !empty($price)) $onwardTotalVal = (float)$price;
                            $onwardPerPaxVal = round($onwardTotalVal / $viewPaxCount);
                            $onwardTotalBase = !empty($flight['onward_base_fare']) ? (float)$flight['onward_base_fare'] : round($onwardTotalVal * 0.788);
                            $onwardBaseVal   = round($onwardTotalBase / $viewPaxCount);
                            $onwardTaxVal    = max(0, $onwardPerPaxVal - $onwardBaseVal);
                            $onwardTiers = $this->benzyflightapi->getDynamicFareTiers($flight['airline_code'] ?? '6E', $onwardBaseVal, $onwardTaxVal, $fare_rules ?? array(), $flight['inclusions'] ?? array(), $ssr ?? array(), $scaleViewSiblings($onward_sibling_fares ?? array()));
                        }
                        $returnTiers = !empty($return_fare_tiers) ? $return_fare_tiers : array();
                        if (empty($returnTiers) && !empty($return_flight) && isset($this->benzyflightapi)) {
                            $retTotalVal   = (!empty($flight['return_trip']) && (!empty($flight['return_trip']['gross']) || !empty($flight['return_trip']['gross_fare']))) ? (float)($flight['return_trip']['gross'] ?? $flight['return_trip']['gross_fare']) : (float)$retReviewPrice;
                            $retPerPaxVal  = round($retTotalVal / $viewPaxCount);
                            $retTotalBase  = (!empty($flight['return_trip']) && !empty($flight['return_trip']['base_fare'])) ? (float)$flight['return_trip']['base_fare'] : round($retTotalVal * 0.788);
                            $retBaseVal    = round($retTotalBase / $viewPaxCount);
                            $retTaxVal     = max(0, $retPerPaxVal - $retBaseVal);
                            $returnTiers = $this->benzyflightapi->getDynamicFareTiers($return_flight['airline_code'] ?? '6E', $retBaseVal, $retTaxVal, $fare_rules ?? array(), array(), $ssr ?? array(), $scaleViewSiblings($return_sibling_fares ?? array()));
                        }
                        ?>

                        <!-- ONWARD SECTOR CONTAINER -->
                        <div id="sectorContainer_onward" style="display: block;">
                            <!-- Economy Starting Pill -->
                            <div style="margin-bottom: 14px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                <span style="background: #e0f2fe; color: #0369a1; padding: 6px 14px; border-radius: 6px; font-weight: 800; font-size: 13px; display: inline-flex; align-items: center; gap: 6px;">
                                    Economy <span style="font-weight: 500; color: #475569;">Starting at ₹ <?php echo number_format($onwardTiers['Value']['price_per_pax'] ?? ($fBaseFare + $fTaxes)); ?></span>
                                </span>
                                <?php if (count($onwardTiers) <= 1): ?>
                                    <span style="color: #0284c7; font-weight: 700; font-size: 12.5px; display: inline-flex; align-items: center; gap: 6px;">
                                        <i class="fa-solid fa-circle-check"></i> Standard Retail fare is available for this sector
                                    </span>
                                <?php else: ?>
                                    <span style="color: #16a34a; font-weight: 700; font-size: 12.5px; display: inline-flex; align-items: center; gap: 6px;">
                                        <i class="fa-solid fa-sparkles"></i> <?php echo count($onwardTiers); ?> Fare Families available
                                    </span>
                                <?php endif; ?>
                            </div>

                            <!-- Mobile Horizontal Swipe Hint -->
                            <div class="fare-scroll-hint" style="display: none; align-items: center; gap: 6px; font-size: 12px; font-weight: 600; color: #0284c7; margin-bottom: 12px;">
                                <i class="fa-solid fa-arrows-left-right"></i> Scroll sideways to explore all fare options
                            </div>

                            <!-- 3 Comparison Cards Track (Onward) -->
                            <div class="fare-tiers-cards-track" style="display: grid; grid-template-columns: <?php echo count($onwardTiers) === 1 ? 'minmax(300px, 420px)' : 'repeat(auto-fit, minmax(220px, 1fr))'; ?>; gap: 16px;">
                                <?php foreach ($onwardTiers as $tKey => $tier): 
                                    $isDefaultSelected = ($tKey === 'Value');
                                ?>
                                <div id="fareTierCard_onward_<?php echo $tKey; ?>" class="fare-tier-card" style="border: <?php echo $isDefaultSelected ? '2px solid #0284c7' : '1px solid #e2e8f0'; ?>; border-radius: 12px; background: #ffffff; position: relative; display: flex; flex-direction: column; justify-content: space-between; padding: 20px; <?php echo $isDefaultSelected ? 'box-shadow: 0 4px 15px rgba(2,132,199,0.08);' : ''; ?> transition: all 0.2s ease;">
                                    <?php if (!empty($tier['badge'])): ?>
                                    <div style="position: absolute; top: -12px; right: 14px; background: <?php echo htmlspecialchars($tier['badge_color'] ?? '#16a34a'); ?>; color: #ffffff; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 20px; box-shadow: 0 2px 6px rgba(0,0,0,0.12);">
                                        <?php if ($tKey === 'Flex'): ?><i class="fa-solid fa-crown" style="font-size: 10px;"></i> <?php endif; ?>
                                        <?php echo htmlspecialchars($tier['badge']); ?>
                                    </div>
                                    <?php endif; ?>
                                    <div>
                                        <div style="font-size: 16px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">
                                            <?php echo htmlspecialchars($tier['name']); ?>
                                            <?php if (!empty($tier['sub_name']) && $tier['sub_name'] !== $tier['name']): ?>
                                                <span style="font-size: 12px; font-weight: 600; color: #64748b;">(<?php echo htmlspecialchars($tier['sub_name']); ?>)</span>
                                            <?php endif; ?>
                                        </div>
                                        <div style="font-size: 20px; font-weight: 900; color: #0f172a; margin-bottom: 16px;">
                                            ₹ <?php echo number_format($tier['price_per_pax']); ?> <span style="font-size: 12px; font-weight: 500; color: #64748b;">per person</span>
                                        </div>

                                        <div style="border-top: 1px solid #f1f5f9; padding-top: 14px; margin-bottom: 12px;">
                                            <div style="font-size: 12px; font-weight: 800; color: #0369a1; display: flex; align-items: center; gap: 6px; margin-bottom: 6px;">
                                                <i class="fa-solid fa-suitcase"></i> Baggage
                                            </div>
                                            <div style="font-size: 12px; color: #475569; line-height: 1.5;">Checked Baggage : <strong style="<?php echo ($tKey === 'Flex') ? 'color:#16a34a;' : ''; ?>"><?php echo htmlspecialchars($tier['checked_baggage']); ?></strong></div>
                                            <div style="font-size: 12px; color: #475569; line-height: 1.5;">Carry-on Baggage : <strong><?php echo htmlspecialchars($tier['cabin_baggage']); ?></strong></div>
                                        </div>

                                        <div style="border-top: 1px solid #f1f5f9; padding-top: 12px; margin-bottom: 12px;">
                                            <div style="font-size: 12px; font-weight: 800; color: #0369a1; display: flex; align-items: center; gap: 6px; margin-bottom: 6px;">
                                                <i class="fa-solid fa-rotate-left"></i> Flexibility
                                            </div>
                                            <div style="font-size: 12px; color: #475569; line-height: 1.5;"><?php echo htmlspecialchars($tier['cancellation_text']); ?></div>
                                            <div style="font-size: 12px; color: #475569; line-height: 1.5;"><?php echo htmlspecialchars($tier['change_text']); ?></div>
                                        </div>

                                        <div style="border-top: 1px solid #f1f5f9; padding-top: 12px; margin-bottom: 16px;">
                                            <div style="font-size: 12px; font-weight: 800; color: #0369a1; display: flex; align-items: center; gap: 6px; margin-bottom: 6px;">
                                                <i class="fa-solid fa-utensils"></i> Seat & meal
                                            </div>
                                            <div style="font-size: 12px; color: <?php echo ($tKey !== 'Value') ? '#16a34a; font-weight: 700;' : '#475569;'; ?> line-height: 1.5;"><?php echo htmlspecialchars($tier['seat_text']); ?></div>
                                            <div style="font-size: 12px; color: <?php echo !empty($tier['meal_highlight']) ? '#16a34a; font-weight: 700;' : '#475569;'; ?> line-height: 1.5;"><?php echo htmlspecialchars($tier['meal_text']); ?></div>
                                            <?php if (!empty($tier['priority_text'])): ?>
                                            <div style="font-size: 12px; color: #16a34a; font-weight: 700; line-height: 1.5; margin-top: 4px;">
                                                <i class="fa-solid fa-bolt"></i> <?php echo htmlspecialchars($tier['priority_text']); ?>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <button type="button" class="tier-select-btn" onclick="selectFareTier('onward', '<?php echo $tKey; ?>', <?php echo (float)$tier['delta']; ?>, this)" style="width: 100%; padding: 10px; border-radius: 8px; font-weight: 800; font-size: 13.5px; cursor: pointer; transition: all 0.2s ease; background: <?php echo $isDefaultSelected ? '#0284c7' : '#ffffff'; ?>; color: <?php echo $isDefaultSelected ? '#ffffff' : '#0f172a'; ?>; border: <?php echo $isDefaultSelected ? 'none' : '1.5px solid #cbd5e1'; ?>;">
                                        <?php echo $isDefaultSelected ? 'Selected' : 'Select'; ?>
                                    </button>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <?php if (!empty($return_flight)): ?>
                        <!-- RETURN SECTOR CONTAINER -->
                        <div id="sectorContainer_return" style="display: none;">
                            <!-- Economy Starting Pill (Return) -->
                            <div style="margin-bottom: 14px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                                <span style="background: #e0f2fe; color: #0369a1; padding: 6px 14px; border-radius: 6px; font-weight: 800; font-size: 13px; display: inline-flex; align-items: center; gap: 6px;">
                                    Economy <span style="font-weight: 500; color: #475569;">Starting at ₹ <?php echo number_format($returnTiers['Value']['price_per_pax'] ?? $retReviewPrice); ?></span>
                                </span>
                                <?php if (count($returnTiers) <= 1): ?>
                                    <span style="color: #0284c7; font-weight: 700; font-size: 12.5px; display: inline-flex; align-items: center; gap: 6px;">
                                        <i class="fa-solid fa-circle-check"></i> Standard Retail fare is available for this sector
                                    </span>
                                <?php else: ?>
                                    <span style="color: #16a34a; font-weight: 700; font-size: 12.5px; display: inline-flex; align-items: center; gap: 6px;">
                                        <i class="fa-solid fa-sparkles"></i> <?php echo count($returnTiers); ?> Fare Families available
                                    </span>
                                <?php endif; ?>
                            </div>

                            <!-- Mobile Horizontal Swipe Hint -->
                            <div class="fare-scroll-hint" style="display: none; align-items: center; gap: 6px; font-size: 12px; font-weight: 600; color: #0284c7; margin-bottom: 12px;">
                                <i class="fa-solid fa-arrows-left-right"></i> Scroll sideways to explore all fare options
                            </div>

                            <!-- 3 Comparison Cards Track (Return) -->
                            <div class="fare-tiers-cards-track" style="display: grid; grid-template-columns: <?php echo count($returnTiers) === 1 ? 'minmax(300px, 420px)' : 'repeat(auto-fit, minmax(220px, 1fr))'; ?>; gap: 16px;">
                                <?php foreach ($returnTiers as $tKey => $tier): 
                                    $isDefaultSelected = ($tKey === 'Value');
                                ?>
                                <div id="fareTierCard_return_<?php echo $tKey; ?>" class="fare-tier-card" style="border: <?php echo $isDefaultSelected ? '2px solid #0284c7' : '1px solid #e2e8f0'; ?>; border-radius: 12px; background: #ffffff; position: relative; display: flex; flex-direction: column; justify-content: space-between; padding: 20px; <?php echo $isDefaultSelected ? 'box-shadow: 0 4px 15px rgba(2,132,199,0.08);' : ''; ?> transition: all 0.2s ease;">
                                    <?php if (!empty($tier['badge'])): ?>
                                    <div style="position: absolute; top: -12px; right: 14px; background: <?php echo htmlspecialchars($tier['badge_color'] ?? '#16a34a'); ?>; color: #ffffff; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 20px; box-shadow: 0 2px 6px rgba(0,0,0,0.12);">
                                        <?php if ($tKey === 'Flex'): ?><i class="fa-solid fa-crown" style="font-size: 10px;"></i> <?php endif; ?>
                                        <?php echo htmlspecialchars($tier['badge']); ?>
                                    </div>
                                    <?php endif; ?>
                                    <div>
                                        <div style="font-size: 16px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">
                                            <?php echo htmlspecialchars($tier['name']); ?>
                                            <?php if (!empty($tier['sub_name']) && $tier['sub_name'] !== $tier['name']): ?>
                                                <span style="font-size: 12px; font-weight: 600; color: #64748b;">(<?php echo htmlspecialchars($tier['sub_name']); ?>)</span>
                                            <?php endif; ?>
                                        </div>
                                        <div style="font-size: 20px; font-weight: 900; color: #0f172a; margin-bottom: 16px;">
                                            ₹ <?php echo number_format($tier['price_per_pax']); ?> <span style="font-size: 12px; font-weight: 500; color: #64748b;">per person</span>
                                        </div>

                                        <div style="border-top: 1px solid #f1f5f9; padding-top: 14px; margin-bottom: 12px;">
                                            <div style="font-size: 12px; font-weight: 800; color: #0369a1; display: flex; align-items: center; gap: 6px; margin-bottom: 6px;">
                                                <i class="fa-solid fa-suitcase"></i> Baggage
                                            </div>
                                            <div style="font-size: 12px; color: #475569; line-height: 1.5;">Checked Baggage : <strong style="<?php echo ($tKey === 'Flex') ? 'color:#16a34a;' : ''; ?>"><?php echo htmlspecialchars($tier['checked_baggage']); ?></strong></div>
                                            <div style="font-size: 12px; color: #475569; line-height: 1.5;">Carry-on Baggage : <strong><?php echo htmlspecialchars($tier['cabin_baggage']); ?></strong></div>
                                        </div>

                                        <div style="border-top: 1px solid #f1f5f9; padding-top: 12px; margin-bottom: 12px;">
                                            <div style="font-size: 12px; font-weight: 800; color: #0369a1; display: flex; align-items: center; gap: 6px; margin-bottom: 6px;">
                                                <i class="fa-solid fa-rotate-left"></i> Flexibility
                                            </div>
                                            <div style="font-size: 12px; color: #475569; line-height: 1.5;"><?php echo htmlspecialchars($tier['cancellation_text']); ?></div>
                                            <div style="font-size: 12px; color: #475569; line-height: 1.5;"><?php echo htmlspecialchars($tier['change_text']); ?></div>
                                        </div>

                                        <div style="border-top: 1px solid #f1f5f9; padding-top: 12px; margin-bottom: 16px;">
                                            <div style="font-size: 12px; font-weight: 800; color: #0369a1; display: flex; align-items: center; gap: 6px; margin-bottom: 6px;">
                                                <i class="fa-solid fa-utensils"></i> Seat & meal
                                            </div>
                                            <div style="font-size: 12px; color: <?php echo ($tKey !== 'Value') ? '#16a34a; font-weight: 700;' : '#475569;'; ?> line-height: 1.5;"><?php echo htmlspecialchars($tier['seat_text']); ?></div>
                                            <div style="font-size: 12px; color: <?php echo !empty($tier['meal_highlight']) ? '#16a34a; font-weight: 700;' : '#475569;'; ?> line-height: 1.5;"><?php echo htmlspecialchars($tier['meal_text']); ?></div>
                                            <?php if (!empty($tier['priority_text'])): ?>
                                            <div style="font-size: 12px; color: #16a34a; font-weight: 700; line-height: 1.5; margin-top: 4px;">
                                                <i class="fa-solid fa-bolt"></i> <?php echo htmlspecialchars($tier['priority_text']); ?>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <button type="button" class="tier-select-btn" onclick="selectFareTier('return', '<?php echo $tKey; ?>', <?php echo (float)$tier['delta']; ?>, this)" style="width: 100%; padding: 10px; border-radius: 8px; font-weight: 800; font-size: 13.5px; cursor: pointer; transition: all 0.2s ease; background: <?php echo $isDefaultSelected ? '#0284c7' : '#ffffff'; ?>; color: <?php echo $isDefaultSelected ? '#ffffff' : '#0f172a'; ?>; border: <?php echo $isDefaultSelected ? 'none' : '1.5px solid #cbd5e1'; ?>;">
                                        <?php echo $isDefaultSelected ? 'Selected' : 'Select'; ?>
                                    </button>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- 2. Maximize Your Travel Safety & Flexibility (Screenshot 1) -->
                    <div class="safety-flexibility-box" style="background: #ffffff; border-radius: 14px; padding: 22px; margin-bottom: 24px; box-shadow: 0 4px 20px rgba(0,32,90,0.04); border: 1px solid #e2e8f0;">
                        <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;">
                            Maximize Your Travel Safety & Flexibility
                        </h3>
                        <p style="font-size: 12.5px; color: #64748b; margin: 0 0 16px 0;">
                            Secure your booking with cancellation safety, date change freedom, and baggage support—all designed to make your trip stress-free.
                        </p>

                        <!-- Option 1: Select for Zero Cancellation (Screenshot 1) -->
                        <div id="cardZeroCancellation" class="safety-card" style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 10px; padding: 14px 16px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; transition: all 0.2s ease;">
                            <label style="display: flex; gap: 12px; cursor: pointer; flex: 1;">
                                <input type="radio" name="safety_coverage_radio" id="radioZeroCancellation" value="zero_cancellation" onchange="onSafetyRadioChange('zero_cancellation')" style="accent-color: #dc2626; margin-top: 3px;">
                                <div>
                                    <div style="font-size: 14px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 6px;">
                                        Select for Zero Cancellation <i class="fa-solid fa-circle-check" style="color: #16a34a;"></i>
                                    </div>
                                    <div style="font-size: 12px; color: #64748b; margin-top: 3px; line-height: 1.4;">
                                        No Questions asked on cancellation. Get a full refund, in case of cancellation up to 24 hours before departure! <a href="javascript:void(0);" style="color: #0284c7; text-decoration: underline;">T&Cs</a>
                                    </div>
                                </div>
                            </label>
                            <div style="text-align: right; min-width: 90px;">
                                <a href="javascript:void(0);" id="removeZeroCancelLink" onclick="removeSafetyOption('zero_cancellation')" style="display: none; font-size: 12px; color: #0284c7; font-weight: 700; text-decoration: underline; margin-bottom: 2px;">Remove</a>
                                <div style="font-size: 16px; font-weight: 900; color: #0f172a;">₹ <?php echo number_format(2365 * $total_travelers_review); ?></div>
                            </div>
                        </div>

                        <!-- Option 2: Make your booking refundable (Screenshot 1) -->
                        <div id="cardRefundable" class="safety-card" style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 10px; padding: 14px 16px; margin-bottom: 12px; display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; transition: all 0.2s ease;">
                            <label style="display: flex; gap: 12px; cursor: pointer; flex: 1;">
                                <input type="radio" name="safety_coverage_radio" id="radioRefundable" value="refundable" onchange="onSafetyRadioChange('refundable')" style="accent-color: #dc2626; margin-top: 3px;">
                                <div>
                                    <div style="font-size: 14px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 6px;">
                                        Make your booking refundable <i class="fa-solid fa-circle-check" style="color: #16a34a;"></i>
                                    </div>
                                    <div style="font-size: 12px; color: #64748b; margin-top: 3px; line-height: 1.4;">
                                        Upgrade to refundable. Get up to <strong>100% refund</strong> if plans change, as per applicable. <a href="javascript:void(0);" style="color: #0284c7; text-decoration: underline;">T&Cs</a>
                                    </div>
                                    <div style="display: flex; gap: 14px; font-size: 11.5px; color: #475569; margin-top: 6px; flex-wrap: wrap;">
                                        <span>&bull; Illness/Injury</span>
                                        <span>&bull; Pre-existing medical condition</span>
                                        <span>&bull; Last Minute Emergency</span>
                                    </div>
                                </div>
                            </label>
                            <div style="text-align: right; min-width: 90px;">
                                <a href="javascript:void(0);" id="removeRefundableLink" onclick="removeSafetyOption('refundable')" style="display: none; font-size: 12px; color: #0284c7; font-weight: 700; text-decoration: underline; margin-bottom: 2px;">Remove</a>
                                <div style="font-size: 16px; font-weight: 900; color: #0f172a;">₹ <?php echo number_format(1467 * $total_travelers_review); ?></div>
                            </div>
                        </div>

                        <!-- Option 3: Travel Insurance (Screenshot 1) -->
                        <div id="cardInsurance" class="safety-card" style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 10px; padding: 14px 16px; display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; transition: all 0.2s ease;">
                            <label style="display: flex; gap: 12px; cursor: pointer; flex: 1;">
                                <input type="checkbox" id="travelInsuranceCheckbox" onchange="toggleTravelInsurance(this.checked)" style="accent-color: #2563eb; margin-top: 3px;">
                                <div>
                                    <div style="font-size: 14px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 6px;">
                                        Travel Insurance <i class="fa-solid fa-shield-halved" style="color: #0284c7;"></i>
                                    </div>
                                    <div style="font-size: 12px; color: #64748b; margin-top: 3px;">
                                        Secure your trip with our Travel Insurance.
                                    </div>
                                    <div style="display: flex; gap: 14px; font-size: 11.5px; color: #475569; margin-top: 6px; flex-wrap: wrap;">
                                        <span>&bull; Trip Delays</span>
                                        <span>&bull; Trip Cancellation</span>
                                        <span>&bull; Lost Baggage</span>
                                        <a href="javascript:void(0);" style="color: #0284c7; text-decoration: underline;">View more benefits</a>
                                    </div>
                                    <div style="font-size: 11px; color: #0284c7; margin-top: 6px; display: flex; align-items: center; gap: 4px;">
                                        <i class="fa-solid fa-circle-info"></i> Only for Indian Citizen below the age of 70 years
                                    </div>
                                </div>
                            </label>
                            <div style="text-align: right; min-width: 90px;">
                                <a href="javascript:void(0);" id="insuranceToggleBtn" onclick="toggleInsuranceLink()" style="font-size: 12px; color: #0284c7; font-weight: 700; text-decoration: underline;">+ Add</a>
                                <div style="font-size: 16px; font-weight: 900; color: #0f172a; margin-top: 2px;">₹ <?php echo number_format(199 * $total_travelers_review); ?></div>
                            </div>
                        </div>
                    </div>

                    <?php 
                    $domesticAirports = array(
                        'DEL', 'BOM', 'BLR', 'MAA', 'HYD', 'CCU', 'GOI', 'GOX', 'COK', 'AMD', 'PNQ', 'JAI', 
                        'TRV', 'ATQ', 'BBI', 'IXC', 'IXB', 'VTZ', 'PAT', 'GAU', 'LKO', 'NAG', 'IDR', 'SXR', 
                        'IXR', 'BDQ', 'IXE', 'TRZ', 'CJB', 'VNS', 'UDR', 'IXJ', 'IMF', 'RPR', 'DED', 'IXA', 
                        'IXZ', 'IXL', 'IXD', 'IXU', 'JGA', 'JDH', 'AJL', 'DMU', 'TEZ', 'IXS', 'SHL', 'IXV', 
                        'IXW', 'IXP', 'IXT', 'IXY', 'HJR', 'BHO', 'GWL', 'JLR', 'TIR', 'VGA'
                    );
                    $revFromCode = strtoupper($flightDetails['from_code'] ?? ($search_query['from_code'] ?? 'DEL'));
                    $revToCode   = strtoupper($flightDetails['to_code'] ?? ($search_query['to_code'] ?? 'BOM'));
                    $is_intl = !empty($is_international) 
                        || (isset($_GET['intl']) && $_GET['intl'] == '1')
                        || (isset($_GET['flight_type']) && strtoupper($_GET['flight_type']) === 'I')
                        || (($url_meta['type'] ?? '') === 'I')
                        || (!empty($flightDetails['is_international']))
                        || (!in_array($revFromCode, $domesticAirports) || !in_array($revToCode, $domesticAirports));

                    $flight_dep_date = !empty($flightDetails['departure_date']) ? $flightDetails['departure_date'] : date('Y-m-d', strtotime('+7 days'));
                    $flNumber = $flightDetails['flight_number'] ?? 'AI-101';
                    $flightAirlineCode = strtoupper(explode('-', $flNumber)[0] ?: 'AI');
                    $flightAirlineName = $flightDetails['airline_name'] ?? 'Air India Express';

                    $p_index = 0;
                    ?>

                    <!-- Section Header: Traveller Details (Screenshot 1) -->
                    <div style="margin-top: 28px; margin-bottom: 16px;">
                        <h2 style="font-size: 20px; font-weight: 800; color: #1e293b; margin: 0 0 14px 0;">Traveller Details</h2>

                        <?php if ($is_intl): ?>
                        <!-- Blue Notice Box (Screenshot 1) -->
                        <div style="background: #e0f2fe; border: 1px solid #bae6fd; border-radius: 8px; padding: 12px 16px; margin-bottom: 12px; display: flex; align-items: flex-start; gap: 10px;">
                            <i class="fa-solid fa-circle-info" style="color: #0284c7; font-size: 15px; margin-top: 2px;"></i>
                            <span style="font-size: 12.5px; color: #0369a1; line-height: 1.45; font-weight: 500;">
                                Please make sure that the name entered is exactly as per traveller's passport &amp; Your passport should be valid for 6 months from the date of travel.
                            </span>
                        </div>

                        <!-- Amber Warning Banner 1 (Screenshot 1) -->
                        <div style="background: #fef3c7; border: 1px solid #fde68a; border-radius: 8px; padding: 12px 16px; margin-bottom: 10px; display: flex; align-items: flex-start; gap: 10px;">
                            <i class="fa-solid fa-circle-info" style="color: #d97706; font-size: 15px; margin-top: 2px;"></i>
                            <span style="font-size: 12.5px; color: #92400e; line-height: 1.45; font-weight: 700;">
                                If the first name is not available, enter your last name in both the first name and last name fields.
                            </span>
                        </div>

                        <!-- Amber Warning Banner 2 (Screenshot 1) -->
                        <div style="background: #fef3c7; border: 1px solid #fde68a; border-radius: 8px; padding: 12px 16px; margin-bottom: 18px; display: flex; align-items: flex-start; gap: 10px;">
                            <i class="fa-solid fa-circle-info" style="color: #d97706; font-size: 15px; margin-top: 2px;"></i>
                            <span style="font-size: 12.5px; color: #92400e; line-height: 1.45; font-weight: 700;">
                                If the Last name is not available, enter your first name in both the first name and last name fields.
                            </span>
                        </div>
                        <?php else: ?>
                        <!-- Domestic Notice -->
                        <div style="background: #e0f2fe; border: 1px solid #bae6fd; border-radius: 8px; padding: 12px 16px; margin-bottom: 16px; display: flex; align-items: flex-start; gap: 10px;">
                            <i class="fa-solid fa-circle-info" style="color: #0284c7; font-size: 15px; margin-top: 2px;"></i>
                            <span style="font-size: 12.5px; color: #0369a1; line-height: 1.45; font-weight: 500;">
                                Please make sure that the name entered matches your Govt. ID (Aadhaar / Voter ID / Passport) for airport security check-in.
                            </span>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Adult Passenger Cards (Screenshots 1 & 3) -->
                    <?php 
                    for ($a = 1; $a <= $adult_count; $a++): $p_index++; 
                        $p_arr_idx = $p_index - 1;
                        $curTitle       = !empty($savedReview['passenger_title'][$p_arr_idx]) ? $savedReview['passenger_title'][$p_arr_idx] : '';
                        $curFName       = !empty($savedReview['passenger_first_name'][$p_arr_idx]) ? $savedReview['passenger_first_name'][$p_arr_idx] : '';
                        $curLName       = !empty($savedReview['passenger_last_name'][$p_arr_idx]) ? $savedReview['passenger_last_name'][$p_arr_idx] : '';
                        $curName        = !empty($savedReview['passenger_name'][$p_arr_idx]) ? $savedReview['passenger_name'][$p_arr_idx] : '';
                        if (empty($curFName) && empty($curLName) && !empty($curName)) {
                            $parts = explode(' ', $curName, 2);
                            $curFName = $parts[0] ?? '';
                            $curLName = $parts[1] ?? '';
                        }
                        $curDob         = !empty($savedReview['passenger_dob'][$p_arr_idx]) ? $savedReview['passenger_dob'][$p_arr_idx] : '';
                        $curAge         = !empty($savedReview['passenger_age'][$p_arr_idx]) ? $savedReview['passenger_age'][$p_arr_idx] : '';
                        $curGender      = !empty($savedReview['passenger_gender_' . $p_index]) ? $savedReview['passenger_gender_' . $p_index] : 'Male';
                        $curNationality = !empty($savedReview['passenger_nationality'][$p_arr_idx]) ? $savedReview['passenger_nationality'][$p_arr_idx] : '';
                        $curPassportNo  = !empty($savedReview['passenger_passport_no'][$p_arr_idx]) ? $savedReview['passenger_passport_no'][$p_arr_idx] : '';
                        $curPassportExp = !empty($savedReview['passenger_passport_expiry'][$p_arr_idx]) ? $savedReview['passenger_passport_expiry'][$p_arr_idx] : '';
                        $curIssuingCnt  = !empty($savedReview['passenger_issuing_country'][$p_arr_idx]) ? $savedReview['passenger_issuing_country'][$p_arr_idx] : '';
                        $curVisaType    = !empty($savedReview['passenger_visa_type'][$p_arr_idx]) ? $savedReview['passenger_visa_type'][$p_arr_idx] : '';
                        $curResidence   = !empty($savedReview['passenger_residence_country'][$p_arr_idx]) ? $savedReview['passenger_residence_country'][$p_arr_idx] : '';
                        $curFfAirline   = !empty($savedReview['passenger_ff_airline'][$p_arr_idx]) ? $savedReview['passenger_ff_airline'][$p_arr_idx] : $flightAirlineCode;
                        $curFfNumber    = !empty($savedReview['passenger_ff_number'][$p_arr_idx]) ? $savedReview['passenger_ff_number'][$p_arr_idx] : '';
                    ?>
                    <div class="passenger-card pax-card-intl" style="background: #ffffff; border-radius: 10px; margin-bottom: 16px; border: 1px solid #cbd5e1; overflow: hidden; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);">
                        <!-- Collapsible Header (Screenshot 1 & 3) -->
                        <div class="pax-card-header" onclick="togglePaxCard(<?php echo $p_index; ?>)" style="background: #f1f5f9; padding: 12px 18px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; user-select: none; border-bottom: 1px solid #e2e8f0;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <i class="fa-solid fa-chevron-up" id="paxIcon_<?php echo $p_index; ?>" style="color: #64748b; font-size: 12px; transition: transform 0.2s ease;"></i>
                                <strong style="font-size: 14.5px; color: #1e293b; font-weight: 800;">Adult x <?php echo $a; ?></strong>
                            </div>
                            <div style="width: 26px; height: 26px; border-radius: 50%; border: 1.5px solid #0284c7; display: flex; align-items: center; justify-content: center; color: #0284c7; font-size: 11px; background: #ffffff;">
                                <i class="fa-solid fa-chevron-up" id="paxCircleIcon_<?php echo $p_index; ?>"></i>
                            </div>
                        </div>

                        <div id="paxBody_<?php echo $p_index; ?>" style="padding: 20px;">
                            <input type="hidden" name="passenger_type[]" value="Adult">
                            <input type="hidden" name="passenger_name[]" id="hidden_pax_name_<?php echo $p_index; ?>" value="<?php echo htmlspecialchars($curName); ?>">
                            <input type="hidden" name="passenger_age[]" id="hidden_pax_age_<?php echo $p_index; ?>" value="<?php echo htmlspecialchars($curAge); ?>" class="age-input">
                            <input type="hidden" name="passenger_gender_<?php echo $p_index; ?>" id="hidden_pax_gender_<?php echo $p_index; ?>" value="<?php echo htmlspecialchars($curGender); ?>">

                            <!-- Row 1: Title (Notch Label), First Name, Last Name, DOB (Screenshot 1 & 3) -->
                            <div class="pax-grid-4" style="display: grid; grid-template-columns: 1fr 2fr 2fr 1.5fr; gap: 12px; margin-top: 6px; margin-bottom: 14px;">
                                <div>
                                    <div class="floating-notch-box" style="position: relative; width: 100%;">
                                        <label class="floating-notch-label" style="position: absolute; top: -8px; left: 10px; background: #ffffff; padding: 0 4px; font-size: 11px; font-weight: 600; color: #64748b; z-index: 2; pointer-events: none; line-height: 1;">Title</label>
                                        <select name="passenger_title[]" class="field-input pax-field-input pax-select-custom" style="width: 100%; height: 42px; padding: 8px 30px 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; background-color: #fff; color: #334155;">
                                            <option value="" disabled <?php echo empty($curTitle) ? 'selected' : ''; ?>>Title</option>
                                            <option value="Mr" <?php echo ($curTitle === 'Mr') ? 'selected' : ''; ?>>Mr</option>
                                            <option value="Ms" <?php echo ($curTitle === 'Ms') ? 'selected' : ''; ?>>Ms</option>
                                            <option value="Mrs" <?php echo ($curTitle === 'Mrs') ? 'selected' : ''; ?>>Mrs</option>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <input type="text" name="passenger_first_name[]" id="paxFirstName_<?php echo $p_index; ?>" class="field-input pax-field-input" required placeholder="First Name/Given Name" value="<?php echo htmlspecialchars($curFName); ?>" oninput="syncPaxFullName(<?php echo $p_index; ?>)" style="width: 100%; height: 42px; padding: 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; box-sizing: border-box; background: #fff; color: #334155;">
                                </div>
                                <div>
                                    <input type="text" name="passenger_last_name[]" id="paxLastName_<?php echo $p_index; ?>" class="field-input pax-field-input" required placeholder="Last Name/Surname" value="<?php echo htmlspecialchars($curLName); ?>" oninput="syncPaxFullName(<?php echo $p_index; ?>)" style="width: 100%; height: 42px; padding: 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; box-sizing: border-box; background: #fff; color: #334155;">
                                </div>
                                <div>
                                    <div style="position: relative; width: 100%;">
                                        <input type="<?php echo !empty($curDob) ? 'date' : 'text'; ?>" 
                                               name="passenger_dob[]" 
                                               class="field-input dob-input pax-field-input pax-date-input" 
                                               required 
                                               placeholder="D.O.B" 
                                               value="<?php echo htmlspecialchars($curDob); ?>" 
                                               onfocus="(this.type='date')" 
                                               onblur="if(!this.value)this.type='text'" 
                                               onclick="try{this.showPicker()}catch(e){}"
                                               max="<?php echo date('Y-m-d', strtotime('-12 years', strtotime($flight_dep_date))); ?>" 
                                               data-travel-date="<?php echo htmlspecialchars($flight_dep_date); ?>" 
                                               onchange="calculatePassengerAge(this)" 
                                               style="width: 100%; height: 42px; padding: 8px 36px 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; box-sizing: border-box; background: #fff; color: #334155;">
                                        <i class="fa-regular fa-calendar-days" onclick="var inp=this.previousElementSibling; if(inp){inp.type='date'; inp.focus(); try{inp.showPicker()}catch(e){}}" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #0284c7; font-size: 15px; cursor: pointer;"></i>
                                    </div>
                                </div>
                            </div>

                            <?php if ($is_intl): ?>
                            <!-- Passport Details Subtitle (Screenshot 1 & 3) -->
                            <div style="font-size: 13.5px; font-weight: 700; color: #1e293b; margin: 16px 0 10px 0;">Passport Details</div>

                            <!-- Row 2: Nationality, Passport No, Passport Expiry, Issuing Country (Screenshot 1 & 3) -->
                            <div class="pax-grid-passport" style="display: grid; grid-template-columns: 1.5fr 1.8fr 1.8fr 1.5fr; gap: 12px; margin-bottom: 14px;">
                                <div>
                                    <select name="passenger_nationality[]" class="field-input pax-field-input pax-select-custom" style="width: 100%; height: 42px; padding: 8px 30px 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; background-color: #fff; color: #334155;">
                                        <option value="" disabled <?php echo empty($curNationality) ? 'selected' : ''; ?>>Nationality</option>
                                        <option value="Indian" <?php echo ($curNationality === 'Indian') ? 'selected' : ''; ?>>Indian</option>
                                        <option value="Emirati" <?php echo ($curNationality === 'Emirati') ? 'selected' : ''; ?>>Emirati</option>
                                        <option value="Saudi" <?php echo ($curNationality === 'Saudi') ? 'selected' : ''; ?>>Saudi</option>
                                        <option value="Qatari" <?php echo ($curNationality === 'Qatari') ? 'selected' : ''; ?>>Qatari</option>
                                        <option value="Omani" <?php echo ($curNationality === 'Omani') ? 'selected' : ''; ?>>Omani</option>
                                        <option value="Kuwaiti" <?php echo ($curNationality === 'Kuwaiti') ? 'selected' : ''; ?>>Kuwaiti</option>
                                        <option value="Bahraini" <?php echo ($curNationality === 'Bahraini') ? 'selected' : ''; ?>>Bahraini</option>
                                        <option value="American" <?php echo ($curNationality === 'American') ? 'selected' : ''; ?>>American</option>
                                        <option value="British" <?php echo ($curNationality === 'British') ? 'selected' : ''; ?>>British</option>
                                        <option value="Singaporean" <?php echo ($curNationality === 'Singaporean') ? 'selected' : ''; ?>>Singaporean</option>
                                        <option value="Australian" <?php echo ($curNationality === 'Australian') ? 'selected' : ''; ?>>Australian</option>
                                        <option value="Canadian" <?php echo ($curNationality === 'Canadian') ? 'selected' : ''; ?>>Canadian</option>
                                        <option value="German" <?php echo ($curNationality === 'German') ? 'selected' : ''; ?>>German</option>
                                        <option value="French" <?php echo ($curNationality === 'French') ? 'selected' : ''; ?>>French</option>
                                    </select>
                                </div>
                                <div>
                                    <input type="text" name="passenger_passport_no[]" class="field-input pax-field-input" required placeholder="Passport No." value="<?php echo htmlspecialchars($curPassportNo); ?>" style="width: 100%; height: 42px; padding: 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; text-transform: uppercase; box-sizing: border-box; background: #fff; color: #334155;">
                                </div>
                                <div>
                                    <div style="position: relative; width: 100%;">
                                        <input type="<?php echo !empty($curPassportExp) ? 'date' : 'text'; ?>" 
                                               name="passenger_passport_expiry[]" 
                                               class="field-input pax-field-input pax-date-input" 
                                               required 
                                               placeholder="Passport Expiry" 
                                               value="<?php echo htmlspecialchars($curPassportExp); ?>" 
                                               onfocus="(this.type='date')" 
                                               onblur="if(!this.value)this.type='text'" 
                                               onclick="try{this.showPicker()}catch(e){}"
                                               min="<?php echo date('Y-m-d', strtotime('+6 months', strtotime($flight_dep_date))); ?>" 
                                               style="width: 100%; height: 42px; padding: 8px 36px 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; box-sizing: border-box; background: #fff; color: #334155;">
                                        <i class="fa-regular fa-calendar-days" onclick="var inp=this.previousElementSibling; if(inp){inp.type='date'; inp.focus(); try{inp.showPicker()}catch(e){}}" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #0284c7; font-size: 15px; cursor: pointer;"></i>
                                    </div>
                                </div>
                                <div>
                                    <select name="passenger_issuing_country[]" class="field-input pax-field-input pax-select-custom" style="width: 100%; height: 42px; padding: 8px 30px 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; background-color: #fff; color: #334155;">
                                        <option value="" disabled <?php echo empty($curIssuingCnt) ? 'selected' : ''; ?>>Issuing Country</option>
                                        <option value="India" <?php echo ($curIssuingCnt === 'India') ? 'selected' : ''; ?>>India</option>
                                        <option value="United Arab Emirates" <?php echo ($curIssuingCnt === 'United Arab Emirates') ? 'selected' : ''; ?>>United Arab Emirates</option>
                                        <option value="Saudi Arabia" <?php echo ($curIssuingCnt === 'Saudi Arabia') ? 'selected' : ''; ?>>Saudi Arabia</option>
                                        <option value="Qatar" <?php echo ($curIssuingCnt === 'Qatar') ? 'selected' : ''; ?>>Qatar</option>
                                        <option value="Oman" <?php echo ($curIssuingCnt === 'Oman') ? 'selected' : ''; ?>>Oman</option>
                                        <option value="Kuwait" <?php echo ($curIssuingCnt === 'Kuwait') ? 'selected' : ''; ?>>Kuwait</option>
                                        <option value="Bahrain" <?php echo ($curIssuingCnt === 'Bahrain') ? 'selected' : ''; ?>>Bahrain</option>
                                        <option value="United States" <?php echo ($curIssuingCnt === 'United States') ? 'selected' : ''; ?>>United States</option>
                                        <option value="United Kingdom" <?php echo ($curIssuingCnt === 'United Kingdom') ? 'selected' : ''; ?>>United Kingdom</option>
                                        <option value="Singapore" <?php echo ($curIssuingCnt === 'Singapore') ? 'selected' : ''; ?>>Singapore</option>
                                        <option value="Australia" <?php echo ($curIssuingCnt === 'Australia') ? 'selected' : ''; ?>>Australia</option>
                                        <option value="Canada" <?php echo ($curIssuingCnt === 'Canada') ? 'selected' : ''; ?>>Canada</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Row 3: Visa Type (Screenshot 1 & 3) -->
                            <div style="margin-bottom: 12px;">
                                <select name="passenger_visa_type[]" class="field-input pax-field-input pax-select-custom" style="max-width: 260px; height: 42px; padding: 8px 30px 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; background-color: #fff; color: #334155;">
                                    <option value="" disabled <?php echo empty($curVisaType) ? 'selected' : ''; ?>>Visa Type</option>
                                    <option value="TOURIST / VISIT VISA" <?php echo ($curVisaType === 'TOURIST / VISIT VISA' || $curVisaType === 'Tourist Visa' || $curVisaType === 'Visit Visa') ? 'selected' : ''; ?>>Tourist Visa</option>
                                    <option value="BUSINESS VISA" <?php echo ($curVisaType === 'BUSINESS VISA' || $curVisaType === 'Business Visa') ? 'selected' : ''; ?>>Business Visa</option>
                                    <option value="EMPLOYMENT / WORK VISA" <?php echo ($curVisaType === 'EMPLOYMENT / WORK VISA' || $curVisaType === 'Employment Visa') ? 'selected' : ''; ?>>Employment / Work Visa</option>
                                    <option value="STUDENT VISA" <?php echo ($curVisaType === 'STUDENT VISA' || $curVisaType === 'Student Visa') ? 'selected' : ''; ?>>Student Visa</option>
                                    <option value="PERMANENT RESIDENT VISA" <?php echo ($curVisaType === 'PERMANENT RESIDENT VISA' || $curVisaType === 'Residence Visa') ? 'selected' : ''; ?>>Residence / PR Visa</option>
                                    <option value="IMMIGRANT VISA" <?php echo ($curVisaType === 'IMMIGRANT VISA' || $curVisaType === 'Immigrant Visa') ? 'selected' : ''; ?>>Immigrant Visa</option>
                                    <option value="JOINING FAMILY VISA" <?php echo ($curVisaType === 'JOINING FAMILY VISA' || $curVisaType === 'Family Visa') ? 'selected' : ''; ?>>Joining Family Visa</option>
                                    <option value="HAJJ VISA" <?php echo ($curVisaType === 'HAJJ VISA' || $curVisaType === 'Hajj Visa') ? 'selected' : ''; ?>>Hajj Visa</option>
                                    <option value="UM RAH VISA" <?php echo ($curVisaType === 'UM RAH VISA' || $curVisaType === 'Umrah Visa') ? 'selected' : ''; ?>>Umrah Visa</option>
                                    <option value="OTHERS (SPECIFY)" <?php echo ($curVisaType === 'OTHERS (SPECIFY)' || $curVisaType === 'Transit Visa') ? 'selected' : ''; ?>>Transit / Other Visa</option>
                                </select>
                            </div>

                            <!-- Row 4: Optional Section Toggle (Screenshot 1 & 3) -->
                            <div style="margin-top: 10px;">
                                <a href="javascript:void(0);" onclick="toggleOptionalFields(<?php echo $p_index; ?>)" id="optToggleLink_<?php echo $p_index; ?>" style="color: #0284c7; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;"><?php echo !empty($curResidence) ? '- Optional' : '+ Optional'; ?></a>
                                
                                <div id="optContainer_<?php echo $p_index; ?>" style="margin-top: 14px; display: <?php echo !empty($curResidence) ? 'block' : 'none'; ?>;">
                                    <div class="floating-notch-box" style="position: relative; width: 100%; max-width: 240px; margin-bottom: 14px;">
                                        <label class="floating-notch-label" style="position: absolute; top: -8px; left: 10px; background: #ffffff; padding: 0 4px; font-size: 11px; font-weight: 600; color: #64748b; z-index: 2; pointer-events: none; line-height: 1;">Country</label>
                                        <select name="passenger_residence_country[]" class="field-input pax-field-input pax-select-custom" style="width: 100%; height: 42px; padding: 8px 30px 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; background-color: #fff; color: #334155;">
                                            <option value="" disabled <?php echo empty($curResidence) ? 'selected' : ''; ?>>Country</option>
                                            <option value="INDIA" <?php echo ($curResidence === 'INDIA' || $curResidence === 'India') ? 'selected' : ''; ?>>INDIA</option>
                                            <option value="UNITED ARAB EMIRATES" <?php echo ($curResidence === 'UNITED ARAB EMIRATES' || $curResidence === 'United Arab Emirates') ? 'selected' : ''; ?>>UNITED ARAB EMIRATES</option>
                                            <option value="SAUDI ARABIA" <?php echo ($curResidence === 'SAUDI ARABIA' || $curResidence === 'Saudi Arabia') ? 'selected' : ''; ?>>SAUDI ARABIA</option>
                                            <option value="QATAR" <?php echo ($curResidence === 'QATAR' || $curResidence === 'Qatar') ? 'selected' : ''; ?>>QATAR</option>
                                            <option value="OMAN" <?php echo ($curResidence === 'OMAN' || $curResidence === 'Oman') ? 'selected' : ''; ?>>OMAN</option>
                                            <option value="KUWAIT" <?php echo ($curResidence === 'KUWAIT' || $curResidence === 'Kuwait') ? 'selected' : ''; ?>>KUWAIT</option>
                                            <option value="UNITED STATES" <?php echo ($curResidence === 'UNITED STATES' || $curResidence === 'United States') ? 'selected' : ''; ?>>UNITED STATES</option>
                                            <option value="UNITED KINGDOM" <?php echo ($curResidence === 'UNITED KINGDOM' || $curResidence === 'United Kingdom') ? 'selected' : ''; ?>>UNITED KINGDOM</option>
                                            <option value="SINGAPORE" <?php echo ($curResidence === 'SINGAPORE' || $curResidence === 'Singapore') ? 'selected' : ''; ?>>SINGAPORE</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Row 5: Add Frequent Flyer Number (Screenshot 1 & 3) -->
                            <div style="margin-top: 10px;">
                                <a href="javascript:void(0);" onclick="toggleFfFields(<?php echo $p_index; ?>)" id="ffToggleLink_<?php echo $p_index; ?>" style="color: #0284c7; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-block;"><?php echo !empty($curFfNumber) ? '- Add Frequent flyer number' : '+ Add Frequent flyer number'; ?></a>
                                
                                <div id="ffContainer_<?php echo $p_index; ?>" style="display: <?php echo !empty($curFfNumber) ? 'flex' : 'none'; ?>; align-items: center; gap: 16px; margin-top: 12px; flex-wrap: wrap;">
                                    <span style="font-size: 13.5px; font-weight: 600; color: #334155; min-width: 110px; max-width: 140px; line-height: 1.3;"><?php echo htmlspecialchars($flightAirlineName); ?></span>
                                    <input type="hidden" name="passenger_ff_airline[]" value="<?php echo htmlspecialchars($curFfAirline); ?>">
                                    <input type="text" name="passenger_ff_number[]" value="<?php echo htmlspecialchars($curFfNumber); ?>" placeholder="<?php echo htmlspecialchars($flightAirlineCode ?: 'AI'); ?>" style="width: 160px; height: 42px; padding: 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; box-sizing: border-box; background: #fff; color: #334155;">
                                </div>
                            </div>
                            <?php else: ?>
                            <!-- Domestic Gender Row -->
                            <div>
                                <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 6px;">Gender *</label>
                                <div style="display: flex; gap: 24px; font-size: 14px; font-weight: 600; color: #334155;">
                                    <label style="cursor: pointer;"><input type="radio" name="passenger_gender_<?php echo $p_index; ?>" value="Male" <?php echo ($curGender !== 'Female') ? 'checked' : ''; ?> onchange="document.getElementById('hidden_pax_gender_<?php echo $p_index; ?>').value = 'Male';" style="accent-color: #2563eb;"> Male</label>
                                    <label style="cursor: pointer;"><input type="radio" name="passenger_gender_<?php echo $p_index; ?>" value="Female" <?php echo ($curGender === 'Female') ? 'checked' : ''; ?> onchange="document.getElementById('hidden_pax_gender_<?php echo $p_index; ?>').value = 'Female';" style="accent-color: #2563eb;"> Female</label>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endfor; ?>

                    <!-- Child Passenger Cards (Screenshot 3) -->
                    <?php for ($c = 1; $c <= $child_count; $c++): $p_index++; 
                        $p_arr_idx = $p_index - 1;
                        $curTitle       = !empty($savedReview['passenger_title'][$p_arr_idx]) ? $savedReview['passenger_title'][$p_arr_idx] : '';
                        $curFName       = !empty($savedReview['passenger_first_name'][$p_arr_idx]) ? $savedReview['passenger_first_name'][$p_arr_idx] : '';
                        $curLName       = !empty($savedReview['passenger_last_name'][$p_arr_idx]) ? $savedReview['passenger_last_name'][$p_arr_idx] : '';
                        $curName        = !empty($savedReview['passenger_name'][$p_arr_idx]) ? $savedReview['passenger_name'][$p_arr_idx] : '';
                        if (empty($curFName) && empty($curLName) && !empty($curName)) {
                            $parts = explode(' ', $curName, 2);
                            $curFName = $parts[0] ?? '';
                            $curLName = $parts[1] ?? '';
                        }
                        $curDob         = !empty($savedReview['passenger_dob'][$p_arr_idx]) ? $savedReview['passenger_dob'][$p_arr_idx] : '';
                        $curAge         = !empty($savedReview['passenger_age'][$p_arr_idx]) ? $savedReview['passenger_age'][$p_arr_idx] : '';
                        $curGender      = !empty($savedReview['passenger_gender_' . $p_index]) ? $savedReview['passenger_gender_' . $p_index] : 'Male';
                        $curNationality = !empty($savedReview['passenger_nationality'][$p_arr_idx]) ? $savedReview['passenger_nationality'][$p_arr_idx] : '';
                        $curPassportNo  = !empty($savedReview['passenger_passport_no'][$p_arr_idx]) ? $savedReview['passenger_passport_no'][$p_arr_idx] : '';
                        $curPassportExp = !empty($savedReview['passenger_passport_expiry'][$p_arr_idx]) ? $savedReview['passenger_passport_expiry'][$p_arr_idx] : '';
                        $curIssuingCnt  = !empty($savedReview['passenger_issuing_country'][$p_arr_idx]) ? $savedReview['passenger_issuing_country'][$p_arr_idx] : '';
                        $curVisaType    = !empty($savedReview['passenger_visa_type'][$p_arr_idx]) ? $savedReview['passenger_visa_type'][$p_arr_idx] : '';
                        $curResidence   = !empty($savedReview['passenger_residence_country'][$p_arr_idx]) ? $savedReview['passenger_residence_country'][$p_arr_idx] : '';
                    ?>
                    <div class="passenger-card pax-card-intl" style="background: #ffffff; border-radius: 10px; margin-bottom: 16px; border: 1px solid #cbd5e1; overflow: hidden; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);">
                        <div class="pax-card-header" onclick="togglePaxCard(<?php echo $p_index; ?>)" style="background: #f1f5f9; padding: 12px 18px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; user-select: none; border-bottom: 1px solid #e2e8f0;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <i class="fa-solid fa-chevron-up" id="paxIcon_<?php echo $p_index; ?>" style="color: #64748b; font-size: 12px; transition: transform 0.2s ease;"></i>
                                <strong style="font-size: 14.5px; color: #1e293b; font-weight: 800;">Child x <?php echo $c; ?></strong>
                            </div>
                            <div style="width: 26px; height: 26px; border-radius: 50%; border: 1.5px solid #0284c7; display: flex; align-items: center; justify-content: center; color: #0284c7; font-size: 11px; background: #ffffff;">
                                <i class="fa-solid fa-chevron-up" id="paxCircleIcon_<?php echo $p_index; ?>"></i>
                            </div>
                        </div>

                        <div id="paxBody_<?php echo $p_index; ?>" style="padding: 20px;">
                            <input type="hidden" name="passenger_type[]" value="Child">
                            <input type="hidden" name="passenger_name[]" id="hidden_pax_name_<?php echo $p_index; ?>" value="<?php echo htmlspecialchars($curName); ?>">
                            <input type="hidden" name="passenger_age[]" id="hidden_pax_age_<?php echo $p_index; ?>" value="<?php echo htmlspecialchars($curAge); ?>" class="age-input">
                            <input type="hidden" name="passenger_gender_<?php echo $p_index; ?>" id="hidden_pax_gender_<?php echo $p_index; ?>" value="<?php echo htmlspecialchars($curGender); ?>">

                            <!-- Row 1: Title (Notch Label), First Name, Last Name, DOB -->
                            <div class="pax-grid-4" style="display: grid; grid-template-columns: 1fr 2fr 2fr 1.5fr; gap: 12px; margin-top: 6px; margin-bottom: 14px;">
                                <div>
                                    <div class="floating-notch-box" style="position: relative; width: 100%;">
                                        <label class="floating-notch-label" style="position: absolute; top: -8px; left: 10px; background: #ffffff; padding: 0 4px; font-size: 11px; font-weight: 600; color: #64748b; z-index: 2; pointer-events: none; line-height: 1;">Title</label>
                                        <select name="passenger_title[]" class="field-input pax-field-input pax-select-custom" style="width: 100%; height: 42px; padding: 8px 30px 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; background-color: #fff; color: #334155;">
                                            <option value="" disabled <?php echo empty($curTitle) ? 'selected' : ''; ?>>Title</option>
                                            <option value="Master" <?php echo ($curTitle === 'Master' || $curTitle === 'Mstr') ? 'selected' : ''; ?>>Master</option>
                                            <option value="Miss" <?php echo ($curTitle === 'Miss') ? 'selected' : ''; ?>>Miss</option>
                                            <option value="Mr" <?php echo ($curTitle === 'Mr') ? 'selected' : ''; ?>>Mr</option>
                                            <option value="Ms" <?php echo ($curTitle === 'Ms') ? 'selected' : ''; ?>>Ms</option>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <input type="text" name="passenger_first_name[]" id="paxFirstName_<?php echo $p_index; ?>" class="field-input pax-field-input" required placeholder="First Name/Given Name" value="<?php echo htmlspecialchars($curFName); ?>" oninput="syncPaxFullName(<?php echo $p_index; ?>)" style="width: 100%; height: 42px; padding: 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; box-sizing: border-box; background: #fff; color: #334155;">
                                </div>
                                <div>
                                    <input type="text" name="passenger_last_name[]" id="paxLastName_<?php echo $p_index; ?>" class="field-input pax-field-input" required placeholder="Last Name/Surname" value="<?php echo htmlspecialchars($curLName); ?>" oninput="syncPaxFullName(<?php echo $p_index; ?>)" style="width: 100%; height: 42px; padding: 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; box-sizing: border-box; background: #fff; color: #334155;">
                                </div>
                                <div>
                                    <div style="position: relative; width: 100%;">
                                        <input type="<?php echo !empty($curDob) ? 'date' : 'text'; ?>" 
                                               name="passenger_dob[]" 
                                               class="field-input dob-input pax-field-input pax-date-input" 
                                               required 
                                               placeholder="D.O.B" 
                                               value="<?php echo htmlspecialchars($curDob); ?>" 
                                               onfocus="(this.type='date')" 
                                               onblur="if(!this.value)this.type='text'" 
                                               onclick="try{this.showPicker()}catch(e){}"
                                               min="<?php echo date('Y-m-d', strtotime('-12 years', strtotime($flight_dep_date))); ?>" 
                                               max="<?php echo date('Y-m-d', strtotime('-2 years', strtotime($flight_dep_date))); ?>" 
                                               data-travel-date="<?php echo htmlspecialchars($flight_dep_date); ?>" 
                                               onchange="calculatePassengerAge(this)" 
                                               style="width: 100%; height: 42px; padding: 8px 36px 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; box-sizing: border-box; background: #fff; color: #334155;">
                                        <i class="fa-regular fa-calendar-days" onclick="var inp=this.previousElementSibling; if(inp){inp.type='date'; inp.focus(); try{inp.showPicker()}catch(e){}}" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #0284c7; font-size: 15px; cursor: pointer;"></i>
                                    </div>
                                </div>
                            </div>

                            <?php if ($is_intl): ?>
                            <div style="font-size: 13.5px; font-weight: 700; color: #1e293b; margin: 16px 0 10px 0;">Passport Details</div>
                            <div class="pax-grid-passport" style="display: grid; grid-template-columns: 1.5fr 1.8fr 1.8fr 1.5fr; gap: 12px; margin-bottom: 14px;">
                                <div>
                                    <select name="passenger_nationality[]" class="field-input pax-field-input pax-select-custom" style="width: 100%; height: 42px; padding: 8px 30px 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; background-color: #fff; color: #334155;">
                                        <option value="" disabled <?php echo empty($curNationality) ? 'selected' : ''; ?>>Nationality</option>
                                        <option value="Indian" <?php echo ($curNationality === 'Indian') ? 'selected' : ''; ?>>Indian</option>
                                        <option value="Emirati" <?php echo ($curNationality === 'Emirati') ? 'selected' : ''; ?>>Emirati</option>
                                        <option value="Saudi" <?php echo ($curNationality === 'Saudi') ? 'selected' : ''; ?>>Saudi</option>
                                        <option value="American" <?php echo ($curNationality === 'American') ? 'selected' : ''; ?>>American</option>
                                        <option value="British" <?php echo ($curNationality === 'British') ? 'selected' : ''; ?>>British</option>
                                        <option value="Singaporean" <?php echo ($curNationality === 'Singaporean') ? 'selected' : ''; ?>>Singaporean</option>
                                    </select>
                                </div>
                                <div>
                                    <input type="text" name="passenger_passport_no[]" class="field-input pax-field-input" required placeholder="Passport No." value="<?php echo htmlspecialchars($curPassportNo); ?>" style="width: 100%; height: 42px; padding: 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; text-transform: uppercase; box-sizing: border-box; background: #fff; color: #334155;">
                                </div>
                                <div>
                                    <div style="position: relative; width: 100%;">
                                        <input type="<?php echo !empty($curPassportExp) ? 'date' : 'text'; ?>" 
                                               name="passenger_passport_expiry[]" 
                                               class="field-input pax-field-input pax-date-input" 
                                               required 
                                               placeholder="Passport Expiry" 
                                               value="<?php echo htmlspecialchars($curPassportExp); ?>" 
                                               onfocus="(this.type='date')" 
                                               onblur="if(!this.value)this.type='text'" 
                                               onclick="try{this.showPicker()}catch(e){}"
                                               min="<?php echo date('Y-m-d', strtotime('+6 months', strtotime($flight_dep_date))); ?>" 
                                               style="width: 100%; height: 42px; padding: 8px 36px 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; box-sizing: border-box; background: #fff; color: #334155;">
                                        <i class="fa-regular fa-calendar-days" onclick="var inp=this.previousElementSibling; if(inp){inp.type='date'; inp.focus(); try{inp.showPicker()}catch(e){}}" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #0284c7; font-size: 15px; cursor: pointer;"></i>
                                    </div>
                                </div>
                                <div>
                                    <select name="passenger_issuing_country[]" class="field-input pax-field-input pax-select-custom" style="width: 100%; height: 42px; padding: 8px 30px 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; background-color: #fff; color: #334155;">
                                        <option value="" disabled <?php echo empty($curIssuingCnt) ? 'selected' : ''; ?>>Issuing Country</option>
                                        <option value="India" <?php echo ($curIssuingCnt === 'India') ? 'selected' : ''; ?>>India</option>
                                        <option value="United Arab Emirates" <?php echo ($curIssuingCnt === 'United Arab Emirates') ? 'selected' : ''; ?>>United Arab Emirates</option>
                                        <option value="Saudi Arabia" <?php echo ($curIssuingCnt === 'Saudi Arabia') ? 'selected' : ''; ?>>Saudi Arabia</option>
                                        <option value="United States" <?php echo ($curIssuingCnt === 'United States') ? 'selected' : ''; ?>>United States</option>
                                        <option value="United Kingdom" <?php echo ($curIssuingCnt === 'United Kingdom') ? 'selected' : ''; ?>>United Kingdom</option>
                                    </select>
                                </div>
                            </div>
                            <div style="margin-bottom: 12px;">
                                <select name="passenger_visa_type[]" class="field-input pax-field-input pax-select-custom" style="max-width: 260px; height: 42px; padding: 8px 30px 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; background-color: #fff; color: #334155;">
                                    <option value="" disabled <?php echo empty($curVisaType) ? 'selected' : ''; ?>>Visa Type</option>
                                    <option value="TOURIST / VISIT VISA" <?php echo ($curVisaType === 'TOURIST / VISIT VISA' || $curVisaType === 'Tourist Visa' || $curVisaType === 'Visit Visa') ? 'selected' : ''; ?>>Tourist / Visit Visa</option>
                                    <option value="STUDENT VISA" <?php echo ($curVisaType === 'STUDENT VISA' || $curVisaType === 'Student Visa') ? 'selected' : ''; ?>>Student Visa</option>
                                    <option value="PERMANENT RESIDENT VISA" <?php echo ($curVisaType === 'PERMANENT RESIDENT VISA' || $curVisaType === 'Residence Visa') ? 'selected' : ''; ?>>Residence / PR Visa</option>
                                    <option value="JOINING FAMILY VISA" <?php echo ($curVisaType === 'JOINING FAMILY VISA' || $curVisaType === 'Family Visa') ? 'selected' : ''; ?>>Joining Family Visa</option>
                                    <option value="OTHERS (SPECIFY)" <?php echo ($curVisaType === 'OTHERS (SPECIFY)') ? 'selected' : ''; ?>>Others (Specify)</option>
                                </select>
                            </div>

                            <!-- Optional Section Toggle (Screenshot 3) -->
                            <div style="margin-top: 10px;">
                                <a href="javascript:void(0);" onclick="toggleOptionalFields(<?php echo $p_index; ?>)" id="optToggleLink_<?php echo $p_index; ?>" style="color: #0284c7; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;"><?php echo !empty($curResidence) ? '- Optional' : '+ Optional'; ?></a>
                                
                                <div id="optContainer_<?php echo $p_index; ?>" style="margin-top: 14px; display: <?php echo !empty($curResidence) ? 'block' : 'none'; ?>;">
                                    <div class="floating-notch-box" style="position: relative; width: 100%; max-width: 240px; margin-bottom: 14px;">
                                        <label class="floating-notch-label" style="position: absolute; top: -8px; left: 10px; background: #ffffff; padding: 0 4px; font-size: 11px; font-weight: 600; color: #64748b; z-index: 2; pointer-events: none; line-height: 1;">Country</label>
                                        <select name="passenger_residence_country[]" class="field-input pax-field-input pax-select-custom" style="width: 100%; height: 42px; padding: 8px 30px 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; background-color: #fff; color: #334155;">
                                            <option value="" disabled <?php echo empty($curResidence) ? 'selected' : ''; ?>>Country</option>
                                            <option value="INDIA" <?php echo ($curResidence === 'INDIA' || $curResidence === 'India') ? 'selected' : ''; ?>>INDIA</option>
                                            <option value="UNITED ARAB EMIRATES" <?php echo ($curResidence === 'UNITED ARAB EMIRATES' || $curResidence === 'United Arab Emirates') ? 'selected' : ''; ?>>UNITED ARAB EMIRATES</option>
                                            <option value="SAUDI ARABIA" <?php echo ($curResidence === 'SAUDI ARABIA' || $curResidence === 'Saudi Arabia') ? 'selected' : ''; ?>>SAUDI ARABIA</option>
                                            <option value="UNITED STATES" <?php echo ($curResidence === 'UNITED STATES' || $curResidence === 'United States') ? 'selected' : ''; ?>>UNITED STATES</option>
                                            <option value="UNITED KINGDOM" <?php echo ($curResidence === 'UNITED KINGDOM' || $curResidence === 'United Kingdom') ? 'selected' : ''; ?>>UNITED KINGDOM</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endfor; ?>

                    <!-- Infant Passenger Cards (Screenshot 3) -->
                    <?php for ($i_cnt = 1; $i_cnt <= $infant_count; $i_cnt++): $p_index++; 
                        $p_arr_idx = $p_index - 1;
                        $curTitle       = !empty($savedReview['passenger_title'][$p_arr_idx]) ? $savedReview['passenger_title'][$p_arr_idx] : '';
                        $curFName       = !empty($savedReview['passenger_first_name'][$p_arr_idx]) ? $savedReview['passenger_first_name'][$p_arr_idx] : '';
                        $curLName       = !empty($savedReview['passenger_last_name'][$p_arr_idx]) ? $savedReview['passenger_last_name'][$p_arr_idx] : '';
                        $curName        = !empty($savedReview['passenger_name'][$p_arr_idx]) ? $savedReview['passenger_name'][$p_arr_idx] : '';
                        if (empty($curFName) && empty($curLName) && !empty($curName)) {
                            $parts = explode(' ', $curName, 2);
                            $curFName = $parts[0] ?? '';
                            $curLName = $parts[1] ?? '';
                        }
                        $curDob         = !empty($savedReview['passenger_dob'][$p_arr_idx]) ? $savedReview['passenger_dob'][$p_arr_idx] : '';
                        $curAge         = !empty($savedReview['passenger_age'][$p_arr_idx]) ? $savedReview['passenger_age'][$p_arr_idx] : '';
                        $curGender      = !empty($savedReview['passenger_gender_' . $p_index]) ? $savedReview['passenger_gender_' . $p_index] : 'Male';
                        $curNationality = !empty($savedReview['passenger_nationality'][$p_arr_idx]) ? $savedReview['passenger_nationality'][$p_arr_idx] : '';
                        $curPassportNo  = !empty($savedReview['passenger_passport_no'][$p_arr_idx]) ? $savedReview['passenger_passport_no'][$p_arr_idx] : '';
                        $curPassportExp = !empty($savedReview['passenger_passport_expiry'][$p_arr_idx]) ? $savedReview['passenger_passport_expiry'][$p_arr_idx] : '';
                        $curIssuingCnt  = !empty($savedReview['passenger_issuing_country'][$p_arr_idx]) ? $savedReview['passenger_issuing_country'][$p_arr_idx] : '';
                        $curVisaType    = !empty($savedReview['passenger_visa_type'][$p_arr_idx]) ? $savedReview['passenger_visa_type'][$p_arr_idx] : '';
                        $curResidence   = !empty($savedReview['passenger_residence_country'][$p_arr_idx]) ? $savedReview['passenger_residence_country'][$p_arr_idx] : '';
                    ?>
                    <div class="passenger-card pax-card-intl" style="background: #ffffff; border-radius: 10px; margin-bottom: 16px; border: 1px solid #cbd5e1; overflow: hidden; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);">
                        <div class="pax-card-header" onclick="togglePaxCard(<?php echo $p_index; ?>)" style="background: #f1f5f9; padding: 12px 18px; display: flex; justify-content: space-between; align-items: center; cursor: pointer; user-select: none; border-bottom: 1px solid #e2e8f0;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <i class="fa-solid fa-chevron-up" id="paxIcon_<?php echo $p_index; ?>" style="color: #64748b; font-size: 12px; transition: transform 0.2s ease;"></i>
                                <strong style="font-size: 14.5px; color: #1e293b; font-weight: 800;">Infant x <?php echo $i_cnt; ?></strong>
                            </div>
                            <div style="width: 26px; height: 26px; border-radius: 50%; border: 1.5px solid #0284c7; display: flex; align-items: center; justify-content: center; color: #0284c7; font-size: 11px; background: #ffffff;">
                                <i class="fa-solid fa-chevron-up" id="paxCircleIcon_<?php echo $p_index; ?>"></i>
                            </div>
                        </div>

                        <div id="paxBody_<?php echo $p_index; ?>" style="padding: 20px;">
                            <input type="hidden" name="passenger_type[]" value="Infant">
                            <input type="hidden" name="passenger_name[]" id="hidden_pax_name_<?php echo $p_index; ?>" value="<?php echo htmlspecialchars($curName); ?>">
                            <input type="hidden" name="passenger_age[]" id="hidden_pax_age_<?php echo $p_index; ?>" value="<?php echo htmlspecialchars($curAge); ?>" class="age-input">
                            <input type="hidden" name="passenger_gender_<?php echo $p_index; ?>" id="hidden_pax_gender_<?php echo $p_index; ?>" value="<?php echo htmlspecialchars($curGender); ?>">

                            <!-- Row 1: Title (Notch Label), First Name, Last Name, DOB -->
                            <div class="pax-grid-4" style="display: grid; grid-template-columns: 1fr 2fr 2fr 1.5fr; gap: 12px; margin-top: 6px; margin-bottom: 14px;">
                                <div>
                                    <div class="floating-notch-box" style="position: relative; width: 100%;">
                                        <label class="floating-notch-label" style="position: absolute; top: -8px; left: 10px; background: #ffffff; padding: 0 4px; font-size: 11px; font-weight: 600; color: #64748b; z-index: 2; pointer-events: none; line-height: 1;">Title</label>
                                        <select name="passenger_title[]" class="field-input pax-field-input pax-select-custom" style="width: 100%; height: 42px; padding: 8px 30px 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; background-color: #fff; color: #334155;">
                                            <option value="" disabled <?php echo empty($curTitle) ? 'selected' : ''; ?>>Title</option>
                                            <option value="Master" <?php echo ($curTitle === 'Master' || $curTitle === 'Mstr') ? 'selected' : ''; ?>>Master</option>
                                            <option value="Miss" <?php echo ($curTitle === 'Miss') ? 'selected' : ''; ?>>Miss</option>
                                            <option value="Mr" <?php echo ($curTitle === 'Mr') ? 'selected' : ''; ?>>Mr</option>
                                            <option value="Ms" <?php echo ($curTitle === 'Ms') ? 'selected' : ''; ?>>Ms</option>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <input type="text" name="passenger_first_name[]" id="paxFirstName_<?php echo $p_index; ?>" class="field-input pax-field-input" required placeholder="First Name/Given Name" value="<?php echo htmlspecialchars($curFName); ?>" oninput="syncPaxFullName(<?php echo $p_index; ?>)" style="width: 100%; height: 42px; padding: 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; box-sizing: border-box; background: #fff; color: #334155;">
                                </div>
                                <div>
                                    <input type="text" name="passenger_last_name[]" id="paxLastName_<?php echo $p_index; ?>" class="field-input pax-field-input" required placeholder="Last Name/Surname" value="<?php echo htmlspecialchars($curLName); ?>" oninput="syncPaxFullName(<?php echo $p_index; ?>)" style="width: 100%; height: 42px; padding: 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; box-sizing: border-box; background: #fff; color: #334155;">
                                </div>
                                <div>
                                    <div style="position: relative; width: 100%;">
                                        <input type="<?php echo !empty($curDob) ? 'date' : 'text'; ?>" 
                                               name="passenger_dob[]" 
                                               class="field-input dob-input pax-field-input pax-date-input" 
                                               required 
                                               placeholder="D.O.B" 
                                               value="<?php echo htmlspecialchars($curDob); ?>" 
                                               onfocus="(this.type='date')" 
                                               onblur="if(!this.value)this.type='text'" 
                                               onclick="try{this.showPicker()}catch(e){}"
                                               min="<?php echo date('Y-m-d', strtotime('-2 years', strtotime($flight_dep_date))); ?>" 
                                               max="<?php echo date('Y-m-d', strtotime($flight_dep_date)); ?>" 
                                               data-travel-date="<?php echo htmlspecialchars($flight_dep_date); ?>" 
                                               onchange="calculatePassengerAge(this)" 
                                               style="width: 100%; height: 42px; padding: 8px 36px 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; box-sizing: border-box; background: #fff; color: #334155;">
                                        <i class="fa-regular fa-calendar-days" onclick="var inp=this.previousElementSibling; if(inp){inp.type='date'; inp.focus(); try{inp.showPicker()}catch(e){}}" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #0284c7; font-size: 15px; cursor: pointer;"></i>
                                    </div>
                                </div>
                            </div>

                            <?php if ($is_intl): ?>
                            <div style="font-size: 13.5px; font-weight: 700; color: #1e293b; margin: 16px 0 10px 0;">Passport Details</div>
                            <div class="pax-grid-passport" style="display: grid; grid-template-columns: 1.5fr 1.8fr 1.8fr 1.5fr; gap: 12px; margin-bottom: 14px;">
                                <div>
                                    <select name="passenger_nationality[]" class="field-input pax-field-input pax-select-custom" style="width: 100%; height: 42px; padding: 8px 30px 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; background-color: #fff; color: #334155;">
                                        <option value="" disabled <?php echo empty($curNationality) ? 'selected' : ''; ?>>Nationality</option>
                                        <option value="Indian" <?php echo ($curNationality === 'Indian') ? 'selected' : ''; ?>>Indian</option>
                                        <option value="Emirati" <?php echo ($curNationality === 'Emirati') ? 'selected' : ''; ?>>Emirati</option>
                                        <option value="American" <?php echo ($curNationality === 'American') ? 'selected' : ''; ?>>American</option>
                                        <option value="British" <?php echo ($curNationality === 'British') ? 'selected' : ''; ?>>British</option>
                                    </select>
                                </div>
                                <div>
                                    <input type="text" name="passenger_passport_no[]" class="field-input pax-field-input" required placeholder="Passport No." value="<?php echo htmlspecialchars($curPassportNo); ?>" style="width: 100%; height: 42px; padding: 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; text-transform: uppercase; box-sizing: border-box; background: #fff; color: #334155;">
                                </div>
                                <div>
                                    <div style="position: relative; width: 100%;">
                                        <input type="<?php echo !empty($curPassportExp) ? 'date' : 'text'; ?>" 
                                               name="passenger_passport_expiry[]" 
                                               class="field-input pax-field-input pax-date-input" 
                                               required 
                                               placeholder="Passport Expiry" 
                                               value="<?php echo htmlspecialchars($curPassportExp); ?>" 
                                               onfocus="(this.type='date')" 
                                               onblur="if(!this.value)this.type='text'" 
                                               onclick="try{this.showPicker()}catch(e){}"
                                               min="<?php echo date('Y-m-d', strtotime('+6 months', strtotime($flight_dep_date))); ?>" 
                                               style="width: 100%; height: 42px; padding: 8px 36px 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; box-sizing: border-box; background: #fff; color: #334155;">
                                        <i class="fa-regular fa-calendar-days" onclick="var inp=this.previousElementSibling; if(inp){inp.type='date'; inp.focus(); try{inp.showPicker()}catch(e){}}" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #0284c7; font-size: 15px; cursor: pointer;"></i>
                                    </div>
                                </div>
                                <div>
                                    <select name="passenger_issuing_country[]" class="field-input pax-field-input pax-select-custom" style="width: 100%; height: 42px; padding: 8px 30px 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; background-color: #fff; color: #334155;">
                                        <option value="" disabled <?php echo empty($curIssuingCnt) ? 'selected' : ''; ?>>Issuing Country</option>
                                        <option value="India" <?php echo ($curIssuingCnt === 'India') ? 'selected' : ''; ?>>India</option>
                                        <option value="United Arab Emirates" <?php echo ($curIssuingCnt === 'United Arab Emirates') ? 'selected' : ''; ?>>United Arab Emirates</option>
                                        <option value="United States" <?php echo ($curIssuingCnt === 'United States') ? 'selected' : ''; ?>>United States</option>
                                    </select>
                                </div>
                            </div>
                            <div style="margin-bottom: 12px;">
                                <select name="passenger_visa_type[]" class="field-input pax-field-input pax-select-custom" style="max-width: 260px; height: 42px; padding: 8px 30px 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; background-color: #fff; color: #334155;">
                                    <option value="" disabled <?php echo empty($curVisaType) ? 'selected' : ''; ?>>Visa Type</option>
                                    <option value="TOURIST / VISIT VISA" <?php echo ($curVisaType === 'TOURIST / VISIT VISA' || $curVisaType === 'Tourist Visa' || $curVisaType === 'Visit Visa') ? 'selected' : ''; ?>>Tourist / Visit Visa</option>
                                    <option value="PERMANENT RESIDENT VISA" <?php echo ($curVisaType === 'PERMANENT RESIDENT VISA' || $curVisaType === 'Residence Visa') ? 'selected' : ''; ?>>Residence / PR Visa</option>
                                    <option value="JOINING FAMILY VISA" <?php echo ($curVisaType === 'JOINING FAMILY VISA' || $curVisaType === 'Family Visa') ? 'selected' : ''; ?>>Joining Family Visa</option>
                                    <option value="OTHERS (SPECIFY)" <?php echo ($curVisaType === 'OTHERS (SPECIFY)') ? 'selected' : ''; ?>>Others (Specify)</option>
                                </select>
                            </div>

                            <!-- Optional Section Toggle (Screenshot 3 - Infant has - Optional expanded showing Country) -->
                            <div style="margin-top: 10px;">
                                <a href="javascript:void(0);" onclick="toggleOptionalFields(<?php echo $p_index; ?>)" id="optToggleLink_<?php echo $p_index; ?>" style="color: #0284c7; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;"><?php echo !empty($curResidence) ? '- Optional' : '+ Optional'; ?></a>
                                
                                <div id="optContainer_<?php echo $p_index; ?>" style="margin-top: 14px; display: <?php echo !empty($curResidence) ? 'block' : 'none'; ?>;">
                                    <div class="floating-notch-box" style="position: relative; width: 100%; max-width: 240px; margin-bottom: 14px;">
                                        <label class="floating-notch-label" style="position: absolute; top: -8px; left: 10px; background: #ffffff; padding: 0 4px; font-size: 11px; font-weight: 600; color: #64748b; z-index: 2; pointer-events: none; line-height: 1;">Country</label>
                                        <select name="passenger_residence_country[]" class="field-input pax-field-input pax-select-custom" style="width: 100%; height: 42px; padding: 8px 30px 8px 12px; border: 1.5px solid #cbd5e1; border-radius: 6px; font-size: 13.5px; background-color: #fff; color: #334155;">
                                            <option value="" disabled <?php echo empty($curResidence) ? 'selected' : ''; ?>>Country</option>
                                            <option value="INDIA" <?php echo ($curResidence === 'INDIA' || $curResidence === 'India') ? 'selected' : ''; ?>>INDIA</option>
                                            <option value="UNITED ARAB EMIRATES" <?php echo ($curResidence === 'UNITED ARAB EMIRATES' || $curResidence === 'United Arab Emirates') ? 'selected' : ''; ?>>UNITED ARAB EMIRATES</option>
                                            <option value="UNITED STATES" <?php echo ($curResidence === 'UNITED STATES' || $curResidence === 'United States') ? 'selected' : ''; ?>>UNITED STATES</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endfor; ?>

                    <?php if ($is_intl): ?>
                    <!-- Mandatory Return Ticket Checkbox (Screenshot 1) -->
                    <div style="margin: 18px 0 24px 0; display: flex; align-items: center; gap: 8px;">
                        <input type="checkbox" id="mandatoryReturnTicket" checked required style="accent-color: #0284c7; width: 16px; height: 16px; cursor: pointer;">
                        <label for="mandatoryReturnTicket" style="font-size: 13px; color: #1e293b; font-weight: 600; cursor: pointer;">Return ticket is mandatory for Visit/ Tourism Visa</label>
                    </div>
                    <?php endif; ?>

                    <!-- Section Header: Contact Information (Screenshot 1) -->
                    <?php
                        $curContactName  = !empty($savedReview['contact_name']) ? $savedReview['contact_name'] : ($sessionUserName ?: '');
                        $curContactEmail = !empty($savedReview['contact_email']) ? $savedReview['contact_email'] : ($sessionUserEmail ?: '');
                        $curContactPhone = !empty($savedReview['contact_phone']) ? $savedReview['contact_phone'] : ($cleanPhone ?: ($sessionUserPhone ?: ''));
                        $curContactDial  = !empty($savedReview['contact_country_code']) ? $savedReview['contact_country_code'] : '+91';
                        $curGstNumber    = !empty($savedReview['gst_number']) ? $savedReview['gst_number'] : '';
                        $curGstCompany   = !empty($savedReview['gst_company']) ? $savedReview['gst_company'] : '';
                    ?>
                    <div style="margin-top: 28px; margin-bottom: 24px;">
                        <h2 style="font-size: 20px; font-weight: 800; color: #1e293b; margin: 0 0 14px 0;">Contact Information</h2>

                        <!-- Contact Information Card (Screenshot 1) -->
                        <div class="contact-info-card" style="background: #ffffff; border-radius: 10px; border: 1px solid #cbd5e1; overflow: hidden; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);">
                            <!-- Top Banner: Your ticket and flights information will be sent here.. (Screenshot 1) -->
                            <div style="background: #f1f5f9; padding: 12px 18px; display: flex; align-items: center; gap: 10px; border-bottom: 1px solid #e2e8f0;">
                                <div style="width: 24px; height: 24px; border-radius: 50%; background: #0f172a; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 11px;">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <span style="font-size: 13.5px; font-weight: 700; color: #1e293b;">Your ticket and flights information will be sent here..</span>
                            </div>

                            <div style="padding: 20px;">
                                <input type="hidden" name="contact_name" id="hidden_contact_name" value="<?php echo htmlspecialchars($curContactName); ?>">

                                <!-- Inputs: Country Code + Mobile Number & Email (Screenshot 1) -->
                                <div class="contact-inputs-grid" style="margin-bottom: 16px;">
                                    <!-- Mobile with Calling Code Flag Dropdown -->
                                    <div style="display: flex; border: 1px solid #cbd5e1; border-radius: 6px; overflow: hidden; background: #ffffff;">
                                        <select name="contact_country_code" style="border: none; background: #f8fafc; padding: 10px 12px; font-size: 13px; font-weight: 600; color: #334155; border-right: 1px solid #cbd5e1; cursor: pointer; outline: none;">
                                            <option value="+91" <?php echo ($curContactDial === '+91') ? 'selected' : ''; ?>>🇮🇳 +91</option>
                                            <option value="+971" <?php echo ($curContactDial === '+971') ? 'selected' : ''; ?>>🇦🇪 +971</option>
                                            <option value="+966" <?php echo ($curContactDial === '+966') ? 'selected' : ''; ?>>🇸🇦 +966</option>
                                            <option value="+974" <?php echo ($curContactDial === '+974') ? 'selected' : ''; ?>>🇶🇦 +974</option>
                                            <option value="+968" <?php echo ($curContactDial === '+968') ? 'selected' : ''; ?>>🇴🇲 +968</option>
                                            <option value="+965" <?php echo ($curContactDial === '+965') ? 'selected' : ''; ?>>🇰🇼 +965</option>
                                            <option value="+973" <?php echo ($curContactDial === '+973') ? 'selected' : ''; ?>>🇧🇭 +973</option>
                                            <option value="+65" <?php echo ($curContactDial === '+65') ? 'selected' : ''; ?>>🇸🇬 +65</option>
                                            <option value="+1" <?php echo ($curContactDial === '+1') ? 'selected' : ''; ?>>🇺🇸 +1</option>
                                            <option value="+44" <?php echo ($curContactDial === '+44') ? 'selected' : ''; ?>>🇬🇧 +44</option>
                                            <option value="+61" <?php echo ($curContactDial === '+61') ? 'selected' : ''; ?>>🇦🇺 +61</option>
                                        </select>
                                        <input type="tel" name="contact_phone" class="field-input" required value="<?php echo htmlspecialchars($curContactPhone); ?>" placeholder="81234 56789" style="flex: 1; border: none; padding: 10px 14px; font-size: 13.5px; outline: none;">
                                    </div>

                                    <!-- Email Address Input -->
                                    <div style="border: 1px solid #cbd5e1; border-radius: 6px; overflow: hidden; background: #ffffff;">
                                        <input type="email" name="contact_email" class="field-input" required value="<?php echo htmlspecialchars($curContactEmail); ?>" placeholder="Email" style="width: 100%; border: none; padding: 10px 14px; font-size: 13.5px; outline: none; box-sizing: border-box;">
                                    </div>
                                </div>

                                <!-- GST Subcard (Screenshot 1) -->
                                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 18px; display: flex; justify-content: space-between; align-items: center; gap: 14px; flex-wrap: wrap;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <div style="width: 34px; height: 34px; border-radius: 6px; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                                            <i class="fa-solid fa-receipt"></i>
                                        </div>
                                        <div>
                                            <div style="font-size: 13px; font-weight: 700; color: #1e293b;">Use GSTIN for this booking <span style="font-size: 11.5px; color: #64748b; font-weight: 500;">(Optional)</span></div>
                                            <div style="font-size: 11px; color: #64748b; margin-top: 2px;">Claim credit of GST charges. Your taxes may get updated post submitting your GST details</div>
                                        </div>
                                    </div>
                                    <label style="cursor: pointer; display: flex; align-items: center; gap: 6px; font-size: 12.5px; color: #334155; font-weight: 600; white-space: nowrap;">
                                        <input type="checkbox" id="gstToggle" onchange="toggleGstSection(this.checked)" <?php echo !empty($curGstNumber) ? 'checked' : ''; ?> style="accent-color: #0284c7; width: 16px; height: 16px;">
                                        Please include my GST number
                                    </label>
                                </div>

                                <!-- Expandable GST Inputs -->
                                <div id="gstFieldsSection" style="display: <?php echo !empty($curGstNumber) ? 'grid' : 'none'; ?>; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 12px; background: #f8fafc; padding: 14px 18px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                    <div>
                                        <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">GSTIN Number</label>
                                        <input type="text" name="gst_number" value="<?php echo htmlspecialchars($curGstNumber); ?>" placeholder="27AAAAA0000A1Z5" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; box-sizing: border-box;">
                                    </div>
                                    <div>
                                        <label style="font-size: 12px; font-weight: 700; color: #334155; display: block; margin-bottom: 4px;">Registered Company Name</label>
                                        <input type="text" name="gst_company" value="<?php echo htmlspecialchars($curGstCompany); ?>" placeholder="Voyogo Solutions Pvt Ltd" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; box-sizing: border-box;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit to Add-on Services (Screenshot 4 & 5) -->
                    <div style="text-align: right; margin-bottom: 30px;">
                        <button type="submit" id="continueToAddonsBtn" style="padding: 16px 40px; font-size: 16.5px; font-weight: 800; color: #ffffff; background: linear-gradient(135deg, #0d3470, #2563eb); border: none; border-radius: 10px; cursor: pointer; box-shadow: 0 4px 15px rgba(37,99,235,0.3); transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 10px;">
                            <span>Continue to Add-on Services</span> <i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>

                </form>
            </div>

            <!-- Right Column: Sticky Fare Details & Promo Code Sidebar (Screenshots 1 & 2) -->
            <div>
                <div style="position: sticky; top: 90px; display: flex; flex-direction: column; gap: 18px;">
                    
                    <!-- 1. Fare Details Card (Screenshots 1 & 2) -->
                    <div class="f-fare-details-box" style="background: #ffffff; border-radius: 12px; padding: 20px; box-shadow: 0 4px 20px rgba(0,32,90,0.04); border: 1px solid #e2e8f0;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px;">
                            <strong style="font-size: 15px; color: #0f172a; font-weight: 700;">Fare Details</strong>
                            <span style="font-size: 13px; color: #0284c7; font-weight: 600;"><?php echo $total_travelers_review; ?> Traveller<?php echo $total_travelers_review > 1 ? 's' : ''; ?></span>
                        </div>

                        <!-- Base Fare Item with Subrow (Toggleable +/-) (Screenshot 3) -->
                        <div class="f-fare-group" style="margin-bottom: 12px;">
                            <div class="f-fare-row f-fare-parent" onclick="toggleFareBreakdown(this);" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px; cursor: pointer;" title="Click to expand/collapse Base Fare breakdown">
                                <span class="f-fare-label" style="font-size: 13.5px; font-weight: 600; color: #1e293b; display: flex; align-items: center; gap: 8px;">
                                    <span class="f-fare-toggle-circle" style="display: inline-flex; align-items: center; justify-content: center; width: 18px; height: 18px; border-radius: 50%; border: 1.5px solid #0284c7; color: #0284c7; font-size: 13px; font-weight: 700; line-height: 1; user-select: none;">+</span> Base Fare
                                </span>
                                <strong style="color: #0f172a; font-size: 13.5px;">₹ <span id="summaryBaseFare"><?php echo number_format($fBaseFare); ?></span></strong>
                            </div>
                            <div class="f-fare-subitems" style="display: none; flex-direction: column; gap: 6px; padding: 8px 12px; background: #f8fafc; border-radius: 6px; margin-top: 6px; border-left: 2px solid #cbd5e1;">
                                <div class="f-fare-subrow" style="display: flex; justify-content: space-between; font-size: 12px; color: #475569;">
                                    <span>Adult (<?php echo $adult_count; ?> X ₹ <?php echo number_format(round($fBaseFare / max(1, $total_travelers_review))); ?>)</span>
                                    <span style="font-weight: 600; color: #334155;">₹ <?php echo number_format($adultBaseFare); ?></span>
                                </div>
                                <?php if ($child_count > 0): ?>
                                <div class="f-fare-subrow" style="display: flex; justify-content: space-between; font-size: 12px; color: #475569;">
                                    <span>Child (<?php echo $child_count; ?> X ₹ <?php echo number_format(round($fBaseFare / max(1, $total_travelers_review))); ?>)</span>
                                    <span style="font-weight: 600; color: #334155;">₹ <?php echo number_format($childBaseFare); ?></span>
                                </div>
                                <?php endif; ?>
                                <?php if ($infant_count > 0): ?>
                                <div class="f-fare-subrow" style="display: flex; justify-content: space-between; font-size: 12px; color: #475569;">
                                    <span>Infant (<?php echo $infant_count; ?>)</span>
                                    <span style="font-weight: 600; color: #334155;">₹ <?php echo number_format($infantBaseFare); ?></span>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Tax & Charges Item with Subrows (Toggleable +/-) (Screenshot 3) -->
                        <div class="f-fare-group" style="margin-bottom: 12px;">
                            <div class="f-fare-row f-fare-parent" onclick="toggleFareBreakdown(this);" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px; cursor: pointer;" title="Click to expand/collapse Tax & Charges breakdown">
                                <span class="f-fare-label" style="font-size: 13.5px; font-weight: 600; color: #1e293b; display: flex; align-items: center; gap: 8px;">
                                    <span class="f-fare-toggle-circle" style="display: inline-flex; align-items: center; justify-content: center; width: 18px; height: 18px; border-radius: 50%; border: 1.5px solid #0284c7; color: #0284c7; font-size: 13px; font-weight: 700; line-height: 1; user-select: none;">+</span> Tax & Charges
                                </span>
                                <strong style="color: #0f172a; font-size: 13.5px;">₹ <span id="summaryTaxes"><?php echo number_format($fTaxes); ?></span></strong>
                            </div>
                            <div class="f-fare-subitems" style="display: none; flex-direction: column; gap: 6px; padding: 8px 12px; background: #f8fafc; border-radius: 6px; margin-top: 6px; border-left: 2px solid #cbd5e1;">
                                <?php foreach ($airlineTaxes as $tax): ?>
                                <div class="f-fare-subrow" style="display: flex; justify-content: space-between; font-size: 12px; color: #475569;">
                                    <span><?php echo htmlspecialchars($tax['name']); ?></span>
                                    <span style="font-weight: 600; color: #334155;">₹ <?php echo number_format($tax['amount']); ?></span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Insurance Item with Subrows (Toggleable +/-) (Screenshot 3) -->
                        <div class="f-fare-group" id="fareGroupInsurance" style="display: none; margin-bottom: 12px;">
                            <div class="f-fare-row f-fare-parent" onclick="toggleFareBreakdown(this);" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px; cursor: pointer;" title="Click to expand/collapse Insurance breakdown">
                                <span class="f-fare-label" style="font-size: 13.5px; font-weight: 600; color: #1e293b; display: flex; align-items: center; gap: 8px;">
                                    <span class="f-fare-toggle-circle" style="display: inline-flex; align-items: center; justify-content: center; width: 18px; height: 18px; border-radius: 50%; border: 1.5px solid #0284c7; color: #0284c7; font-size: 13px; font-weight: 700; line-height: 1; user-select: none;">+</span> Insurance
                                </span>
                                <strong style="color: #0f172a; font-size: 13.5px;">₹ <span id="summaryInsurance"><?php echo number_format($initialInsurance); ?></span></strong>
                            </div>
                            <div class="f-fare-subitems" style="display: none; flex-direction: column; gap: 6px; padding: 8px 12px; background: #f8fafc; border-radius: 6px; margin-top: 6px; border-left: 2px solid #cbd5e1;">
                                <div class="f-fare-subrow" style="display: flex; justify-content: space-between; font-size: 12px; color: #475569;">
                                    <span>BasePremium</span>
                                    <span style="font-weight: 600; color: #334155;">₹ <span id="dispBasePremium"><?php echo number_format(169 * $total_travelers_review); ?></span></span>
                                </div>
                                <div class="f-fare-subrow" style="display: flex; justify-content: space-between; font-size: 12px; color: #475569;">
                                    <span>SGST</span>
                                    <span style="font-weight: 600; color: #334155;">₹ <span id="dispSGST"><?php echo number_format(15 * $total_travelers_review); ?></span></span>
                                </div>
                                <div class="f-fare-subrow" style="display: flex; justify-content: space-between; font-size: 12px; color: #475569;">
                                    <span>CGST</span>
                                    <span style="font-weight: 600; color: #334155;">₹ <span id="dispCGST"><?php echo number_format(15 * $total_travelers_review); ?></span></span>
                                </div>
                            </div>
                        </div>

                        <!-- Zero Cancellation / Refundable Upgrade Item -->
                        <div class="f-fare-group" id="fareGroupSafety" style="display: none; margin-bottom: 12px;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span class="f-fare-label" style="font-size: 13.5px; font-weight: 600; color: #1e293b; display: flex; align-items: center; gap: 8px;">
                                    <i class="fa-solid fa-shield-heart" style="color: #16a34a;"></i> <span id="summarySafetyLabel">Zero Cancellation</span>
                                </span>
                                <strong style="color: #0f172a; font-size: 13.5px;">₹ <span id="summarySafetyAmount">0</span></strong>
                            </div>
                        </div>

                        <!-- SSR / Add-on Services Group (If selected) -->
                        <div class="f-fare-group" id="summaryAddonsRow" style="display: none; margin-bottom: 12px;">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="font-size: 13px; font-weight: 600; color: #1e293b;">Add-on Services (SSR)</span>
                                <strong style="color: #2563eb; font-size: 13.5px;">₹ <span id="summaryAddons">0</span></strong>
                            </div>
                        </div>

                        <!-- Promo Discount Applied (Screenshots 1 & 2) -->
                        <div id="summaryDiscountRow" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                            <span style="font-size: 13px; font-weight: 600; color: #16a34a; display: flex; align-items: center; gap: 6px;">
                                <span style="background: #16a34a; color: #ffffff; width: 18px; height: 18px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 10px; font-weight: 900;">%</span>
                                Promo Discount Applied
                            </span>
                            <strong style="color: #16a34a; font-size: 13.5px;">- ₹ <span id="summaryDiscount"><?php echo number_format($displayDiscount); ?></span></strong>
                        </div>

                        <!-- Total Amount Row (Screenshots 1 & 2) -->
                        <div class="f-fare-total-row" style="display: flex; justify-content: space-between; align-items: center; padding: 12px 14px; background: #f1f5f9; border-radius: 6px; margin-top: 14px;">
                            <span style="font-size: 14px; font-weight: 700; color: #0f172a;">Total Amount:</span>
                            <span class="total-amount" style="font-size: 19px; font-weight: 800; color: #0f172a;">₹ <span id="summaryTotalAmount"><?php echo number_format($initialGrandTotal); ?></span></span>
                        </div>
                    </div>

                    <!-- 2. Promo Code Card (Screenshot 1) -->
                    <div class="promo-card" style="background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.03);">
                        <div class="promo-header" style="background: #86efac; padding: 10px 18px; font-size: 14px; font-weight: 700; color: #065f46; letter-spacing: 0.2px;">
                            Promo Code
                        </div>
                        <div class="promo-body" style="padding: 16px;">
                            <!-- Applied Promo Badge -->
                            <div class="promo-applied-banner" id="promoAppliedBanner" style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; padding: 10px 14px; margin-bottom: 14px;">
                                <div style="display: flex; align-items: center; justify-content: space-between;">
                                    <span style="font-weight: 800; font-size: 13px; color: #166534; display: flex; align-items: center; gap: 6px;">
                                        <i class="fa-solid fa-circle-percent" style="color: #16a34a; font-size: 15px;"></i>
                                        <span id="dispAppliedCode">ATFLY</span>
                                    </span>
                                    <span style="font-size: 11px; font-weight: 700; color: #16a34a; background: #dcfce7; padding: 2px 8px; border-radius: 12px; border: 1px solid #86efac;">APPLIED</span>
                                </div>
                                <div style="font-size: 11.5px; color: #15803d; font-weight: 500; margin-top: 4px;">
                                    Your Promocode has been applied you've saved ₹ <span id="dispAppliedSavings"><?php echo number_format($displayDiscount); ?></span>
                                </div>
                            </div>

                            <!-- Custom Promo Code Input Box -->
                            <div style="display: flex; gap: 8px; margin-bottom: 12px;">
                                <input type="text" id="promoCodeInput" placeholder="Enter Promo Code" style="flex: 1; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 12px; text-transform: uppercase;">
                                <button type="button" onclick="applyCustomPromoCode()" style="padding: 8px 14px; background: #0d3470; color: #ffffff; border: none; border-radius: 6px; font-weight: 700; font-size: 12px; cursor: pointer; transition: background 0.15s ease;">
                                    Apply
                                </button>
                            </div>
                            <div id="promoMsg" style="font-size: 11px; margin-bottom: 12px; display: none;"></div>

                            <div style="font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 10px;">
                                Choose from the offers below
                            </div>

                            <!-- Offer 1: ATRBL (Screenshot 1) -->
                            <div class="promo-offer-item" onclick="selectPromoOffer('ATRBL', 450, 'Applicable on RBL Bank Credit/Debit Cards, T&C Apply. Flat Off ₹ 450')" style="display: flex; align-items: flex-start; gap: 12px; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 8px; cursor: pointer; transition: all 0.2s ease; background: #ffffff;">
                                <input type="radio" name="promo_radio" id="promo_ATRBL" value="ATRBL" style="margin-top: 2px; accent-color: #16a34a;">
                                <div style="flex: 1;">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <strong style="font-size: 13px; font-weight: 800; color: #0f172a;">ATRBL</strong>
                                        <span style="font-size: 11px; font-weight: 800; color: #16a34a; background: #dcfce7; padding: 2px 7px; border-radius: 10px;">Save 450</span>
                                    </div>
                                    <div style="font-size: 11px; color: #64748b; margin-top: 2px; line-height: 1.35;">Applicable on RBL Bank Credit/Debit Cards, T&C Apply. Flat Off ₹ 450</div>
                                </div>
                            </div>

                            <!-- Offer 2: ZEROFEE (Screenshot 1) -->
                            <div class="promo-offer-item" onclick="selectPromoOffer('ZEROFEE', 350, '#NoConvenienceFee. Choose this promo to get a discount of ₹ 350')" style="display: flex; align-items: flex-start; gap: 12px; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 8px; cursor: pointer; transition: all 0.2s ease; background: #ffffff;">
                                <input type="radio" name="promo_radio" id="promo_ZEROFEE" value="ZEROFEE" style="margin-top: 2px; accent-color: #16a34a;">
                                <div style="flex: 1;">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <strong style="font-size: 13px; font-weight: 800; color: #0f172a;">ZEROFEE</strong>
                                        <span style="font-size: 11px; font-weight: 800; color: #16a34a; background: #dcfce7; padding: 2px 7px; border-radius: 10px;">Save 350</span>
                                    </div>
                                    <div style="font-size: 11px; color: #64748b; margin-top: 2px; line-height: 1.35;">#NoConvenienceFee. Choose this promo to get a discount of ₹ 350</div>
                                </div>
                            </div>

                            <!-- Offer 3: RAINYDEAL (Screenshot 1) -->
                            <div class="promo-offer-item" onclick="selectPromoOffer('RAINYDEAL', 218, '#AkbarSpecial - Choose this promo to enjoy a discount of ₹ 218')" style="display: flex; align-items: flex-start; gap: 12px; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 8px; cursor: pointer; transition: all 0.2s ease; background: #ffffff;">
                                <input type="radio" name="promo_radio" id="promo_RAINYDEAL" value="RAINYDEAL" style="margin-top: 2px; accent-color: #16a34a;">
                                <div style="flex: 1;">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <strong style="font-size: 13px; font-weight: 800; color: #0f172a;">RAINYDEAL</strong>
                                        <span style="font-size: 11px; font-weight: 800; color: #16a34a; background: #dcfce7; padding: 2px 7px; border-radius: 10px;">Save 218</span>
                                    </div>
                                    <div style="font-size: 11px; color: #64748b; margin-top: 2px; line-height: 1.35;">#AkbarSpecial - Choose this promo to enjoy a discount of ₹ 218</div>
                                </div>
                            </div>

                            <!-- Offer 4: ATAUDD (Screenshot 1) -->
                            <div class="promo-offer-item" onclick="selectPromoOffer('ATAUDD', 200, 'Applicable on AU Small Financial Bank Debit/Credit Card, T&C Apply. Flat Off ₹ 200')" style="display: flex; align-items: flex-start; gap: 12px; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 8px; cursor: pointer; transition: all 0.2s ease; background: #ffffff;">
                                <input type="radio" name="promo_radio" id="promo_ATAUDD" value="ATAUDD" style="margin-top: 2px; accent-color: #16a34a;">
                                <div style="flex: 1;">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <strong style="font-size: 13px; font-weight: 800; color: #0f172a;">ATAUDD</strong>
                                        <span style="font-size: 11px; font-weight: 800; color: #16a34a; background: #dcfce7; padding: 2px 7px; border-radius: 10px;">Save 200</span>
                                    </div>
                                    <div style="font-size: 11px; color: #64748b; margin-top: 2px; line-height: 1.35;">Applicable on AU Small Financial Bank Debit/Credit Card, T&C Apply. Flat Off ₹ 200</div>
                                </div>
                            </div>

                            <!-- Offer 5: ATDBS (Screenshot 1) -->
                            <div class="promo-offer-item" onclick="selectPromoOffer('ATDBS', 200, 'Applicable on DBS Bank Credit/Debit Cards, T&C Apply. Flat Off ₹ 200')" style="display: flex; align-items: flex-start; gap: 12px; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 8px; cursor: pointer; transition: all 0.2s ease; background: #ffffff;">
                                <input type="radio" name="promo_radio" id="promo_ATDBS" value="ATDBS" style="margin-top: 2px; accent-color: #16a34a;">
                                <div style="flex: 1;">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <strong style="font-size: 13px; font-weight: 800; color: #0f172a;">ATDBS</strong>
                                        <span style="font-size: 11px; font-weight: 800; color: #16a34a; background: #dcfce7; padding: 2px 7px; border-radius: 10px;">Save 200</span>
                                    </div>
                                    <div style="font-size: 11px; color: #64748b; margin-top: 2px; line-height: 1.35;">Applicable on DBS Bank Credit/Debit Cards, T&C Apply. Flat Off ₹ 200</div>
                                </div>
                            </div>

                            <!-- Offer 6: VOYOGO500 -->
                            <div class="promo-offer-item" onclick="selectPromoOffer('VOYOGO500', 500, 'Exclusive Voyogo Special. Flat ₹ 500 Instant Discount on all bookings!')" style="display: flex; align-items: flex-start; gap: 12px; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 8px; cursor: pointer; transition: all 0.2s ease; background: #ffffff;">
                                <input type="radio" name="promo_radio" id="promo_VOYOGO500" value="VOYOGO500" style="margin-top: 2px; accent-color: #16a34a;">
                                <div style="flex: 1;">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <strong style="font-size: 13px; font-weight: 800; color: #0f172a;">VOYOGO500</strong>
                                        <span style="font-size: 11px; font-weight: 800; color: #16a34a; background: #dcfce7; padding: 2px 7px; border-radius: 10px;">Save 500</span>
                                    </div>
                                    <div style="font-size: 11px; color: #64748b; margin-top: 2px; line-height: 1.35;">Exclusive Voyogo Special. Flat ₹ 500 Instant Discount on all bookings!</div>
                                </div>
                            </div>

                            <!-- Offer 7: ATFLY (Default Selected in Screenshot 1) -->
                            <div class="promo-offer-item active" onclick="selectPromoOffer('ATFLY', 0, 'Default Instant Web Discount. Instant Flat Off ₹ <?php echo number_format($displayDiscount); ?>')" style="display: flex; align-items: flex-start; gap: 12px; padding: 10px 12px; border: 1px solid #22c55e; border-radius: 8px; margin-bottom: 4px; cursor: pointer; transition: all 0.2s ease; background: #f0fdf4;">
                                <input type="radio" name="promo_radio" id="promo_ATFLY" value="ATFLY" checked style="margin-top: 2px; accent-color: #16a34a;">
                                <div style="flex: 1;">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <strong style="font-size: 13px; font-weight: 800; color: #0f172a;">ATFLY</strong>
                                        <span style="font-size: 11px; font-weight: 800; color: #16a34a; background: #dcfce7; padding: 2px 7px; border-radius: 10px;">Save <?php echo number_format($displayDiscount); ?></span>
                                    </div>
                                    <div style="font-size: 11px; color: #64748b; margin-top: 2px; line-height: 1.35;">Default Instant Web Discount. Instant Flat Off ₹ <?php echo number_format($displayDiscount); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Trust Badges -->
                    <div style="background: #ffffff; border-radius: 10px; border: 1px solid #e2e8f0; padding: 14px 16px; font-size: 12px; color: #475569; display: flex; flex-direction: column; gap: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-shield-halved" style="color: #2563eb; font-size: 15px;"></i>
                            <span style="font-weight: 600;">100% Safe & Instant Booking</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-envelope-circle-check" style="color: #16a34a; font-size: 15px;"></i>
                            <span style="font-weight: 600;">Instant E-Ticket Sent to Email</span>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<!-- JavaScript Interactivity -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
var baseFlightFare = <?php echo (float)$fBaseFare; ?>;
var taxesFare = <?php echo (float)$fTaxes; ?>;
var totalPax = <?php echo (int)$total_travelers_review; ?>;
var insurancePerPax = 199;
var isInsuranceIncluded = false;
var appliedDiscount = 0; // ATFLY is cosmetic display only — real deduction = 0
var appliedPromoCodeName = 'ATFLY';

function goBackToSearch() {
    var form = document.getElementById('backToSearchForm');
    if (form) {
        form.submit();
        return;
    }
    var fallbackUrl = <?php echo json_encode(!empty($back_search_url) ? $back_search_url : site_url('flight')); ?>;
    window.location.href = fallbackUrl;
}

function toggleFlightBox(type) {
    var body = document.getElementById('flightBoxBody_' + type);
    var icon = document.getElementById('iconToggle_' + type);
    var btn = document.getElementById('btnToggle_' + type);
    if (!body) return;
    
    var isHidden = (body.style.display === 'none');
    if (isHidden) {
        body.style.display = 'block';
        if (icon) {
            icon.className = 'fa-solid fa-chevron-up';
        }
        if (btn) {
            btn.title = 'Minimize';
        }
    } else {
        body.style.display = 'none';
        if (icon) {
            icon.className = 'fa-solid fa-chevron-down';
        }
        if (btn) {
            btn.title = 'Maximize';
        }
    }
}

function toggleFareBreakdown(triggerEl) {
    var group = triggerEl.closest('.f-fare-group');
    if (!group) return;
    var subitems = group.querySelector('.f-fare-subitems');
    var circleIcon = group.querySelector('.f-fare-toggle-circle');
    if (!subitems) return;

    var isHidden = (subitems.style.display === 'none' || window.getComputedStyle(subitems).display === 'none');
    if (isHidden) {
        subitems.style.display = 'flex';
        if (circleIcon) {
            circleIcon.textContent = '−';
            circleIcon.style.background = '#0284c7';
            circleIcon.style.color = '#ffffff';
            circleIcon.style.borderColor = '#0284c7';
        }
    } else {
        subitems.style.display = 'none';
        if (circleIcon) {
            circleIcon.textContent = '+';
            circleIcon.style.background = 'transparent';
            circleIcon.style.color = '#0284c7';
            circleIcon.style.borderColor = '#0284c7';
        }
    }
}

var zeroCancellationTotal = <?php echo 2365 * $total_travelers_review; ?>;
var refundableTotal = <?php echo 1467 * $total_travelers_review; ?>;
var selectedSafetyType = '';
var selectedSafetyAmount = 0;
var selectedFareTier = 'Value';
var fareTierDeltaTotal = 0;

function onSafetyRadioChange(type) {
    selectedSafetyType = type;
    if (type === 'zero_cancellation') {
        selectedSafetyAmount = zeroCancellationTotal;
        var cZero = document.getElementById('cardZeroCancellation');
        if (cZero) {
            cZero.style.borderColor = '#dc2626';
            cZero.style.background = '#fff5f5';
        }
        var rmZero = document.getElementById('removeZeroCancelLink');
        if (rmZero) rmZero.style.display = 'inline-block';

        var cRef = document.getElementById('cardRefundable');
        if (cRef) {
            cRef.style.borderColor = '#e2e8f0';
            cRef.style.background = '#f8fafc';
        }
        var rmRef = document.getElementById('removeRefundableLink');
        if (rmRef) rmRef.style.display = 'none';
        var rRef = document.getElementById('radioRefundable');
        if (rRef) rRef.checked = false;
    } else if (type === 'refundable') {
        selectedSafetyAmount = refundableTotal;
        var cRef = document.getElementById('cardRefundable');
        if (cRef) {
            cRef.style.borderColor = '#16a34a';
            cRef.style.background = '#f0fdf4';
        }
        var rmRef = document.getElementById('removeRefundableLink');
        if (rmRef) rmRef.style.display = 'inline-block';

        var cZero = document.getElementById('cardZeroCancellation');
        if (cZero) {
            cZero.style.borderColor = '#e2e8f0';
            cZero.style.background = '#f8fafc';
        }
        var rmZero = document.getElementById('removeZeroCancelLink');
        if (rmZero) rmZero.style.display = 'none';
        var rZero = document.getElementById('radioZeroCancellation');
        if (rZero) rZero.checked = false;
    }

    if (document.getElementById('form_safety_cancellation_type')) {
        document.getElementById('form_safety_cancellation_type').value = selectedSafetyType;
    }
    if (document.getElementById('form_safety_cancellation_amount')) {
        document.getElementById('form_safety_cancellation_amount').value = selectedSafetyAmount;
    }

    var safetyRow = document.getElementById('fareGroupSafety');
    if (safetyRow) {
        safetyRow.style.display = 'block';
        var lbl = document.getElementById('summarySafetyLabel');
        if (lbl) lbl.textContent = (type === 'zero_cancellation') ? 'Zero Cancellation' : 'Refundable Booking Upgrade';
        var amt = document.getElementById('summarySafetyAmount');
        if (amt) amt.textContent = selectedSafetyAmount.toLocaleString('en-IN');
    }

    recalculateAllFares();
}

function removeSafetyOption(type) {
    selectedSafetyType = '';
    selectedSafetyAmount = 0;

    var rZero = document.getElementById('radioZeroCancellation');
    if (rZero) rZero.checked = false;
    var rRef = document.getElementById('radioRefundable');
    if (rRef) rRef.checked = false;

    var cZero = document.getElementById('cardZeroCancellation');
    if (cZero) {
        cZero.style.borderColor = '#e2e8f0';
        cZero.style.background = '#f8fafc';
    }
    var rmZero = document.getElementById('removeZeroCancelLink');
    if (rmZero) rmZero.style.display = 'none';

    var cRef = document.getElementById('cardRefundable');
    if (cRef) {
        cRef.style.borderColor = '#e2e8f0';
        cRef.style.background = '#f8fafc';
    }
    var rmRef = document.getElementById('removeRefundableLink');
    if (rmRef) rmRef.style.display = 'none';

    if (document.getElementById('form_safety_cancellation_type')) {
        document.getElementById('form_safety_cancellation_type').value = '';
    }
    if (document.getElementById('form_safety_cancellation_amount')) {
        document.getElementById('form_safety_cancellation_amount').value = 0;
    }

    var safetyRow = document.getElementById('fareGroupSafety');
    if (safetyRow) {
        safetyRow.style.display = 'none';
    }

    recalculateAllFares();
}

function toggleTravelInsurance(include) {
    isInsuranceIncluded = include;
    var cb = document.getElementById('travelInsuranceCheckbox');
    if (cb) cb.checked = include;
    var linkBtn = document.getElementById('insuranceToggleBtn');
    if (linkBtn) linkBtn.textContent = include ? 'Remove' : '+ Add';

    var insCard = document.getElementById('cardInsurance');
    if (insCard) {
        insCard.style.borderColor = include ? '#2563eb' : '#e2e8f0';
        insCard.style.background = include ? '#f8fafc' : '#ffffff';
    }

    var insGroup = document.getElementById('fareGroupInsurance');
    if (insGroup) {
        insGroup.style.display = include ? 'block' : 'none';
    }

    if (document.getElementById('form_travel_insurance_selected')) {
        document.getElementById('form_travel_insurance_selected').value = include ? '1' : '0';
    }
    if (document.getElementById('form_insurance_amount')) {
        document.getElementById('form_insurance_amount').value = include ? (insurancePerPax * totalPax) : 0;
    }

    recalculateAllFares();
}

function toggleInsuranceLink() {
    toggleTravelInsurance(!isInsuranceIncluded);
}

var selectedOnwardTier = 'Value';
var onwardTierDelta = 0;
var selectedReturnTier = 'Value';
var returnTierDelta = 0;

function scrollToFareOptions(sector) {
    if (sector === 'return') {
        switchFareRouteSector('return');
    } else {
        switchFareRouteSector('onward');
    }
    var target = document.getElementById('moreFareOptionsSection');
    if (target) {
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        target.style.transition = 'box-shadow 0.3s ease, border-color 0.3s ease';
        target.style.boxShadow = '0 0 0 3px rgba(2, 132, 199, 0.4)';
        target.style.borderColor = '#0284c7';
        setTimeout(function() {
            target.style.boxShadow = '0 4px 20px rgba(0,32,90,0.04)';
            target.style.borderColor = '#e2e8f0';
        }, 1500);
    }
}

function switchFareRouteSector(sector) {
    if (sector && sector.indexOf('mc_') === 0) {
        var mcTabs = document.querySelectorAll('[id^="fareTab_mc_"]');
        for (var i = 0; i < mcTabs.length; i++) {
            mcTabs[i].classList.remove('active');
            mcTabs[i].style.borderColor = '#e2e8f0';
            mcTabs[i].style.background = '#f8fafc';
            var t = mcTabs[i].querySelector('.tab-title');
            if (t) t.style.color = '#334155';
        }
        var activeTab = document.getElementById('fareTab_' + sector);
        if (activeTab) {
            activeTab.classList.add('active');
            activeTab.style.borderColor = '#0284c7';
            activeTab.style.background = '#f0f9ff';
            var t = activeTab.querySelector('.tab-title');
            if (t) t.style.color = '#0369a1';
        }
        var secOnward = document.getElementById('sectorContainer_onward');
        if (secOnward) secOnward.style.display = 'block';
        var secReturn = document.getElementById('sectorContainer_return');
        if (secReturn) secReturn.style.display = 'none';
        return;
    }

    var tabOnward = document.getElementById('fareTab_onward');
    var tabReturn = document.getElementById('fareTab_return');
    var secOnward = document.getElementById('sectorContainer_onward');
    var secReturn = document.getElementById('sectorContainer_return');

    if (sector === 'onward') {
        if (tabOnward) {
            tabOnward.classList.add('active');
            tabOnward.style.borderColor = '#0284c7';
            tabOnward.style.background = '#f0f9ff';
            var t1 = tabOnward.querySelector('.tab-title');
            if (t1) t1.style.color = '#0369a1';
        }
        if (tabReturn) {
            tabReturn.classList.remove('active');
            tabReturn.style.borderColor = '#e2e8f0';
            tabReturn.style.background = '#f8fafc';
            var t2 = tabReturn.querySelector('.tab-title');
            if (t2) t2.style.color = '#334155';
        }
        if (secOnward) secOnward.style.display = 'block';
        if (secReturn) secReturn.style.display = 'none';
    } else {
        if (tabReturn) {
            tabReturn.classList.add('active');
            tabReturn.style.borderColor = '#0284c7';
            tabReturn.style.background = '#f0f9ff';
            var t2 = tabReturn.querySelector('.tab-title');
            if (t2) t2.style.color = '#0369a1';
        }
        if (tabOnward) {
            tabOnward.classList.remove('active');
            tabOnward.style.borderColor = '#e2e8f0';
            tabOnward.style.background = '#f8fafc';
            var t1 = tabOnward.querySelector('.tab-title');
            if (t1) t1.style.color = '#334155';
        }
        if (secOnward) secOnward.style.display = 'none';
        if (secReturn) secReturn.style.display = 'block';
    }
}

function selectFareTier(sectorOrTier, tierOrDelta, deltaOrBtn, btnEl) {
    var sector = 'onward';
    var tier = sectorOrTier;
    var deltaPerPax = parseFloat(tierOrDelta) || 0;

    if (sectorOrTier === 'onward' || sectorOrTier === 'return') {
        sector = sectorOrTier;
        tier = tierOrDelta;
        deltaPerPax = parseFloat(deltaOrBtn) || 0;
    }

    if (sector === 'onward') {
        selectedOnwardTier = tier;
        onwardTierDelta = deltaPerPax * totalPax;
        if (document.getElementById('form_onward_fare_tier')) {
            document.getElementById('form_onward_fare_tier').value = tier;
        }
        if (document.getElementById('form_onward_fare_tier_price_delta')) {
            document.getElementById('form_onward_fare_tier_price_delta').value = onwardTierDelta;
        }
    } else {
        selectedReturnTier = tier;
        returnTierDelta = deltaPerPax * totalPax;
        if (document.getElementById('form_return_fare_tier')) {
            document.getElementById('form_return_fare_tier').value = tier;
        }
        if (document.getElementById('form_return_fare_tier_price_delta')) {
            document.getElementById('form_return_fare_tier_price_delta').value = returnTierDelta;
        }
    }

    selectedFareTier = selectedOnwardTier + (selectedReturnTier && selectedReturnTier !== selectedOnwardTier ? (' / ' + selectedReturnTier) : '');
    fareTierDeltaTotal = onwardTierDelta + returnTierDelta;

    if (document.getElementById('form_fare_tier')) {
        document.getElementById('form_fare_tier').value = selectedFareTier;
    }
    if (document.getElementById('form_fare_tier_price_delta')) {
        document.getElementById('form_fare_tier_price_delta').value = fareTierDeltaTotal;
    }

    // Update UI cards for this sector
    ['Value', 'Classic', 'Flex'].forEach(function(t) {
        var card = document.getElementById('fareTierCard_' + sector + '_' + t) || document.getElementById('fareTierCard_' + t);
        if (card) {
            var isThis = (t === tier);
            card.style.borderColor = isThis ? '#0284c7' : '#e2e8f0';
            card.style.boxShadow = isThis ? '0 4px 15px rgba(2,132,199,0.1)' : 'none';
            var btn = card.querySelector('.tier-select-btn');
            if (btn) {
                btn.textContent = isThis ? 'Selected' : 'Select';
                btn.style.background = isThis ? '#0284c7' : '#ffffff';
                btn.style.color = isThis ? '#ffffff' : '#0f172a';
                btn.style.border = isThis ? 'none' : '1.5px solid #cbd5e1';
            }
        }
    });

    recalculateAllFares();
}

function selectPromoOffer(code, discountAmt, desc) {
    appliedDiscount = parseFloat(discountAmt) || 0;
    appliedPromoCodeName = code;

    // Highlight active radio and card
    document.querySelectorAll('input[name="promo_radio"]').forEach(function(r) {
        r.checked = (r.value === code);
    });
    document.querySelectorAll('.promo-offer-item').forEach(function(item) {
        item.classList.remove('active');
        item.style.borderColor = '#e2e8f0';
        item.style.background = '#ffffff';
    });
    var selectedRadio = document.getElementById('promo_' + code);
    if (selectedRadio) {
        selectedRadio.checked = true;
        var parentItem = selectedRadio.closest('.promo-offer-item');
        if (parentItem) {
            parentItem.classList.add('active');
            parentItem.style.borderColor = '#22c55e';
            parentItem.style.background = '#f0fdf4';
        }
    }

    // Update applied banner
    var banner = document.getElementById('promoAppliedBanner');
    if (banner) banner.style.display = 'block';
    var dispCode = document.getElementById('dispAppliedCode');
    if (dispCode) dispCode.textContent = code;
    var dispSavings = document.getElementById('dispAppliedSavings');
    if (dispSavings) dispSavings.textContent = appliedDiscount.toLocaleString('en-IN');

    var msg = document.getElementById('promoMsg');
    if (msg) {
        msg.style.display = 'block';
        msg.style.color = '#16a34a';
        msg.textContent = 'Promo code ' + code + ' applied! Saved ₹' + appliedDiscount.toLocaleString('en-IN') + '.';
    }

    recalculateAllFares();
}

function applyCustomPromoCode() {
    var input = document.getElementById('promoCodeInput');
    if (!input) return;
    var code = input.value.trim().toUpperCase();
    var msg = document.getElementById('promoMsg');

    if (!code) {
        if (msg) {
            msg.style.display = 'block';
            msg.style.color = '#dc2626';
            msg.textContent = 'Please enter a valid promo code.';
        }
        return;
    }

    var discountMap = {
        'VOYOGO500': 500,
        'ATRBL': 450,
        'ZEROFEE': 350,
        'RAINYDEAL': 218,
        'ATAUDD': 200,
        'ATDBS': 200,
        'ATFLY': 0, // cosmetic — no real deduction
        'SWADES': 500
    };

    var disc = discountMap[code] || 150;
    selectPromoOffer(code, disc, 'Promo code applied.');
}

function recalculateAllFares() {
    var insuranceAmount = isInsuranceIncluded ? (insurancePerPax * totalPax) : 0;
    var currentBase = baseFlightFare + fareTierDeltaTotal;
    var grandTotal = Math.max(0, currentBase + taxesFare + insuranceAmount + selectedSafetyAmount - appliedDiscount);

    var baseEl = document.getElementById('summaryBaseFare');
    if (baseEl) baseEl.textContent = currentBase.toLocaleString('en-IN');

    var insEl = document.getElementById('summaryInsurance');
    if (insEl) insEl.textContent = insuranceAmount.toLocaleString('en-IN');

    var discRow = document.getElementById('summaryDiscountRow');
    if (discRow) {
        discRow.style.display = (appliedDiscount > 0) ? 'flex' : 'none';
        var discDisp = document.getElementById('summaryDiscount');
        if (discDisp) discDisp.textContent = appliedDiscount.toLocaleString('en-IN');
    }

    var totalDisp = document.getElementById('summaryTotalAmount');
    if (totalDisp) totalDisp.textContent = grandTotal.toLocaleString('en-IN');

    var formTotal = document.getElementById('form_total_amount');
    if (formTotal) formTotal.value = grandTotal;

    var formBase = document.getElementById('form_base_fare');
    if (formBase) formBase.value = currentBase;

    var formIns = document.getElementById('form_insurance_amount');
    if (formIns) formIns.value = insuranceAmount;

    var formDisc = document.getElementById('form_discount_amount');
    if (formDisc) formDisc.value = appliedDiscount;

    var formPromo = document.getElementById('form_promo_code');
    if (formPromo) formPromo.value = appliedPromoCodeName;
}

function toggleGstSection(isChecked) {
    var s = document.getElementById('gstFieldsSection');
    if (s) s.style.display = isChecked ? 'grid' : 'none';
}

function toggleGstFields() {
    var elem = document.getElementById('gstToggle');
    var isChecked = elem ? elem.checked : false;
    toggleGstSection(isChecked);
}

function togglePaxCard(pIdx) {
    var body = document.getElementById('paxBody_' + pIdx);
    var icon = document.getElementById('paxIcon_' + pIdx);
    var circleIcon = document.getElementById('paxCircleIcon_' + pIdx);
    if (!body) return;
    if (body.style.display === 'none') {
        body.style.display = 'block';
        if (icon) icon.className = 'fa-solid fa-chevron-up';
        if (circleIcon) circleIcon.className = 'fa-solid fa-chevron-up';
    } else {
        body.style.display = 'none';
        if (icon) icon.className = 'fa-solid fa-chevron-down';
        if (circleIcon) circleIcon.className = 'fa-solid fa-chevron-down';
    }
}

function toggleOptionalFields(pIdx) {
    var cont = document.getElementById('optContainer_' + pIdx);
    var link = document.getElementById('optToggleLink_' + pIdx);
    if (!cont) return;
    if (cont.style.display === 'none') {
        cont.style.display = 'block';
        if (link) link.textContent = '- Optional';
    } else {
        cont.style.display = 'none';
        if (link) link.textContent = '+ Optional';
    }
}

function toggleFfFields(pIdx) {
    var cont = document.getElementById('ffContainer_' + pIdx);
    var link = document.getElementById('ffToggleLink_' + pIdx);
    if (!cont) return;
    if (cont.style.display === 'none') {
        cont.style.display = 'flex';
        if (link) link.textContent = '- Add Frequent flyer number';
    } else {
        cont.style.display = 'none';
        if (link) link.textContent = '+ Add Frequent flyer number';
    }
}

function syncPaxFullName(pIdx) {
    var fInput = document.getElementById('paxFirstName_' + pIdx);
    var lInput = document.getElementById('paxLastName_' + pIdx);
    var hInput = document.getElementById('hidden_pax_name_' + pIdx);
    if (fInput && lInput && hInput) {
        var fVal = fInput.value.trim();
        var lVal = lInput.value.trim();
        hInput.value = (fVal + ' ' + lVal).trim();
        if (pIdx === 1) {
            var cInput = document.getElementById('hidden_contact_name');
            if (cInput && hInput.value) {
                cInput.value = hInput.value;
            }
        }
    }
}

var isUserLoggedIn = <?php echo $isUserLoggedIn ? 'true' : 'false'; ?>;

// In-page Login Success Handler
window.onBookingReviewLoginSuccess = function(user) {
    isUserLoggedIn = true;
    if (user.name) {
        var nameInput = document.querySelector('input[name="contact_name"]');
        if (nameInput) nameInput.value = user.name;
    }
    if (user.email) {
        var emailInput = document.querySelector('input[name="contact_email"]');
        if (emailInput) emailInput.value = user.email;
    }
    if (user.phone) {
        var phoneInput = document.querySelector('input[name="contact_phone"]');
        var clean = user.phone.replace(/^\+91/, '');
        if (phoneInput) phoneInput.value = clean;
    }

    var banner = document.getElementById('flightLoginBanner');
    if (banner) {
        banner.style.background = '#f0fdf4';
        banner.style.border = '1px solid #bbf7d0';
        banner.style.boxShadow = 'none';
        banner.innerHTML = '<div style="display: flex; align-items: center; gap: 14px;">' +
            '<div style="width: 40px; height: 40px; border-radius: 50%; background: #16a34a; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;"><i class="fa-solid fa-circle-check"></i></div>' +
            '<div><div style="font-size: 14.5px; font-weight: 800; color: #166534;">Logged in as ' + (user.name || user.phone) + '</div>' +
            '<div style="font-size: 12.5px; color: #15803d;">Your verified contact details have been applied.</div></div>' +
            '</div>' +
            '<span style="font-size: 11.5px; font-weight: 700; background: #dcfce7; color: #15803d; padding: 5px 12px; border-radius: 20px; border: 1px solid #86efac; display: inline-flex; align-items: center; gap: 6px;"><i class="fa-solid fa-shield-halved"></i> Phone Verified</span>';
    }
};

// Form submission handler: Validates details and proceeds to Step 3: Add-on Services (Screenshot 4 & 5)
document.getElementById('bookingForm').addEventListener('submit', function(e) {
    var contactNameInput = document.querySelector('input[name="contact_name"]');
    var contactName = contactNameInput ? contactNameInput.value.trim() : '';
    var contactEmail = document.querySelector('input[name="contact_email"]') ? document.querySelector('input[name="contact_email"]').value.trim() : '';
    var contactPhone = document.querySelector('input[name="contact_phone"]') ? document.querySelector('input[name="contact_phone"]').value.trim() : '';

    if (!contactName) {
        var p1First = document.getElementById('paxFirstName_1');
        var p1Last = document.getElementById('paxLastName_1');
        if (p1First && p1First.value.trim()) {
            contactName = (p1First.value.trim() + ' ' + (p1Last ? p1Last.value.trim() : '')).trim();
            if (contactNameInput) contactNameInput.value = contactName;
        } else {
            contactName = 'Passenger 1';
            if (contactNameInput) contactNameInput.value = contactName;
        }
    }

    if (!contactEmail || !contactPhone) {
        e.preventDefault();
        alert('Please fill in your Contact Email Address and Mobile Number.');
        return false;
    }

    var fNames = document.querySelectorAll('input[name="passenger_first_name[]"]');
    var lNames = document.querySelectorAll('input[name="passenger_last_name[]"]');
    var pNames = document.querySelectorAll('input[name="passenger_name[]"]');

    if (fNames.length > 0) {
        for (var i = 0; i < fNames.length; i++) {
            var fn = fNames[i].value.trim();
            var ln = lNames[i] ? lNames[i].value.trim() : '';
            if (!fn && !ln) {
                e.preventDefault();
                alert('Please enter First Name / Given Name for Passenger ' + (i + 1) + '.');
                fNames[i].focus();
                return false;
            }
            if (pNames[i]) {
                pNames[i].value = (fn + ' ' + ln).trim();
            }
        }
    } else {
        for (var i = 0; i < pNames.length; i++) {
            if (!pNames[i].value.trim()) {
                e.preventDefault();
                alert('Please enter the full name for Passenger ' + (i + 1) + '.');
                pNames[i].focus();
                return false;
            }
        }
    }

    // Mandatory return ticket check for international
    var retCheck = document.getElementById('mandatoryReturnTicket');
    if (retCheck && !retCheck.checked) {
        e.preventDefault();
        alert('Please acknowledge that a return ticket is mandatory for Visit / Tourism Visa.');
        retCheck.focus();
        return false;
    }

    // Submit proceeds smoothly to flight/addons
    return true;
});

function calculatePassengerAge(input) {
    if (!input || !input.value) return;
    var travelDateStr = input.getAttribute('data-travel-date') || '<?php echo date("Y-m-d"); ?>';
    var dob = new Date(input.value);
    var travel = new Date(travelDateStr);
    if (isNaN(dob.getTime()) || isNaN(travel.getTime())) return;
    var age = travel.getFullYear() - dob.getFullYear();
    var m = travel.getMonth() - dob.getMonth();
    if (m < 0 || (m === 0 && travel.getDate() < dob.getDate())) {
        age--;
    }
    age = Math.max(0, age);
    var card = input.closest('.passenger-card');
    if (card) {
        var ageInput = card.querySelector('.age-input');
        if (ageInput) {
            ageInput.value = age;
        }
    }
}

function showProcessingModal(message) {
    var overlay = document.getElementById('paymentProcessingOverlay');
    if (overlay) {
        document.getElementById('processingModalMsg').innerText = message || "Payment Verified! Generating E-Ticket...";
        overlay.style.display = 'flex';
    }
}
</script>

<!-- Payment Processing Fullscreen Modal Overlay -->
<div id="paymentProcessingOverlay" style="display: none; position: fixed; inset: 0; background: rgba(13, 52, 112, 0.94); z-index: 999999; backdrop-filter: blur(6px); display: none; align-items: center; justify-content: center; flex-direction: column; color: #ffffff; text-align: center; padding: 20px;">
    <div style="background: #ffffff; color: #0d3470; border-radius: 20px; padding: 40px 32px; max-width: 440px; width: 100%; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);">
        <div style="width: 70px; height: 70px; border-radius: 50%; background: #eff6ff; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 20px; border: 3px solid #dbeafe;">
            <i class="fa-solid fa-plane-departure fa-beat" style="font-size: 30px; color: #2563eb;"></i>
        </div>
        <h3 style="font-size: 20px; font-weight: 800; color: #0f172a; margin-top: 0; margin-bottom: 8px;">Processing Your Booking</h3>
        <p id="processingModalMsg" style="font-size: 14px; color: #64748b; margin-bottom: 24px; font-weight: 500;">Payment Verified! Generating your Official Flight E-Ticket & PNR...</p>
        <div style="background: #f1f5f9; height: 8px; border-radius: 4px; overflow: hidden; position: relative;">
            <div style="height: 100%; width: 75%; background: linear-gradient(90deg, #2563eb, #38bdf8); border-radius: 4px; animation: pulseProgress 1.5s infinite ease-in-out;"></div>
        </div>
        <div style="font-size: 12px; color: #94a3b8; margin-top: 14px;">Please do not refresh or close this window.</div>
    </div>
</div>
<style>
.pax-card-intl {
    background: #ffffff;
    border-radius: 10px;
    margin-bottom: 16px;
    border: 1px solid #cbd5e1;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
}
.pax-card-header:hover {
    background: #eef2f6 !important;
}
.pax-field-input {
    width: 100%;
    height: 42px;
    padding: 8px 12px;
    border: 1.5px solid #cbd5e1;
    border-radius: 6px;
    font-size: 13.5px;
    color: #1e293b;
    background: #ffffff;
    box-sizing: border-box;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
}
.pax-field-input:focus {
    border-color: #0284c7;
    box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.15);
}
.pax-field-input::placeholder {
    color: #64748b;
    opacity: 1;
}
.pax-select-custom {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-color: #ffffff;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2364748b'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 10px center;
    background-size: 18px 18px;
    padding-right: 30px !important;
    cursor: pointer;
}
.floating-notch-box {
    position: relative;
    width: 100%;
}
.floating-notch-label {
    position: absolute;
    top: -8px;
    left: 10px;
    background: #ffffff;
    padding: 0 4px;
    font-size: 11px;
    font-weight: 600;
    color: #64748b;
    z-index: 2;
    pointer-events: none;
    line-height: 1;
}
.pax-date-input::-webkit-calendar-picker-indicator {
    opacity: 0;
    width: 32px;
    height: 100%;
    position: absolute;
    right: 6px;
    top: 0;
    cursor: pointer;
}
.pax-grid-4 {
    display: grid;
    grid-template-columns: 1fr 2fr 2fr 1.5fr;
    gap: 12px;
}
.pax-grid-passport {
    display: grid;
    grid-template-columns: 1.5fr 1.8fr 1.8fr 1.5fr;
    gap: 12px;
}
@media (max-width: 768px) {
    .pax-grid-4, .pax-grid-passport {
        grid-template-columns: 1fr !important;
        gap: 12px !important;
    }
}
.flight-specs-strip {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #f8fafc;
    padding: 14px 24px;
    border-radius: 8px;
    border: 1px solid #edf2f7;
}
.spec-col {
    flex: 1;
    min-width: 0;
}
.spec-col-title {
    font-size: 15px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 4px;
    letter-spacing: -0.2px;
}
.spec-col-value {
    font-size: 13.5px;
    color: #334155;
    font-weight: 500;
}
.spec-divider {
    width: 2px;
    height: 30px;
    background: #0ea5e9;
    border-radius: 2px;
    margin: 0 20px;
    flex-shrink: 0;
}
.contact-inputs-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}
@media (max-width: 768px) {
    .flight-specs-strip {
        display: grid !important;
        grid-template-columns: 1fr 1fr !important;
        gap: 12px 14px !important;
        padding: 12px 14px !important;
        margin-bottom: 14px !important;
        border-radius: 8px !important;
    }
    .spec-divider {
        display: none !important;
    }
    .spec-col-title {
        font-size: 12px !important;
        margin-bottom: 2px !important;
    }
    .spec-col-value {
        font-size: 12px !important;
    }
    .contact-inputs-grid {
        grid-template-columns: 1fr !important;
        gap: 12px !important;
    }
    #gstFieldsSection {
        grid-template-columns: 1fr !important;
    }
}

/* Multi-Segment Connecting Flight Styles (Screenshot 2 Match) */
.seg-specs-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    padding: 6px 14px;
    gap: 12px;
    font-size: 12px;
}
.seg-specs-divider {
    width: 1px;
    height: 22px;
    background: #cbd5e1;
}
@media (max-width: 768px) {
    .seg-header-row {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 10px !important;
    }
    .seg-specs-box {
        display: grid !important;
        grid-template-columns: 1fr 1fr !important;
        gap: 8px !important;
        width: 100% !important;
        padding: 8px 12px !important;
    }
    .seg-specs-divider {
        display: none !important;
    }
}
@keyframes pulseProgress {
    0% { width: 30%; }
    50% { width: 90%; }
    100% { width: 30%; }
}

/* Fare Details & Toggleable Subitems (Screenshots 1 & 2) */
.f-fare-details-box {
    transition: box-shadow 0.2s ease;
}
.f-fare-parent {
    user-select: none;
    transition: color 0.15s ease;
}
.f-fare-parent:hover .f-fare-label {
    color: #0284c7 !important;
}
.f-fare-toggle-icon {
    font-size: 14px;
    color: #64748b;
    transition: transform 0.15s ease, color 0.15s ease;
}
.f-fare-parent:hover .f-fare-toggle-icon {
    color: #0284c7;
}

/* Promo Code Card & Selectable Offers (Screenshot 1) */
.promo-card {
    transition: box-shadow 0.2s ease;
}
.promo-offer-item {
    transition: all 0.2s ease;
}
.promo-offer-item:hover {
    border-color: #86efac !important;
    background: #f9fdfa !important;
}
.promo-offer-item.active {
    border-color: #22c55e !important;
    background: #f0fdf4 !important;
}
.back-to-search-btn:hover {
    color: #0369a1 !important;
    background: #e0f2fe !important;
}
@media (max-width: 992px) {
    .flight-review-layout-grid {
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
    }
    .flight-review-layout-grid > div {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
    }
}

/* ========================================================
   RESPONSIVE UI FOR MOBILE (Flight Review & Itinerary Page)
   ======================================================== */
html, body {
    overflow-x: hidden !important;
    max-width: 100vw !important;
}
.flight-review-page-wrap {
    overflow-x: hidden !important;
    width: 100% !important;
    max-width: 100vw !important;
    box-sizing: border-box !important;
}
.flight-review-page-wrap * {
    box-sizing: border-box !important;
}

@media (max-width: 768px) {
    .flight-review-page-wrap {
        padding: 14px 0 45px 0 !important;
    }
    .flight-review-page-wrap .container {
        padding-left: 10px !important;
        padding-right: 10px !important;
        width: 100% !important;
        max-width: 100vw !important;
    }
    
    /* 1. Header Step Progress Bar */
    .review-header-progress-box {
        padding: 14px 12px !important;
        margin-bottom: 14px !important;
        border-radius: 12px !important;
        width: 100% !important;
    }
    .review-header-title {
        font-size: 18px !important;
        line-height: 1.3 !important;
    }
    .review-header-subtitle {
        font-size: 12px !important;
    }
    .review-steps-track {
        display: grid !important;
        grid-template-columns: 1fr 1fr !important;
        gap: 8px !important;
        width: 100% !important;
        margin-top: 10px !important;
    }
    .review-step-pill {
        font-size: 11.5px !important;
        padding: 6px 10px !important;
        border-radius: 8px !important;
        justify-content: flex-start !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
    }
    
    /* 2. Login Gate Banner */
    .flight-login-banner-box {
        padding: 14px 12px !important;
        border-radius: 12px !important;
        margin-bottom: 16px !important;
        gap: 14px !important;
        width: 100% !important;
    }
    .login-banner-info {
        gap: 12px !important;
        width: 100% !important;
    }
    .login-banner-icon {
        width: 38px !important;
        height: 38px !important;
        font-size: 18px !important;
    }
    .login-banner-heading {
        font-size: 14.5px !important;
        line-height: 1.3 !important;
    }
    .login-banner-text {
        font-size: 12px !important;
        line-height: 1.4 !important;
    }
    .login-banner-btn {
        width: 100% !important;
        justify-content: center !important;
        padding: 12px 16px !important;
        font-size: 13.5px !important;
    }

    /* 3. Subheader */
    .review-subheader-row {
        margin-bottom: 12px !important;
        width: 100% !important;
        padding: 0 2px !important;
    }
    .review-subheader-title {
        font-size: 16.5px !important;
    }
    .back-to-search-btn {
        font-size: 12.5px !important;
        padding: 5px 8px !important;
        white-space: nowrap !important;
    }

    /* 4. Flight Summary Main Card */
    .flight-summary-main-card {
        padding: 14px 12px !important;
        border-radius: 12px !important;
        margin-bottom: 16px !important;
        width: 100% !important;
        max-width: 100% !important;
        overflow: hidden !important;
    }
    .flight-card-top-row {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 10px !important;
        padding-bottom: 12px !important;
        margin-bottom: 14px !important;
        width: 100% !important;
    }
    .flight-airline-info {
        width: 100% !important;
        gap: 10px !important;
    }
    .flight-airline-info h3 {
        font-size: 16px !important;
        line-height: 1.3 !important;
    }
    .flight-badges-group {
        width: 100% !important;
        justify-content: flex-start !important;
        align-items: center !important;
        gap: 6px !important;
        flex-wrap: wrap !important;
        text-align: left !important;
    }
    .flight-badges-group span,
    .flight-badges-group a {
        font-size: 11px !important;
        padding: 4px 8px !important;
    }
    .flight-badges-group button {
        margin-left: auto !important;
    }
    
    /* 5. Flight Timing & Sector Grid (Guaranteed Full Visibility of Departure & Arrival) */
    .flight-timing-sector-grid {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        padding: 12px 8px !important;
        margin-bottom: 14px !important;
        margin-top: 10px !important;
        gap: 2px !important;
        width: 100% !important;
        box-sizing: border-box !important;
        border-radius: 8px !important;
    }
    .flight-sector-col.dep-col {
        max-width: 37% !important;
        min-width: 0 !important;
        flex: 1 1 37% !important;
        overflow: hidden !important;
        text-align: left !important;
    }
    .flight-sector-col.arr-col,
    .flight-sector-col.arr-col.connecting-arr-col {
        max-width: 37% !important;
        min-width: 0 !important;
        flex: 1 1 37% !important;
        overflow: hidden !important;
        text-align: right !important;
    }
    .flight-sector-middle {
        flex: 0 0 66px !important;
        min-width: 58px !important;
        max-width: 72px !important;
        margin: 0 2px !important;
        text-align: center !important;
    }
    .sector-time {
        font-size: 19px !important;
        font-weight: 900 !important;
        line-height: 1.1 !important;
    }
    .sector-code {
        font-size: 13.5px !important;
        font-weight: 800 !important;
        margin-top: 2px !important;
    }
    .sector-airport {
        font-size: 11px !important;
        max-width: 100% !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        display: block !important;
        margin-top: 2px !important;
    }
    .sector-terminal {
        font-size: 10px !important;
        padding: 2px 5px !important;
        margin-top: 3px !important;
        white-space: nowrap !important;
        display: inline-block !important;
    }
    .sector-duration {
        font-size: 10.5px !important;
        font-weight: 700 !important;
        white-space: nowrap !important;
        display: block !important;
        margin-bottom: 4px !important;
    }
    .sector-line {
        margin: 5px 0 !important;
    }
    .sector-plane-icon {
        font-size: 11px !important;
        top: -6px !important;
    }
    .sector-stop-badge {
        font-size: 8.5px !important;
        padding: 2px 5px !important;
        white-space: nowrap !important;
        letter-spacing: -0.2px !important;
        display: inline-block !important;
    }

    /* Connecting Flights: Layover Banner */
    .layover-plane-banner {
        padding: 8px 10px !important;
        font-size: 11.5px !important;
        margin: 12px 0 !important;
        line-height: 1.4 !important;
        text-align: left !important;
        box-sizing: border-box !important;
        width: 100% !important;
    }

    /* 6. More Fare Options Horizontal Scroll */
    #moreFareOptionsSection {
        padding: 14px 12px !important;
        border-radius: 12px !important;
        margin-bottom: 16px !important;
        width: 100% !important;
        max-width: 100% !important;
        overflow: hidden !important;
    }
    .fare-route-tabs-nav {
        display: flex !important;
        gap: 8px !important;
        margin-bottom: 14px !important;
        width: 100% !important;
    }
    .fare-route-tab {
        flex: 1 1 calc(50% - 4px) !important;
        min-width: 130px !important;
        padding: 8px 10px !important;
        box-sizing: border-box !important;
    }
    .fare-route-tab .tab-title {
        font-size: 12.5px !important;
    }
    .fare-scroll-hint {
        display: flex !important;
    }
    .fare-tiers-cards-track {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
        scroll-snap-type: x mandatory;
        gap: 14px !important;
        padding: 6px 4px 16px 4px !important;
        margin: 0 -4px !important;
        width: calc(100% + 8px) !important;
        max-width: calc(100% + 8px) !important;
    }
    .fare-tier-card {
        flex: 0 0 260px !important;
        min-width: 260px !important;
        max-width: 275px !important;
        scroll-snap-align: start;
        box-sizing: border-box !important;
    }
    .fare-tiers-cards-track::-webkit-scrollbar {
        height: 5px;
    }
    .fare-tiers-cards-track::-webkit-scrollbar-track {
        background: #e2e8f0;
        border-radius: 4px;
    }
    .fare-tiers-cards-track::-webkit-scrollbar-thumb {
        background: #0284c7;
        border-radius: 4px;
    }

    /* 7. Cancellation & Date Change Policy Table */
    .cancellation-policy-box {
        padding: 12px 10px !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }
    .cancellation-policy-box table {
        min-width: 380px !important;
        width: 100% !important;
    }

    /* 8. Safety & Flexibility Cards */
    .safety-flexibility-box {
        padding: 14px 12px !important;
        border-radius: 12px !important;
        margin-bottom: 16px !important;
        width: 100% !important;
        max-width: 100% !important;
        overflow: hidden !important;
    }
    .safety-card {
        padding: 12px 10px !important;
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 8px !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }
    .safety-card label {
        width: 100% !important;
    }
    .safety-card > div:last-child {
        text-align: left !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        padding-top: 8px !important;
        border-top: 1px dashed #e2e8f0 !important;
        min-width: 0 !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }

    /* 9. Traveller Details (Passenger Form) */
    .passenger-card {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
        margin-bottom: 14px !important;
    }
    .pax-card-header {
        padding: 10px 12px !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }
    .pax-card-intl > div[id^="paxBody_"] {
        padding: 14px 12px !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }
    .pax-grid-4, .pax-grid-passport {
        display: flex !important;
        flex-direction: column !important;
        gap: 10px !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }
    .pax-field-input {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
    }

    /* 10. Contact Info Card */
    .contact-info-card {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box !important;
    }
    .contact-info-card > div:last-child {
        padding: 14px 12px !important;
        box-sizing: border-box !important;
    }

    /* 11. Continue to Add-on Services Button */
    #continueToAddonsBtn {
        width: 100% !important;
        justify-content: center !important;
        padding: 14px 20px !important;
        font-size: 15.5px !important;
        border-radius: 8px !important;
    }
}

@media (max-width: 480px) {
    .flight-review-page-wrap .container {
        padding-left: 8px !important;
        padding-right: 8px !important;
    }
    .flight-summary-main-card,
    #moreFareOptionsSection,
    .safety-flexibility-box,
    .passenger-card,
    .contact-info-card,
    .f-fare-details-box {
        padding: 12px 10px !important;
    }
    .flight-sector-col.dep-col,
    .flight-sector-col.arr-col {
        max-width: 36% !important;
        flex: 1 1 36% !important;
    }
    .flight-sector-middle {
        flex: 0 0 62px !important;
        min-width: 54px !important;
    }
    .sector-time {
        font-size: 17px !important;
    }
    .sector-code {
        font-size: 13px !important;
    }
    .sector-stop-badge {
        font-size: 8px !important;
        padding: 1px 4px !important;
    }
    .fare-tier-card {
        flex: 0 0 250px !important;
        min-width: 250px !important;
        padding: 16px 14px !important;
    }
}
</style>

