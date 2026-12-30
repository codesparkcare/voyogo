<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

/* Voyogo Custom Flight Routes */
$route['flight/review/(.+)'] = 'welcome/flight_review';
$route['flight/review'] = 'welcome/flight_review';
$route['flight/addons'] = 'welcome/flight_addons';
$route['flight/payment'] = 'welcome/flight_payment';
$route['flight/search'] = 'welcome/search_flights';
$route['flight/process_payment'] = 'welcome/process_flight_payment';
$route['flight/ajax_airports'] = 'welcome/ajax_airports';
$route['flight/ajax_fare_details'] = 'welcome/ajax_fare_details';
$route['flight/ajax_fare_options'] = 'welcome/ajax_fare_options';
$route['flight/confirmation/(:any)'] = 'welcome/flight_confirmation/$1';
$route['flight'] = 'welcome/index';

/* Flutter Mobile Application REST API Routes */
$route['api/airports']                  = 'api/airports';
$route['api/flight/search']             = 'api/flight_search';
$route['api/flight/fare_rule']          = 'api/flight_fare_rule';
$route['api/flight/ssr']                = 'api/flight_ssr';
$route['api/flight/reprice']            = 'api/flight_reprice';
$route['api/flight/book']               = 'api/flight_book';
$route['api/flight/ticket/(:any)']      = 'api/flight_ticket/$1';

$route['api/hotel/autosuggest']         = 'api/hotel_autosuggest';
$route['api/hotel/search']              = 'api/hotel_search';
$route['api/hotel/detail/(:any)']       = 'api/hotel_detail/$1';
$route['api/hotel/detail']              = 'api/hotel_detail';
$route['api/hotel/reprice']             = 'api/hotel_reprice';
$route['api/hotel/book']                = 'api/hotel_book';
$route['api/hotel/voucher/(:any)']      = 'api/hotel_voucher/$1';

$route['api/user/bookings']             = 'api/my_bookings';
$route['api/app-settings']              = 'api/app_settings';

/* Razorpay Standard Web Checkout API Routes */
$route['api/create-order']   = 'payment/create_order';
$route['api/verify-payment'] = 'payment/verify_payment';
$route['payment/create_order']   = 'payment/create_order';
$route['payment/verify_payment'] = 'payment/verify_payment';

/* Voyogo Custom Hotel Routes (Isolated Controller) */
$route['hotels'] = 'hotels/index';
$route['hotels/search'] = 'hotels/search';
$route['hotels/detail/(:any)'] = 'hotels/detail/$1';
$route['hotels/review'] = 'hotels/review';
$route['hotels/process_payment'] = 'hotels/process_payment';
$route['hotels/confirmation/(:any)'] = 'hotels/confirmation/$1';
$route['hotels/autosuggest'] = 'hotels/autosuggest';

/* Voyogo Pages & Services Routes */
$route['holidays'] = 'holidays';
$route['holidays/package/(:any)'] = 'Holidays/package/$1';
$route['visa']     = 'visa';
$route['forex']    = 'forex';
$route['cruises']  = 'cruises';
$route['cabs']     = 'cabs';

/* Voyogo Legal, Policies & Support Routes (Sidebar Tab System) */
$route['terms']                          = 'policy/index/terms';
$route['terms-and-conditions']           = 'policy/index/terms';
$route['privacy']                        = 'policy/index/privacy';
$route['privacy-policy']                 = 'policy/index/privacy';
$route['cancellation-policy']            = 'policy/index/cancellation';
$route['refund-policy']                  = 'policy/index/cancellation';
$route['change-cancellation-policy']     = 'policy/index/change-cancellation';
$route['flight-cancellation-policy']     = 'policy/index/flight-policy';
$route['flight-rescheduling-policy']     = 'policy/index/flight-policy';
$route['terms-of-use']                   = 'policy/index/terms-of-use';
$route['disclaimer']                     = 'policy/index/disclaimer';
$route['faq']                            = 'policy/index/faq';
$route['faqs']                           = 'policy/index/faq';
$route['help']                           = 'policy/index/faq';
$route['support-center']                 = 'policy/index/support';
$route['branches']                       = 'policy/index/branches';
$route['bank-accounts']                  = 'policy/index/branches';
$route['policy']                         = 'policy/index';
$route['policy/(:any)']                  = 'policy/index/$1';

/* Voyogo Super Admin Routes */
$route['admin'] = 'admin/index';
$route['admin/login'] = 'admin/login';
$route['admin/logout'] = 'admin/logout';
$route['leads'] = 'admin/leads_login';
$route['leads/login'] = 'admin/leads_login';
$route['admin/flight_bookings'] = 'admin/manage_flight_bookings';
$route['admin/flight_api_settings'] = 'admin/flight_api_settings';
$route['admin/hotel_bookings'] = 'admin/manage_hotel_bookings';
$route['admin/hotel_api_settings'] = 'admin/hotel_api_settings';
$route['admin/hotel_api_logs'] = 'admin/hotel_api_logs';
$route['admin/hotel_api_logs/clear'] = 'admin/hotel_api_logs_clear';
$route['admin/enquiries'] = 'admin/enquiries';
$route['admin/enquiries/delete/(:num)'] = 'admin/delete_enquiry/$1';
$route['admin/enquiries/clear_empty'] = 'admin/clear_empty_enquiries';
$route['admin/email_settings'] = 'admin/email_settings';
$route['admin/razorpay_settings'] = 'admin/razorpay_settings';
$route['admin/payment_settings'] = 'admin/razorpay_settings';
$route['admin/api_logs'] = 'admin/api_logs';
$route['admin/api_logs/detail/(:num)'] = 'admin/api_log_detail/$1';
$route['admin/api_logs/export'] = 'admin/api_logs_export';
$route['admin/api_logs/clear'] = 'admin/api_logs_clear';
$route['admin/setup_db'] = 'admin/setup_db';
$route['admin/customers'] = 'admin/manage_customers';
$route['admin/customers/toggle/(:num)'] = 'admin/toggle_customer_status/$1';
$route['admin/customers/delete/(:num)'] = 'admin/delete_customer/$1';

// Exclusive Deals Management Routes
$route['admin/deals'] = 'admin/manage_deals';
$route['admin/deals/save'] = 'admin/save_deal';
$route['admin/deals/toggle/(:num)'] = 'admin/toggle_deal_status/$1';
$route['admin/deals/delete/(:num)'] = 'admin/delete_deal/$1';

// Service Leads & Enquiries Routes
$route['admin/visas'] = 'admin/manage_visas';
$route['admin/visas/status/(:num)'] = 'admin/update_visa_status/$1';
$route['admin/visas/delete/(:num)'] = 'admin/delete_visa/$1';

$route['admin/cabs'] = 'admin/manage_cabs';
$route['admin/cabs/status/(:num)'] = 'admin/update_cab_status/$1';
$route['admin/cabs/delete/(:num)'] = 'admin/delete_cab/$1';

$route['admin/holidays'] = 'admin/manage_holidays';
$route['admin/holidays/status/(:num)'] = 'admin/update_holiday_status/$1';
$route['admin/holidays/delete/(:num)'] = 'admin/delete_holiday/$1';

$route['admin/forex'] = 'admin/manage_forex';
$route['admin/forex/status/(:num)'] = 'admin/update_forex_status/$1';
$route['admin/forex/delete/(:num)'] = 'admin/delete_forex/$1';

$route['admin/cruises'] = 'admin/manage_cruises';
$route['admin/cruises/status/(:num)'] = 'admin/update_cruise_status/$1';
$route['admin/cruises/delete/(:num)'] = 'admin/delete_cruise/$1';

// Frontend Service Enquiry Form Endpoints
$route['welcome/submit_visa'] = 'welcome/submit_visa';
$route['welcome/submit_cab'] = 'welcome/submit_cab';
$route['welcome/submit_holiday'] = 'welcome/submit_holiday';
$route['welcome/submit_forex'] = 'welcome/submit_forex';
$route['welcome/submit_cruise'] = 'welcome/submit_cruise';

$route['flight_cert'] = 'flight_cert/index';
$route['cert'] = 'flight_cert/index';
$route['admin/flight_cert'] = 'flight_cert/index';

$route['hotel_cert'] = 'hotel_cert/index';
$route['hotel-cert'] = 'hotel_cert/index';
$route['hotelcert'] = 'hotel_cert/index';
$route['admin/hotel_cert'] = 'hotel_cert/index';

/* ==========================================================================
   Franchise Admin & Store Owner (B2B) Routes
   ========================================================================== */
// Franchise Admin
$route['franchise-admin']                         = 'Franchise_admin/index';
$route['franchise-admin/login']                   = 'Franchise_admin/login';
$route['franchise-admin/logout']                  = 'Franchise_admin/logout';
$route['franchise-admin/stores']                  = 'Franchise_admin/stores';
$route['franchise-admin/store_create']            = 'Franchise_admin/store_create';
$route['franchise-admin/store-create']            = 'Franchise_admin/store_create';
$route['franchise-admin/store_edit/(:num)']       = 'Franchise_admin/store_edit/$1';
$route['franchise-admin/store-edit/(:num)']       = 'Franchise_admin/store_edit/$1';
$route['franchise-admin/store_toggle/(:num)']     = 'Franchise_admin/store_toggle/$1';
$route['franchise-admin/store-toggle/(:num)']     = 'Franchise_admin/store_toggle/$1';
$route['franchise-admin/store-toggle-net-fare/(:num)'] = 'Franchise_admin/store_toggle_net_fare/$1';
$route['franchise-admin/wallets']                 = 'Franchise_admin/wallets';
$route['franchise-admin/wallet_update']           = 'Franchise_admin/wallet_update';
$route['franchise-admin/wallet-update']           = 'Franchise_admin/wallet_update';
$route['franchise-admin/bookings']                = 'Franchise_admin/bookings';
$route['franchise-admin/group-tour-follow-up']     = 'Franchise_admin/group_tour_follow_up';
$route['franchise-admin/group-tours']              = 'Franchise_admin/group_tour_follow_up';
$route['franchise-admin/group-tour-import']        = 'Franchise_admin/group_tour_import';
$route['franchise-admin/group-tour-save-row']      = 'Franchise_admin/group_tour_save_row';
$route['franchise-admin/group-tour-delete-row/(:num)'] = 'Franchise_admin/group_tour_delete_row/$1';
$route['franchise-admin/group-tour-clear-all']     = 'Franchise_admin/group_tour_clear_all';
$route['franchise-admin/group-tour-seed-sample']   = 'Franchise_admin/group_tour_seed_sample';
$route['franchise-admin/group-tour-export-template'] = 'Franchise_admin/group_tour_export_template';
$route['franchise-admin/enquiries']                = 'Franchise_admin/enquiries';
$route['franchise-admin/manage-enquiries']         = 'Franchise_admin/enquiries';
$route['franchise-admin/enquiry-status/(:num)']    = 'Franchise_admin/enquiry_update_status/$1';
$route['franchise-admin/enquiry_status/(:num)']    = 'Franchise_admin/enquiry_update_status/$1';
$route['franchise-admin/enquiry-delete/(:num)']    = 'Franchise_admin/enquiry_delete/$1';
$route['franchise-admin/enquiry_delete/(:num)']    = 'Franchise_admin/enquiry_delete/$1';
$route['franchise-admin/enquiry-export']           = 'Franchise_admin/enquiry_export';
$route['franchise-admin/enquiries-export']         = 'Franchise_admin/enquiry_export';
$route['franchise-admin/holiday-packages']         = 'Franchise_admin/holiday_packages';
$route['franchise-admin/holiday-package-save']     = 'Franchise_admin/holiday_package_save';
$route['franchise-admin/holiday-package-toggle/(:num)'] = 'Franchise_admin/holiday_package_toggle/$1';
$route['franchise-admin/holiday-package-delete/(:num)'] = 'Franchise_admin/holiday_package_delete/$1';

// Franchise Store Owner (B2B Portal) & Landing Page
$route['franchise']                               = 'Franchise/index';
$route['franchise/submit_enquiry']                = 'Franchise/submit_enquiry';
$route['franchise/login']                         = 'Franchise/login';
$route['franchise/logout']                        = 'Franchise/logout';
$route['franchise/flight']                        = 'Franchise/flight';
$route['franchise/flight_search']                 = 'Franchise/flight_search';
$route['franchise/flight/review/(.+)']            = 'Franchise/flight_review';
$route['franchise/flight_review']                 = 'Franchise/flight_review';
$route['franchise/flight_addons']                 = 'Franchise/flight_addons';
$route['franchise/flight_payment']                = 'Franchise/flight_payment';
$route['franchise/flight_book']                   = 'Franchise/flight_book';
$route['franchise/flight_ticket/(:any)']          = 'Franchise/flight_ticket/$1';
$route['franchise/ajax_fare_details']             = 'Welcome/ajax_fare_details';
$route['franchise/ajax_fare_options']             = 'Welcome/ajax_fare_options';
$route['franchise/hotel']                         = 'Franchise/hotel';
$route['franchise/hotel_search']                  = 'Franchise/hotel_search';
$route['franchise/hotel_detail/(:any)']           = 'Franchise/hotel_detail/$1';
$route['franchise/hotel_review']                  = 'Franchise/hotel_review';
$route['franchise/hotel_payment']                 = 'Franchise/hotel_payment';
$route['franchise/hotel_book']                    = 'Franchise/hotel_book';
$route['franchise/hotel_voucher/(:any)']          = 'Franchise/hotel_voucher/$1';
$route['franchise/hotel_autosuggest']             = 'Hotels/autosuggest';
$route['franchise/bookings']                      = 'Franchise/bookings';
$route['franchise/wallet_ledger']                 = 'Franchise/wallet_ledger';
$route['franchise/group-tour-follow-up']          = 'Franchise/group_tours';
$route['franchise/group-tours']                   = 'Franchise/group_tours';
$route['franchise/group_tours']                   = 'Franchise/group_tours';
$route['franchise/group-tours-list']              = 'Franchise/group_tours';
$route['franchise/group-tour-list']               = 'Franchise/group_tours';
$route['franchise/download-tour-pdf/(:num)']      = 'Franchise/download_tour_pdf/$1';

/* ==========================================================================
   Customer Portal (User Profile & Phone OTP Auth)
   ========================================================================== */
$route['user/profile']                = 'User/profile';
$route['user/update_profile']         = 'User/update_profile';
$route['user/verify_firebase_login']  = 'User/verify_firebase_login';
$route['user/logout']                 = 'User/logout';
