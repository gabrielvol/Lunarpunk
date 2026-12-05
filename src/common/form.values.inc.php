<?php
// HTTP fields are strings. Missing fields and unexpected arrays are empty.
function form_post_text($name) {
    $value = $_POST[$name] ?? '';
    return is_string($value) ? $value : '';
}

function form_html($value) {
    return htmlspecialchars(is_string($value) ? $value : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function form_country_options($locale) {
    // ISO codes keep the selector usable even without intl / ICU region data.
    $codes = 'AD AE AF AG AI AL AM AO AQ AR AS AT AU AW AX AZ BA BB BD BE BF BG BH BI BJ BL BM BN BO BQ BR BS BT BV BW BY BZ CA CC CD CF CG CH CI CK CL CM CN CO CR CU CV CW CX CY CZ DE DJ DK DM DO DZ EC EE EG EH ER ES ET FI FJ FK FM FO FR GA GB GD GE GF GG GH GI GL GM GN GP GQ GR GS GT GU GW GY HK HM HN HR HT HU ID IE IL IM IN IO IQ IR IS IT JE JM JO JP KE KG KH KI KM KN KP KR KW KY KZ LA LB LC LI LK LR LS LT LU LV LY MA MC MD ME MF MG MH MK ML MM MN MO MP MQ MR MS MT MU MV MW MX MY MZ NA NC NE NF NG NI NL NO NP NR NU NZ OM PA PE PF PG PH PK PL PM PN PR PS PT PW PY QA RE RO RS RU RW SA SB SC SD SE SG SH SI SJ SK SL SM SN SO SR SS ST SV SX SY SZ TC TD TF TG TH TJ TK TL TM TN TO TR TT TV TW TZ UA UG UM US UY UZ VA VC VE VG VI VN VU WF WS YE YT ZA ZM ZW';
    $countries = array_combine(explode(' ', $codes), explode(' ', $codes));
    $countries['AR'] = 'Argentina';

    if (class_exists('ResourceBundle')) {
        $bundle = \ResourceBundle::create($locale, 'ICUDATA-region');
        $regions = $bundle ? $bundle->get('Countries') : null;
        if ($regions) {
            foreach ($regions as $code => $name) {
                if (isset($countries[$code]) && is_string($name)) {
                    $countries[$code] = $name;
                }
            }
        }
    }
    asort($countries);
    return $countries;
}
