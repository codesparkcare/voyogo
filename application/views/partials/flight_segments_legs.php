<?php
/**
 * Shared connecting-flight & multi-leg segment renderer for Customer & Franchise Review / Payment views.
 * Expects:
 *   $segResolved   (array returned by BenzyFlightApi::resolveFlightDisplaySegments)
 *   $segTheme      ('onward' | 'return')
 *   $segLayout     ('review' | 'payment')
 *   $fallbackStops (int)
 *   $fallbackVia   (string)
 *   $fallbackAc    (string)
 *   $fallbackClass (string)
 *   $fallbackIn    (string)
 *   $fallbackCab   (string)
 */
$segList = !empty($segResolved['segments']) && is_array($segResolved['segments']) ? $segResolved['segments'] : array();
$layList = !empty($segResolved['layovers']) && is_array($segResolved['layovers']) ? $segResolved['layovers'] : array();
$hasRealSegs = !empty($segResolved['has_real_segments']) && !empty($segList);
$isReturnTheme = (($segTheme ?? 'onward') === 'return');
$isPaymentLayout = (($segLayout ?? 'review') === 'payment');

$dashColor   = $isReturnTheme ? '#10b981' : '#38bdf8';
$planeColor  = $isReturnTheme ? '#10b981' : '#0284c7';
$bannerBg    = $isReturnTheme
    ? 'linear-gradient(90deg, #ecfdf5 0%, #d1fae5 50%, #ecfdf5 100%)'
    : 'linear-gradient(90deg, #e0f2fe 0%, #bae6fd 50%, #e0f2fe 100%)';
$bannerBord  = $isReturnTheme ? '#a7f3d0' : '#7dd3fc';
$bannerText  = $isReturnTheme ? '#065f46' : '#0369a1';
$bannerClass = $isPaymentLayout ? 'connecting-layover-banner' : 'layover-plane-banner';
$gridClass   = $isPaymentLayout ? 'connecting-flight-schedule-grid' : 'flight-timing-sector-grid connecting-timing-grid';
$colClassDep = $isPaymentLayout ? 'connecting-schedule-col dep-col' : 'flight-sector-col dep-col';
$colClassMid = $isPaymentLayout ? 'connecting-schedule-middle' : 'flight-sector-middle';
$colClassArr = $isPaymentLayout ? 'connecting-schedule-col arr-col' : 'flight-sector-col arr-col connecting-arr-col';

$fmtSegDur = static function($rawDur) {
    $d = trim((string)$rawDur);
    if ($d === '') return '';
    if (function_exists('formatFlightDurationAkbar')) {
        return formatFlightDurationAkbar($d);
    }
    if (preg_match('/(?:(\d+)\s*h(?:rs?)?)?\s*(?:(\d+)\s*m(?:ins?)?)?/i', $d, $dm)) {
        $h = !empty($dm[1]) ? (int)$dm[1] : 0;
        $m = !empty($dm[2]) ? (int)$dm[2] : 0;
        if ($h > 0 && $m > 0) return sprintf('%02d Hr. %02d Min.', $h, $m);
        if ($h > 0) return sprintf('%02d Hr.', $h);
        if ($m > 0) return sprintf('%02d Min.', $m);
    }
    return $d;
};
?>
<?php if ($hasRealSegs): ?>
    <?php foreach ($segList as $sIdx => $seg):
        $sAirlineName = !empty($seg['airline_name']) ? $seg['airline_name'] : 'Airline';
        $sAirlineLogo = !empty($seg['airline_logo']) ? $seg['airline_logo'] : '';
        $sFlightNo    = !empty($seg['flight_number']) ? $seg['flight_number'] : '';
        $sAircraft    = !empty($seg['aircraft']) ? $seg['aircraft'] : ($fallbackAc ?: '—');
        $sClass       = !empty($seg['cabin_class']) ? $seg['cabin_class'] : ($fallbackClass ?: 'Economy');
        $sCheckin     = !empty($seg['checkin_baggage']) ? $seg['checkin_baggage'] : ($fallbackIn ?: 'As per Airline');
        $sCabin       = !empty($seg['cabin_baggage']) ? $seg['cabin_baggage'] : ($fallbackCab ?: 'Adult - 7 Kg');
        $sDepDate     = !empty($seg['departure_date']) ? date('D, d M y', strtotime($seg['departure_date'])) : '';
        $sArrDate     = !empty($seg['arrival_date']) ? date('D, d M y', strtotime($seg['arrival_date'])) : $sDepDate;
        $sDur         = $fmtSegDur($seg['duration'] ?? '');
        $padTop       = ($sIdx === 0) ? ($isPaymentLayout ? '6px' : '18px') : '0';
    ?>
    <div style="<?php echo $padTop !== '0' ? ('padding-top: ' . $padTop . ';') : ''; ?>">
        <div class="seg-header-row" style="display: flex; justify-content: space-between; align-items: center; gap: 14px; flex-wrap: wrap; <?php echo $isPaymentLayout ? 'margin-bottom: 16px;' : ''; ?>">
            <div style="display: flex; align-items: center; gap: 12px;">
                <img src="<?php echo htmlspecialchars($sAirlineLogo); ?>" alt="logo" style="height: <?php echo $isPaymentLayout ? '38px' : '36px'; ?>; width: <?php echo $isPaymentLayout ? '38px' : '36px'; ?>; object-fit: contain; border-radius: 6px; padding: 2px; background: #f8fafc; border: 1px solid #e2e8f0;" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($sAirlineName); ?>&background=0d3470&color=fff';">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <strong style="font-size: 16px; font-weight: 800; color: #0f172a;"><?php echo htmlspecialchars($sAirlineName); ?></strong>
                    <span style="color: #94a3b8; font-weight: 400;">|</span>
                    <span style="font-size: 14px; font-weight: 700; color: #475569;"><?php echo htmlspecialchars($sFlightNo); ?></span>
                </div>
            </div>
            <div class="seg-specs-box">
                <div>
                    <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Aircraft</span>
                    <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($sAircraft); ?></strong>
                </div>
                <div class="seg-specs-divider"></div>
                <div>
                    <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Travel Class</span>
                    <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($sClass); ?></strong>
                </div>
                <div class="seg-specs-divider"></div>
                <div>
                    <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Check-In Baggage</span>
                    <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($sCheckin); ?></strong>
                </div>
                <div class="seg-specs-divider"></div>
                <div>
                    <span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Cabin Baggage</span>
                    <strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($sCabin); ?></strong>
                </div>
            </div>
        </div>

        <div class="<?php echo $gridClass; ?>" style="<?php echo $isPaymentLayout ? '' : 'display: flex; justify-content: space-between; align-items: center; margin-top: 18px; padding: 0 4px;'; ?>">
            <div class="<?php echo $colClassDep; ?>" style="<?php echo $isPaymentLayout ? '' : 'text-align: left; max-width: 38%;'; ?>">
                <span class="sector-time" style="font-size: 26px; font-weight: 900; color: #0f172a; display: block; line-height: 1.1;"><?php echo htmlspecialchars($seg['departure_time'] ?? ''); ?></span>
                <?php if ($sDepDate !== ''): ?>
                <span style="font-size: 13px; color: #475569; font-weight: 600; display: block; margin-top: 3px;"><?php echo htmlspecialchars($sDepDate); ?></span>
                <?php endif; ?>
                <div class="sector-code" style="font-size: 14.5px; font-weight: 800; color: #0d3470; margin-top: 4px;">
                    <?php echo htmlspecialchars($seg['from_city'] ?: $seg['from_code']); ?> [<?php echo htmlspecialchars($seg['from_code']); ?>]
                </div>
                <div class="sector-airport" style="font-size: 12px; color: #64748b; font-weight: 500; margin-top: 1px;"><?php echo htmlspecialchars($seg['from_airport'] ?? ''); ?></div>
                <?php if (!empty($seg['from_terminal'])): ?>
                <span class="sector-terminal" style="display: inline-block; font-size: 11px; font-weight: 700; color: #334155; margin-top: 4px;"><?php echo htmlspecialchars($seg['from_terminal']); ?></span>
                <?php endif; ?>
            </div>

            <div class="<?php echo $colClassMid; ?>" style="<?php echo $isPaymentLayout ? '' : 'text-align: center; flex: 1; margin: 0 20px;'; ?>">
                <?php if ($sDur !== ''): ?>
                <span class="sector-duration" style="font-size: 13px; color: #0f172a; font-weight: 800; display: block; margin-bottom: 6px;"><?php echo htmlspecialchars($sDur); ?></span>
                <?php endif; ?>
                <div class="sector-line" style="position: relative; display: flex; align-items: center; justify-content: center;">
                    <div style="width: 100%; border-top: 2px dashed <?php echo $dashColor; ?>;"></div>
                    <i class="fa-solid fa-plane sector-plane-icon" style="position: absolute; color: <?php echo $planeColor; ?>; font-size: 15px; transform: rotate(0deg); background: <?php echo $isPaymentLayout ? '#f8fafc' : '#ffffff'; ?>; padding: 0 6px;"></i>
                </div>
            </div>

            <div class="<?php echo $colClassArr; ?>" style="<?php echo $isPaymentLayout ? '' : 'text-align: right; max-width: 38%;'; ?>">
                <span class="sector-time" style="font-size: 26px; font-weight: 900; color: #0f172a; display: block; line-height: 1.1;"><?php echo htmlspecialchars($seg['arrival_time'] ?? ''); ?></span>
                <?php if ($sArrDate !== ''): ?>
                <span style="font-size: 13px; color: #475569; font-weight: 600; display: block; margin-top: 3px;"><?php echo htmlspecialchars($sArrDate); ?></span>
                <?php endif; ?>
                <div class="sector-code" style="font-size: 14.5px; font-weight: 800; color: #0d3470; margin-top: 4px;">
                    <?php echo htmlspecialchars($seg['to_city'] ?: $seg['to_code']); ?> [<?php echo htmlspecialchars($seg['to_code']); ?>]
                </div>
                <div class="sector-airport" style="font-size: 12px; color: #64748b; font-weight: 500; margin-top: 1px;"><?php echo htmlspecialchars($seg['to_airport'] ?? ''); ?></div>
                <?php if (!empty($seg['to_terminal'])): ?>
                <span class="sector-terminal" style="display: inline-block; font-size: 11px; font-weight: 700; color: #334155; margin-top: 4px;"><?php echo htmlspecialchars($seg['to_terminal']); ?></span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if (isset($layList[$sIdx])): $lay = $layList[$sIdx]; ?>
    <div class="<?php echo $bannerClass; ?>" style="background: <?php echo $bannerBg; ?>; border: 1px solid <?php echo $bannerBord; ?>; color: <?php echo $bannerText; ?>; padding: 10px 18px; border-radius: 8px; font-size: 13px; font-weight: 700; text-align: center; margin: 20px 0; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 2px 8px rgba(2, 132, 199, 0.08);">
        <i class="fa-solid fa-circle-info" style="font-size: 14px; color: <?php echo $planeColor; ?>;"></i>
        <span>Change planes at <strong><?php echo htmlspecialchars($lay['full_label']); ?></strong><?php if (!empty($lay['duration'])): ?>, Connecting Time: <strong><?php echo htmlspecialchars($lay['duration']); ?></strong><?php endif; ?></span>
    </div>
    <?php endif; ?>
    <?php endforeach; ?>
<?php else:
    // Honest single-span rendering when Benzy API did not expose individual connecting legs
    $seg = $segList[0] ?? array();
    $sAirlineName = !empty($seg['airline_name']) ? $seg['airline_name'] : 'Airline';
    $sAirlineLogo = !empty($seg['airline_logo']) ? $seg['airline_logo'] : '';
    $sFlightNo    = !empty($seg['flight_number']) ? $seg['flight_number'] : '';
    $sAircraft    = !empty($seg['aircraft']) ? $seg['aircraft'] : ($fallbackAc ?: '—');
    $sClass       = !empty($seg['cabin_class']) ? $seg['cabin_class'] : ($fallbackClass ?: 'Economy');
    $sCheckin     = !empty($seg['checkin_baggage']) ? $seg['checkin_baggage'] : ($fallbackIn ?: 'As per Airline');
    $sCabin       = !empty($seg['cabin_baggage']) ? $seg['cabin_baggage'] : ($fallbackCab ?: 'Adult - 7 Kg');
    $sDepDate     = !empty($seg['departure_date']) ? date('D, d M y', strtotime($seg['departure_date'])) : '';
    $sArrDate     = !empty($seg['arrival_date']) ? date('D, d M y', strtotime($seg['arrival_date'])) : $sDepDate;
    $sDur         = $fmtSegDur($seg['duration'] ?? '');
    $viaMeta      = $segResolved['via_meta'] ?? null;
    $viaDur       = $segResolved['via_duration'] ?? '';
    $stopsNum     = (int)($fallbackStops ?? 1);
?>
    <div style="padding-top: <?php echo $isPaymentLayout ? '6px' : '18px'; ?>;">
        <div class="seg-header-row" style="display: flex; justify-content: space-between; align-items: center; gap: 14px; flex-wrap: wrap; <?php echo $isPaymentLayout ? 'margin-bottom: 16px;' : ''; ?>">
            <div style="display: flex; align-items: center; gap: 12px;">
                <img src="<?php echo htmlspecialchars($sAirlineLogo); ?>" alt="logo" style="height: 36px; width: 36px; object-fit: contain; border-radius: 6px; padding: 2px; background: #f8fafc; border: 1px solid #e2e8f0;" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($sAirlineName); ?>&background=0d3470&color=fff';">
                <div style="display: flex; align-items: center; gap: 8px;">
                    <strong style="font-size: 16px; font-weight: 800; color: #0f172a;"><?php echo htmlspecialchars($sAirlineName); ?></strong>
                    <span style="color: #94a3b8; font-weight: 400;">|</span>
                    <span style="font-size: 14px; font-weight: 700; color: #475569;"><?php echo htmlspecialchars($sFlightNo); ?></span>
                </div>
            </div>
            <div class="seg-specs-box">
                <div><span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Aircraft</span><strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($sAircraft); ?></strong></div>
                <div class="seg-specs-divider"></div>
                <div><span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Travel Class</span><strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($sClass); ?></strong></div>
                <div class="seg-specs-divider"></div>
                <div><span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Check-In Baggage</span><strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($sCheckin); ?></strong></div>
                <div class="seg-specs-divider"></div>
                <div><span style="color: #64748b; font-size: 11px; display: block; font-weight: 600;">Cabin Baggage</span><strong style="color: #0f172a; font-size: 12.5px;"><?php echo htmlspecialchars($sCabin); ?></strong></div>
            </div>
        </div>
        <div class="<?php echo $gridClass; ?>" style="<?php echo $isPaymentLayout ? '' : 'display: flex; justify-content: space-between; align-items: center; margin-top: 18px; padding: 0 4px;'; ?>">
            <div class="<?php echo $colClassDep; ?>" style="<?php echo $isPaymentLayout ? '' : 'text-align: left; max-width: 38%;'; ?>">
                <span class="sector-time" style="font-size: 26px; font-weight: 900; color: #0f172a; display: block; line-height: 1.1;"><?php echo htmlspecialchars($seg['departure_time'] ?? ''); ?></span>
                <?php if ($sDepDate !== ''): ?><span style="font-size: 13px; color: #475569; font-weight: 600; display: block; margin-top: 3px;"><?php echo htmlspecialchars($sDepDate); ?></span><?php endif; ?>
                <div class="sector-code" style="font-size: 14.5px; font-weight: 800; color: #0d3470; margin-top: 4px;"><?php echo htmlspecialchars(($seg['from_city'] ?: $seg['from_code']) . ' [' . $seg['from_code'] . ']'); ?></div>
                <div class="sector-airport" style="font-size: 12px; color: #64748b; font-weight: 500; margin-top: 1px;"><?php echo htmlspecialchars($seg['from_airport'] ?? ''); ?></div>
                <?php if (!empty($seg['from_terminal'])): ?><span class="sector-terminal" style="display: inline-block; font-size: 11px; font-weight: 700; color: #334155; margin-top: 4px;"><?php echo htmlspecialchars($seg['from_terminal']); ?></span><?php endif; ?>
            </div>
            <div class="<?php echo $colClassMid; ?>" style="<?php echo $isPaymentLayout ? '' : 'text-align: center; flex: 1; margin: 0 20px;'; ?>">
                <?php if ($sDur !== ''): ?><span class="sector-duration" style="font-size: 13px; color: #0f172a; font-weight: 800; display: block; margin-bottom: 6px;"><?php echo htmlspecialchars($sDur); ?></span><?php endif; ?>
                <div class="sector-line" style="position: relative; display: flex; align-items: center; justify-content: center;">
                    <div style="width: 100%; border-top: 2px dashed <?php echo $dashColor; ?>;"></div>
                    <i class="fa-solid fa-plane sector-plane-icon" style="position: absolute; color: <?php echo $planeColor; ?>; font-size: 15px; background: <?php echo $isPaymentLayout ? '#f8fafc' : '#ffffff'; ?>; padding: 0 6px;"></i>
                </div>
                <span style="display: inline-block; margin-top: 6px; font-size: 11.5px; font-weight: 700; color: #b45309;"><?php echo $stopsNum . ' ' . ($stopsNum > 1 ? 'Stops' : 'Stop'); ?><?php echo !empty($viaMeta['code']) ? (' via ' . htmlspecialchars($viaMeta['code'])) : (!empty($fallbackVia) ? (' via ' . htmlspecialchars($fallbackVia)) : ''); ?></span>
            </div>
            <div class="<?php echo $colClassArr; ?>" style="<?php echo $isPaymentLayout ? '' : 'text-align: right; max-width: 38%;'; ?>">
                <span class="sector-time" style="font-size: 26px; font-weight: 900; color: #0f172a; display: block; line-height: 1.1;"><?php echo htmlspecialchars($seg['arrival_time'] ?? ''); ?></span>
                <?php if ($sArrDate !== ''): ?><span style="font-size: 13px; color: #475569; font-weight: 600; display: block; margin-top: 3px;"><?php echo htmlspecialchars($sArrDate); ?></span><?php endif; ?>
                <div class="sector-code" style="font-size: 14.5px; font-weight: 800; color: #0d3470; margin-top: 4px;"><?php echo htmlspecialchars(($seg['to_city'] ?: $seg['to_code']) . ' [' . $seg['to_code'] . ']'); ?></div>
                <div class="sector-airport" style="font-size: 12px; color: #64748b; font-weight: 500; margin-top: 1px;"><?php echo htmlspecialchars($seg['to_airport'] ?? ''); ?></div>
                <?php if (!empty($seg['to_terminal'])): ?><span class="sector-terminal" style="display: inline-block; font-size: 11px; font-weight: 700; color: #334155; margin-top: 4px;"><?php echo htmlspecialchars($seg['to_terminal']); ?></span><?php endif; ?>
            </div>
        </div>
        <?php if (!empty($viaMeta['full_label'])): ?>
        <div class="<?php echo $bannerClass; ?>" style="background: <?php echo $bannerBg; ?>; border: 1px solid <?php echo $bannerBord; ?>; color: <?php echo $bannerText; ?>; padding: 10px 18px; border-radius: 8px; font-size: 13px; font-weight: 700; text-align: center; margin: 16px 0 0 0; display: flex; align-items: center; justify-content: center; gap: 8px;">
            <i class="fa-solid fa-circle-info" style="font-size: 14px; color: <?php echo $planeColor; ?>;"></i>
            <span>Connecting flight via <strong><?php echo htmlspecialchars($viaMeta['full_label']); ?></strong><?php if ($viaDur !== ''): ?>, Connecting Time: <strong><?php echo htmlspecialchars($viaDur); ?></strong><?php endif; ?></span>
        </div>
        <?php endif; ?>
    </div>
<?php endif; ?>
