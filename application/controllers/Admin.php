<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('url', 'form'));
        $this->load->library('session');
        $this->load->model('Admin_model');
        $this->load->model('Booking_model');
    }

    /**
     * Check Session Helper
     */
    private function _check_login($superadmin_only = false) {
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/login');
            return;
        }
        if ($superadmin_only && $this->session->userdata('admin_role') === 'leads_manager') {
            $this->session->set_flashdata('error', 'Access restricted: You only have permission to access Leads & Services.');
            redirect('admin/visas');
            return;
        }
    }

    /**
     * Admin Dashboard
     */
    public function index()
    {
        $this->_check_login(true);

        $data['stats'] = $this->Admin_model->get_dashboard_stats();
        $data['recent_flights'] = $this->Booking_model->get_all_flight_bookings(5);
        $data['recent_hotels']  = $this->Booking_model->get_all_hotel_bookings(5);
        $data['show_voyogo_business'] = $this->_get_site_setting('show_voyogo_business', '1') === '1';
        $data['show_voyogo_business_flutter'] = $this->_get_site_setting('show_voyogo_business_flutter', '1') === '1';
        $data['active_menu'] = 'dashboard';

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar', $data);
        $this->load->view('admin/dashboard', $data);
        $this->load->view('admin/layout/footer', $data);
    }

    private function _ensure_site_settings_table()
    {
        if (!$this->db->table_exists('site_settings')) {
            $this->db->query("CREATE TABLE IF NOT EXISTS `site_settings` (
                `setting_key` VARCHAR(100) NOT NULL PRIMARY KEY,
                `setting_value` TEXT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
    }

    private function _get_site_setting($key, $default = '1')
    {
        $this->_ensure_site_settings_table();
        $row = $this->db->get_where('site_settings', ['setting_key' => $key])->row_array();
        return ($row && isset($row['setting_value'])) ? (string)$row['setting_value'] : $default;
    }

    private function _toggle_site_setting($key, $label)
    {
        $this->_check_login(true);
        $this->_ensure_site_setting_table_and_save($key, $label);
    }

    private function _ensure_site_setting_table_and_save($key, $label)
    {
        $this->_ensure_site_settings_table();
        $enabled = $this->input->post('enabled') === '1' ? '1' : '0';
        $exists = $this->db->get_where('site_settings', ['setting_key' => $key])->row_array();
        if ($exists) {
            $this->db->where('setting_key', $key)->update('site_settings', ['setting_value' => $enabled]);
        } else {
            $this->db->insert('site_settings', ['setting_key' => $key, 'setting_value' => $enabled]);
        }
        $this->session->set_flashdata('success', $label . ' ' . ($enabled === '1' ? 'enabled' : 'disabled') . '.');
        redirect('admin');
    }

    public function toggle_voyogo_business()
    {
        $this->_toggle_site_setting('show_voyogo_business', 'Voyogo Business button');
    }

    public function toggle_voyogo_business_flutter()
    {
        $this->_toggle_site_setting('show_voyogo_business_flutter', 'Flutter Voyogo Business button');
    }

    /**
     * Admin Login View & Action
     */
    public function login()
    {
        if ($this->session->userdata('admin_logged_in')) {
            if ($this->session->userdata('admin_role') === 'leads_manager') {
                redirect('admin/visas');
            } else {
                redirect('admin');
            }
            return;
        }

        if ($this->input->post()) {
            $username = trim((string)$this->input->post('username'));
            $password = trim((string)$this->input->post('password'));

            $user = $this->Admin_model->verify_login($username, $password);

            if ($user) {
                $role = !empty($user['role']) ? $user['role'] : 'superadmin';
                $this->session->set_userdata(array(
                    'admin_id'        => $user['id'],
                    'admin_username'  => $user['username'],
                    'admin_email'     => $user['email'],
                    'admin_role'      => $role,
                    'admin_logged_in' => TRUE
                ));
                if ($role === 'leads_manager') {
                    redirect('admin/visas');
                } else {
                    redirect('admin');
                }
                return;
            } else {
                $data['error'] = 'Invalid Username or Password!';
            }
        }

        $this->load->view('admin/login', isset($data) ? $data : NULL);
    }

    /**
     * Dedicated Leads Portal Login
     */
    public function leads_login()
    {
        if ($this->session->userdata('admin_logged_in')) {
            if ($this->session->userdata('admin_role') === 'leads_manager') {
                redirect('admin/visas');
            } else {
                redirect('admin');
            }
            return;
        }

        if ($this->input->post()) {
            $username = trim((string)$this->input->post('username'));
            $password = trim((string)$this->input->post('password'));

            $user = $this->Admin_model->verify_login($username, $password);

            if ($user) {
                $role = !empty($user['role']) ? $user['role'] : 'superadmin';
                $this->session->set_userdata(array(
                    'admin_id'        => $user['id'],
                    'admin_username'  => $user['username'],
                    'admin_email'     => $user['email'],
                    'admin_role'      => $role,
                    'admin_logged_in' => TRUE
                ));
                if ($role === 'leads_manager') {
                    redirect('admin/visas');
                } else {
                    redirect('admin');
                }
                return;
            } else {
                $data['error'] = 'Invalid Username or Password!';
            }
        }

        $this->load->view('admin/leads_login', isset($data) ? $data : NULL);
    }

    /**
     * Admin Logout
     */
    public function logout()
    {
        $role = $this->session->userdata('admin_role');
        $this->session->unset_userdata(array('admin_id', 'admin_username', 'admin_email', 'admin_role', 'admin_logged_in'));
        $this->session->sess_destroy();
        if ($role === 'leads_manager') {
            redirect('leads/login');
        } else {
            redirect('admin/login');
        }
    }

    /**
     * Manage Flight Bookings
     */
    public function manage_flight_bookings()
    {
        $this->_check_login();

        $data['bookings'] = $this->Booking_model->get_all_flight_bookings(100);
        $data['active_menu'] = 'flight_bookings';

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar', $data);
        $this->load->view('admin/manage_flight_bookings', $data);
        $this->load->view('admin/layout/footer', $data);
    }

    /**
     * Update Flight Booking Status
     */
    public function update_flight_status()
    {
        $this->_check_login();
        $id = $this->input->post('booking_id');
        $status = $this->input->post('booking_status');
        $payment_status = $this->input->post('payment_status');

        $this->Booking_model->update_flight_booking_status($id, $status, $payment_status);
        $this->session->set_flashdata('success', 'Flight booking status updated successfully!');
        redirect('admin/manage_flight_bookings');
    }

    /**
     * Manage Hotel Bookings
     */
    public function manage_hotel_bookings()
    {
        $this->_check_login();

        $data['bookings'] = $this->Booking_model->get_all_hotel_bookings(100);
        $data['active_menu'] = 'hotel_bookings';

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar', $data);
        $this->load->view('admin/manage_hotel_bookings', $data);
        $this->load->view('admin/layout/footer', $data);
    }

    /**
     * Update Hotel Booking Status
     */
    public function update_hotel_status()
    {
        $this->_check_login();
        $id = $this->input->post('booking_id');
        $status = $this->input->post('booking_status');
        $payment_status = $this->input->post('payment_status');

        $this->Booking_model->update_hotel_booking_status($id, $status, $payment_status);
        $this->session->set_flashdata('success', 'Hotel booking status updated successfully!');
        redirect('admin/manage_hotel_bookings');
    }

    /**
     * Retrieve live hotel booking from Benzy Hotel API
     */
    public function hotel_retrieve_booking($id)
    {
        $this->_check_login();
        $this->load->model('Hotel_model');
        $this->load->library('BenzyHotelApi');

        $booking = $this->Hotel_model->get_hotel_booking_by_id($id);
        if (!$booking) {
            if ($this->input->is_ajax_request()) {
                return $this->output
                    ->set_content_type('application/json')
                    ->set_status_header(404)
                    ->set_output(json_encode(array('status' => 'error', 'message' => 'Booking not found')));
            }
            $this->session->set_flashdata('error', 'Booking record not found.');
            redirect('admin/manage_hotel_bookings');
        }

        $txnId = $booking['transaction_id'] ?? $booking['supplier_reference'];
        $tui   = $booking['tui'] ?? null;

        if (empty($txnId)) {
            $msg = 'Cannot retrieve booking: Missing Transaction ID / Reference Number.';
            if ($this->input->is_ajax_request()) {
                return $this->output
                    ->set_content_type('application/json')
                    ->set_status_header(400)
                    ->set_output(json_encode(array('status' => 'error', 'message' => $msg)));
            }
            $this->session->set_flashdata('error', $msg);
            redirect('admin/manage_hotel_bookings');
        }

        $res = $this->benzyhotelapi->retrieveBooking($txnId, $tui);

        if ($this->input->is_ajax_request()) {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array(
                    'status'    => ($res['http_code'] === 200) ? 'success' : 'error',
                    'http_code' => $res['http_code'],
                    'booking'   => $booking,
                    'api_data'  => $res['json'] ?? null,
                    'raw'       => $res['response'] ?? null
                )));
        }

        if ($res['http_code'] === 200 && !empty($res['json'])) {
            $bStatus = $res['json']['BookingStatus'] ?? ($res['json']['CurrentStatus'] ?? 'Success');
            $this->session->set_flashdata('success', 'Akbar/Benzy Retrieve Booking Successful! Supplier Status: ' . $bStatus);
        } else {
            $this->session->set_flashdata('error', 'Supplier RetrieveBooking returned HTTP ' . $res['http_code'] . ': ' . substr($res['response'] ?? 'Unknown Error', 0, 150));
        }
        redirect('admin/manage_hotel_bookings');
    }

    /**
     * Cancel Hotel Booking with Benzy API
     */
    public function hotel_cancel_booking()
    {
        $this->_check_login();
        $this->load->model('Hotel_model');
        $this->load->library('BenzyHotelApi');

        $id      = $this->input->post('booking_id');
        $remarks = trim($this->input->post('remarks') ?: 'Customer Request');

        $booking = $this->Hotel_model->get_hotel_booking_by_id($id);
        if (!$booking) {
            $this->session->set_flashdata('error', 'Booking record not found.');
            redirect('admin/manage_hotel_bookings');
        }

        $txnId = $booking['transaction_id'] ?? $booking['supplier_reference'];
        $tui   = $booking['tui'] ?? null;

        if (empty($txnId)) {
            $this->session->set_flashdata('error', 'Cannot cancel booking: Missing Transaction ID / Reference Number.');
            redirect('admin/manage_hotel_bookings');
        }

        $res = $this->benzyhotelapi->cancelBooking($txnId, $tui, null, $remarks);

        $code = $res['json']['Code'] ?? (string)$res['http_code'];
        $cancId = $res['json']['CancellationID'] ?? null;
        $isSuccess = ($res['http_code'] === 200 && ($code === '200' || !empty($cancId)));

        if ($isSuccess) {
            $this->Hotel_model->cancel_hotel_booking($booking['id'], $cancId, $remarks);
            $this->session->set_flashdata('success', 'Hotel booking successfully cancelled with Akbar/Benzy! Cancellation ID: ' . ($cancId ?: 'Confirmed'));
        } else {
            $errMsg = !empty($res['json']['Msg']) ? (is_array($res['json']['Msg']) ? implode(', ', $res['json']['Msg']) : $res['json']['Msg']) : ($res['response'] ?: 'Unknown error');
            $this->session->set_flashdata('error', 'Cancellation failed with Akbar/Benzy: ' . substr($errMsg, 0, 200));
        }

        redirect('admin/manage_hotel_bookings');
    }

    /**
     * View Enquiries
     */
    public function enquiries()
    {
        $this->_check_login();

        $data['enquiries'] = $this->Booking_model->get_all_enquiries(100);
        $data['active_menu'] = 'enquiries';

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar', $data);
        $this->load->view('admin/manage_enquiries', $data);
        $this->load->view('admin/layout/footer', $data);
    }

    /**
     * Delete Single Enquiry
     */
    public function delete_enquiry($id)
    {
        $this->_check_login();
        $this->load->model('Booking_model');
        $this->Booking_model->delete_enquiry($id);
        $this->session->set_flashdata('success', 'Enquiry deleted successfully.');
        redirect('admin/enquiries');
    }

    /**
     * Clear All Empty / Bot Spam Enquiries
     */
    public function clear_empty_enquiries()
    {
        $this->_check_login();
        $this->load->model('Booking_model');
        $this->Booking_model->clear_empty_enquiries();
        $this->session->set_flashdata('success', 'All blank/bot spam enquiries have been removed successfully.');
        redirect('admin/enquiries');
    }

    /**
     * SMTP Email Settings Management
     */
    public function email_settings()
    {
        $this->_check_login();

        if ($this->input->post('action') === 'save_settings') {
            $smtp_pass = trim($this->input->post('smtp_pass') ?: '');
            if ($smtp_pass === '') {
                $curr = $this->Admin_model->get_email_settings();
                $smtp_pass = $curr['smtp_pass'] ?? '';
            }

            $raw_host = trim($this->input->post('smtp_host'));
            $clean_host = preg_replace('#^(ssl|tls|tcp)://#i', '', $raw_host);

            $save_data = array(
                'smtp_host'   => $clean_host,
                'smtp_port'   => (int)$this->input->post('smtp_port'),
                'smtp_user'   => trim($this->input->post('smtp_user')),
                'smtp_pass'   => $smtp_pass,
                'smtp_crypto' => strtolower(trim($this->input->post('smtp_crypto'))),
                'from_email'  => trim($this->input->post('from_email')),
                'from_name'   => trim($this->input->post('from_name'))
            );
            $this->Admin_model->save_email_settings($save_data);
            $this->session->set_flashdata('success', 'SMTP Email Settings saved successfully!');
            redirect('admin/email_settings');
        }

        if ($this->input->post('action') === 'test_email') {
            $test_to = trim($this->input->post('test_email_to'));
            $this->load->library('email');
            
            $settings = $this->Admin_model->get_email_settings();
            // CodeIgniter Email automatically prepends ssl:// if smtp_crypto == 'ssl'.
            // Never prepend ssl:// manually or it results in ssl://ssl://host
            $clean_host = preg_replace('#^(ssl|tls|tcp)://#i', '', trim($settings['smtp_host']));

            $config = array(
                'protocol'    => !empty($clean_host) ? 'smtp' : 'mail',
                'smtp_host'   => $clean_host,
                'smtp_port'   => (int)$settings['smtp_port'],
                'smtp_user'   => trim($settings['smtp_user']),
                'smtp_pass'   => $settings['smtp_pass'],
                'smtp_crypto' => !empty($settings['smtp_crypto']) ? strtolower($settings['smtp_crypto']) : '',
                'smtp_timeout'=> 10,
                'mailtype'    => 'html',
                'charset'     => 'utf-8',
                'wordwrap'    => TRUE,
                'newline'     => "\r\n",
                'crlf'        => "\r\n"
            );
            $this->email->initialize($config);
            $this->email->from($settings['from_email'], $settings['from_name']);
            $this->email->to($test_to);
            $this->email->subject('Voyogo Test Email Configuration');
            $this->email->message('<h3>Voyogo SMTP Setup Success</h3><p>Your SMTP email configuration is working correctly!</p>');

            if ($this->email->send(false)) {
                $this->session->set_flashdata('success', "Test email sent successfully to $test_to!");
            } else {
                $err_detail = strip_tags($this->email->print_debugger(array('headers', 'subject', 'body')));
                $this->session->set_flashdata('error', "Failed to send test email: " . substr(trim($err_detail), 0, 300));
            }
            redirect('admin/email_settings');
        }

        $data['settings'] = $this->Admin_model->get_email_settings();
        $data['active_menu'] = 'email_settings';

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar', $data);
        $this->load->view('admin/email_settings', $data);
        $this->load->view('admin/layout/footer', $data);
    }

    /**
     * Razorpay Payment Gateway Settings Management
     */
    public function razorpay_settings()
    {
        $this->_check_login();

        if ($this->input->post('action') === 'save_settings') {
            $save_data = array(
                'razorpay_key_id'     => trim($this->input->post('razorpay_key_id')),
                'razorpay_key_secret' => trim($this->input->post('razorpay_key_secret')),
                'merchant_name'       => trim($this->input->post('merchant_name')) ?: 'Voyogo Travels',
                'theme_color'         => trim($this->input->post('theme_color')) ?: '#0d3470',
                'currency'            => strtoupper(trim($this->input->post('currency'))) ?: 'INR',
                'environment'         => trim($this->input->post('environment')) ?: 'test',
                'is_enabled'          => $this->input->post('is_enabled') ? 1 : 0
            );
            $this->Admin_model->save_razorpay_settings($save_data);
            $this->session->set_flashdata('success', 'Razorpay Payment Gateway Settings saved successfully!');
            redirect('admin/razorpay_settings');
        }

        if ($this->input->post('action') === 'test_connection') {
            $key_id     = trim($this->input->post('test_key_id'));
            $key_secret = trim($this->input->post('test_key_secret'));

            if (empty($key_id) || empty($key_secret)) {
                $this->session->set_flashdata('error', 'Please provide both Razorpay Key ID and Key Secret to test connection.');
                redirect('admin/razorpay_settings');
            }

            $startTime = microtime(true);
            $ch = curl_init('https://api.razorpay.com/v1/payments?count=1');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_USERPWD, $key_id . ':' . $key_secret);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
            $response = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curl_error = curl_error($ch);
            curl_close($ch);
            $durationMs = round((microtime(true) - $startTime) * 1000);

            // Log Razorpay API call
            $this->load->model('Api_log_model');
            $this->Api_log_model->log_call(
                'razorpay',
                'VerifyCredentials',
                'https://api.razorpay.com/v1/payments?count=1',
                'GET',
                array('key_id' => $key_id),
                $response,
                $http_code,
                $durationMs,
                $curl_error
            );

            if ($http_code === 200) {
                $this->session->set_flashdata('success', 'Razorpay Connection Successful! Credentials are verified and active (HTTP 200 OK).');
            } elseif ($http_code === 401) {
                $this->session->set_flashdata('error', 'Authentication Failed (HTTP 401 Unauthorized): Invalid Razorpay Key ID or Key Secret.');
            } elseif ($curl_error) {
                $this->session->set_flashdata('error', 'Network Connection Error: ' . $curl_error);
            } else {
                $this->session->set_flashdata('error', 'Razorpay API returned status code ' . $http_code . '. Response: ' . substr($response, 0, 150));
            }
            redirect('admin/razorpay_settings');
        }

        $data['settings'] = $this->Admin_model->get_razorpay_settings();
        $data['active_menu'] = 'razorpay_settings';

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar', $data);
        $this->load->view('admin/razorpay_settings', $data);
        $this->load->view('admin/layout/footer', $data);
    }

    /**
     * Akbar / Benzy Flight API Settings Management
     */
    public function flight_api_settings()
    {
        $this->_check_login();

        if ($this->input->post('action') === 'save') {
            $saveData = array(
                'environment'         => $this->input->post('environment') ?: 'live',
                'live_client_id'      => trim($this->input->post('live_client_id')),
                'live_password'       => trim($this->input->post('live_password')),
                'live_merchant_id'    => trim($this->input->post('live_merchant_id')),
                'live_api_key'        => trim($this->input->post('live_api_key')),
                'live_browser_key'    => trim($this->input->post('live_browser_key')),
                'live_agent_code'     => trim($this->input->post('live_agent_code')),
                'live_utils_url'      => trim($this->input->post('live_utils_url')),
                'live_flight_url'     => trim($this->input->post('live_flight_url')),
                'sandbox_client_id'   => trim($this->input->post('sandbox_client_id')),
                'sandbox_password'    => trim($this->input->post('sandbox_password')),
                'sandbox_merchant_id' => trim($this->input->post('sandbox_merchant_id')),
                'sandbox_api_key'     => trim($this->input->post('sandbox_api_key')),
                'sandbox_browser_key' => trim($this->input->post('sandbox_browser_key')),
                'sandbox_agent_code'  => trim($this->input->post('sandbox_agent_code')),
                'sandbox_utils_url'   => trim($this->input->post('sandbox_utils_url')),
                'sandbox_flight_url'  => trim($this->input->post('sandbox_flight_url')),
                'channel_id'          => trim($this->input->post('channel_id')) ?: 'b2bIndiaDeals',
                'is_enabled'          => $this->input->post('is_enabled') ? 1 : 0
            );

            $this->Admin_model->save_flight_api_settings($saveData);

            // Invalidate cached token on credential or environment change
            $cacheFile = APPPATH . 'cache/benzy_token.txt';
            if (file_exists($cacheFile)) {
                @unlink($cacheFile);
            }

            $this->session->set_flashdata('success', 'Flight API settings updated successfully! Environment is now set to ' . strtoupper($saveData['environment']) . '.');
            redirect('admin/flight_api_settings');
        }

        if ($this->input->post('action') === 'test_connection') {
            $settings = $this->Admin_model->get_flight_api_settings();
            $env = $settings['environment'];

            $clientId   = ($env === 'live') ? $settings['live_client_id'] : $settings['sandbox_client_id'];
            $password   = ($env === 'live') ? $settings['live_password'] : $settings['sandbox_password'];
            $merchantId = ($env === 'live') ? $settings['live_merchant_id'] : $settings['sandbox_merchant_id'];
            $apiKey     = ($env === 'live') ? $settings['live_api_key'] : $settings['sandbox_api_key'];
            $browserKey = ($env === 'live') ? $settings['live_browser_key'] : $settings['sandbox_browser_key'];
            $agentCode  = ($env === 'live') ? $settings['live_agent_code'] : $settings['sandbox_agent_code'];
            $utilsUrl   = ($env === 'live') ? $settings['live_utils_url'] : $settings['sandbox_utils_url'];
            $signatureUrl = rtrim($utilsUrl, '/') . '/Utils/Signature';

            $payload = array(
                "MerchantID" => $merchantId,
                "ApiKey"     => $apiKey,
                "ClientID"   => $clientId,
                "Password"   => $password,
                "AgentCode"  => $agentCode ?: " ",
                "BrowserKey" => $browserKey
            );

            $startTime = microtime(true);
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $signatureUrl);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

            $response = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curl_error = curl_error($ch);
            curl_close($ch);
            $durationMs = round((microtime(true) - $startTime) * 1000);

            $this->load->model('Api_log_model');
            $this->Api_log_model->log_request(
                'AkbarFlight',
                'SignatureTest',
                $signatureUrl,
                'POST',
                $payload,
                $response,
                $http_code,
                $durationMs,
                $curl_error
            );

            $resArr = json_decode($response, true);
            $tokenFound = !empty($resArr['Token']) ? $resArr['Token'] : (!empty($resArr['token']) ? $resArr['token'] : '');

            if ($http_code === 200 && !empty($tokenFound)) {
                $this->session->set_flashdata('success', 'Akbar/Benzy Connection Successful! Bearer Token generated successfully in ' . $durationMs . 'ms. [Token: ' . substr($tokenFound, 0, 15) . '...]');
            } elseif ($http_code === 200) {
                $msg = !empty($resArr['Msg'][0]) ? $resArr['Msg'][0] : 'Unexpected response structure';
                $this->session->set_flashdata('error', 'Connected (HTTP 200), but token was not returned. Response: ' . $msg);
            } elseif ($http_code === 403 || $http_code === 401) {
                $this->session->set_flashdata('error', 'HTTP ' . $http_code . ' Access Denied. Please ensure your Server Static IP is whitelisted by Akbar / Benzy API Support.');
            } elseif ($curl_error) {
                $this->session->set_flashdata('error', 'Network Connection Error: ' . $curl_error);
            } else {
                $this->session->set_flashdata('error', 'Akbar API returned HTTP ' . $http_code . '. Response: ' . substr($response, 0, 200));
            }
            redirect('admin/flight_api_settings');
        }

        $data['settings'] = $this->Admin_model->get_flight_api_settings();
        $data['server_ip'] = $_SERVER['SERVER_ADDR'] ?? gethostbyname(gethostname());
        $data['active_menu'] = 'flight_api_settings';

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar', $data);
        $this->load->view('admin/flight_api_settings', $data);
        $this->load->view('admin/layout/footer', $data);
    }

    /**
     * API Request & Response Activity Logs Management
     */
    public function api_logs()
    {
        $this->_check_login();
        $this->load->model('Api_log_model');

        $service = $this->input->get('service') ?: 'all';
        $status  = $this->input->get('status') ?: 'all';
        $search  = trim($this->input->get('search') ?: '');
        $page    = max(1, (int)($this->input->get('page') ?: 1));
        $limit   = 30;
        $offset  = ($page - 1) * $limit;

        $filters = array(
            'service_type' => $service,
            'status'       => $status,
            'search'       => $search
        );

        $total_rows = $this->Api_log_model->count_logs($filters);
        $logs = $this->Api_log_model->get_logs($limit, $offset, $filters);
        $stats = $this->Api_log_model->get_stats();

        $total_pages = ceil($total_rows / $limit);

        $data = array(
            'logs'        => $logs,
            'stats'       => $stats,
            'total_rows'  => $total_rows,
            'total_pages' => $total_pages,
            'current_page'=> $page,
            'service'     => $service,
            'status'      => $status,
            'search'      => $search,
            'active_menu' => 'api_logs'
        );

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar', $data);
        $this->load->view('admin/api_logs', $data);
        $this->load->view('admin/layout/footer', $data);
    }

    /**
     * AJAX endpoint to view single API log payload details
     */
    public function api_log_detail($id)
    {
        $this->_check_login();
        $this->load->model('Api_log_model');

        $log = $this->Api_log_model->get_log_by_id($id);
        if (!$log) {
            $this->output
                ->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode(array('status' => 'error', 'message' => 'Log not found')));
            return;
        }

        // Prettify JSON if possible
        $reqJson = json_decode($log['request_payload'], true);
        if ($reqJson !== null) {
            $log['request_formatted'] = json_encode($reqJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        } else {
            $log['request_formatted'] = $log['request_payload'];
        }

        $respJson = json_decode($log['response_payload'], true);
        if ($respJson !== null) {
            $log['response_formatted'] = json_encode($respJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        } else {
            $log['response_formatted'] = $log['response_payload'];
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array('status' => 'success', 'data' => $log)));
    }

    /**
     * Export / Download all API logs in a single structured text/JSON file
     */
    public function api_logs_export()
    {
        $this->_check_login();
        $this->load->model('Api_log_model');

        $service = $this->input->get('service') ?: 'all';
        $status  = $this->input->get('status') ?: 'all';
        $search  = trim($this->input->get('search') ?: '');
        $limit   = max(1, min(500, (int)($this->input->get('limit') ?: 200)));

        $filters = array(
            'service_type' => $service,
            'status'       => $status,
            'search'       => $search
        );

        $logs = $this->Api_log_model->get_logs($limit, 0, $filters);

        // Sort in chronological order (oldest to newest) for readable booking sequence
        $logs = array_reverse($logs);

        $filename = 'Voyogo_API_Logs_' . date('Ymd_His') . '.txt';

        $output = "================================================================================\n";
        $output .= "VOYOGO API ACTIVITY & PAYLOAD LOG REPORT\n";
        $output .= "Generated At: " . date('Y-m-d H:i:s T') . "\n";
        $output .= "Total Entries: " . count($logs) . "\n";
        $output .= "Filter: Service=" . strtoupper($service) . ", Status=" . strtoupper($status) . "\n";
        $output .= "================================================================================\n\n";

        $step = 1;
        foreach ($logs as $log) {
            $reqJson = json_decode($log['request_payload'], true);
            $reqFormatted = ($reqJson !== null) ? json_encode($reqJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : $log['request_payload'];

            $respJson = json_decode($log['response_payload'], true);
            $respFormatted = ($respJson !== null) ? json_encode($respJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : $log['response_payload'];

            $output .= "--------------------------------------------------------------------------------\n";
            $output .= "STEP #{$step} | LOG ID: #{$log['id']} | TIMESTAMP: {$log['created_at']}\n";
            $output .= "API NAME / ACTION: {$log['action_name']}\n";
            $logMethod = !empty($log['request_method']) ? $log['request_method'] : (!empty($log['http_method']) ? $log['http_method'] : 'POST');
            $output .= "SERVICE: " . strtoupper($log['service_type']) . " | METHOD: " . strtoupper($logMethod) . "\n";
            $output .= "ENDPOINT URL: {$log['endpoint_url']}\n";
            $output .= "HTTP STATUS: {$log['http_code']} | LATENCY: {$log['execution_time_ms']} ms | CLIENT IP: {$log['ip_address']}\n";
            if (!empty($log['error_message'])) {
                $output .= "ERROR: {$log['error_message']}\n";
            }
            $output .= "--------------------------------------------------------------------------------\n";
            $output .= "REQUEST BODY:\n";
            $output .= (!empty($reqFormatted) ? $reqFormatted : "{}") . "\n\n";
            $output .= "RESPONSE BODY:\n";
            $output .= (!empty($respFormatted) ? $respFormatted : "{}") . "\n";
            $output .= "================================================================================\n\n";

            $step++;
        }

        $this->load->helper('download');
        force_download($filename, $output);
    }

    /**
     * Clear API Logs
     */
    public function api_logs_clear()
    {
        $this->_check_login();
        $this->load->model('Api_log_model');

        $type = $this->input->post('type');
        if ($type === 'all') {
            $this->Api_log_model->clear_all_logs();
            $this->session->set_flashdata('success', 'All API logs cleared successfully!');
        } else {
            $this->Api_log_model->clear_old_logs(30);
            $this->session->set_flashdata('success', 'API logs older than 30 days cleared successfully!');
        }

        redirect('admin/api_logs');
    }

    /**
     * =========================================================================
     * HOTEL MANAGEMENT SECTION (100% Isolated from Flights)
     * =========================================================================
     */

    /**
     * Akbar / Benzy Hotel API Settings Management
     */
    public function hotel_api_settings()
    {
        $this->_check_login();
        $this->load->model('Hotel_model');

        if ($this->input->post('action') === 'save') {
            $saveData = array(
                'environment'           => $this->input->post('environment') ?: 'live',
                'live_client_id'        => trim($this->input->post('live_client_id')),
                'live_password'         => trim($this->input->post('live_password')),
                'live_merchant_id'      => trim($this->input->post('live_merchant_id')),
                'live_api_key'          => trim($this->input->post('live_api_key')),
                'live_browser_key'      => trim($this->input->post('live_browser_key')),
                'live_agent_code'       => trim($this->input->post('live_agent_code')),
                'live_utils_url'        => trim($this->input->post('live_utils_url')),
                'live_hotel_url'        => trim($this->input->post('live_hotel_url')),
                'live_itinerary_url'    => trim($this->input->post('live_itinerary_url')),
                'live_booking_url'      => trim($this->input->post('live_booking_url')),
                'live_segment_id'       => trim($this->input->post('live_segment_id')) ?: 'NewRevamp',
                'sandbox_client_id'     => trim($this->input->post('sandbox_client_id')),
                'sandbox_password'      => trim($this->input->post('sandbox_password')),
                'sandbox_merchant_id'   => trim($this->input->post('sandbox_merchant_id')),
                'sandbox_api_key'       => trim($this->input->post('sandbox_api_key')),
                'sandbox_browser_key'   => trim($this->input->post('sandbox_browser_key')),
                'sandbox_agent_code'    => trim($this->input->post('sandbox_agent_code')),
                'sandbox_utils_url'     => trim($this->input->post('sandbox_utils_url')),
                'sandbox_hotel_url'     => trim($this->input->post('sandbox_hotel_url')),
                'sandbox_itinerary_url' => trim($this->input->post('sandbox_itinerary_url')),
                'sandbox_booking_url'   => trim($this->input->post('sandbox_booking_url')),
                'sandbox_segment_id'    => trim($this->input->post('sandbox_segment_id')) ?: 'NewRevamp',
                'company_id'            => trim($this->input->post('company_id')) ?: '1',
                'gst_percentage'        => (float)$this->input->post('gst_percentage'),
                'tds_percentage'        => (float)$this->input->post('tds_percentage'),
                'channel_id'            => trim($this->input->post('channel_id')) ?: 'b2bIndiaDeals',
                'is_enabled'            => $this->input->post('is_enabled') ? 1 : 0
            );

            $this->Hotel_model->save_hotel_api_settings($saveData);

            // Invalidate cached token on credential change
            $cacheFile = APPPATH . 'cache/benzy_hotel_token_' . $saveData['environment'] . '.txt';
            if (file_exists($cacheFile)) {
                @unlink($cacheFile);
            }

            $this->session->set_flashdata('success', 'Hotel API settings updated successfully! Environment is now set to ' . strtoupper($saveData['environment']) . '.');
            redirect('admin/hotel_api_settings');
        }

        if ($this->input->post('action') === 'test_connection') {
            $settings = $this->Hotel_model->get_hotel_api_settings();
            $env = $settings['environment'];

            $clientId   = ($env === 'live') ? $settings['live_client_id'] : $settings['sandbox_client_id'];
            $password   = ($env === 'live') ? $settings['live_password'] : $settings['sandbox_password'];
            $merchantId = ($env === 'live') ? $settings['live_merchant_id'] : $settings['sandbox_merchant_id'];
            $apiKey     = ($env === 'live') ? $settings['live_api_key'] : $settings['sandbox_api_key'];
            $browserKey = ($env === 'live') ? $settings['live_browser_key'] : $settings['sandbox_browser_key'];
            $agentCode  = ($env === 'live') ? $settings['live_agent_code'] : $settings['sandbox_agent_code'];
            $utilsUrl   = ($env === 'live') ? $settings['live_utils_url'] : $settings['sandbox_utils_url'];
            $signatureUrl = rtrim($utilsUrl, '/') . '/Utils/Signature';

            $payload = array(
                "MerchantID" => $merchantId,
                "ApiKey"     => $apiKey,
                "ClientID"   => $clientId,
                "Password"   => $password,
                "AgentCode"  => $agentCode ?: " ",
                "BrowserKey" => $browserKey
            );

            $startTime = microtime(true);
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $signatureUrl);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

            $response = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curl_error = curl_error($ch);
            curl_close($ch);
            $durationMs = round((microtime(true) - $startTime) * 1000);

            $this->load->model('Api_log_model');
            $this->Api_log_model->log_call(
                'hotel',
                'SignatureTest',
                $signatureUrl,
                'POST',
                $payload,
                $response,
                $http_code,
                $durationMs,
                $curl_error
            );

            $resArr = json_decode($response, true);
            $tokenFound = !empty($resArr['Token']) ? $resArr['Token'] : (!empty($resArr['token']) ? $resArr['token'] : '');

            if ($http_code === 200 && !empty($tokenFound)) {
                $this->session->set_flashdata('success', 'Akbar/Benzy Hotel Connection Successful! Bearer Token generated successfully in ' . $durationMs . 'ms. [Token: ' . substr($tokenFound, 0, 15) . '...]');
            } elseif ($http_code === 200) {
                $msg = !empty($resArr['Msg'][0]) ? $resArr['Msg'][0] : 'Unexpected response structure';
                $this->session->set_flashdata('error', 'Connected (HTTP 200), but token was not returned. Response: ' . $msg);
            } elseif ($http_code === 403 || $http_code === 401) {
                $this->session->set_flashdata('error', 'HTTP ' . $http_code . ' Access Denied. Please ensure your Server Static IP is whitelisted by Akbar Hotel API Support.');
            } elseif ($curl_error) {
                $this->session->set_flashdata('error', 'Network Connection Error: ' . $curl_error);
            } else {
                $this->session->set_flashdata('error', 'Akbar Hotel API returned HTTP ' . $http_code . '. Response: ' . substr($response, 0, 200));
            }
            redirect('admin/hotel_api_settings');
        }

        $data['settings'] = $this->Hotel_model->get_hotel_api_settings();
        $data['server_ip'] = $_SERVER['SERVER_ADDR'] ?? gethostbyname(gethostname());
        $data['active_menu'] = 'hotel_api_settings';

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar', $data);
        $this->load->view('admin/hotel_api_settings', $data);
        $this->load->view('admin/layout/footer', $data);
    }

    /**
     * Dedicated Hotel API Request & Response Activity Logs Inspector
     */
    public function hotel_api_logs()
    {
        $this->_check_login();
        $this->load->model('Api_log_model');

        $status  = $this->input->get('status') ?: 'all';
        $search  = trim($this->input->get('search') ?: '');
        $page    = max(1, (int)($this->input->get('page') ?: 1));
        $limit   = 30;
        $offset  = ($page - 1) * $limit;

        // Filter EXCLUSIVELY for hotel service type
        $filters = array(
            'service_type' => 'hotel',
            'status'       => $status,
            'search'       => $search
        );

        $total_rows = $this->Api_log_model->count_logs($filters);
        $logs = $this->Api_log_model->get_logs($limit, $offset, $filters);
        $stats = $this->Api_log_model->get_stats('hotel');

        $total_pages = ceil($total_rows / $limit);

        $data = array(
            'logs'        => $logs,
            'stats'       => $stats,
            'total_rows'  => $total_rows,
            'total_pages' => $total_pages,
            'current_page'=> $page,
            'status'      => $status,
            'search'      => $search,
            'active_menu' => 'hotel_api_logs'
        );

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar', $data);
        $this->load->view('admin/hotel_api_logs', $data);
        $this->load->view('admin/layout/footer', $data);
    }

    /**
     * Clear Hotel Specific Logs
     */
    public function hotel_api_logs_clear()
    {
        $this->_check_login();
        $this->db->where('service_type', 'hotel')->delete('api_logs');
        $this->session->set_flashdata('success', 'Hotel API activity logs cleared successfully!');
        redirect('admin/hotel_api_logs');
    }

    /**
     * Database Installer Setup Utility
     */
    public function setup_db()
    {
        $this->_check_login();

        // Temporarily disable CodeIgniter's db_debug to prevent halting on 'Table already exists'
        $saved_debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;

        // Ensure franchise_group_tours has pdf_url column before running schema.sql updates
        if ($this->db->table_exists('franchise_group_tours')) {
            $gt_fields = $this->db->list_fields('franchise_group_tours');
            if (!in_array('pdf_url', $gt_fields)) {
                $this->db->query("ALTER TABLE franchise_group_tours ADD COLUMN pdf_url VARCHAR(500) NULL AFTER notes");
            }
        }

        // Ensure franchise_stores has show_net_fare column
        if ($this->db->table_exists('franchise_stores')) {
            $fs_fields = $this->db->list_fields('franchise_stores');
            if (!in_array('show_net_fare', $fs_fields)) {
                $this->db->query("ALTER TABLE franchise_stores ADD COLUMN show_net_fare TINYINT(1) NOT NULL DEFAULT 1 AFTER status");
            }
        }

        $schemaFile = APPPATH . 'config/schema.sql';
        $executed = 0;

        if (file_exists($schemaFile)) {
            $sql = file_get_contents($schemaFile);
            // Strip multi-line comments
            $sql = preg_replace('!/\*.*?\*/!s', '', $sql);
            // Strip single-line comments
            $lines = explode("\n", $sql);
            $clean_lines = array();
            foreach ($lines as $line) {
                $trim = trim($line);
                if (strpos($trim, '--') !== 0 && strpos($trim, '#') !== 0) {
                    $clean_lines[] = $line;
                }
            }
            $clean_sql = implode("\n", $clean_lines);
            $queries = explode(';', $clean_sql);
            foreach ($queries as $q) {
                $q = trim($q);
                if (!empty($q)) {
                    $this->db->query($q);
                    $executed++;
                }
            }
        }

        // Ensure admin_users has role column and default leads manager user
        if ($this->db->table_exists('admin_users')) {
            $fields = $this->db->list_fields('admin_users');
            if (!in_array('role', $fields)) {
                $this->db->query("ALTER TABLE admin_users ADD COLUMN role VARCHAR(50) NOT NULL DEFAULT 'superadmin'");
            }
            $leadsExists = $this->db->get_where('admin_users', array('username' => 'leads'))->num_rows();
            if ($leadsExists == 0) {
                $passHash = password_hash('Leads@123*', PASSWORD_BCRYPT);
                $this->db->insert('admin_users', array(
                    'username'   => 'leads',
                    'password'   => $passHash,
                    'email'      => 'leads@voyogo.com',
                    'role'       => 'leads_manager',
                    'created_at' => date('Y-m-d H:i:s')
                ));
            }
        }

        // Synchronize Hotel API settings and bookings table
        if (!isset($this->Hotel_model)) {
            $this->load->model('Hotel_model');
        }
        if (isset($this->Hotel_model) && method_exists($this->Hotel_model, 'ensure_tables_exist')) {
            $this->Hotel_model->ensure_tables_exist();
        }

        // Ensure flight_bookings has order_id column
        if ($this->db->table_exists('flight_bookings')) {
            $f_fields = $this->db->list_fields('flight_bookings');
            if (!in_array('order_id', $f_fields)) {
                $this->db->query("ALTER TABLE flight_bookings ADD COLUMN order_id VARCHAR(100) NULL AFTER payment_id");
            }
        }

        // Ensure hotel_bookings has order_id column
        if ($this->db->table_exists('hotel_bookings')) {
            $h_fields = $this->db->list_fields('hotel_bookings');
            if (!in_array('order_id', $h_fields)) {
                $this->db->query("ALTER TABLE hotel_bookings ADD COLUMN order_id VARCHAR(100) NULL AFTER payment_id");
            }
        }

        // Ensure franchise_flight_bookings has Hold Booking (HB) columns
        if ($this->db->table_exists('franchise_flight_bookings')) {
            $ff_fields = $this->db->list_fields('franchise_flight_bookings');
            if (!in_array('booking_type', $ff_fields)) {
                $this->db->query("ALTER TABLE franchise_flight_bookings ADD COLUMN booking_type VARCHAR(20) DEFAULT 'regular' AFTER booking_ref");
            }
            if (!in_array('benzy_transaction_id', $ff_fields)) {
                $this->db->query("ALTER TABLE franchise_flight_bookings ADD COLUMN benzy_transaction_id VARCHAR(50) NULL DEFAULT NULL AFTER pnr");
            }
            if (!in_array('benzy_tui', $ff_fields)) {
                $this->db->query("ALTER TABLE franchise_flight_bookings ADD COLUMN benzy_tui TEXT NULL DEFAULT NULL AFTER benzy_transaction_id");
            }
            if (!in_array('hold_expires_at', $ff_fields)) {
                $this->db->query("ALTER TABLE franchise_flight_bookings ADD COLUMN hold_expires_at DATETIME NULL DEFAULT NULL AFTER departure_datetime");
            }
            if (!in_array('hold_duration_minutes', $ff_fields)) {
                $this->db->query("ALTER TABLE franchise_flight_bookings ADD COLUMN hold_duration_minutes INT(11) DEFAULT 0 AFTER hold_expires_at");
            }
            if (!in_array('advance_amount', $ff_fields)) {
                $this->db->query("ALTER TABLE franchise_flight_bookings ADD COLUMN advance_amount DECIMAL(10,2) DEFAULT 0.00 AFTER taxes");
            }
            if (!in_array('hold_confirmed_at', $ff_fields)) {
                $this->db->query("ALTER TABLE franchise_flight_bookings ADD COLUMN hold_confirmed_at DATETIME NULL DEFAULT NULL AFTER status");
            }
        }

        // Synchronize Razorpay settings table & test credentials
        if ($this->db->table_exists('razorpay_settings')) {
            $rzp_key = getenv('RAZORPAY_KEY_ID') ?: 'rzp_test_TlI3NkfGJYg33P';
            $rzp_secret = getenv('RAZORPAY_KEY_SECRET') ?: 'AXq2YdEmH8spM551Bo81621z';
            $rzp_count = $this->db->count_all('razorpay_settings');
            if ($rzp_count == 0) {
                $this->db->insert('razorpay_settings', array(
                    'id'                  => 1,
                    'razorpay_key_id'     => $rzp_key,
                    'razorpay_key_secret' => $rzp_secret,
                    'merchant_name'       => 'Voyogo Travels Hub',
                    'theme_color'         => '#1e40af',
                    'currency'            => 'INR',
                    'environment'         => 'test',
                    'is_enabled'          => 1,
                    'updated_at'          => date('Y-m-d H:i:s')
                ));
            } else {
                $this->db->where('id', 1)->update('razorpay_settings', array(
                    'razorpay_key_id'     => $rzp_key,
                    'razorpay_key_secret' => $rzp_secret,
                    'merchant_name'       => 'Voyogo Travels Hub',
                    'updated_at'          => date('Y-m-d H:i:s')
                ));
            }
        }

        // Synchronize Franchise Module (Manage Franchise Enquiries, Group Tours, Stores, Admins)
        if (!isset($this->Franchise_model)) {
            $this->load->model('Franchise_model');
        }
        if (isset($this->Franchise_model)) {
            if (method_exists($this->Franchise_model, 'ensure_enquiries_table')) {
                $this->Franchise_model->ensure_enquiries_table();
            }
            if (method_exists($this->Franchise_model, 'ensure_group_tours_table')) {
                $this->Franchise_model->ensure_group_tours_table();
            }
        }

        // Ensure Default Franchise Master Admin exists
        if ($this->db->table_exists('franchise_admins')) {
            $fadminExists = $this->db->get_where('franchise_admins', array('username' => 'franchiseadmin'))->num_rows();
            if ($fadminExists == 0) {
                $this->db->insert('franchise_admins', array(
                    'id'         => 1,
                    'username'   => 'franchiseadmin',
                    'password'   => '$2y$10$oe/Ylru3/s9Hvb8qGXDHQe8dMHlDAGrpEOKgK01BT8OWFAfBRjWV2',
                    'name'       => 'Franchise Master Admin',
                    'email'      => 'franchise@voyogo.com',
                    'phone'      => '9876543210',
                    'status'     => 'active',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ));
            }
        }

        // Restore original database debug setting
        $this->db->db_debug = $saved_debug;

        $this->session->set_flashdata('success', 'All database tables including Flight/Hotel Bookings, Leads, Razorpay Checkout, and Franchise Module (Manage Franchise Enquiries & Group Tours) have been synchronized successfully!');
        redirect('admin');
    }

    /**
     * Manage Registered Customers
     */
    public function manage_customers()
    {
        $this->_check_login();

        $search = trim($this->input->get('search') ?: '');
        $data['customers'] = $this->Admin_model->get_customers(200, 0, $search);
        $data['total_customers'] = $this->Admin_model->count_customers();
        $data['search'] = $search;
        $data['active_menu'] = 'customers';

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar', $data);
        $this->load->view('admin/manage_customers', $data);
        $this->load->view('admin/layout/footer', $data);
    }

    /**
     * Toggle Customer Status
     */
    public function toggle_customer_status($id)
    {
        $this->_check_login();
        $this->Admin_model->toggle_customer_status($id);
        $this->session->set_flashdata('success', 'Customer status updated successfully!');
        redirect('admin/customers');
    }

    /**
     * Delete Customer
     */
    public function delete_customer($id)
    {
        $this->_check_login();
        $this->Admin_model->delete_customer($id);
        $this->session->set_flashdata('success', 'Customer removed successfully!');
        redirect('admin/customers');
    }

    /**
     * Helper to compute pagination parameters for service management pages
     */
    private function _get_pagination_params($total_records, $default_limit = 10)
    {
        $limit = (int) ($this->input->get('limit') ?: $default_limit);
        if ($limit < 5) $limit = 5;
        if ($limit > 100) $limit = 100;

        $total_pages = max(1, (int) ceil($total_records / $limit));
        $page = (int) ($this->input->get('page') ?: 1);
        if ($page < 1) $page = 1;
        if ($page > $total_pages && $total_records > 0) $page = $total_pages;

        $offset = ($page - 1) * $limit;
        $start_record = $total_records > 0 ? ($offset + 1) : 0;
        $end_record = min($offset + $limit, $total_records);

        return [
            'limit'        => $limit,
            'page'         => $page,
            'offset'       => $offset,
            'total_pages'  => $total_pages,
            'total_records'=> $total_records,
            'start_record' => $start_record,
            'end_record'   => $end_record,
        ];
    }

    /* ==========================================================================
       1. MANAGE VISA ENQUIRIES
       ========================================================================== */
    public function manage_visas()
    {
        $this->_check_login();
        $search = trim($this->input->get('search') ?: '');
        $status = trim($this->input->get('status') ?: '');

        $total_filtered = $this->Admin_model->count_visa_enquiries($search, $status);
        $paging = $this->_get_pagination_params($total_filtered, 10);

        $data['enquiries']       = $this->Admin_model->get_visa_enquiries($paging['limit'], $paging['offset'], $search, $status);
        $data['total_count']     = $this->Admin_model->count_visa_enquiries();
        $data['new_count']       = $this->Admin_model->count_visa_enquiries('', 'New');
        $data['in_prog_count']   = $this->Admin_model->count_visa_enquiries('', 'Contacted') + $this->Admin_model->count_visa_enquiries('', 'Documents Received');
        $data['completed_count'] = $this->Admin_model->count_visa_enquiries('', 'Processed') + $this->Admin_model->count_visa_enquiries('', 'Closed');
        
        $data['paging']          = $paging;
        $data['search']          = $search;
        $data['status_filter']   = $status;
        $data['active_menu']     = 'visas';

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar', $data);
        $this->load->view('admin/manage_visas', $data);
        $this->load->view('admin/layout/footer', $data);
    }

    public function update_visa_status($id)
    {
        $this->_check_login();
        $new_status = $this->input->post('status') ?: $this->input->get('status');
        if ($new_status) {
            $this->Admin_model->update_visa_status($id, $new_status);
            if ($this->input->is_ajax_request()) {
                echo json_encode(['success' => true, 'message' => 'Status updated to ' . $new_status]);
                return;
            }
            $this->session->set_flashdata('success', 'Visa enquiry status updated to ' . $new_status . '!');
        }
        redirect('admin/visas');
    }

    public function delete_visa($id)
    {
        $this->_check_login();
        $this->Admin_model->delete_visa_enquiry($id);
        $this->session->set_flashdata('success', 'Visa enquiry deleted successfully!');
        redirect('admin/visas');
    }

    /* ==========================================================================
       2. MANAGE CAB ENQUIRIES
       ========================================================================== */
    public function manage_cabs()
    {
        $this->_check_login();
        $search = trim($this->input->get('search') ?: '');
        $status = trim($this->input->get('status') ?: '');

        $total_filtered = $this->Admin_model->count_cab_enquiries($search, $status);
        $paging = $this->_get_pagination_params($total_filtered, 10);

        $data['enquiries']       = $this->Admin_model->get_cab_enquiries($paging['limit'], $paging['offset'], $search, $status);
        $data['total_count']     = $this->Admin_model->count_cab_enquiries();
        $data['new_count']       = $this->Admin_model->count_cab_enquiries('', 'New');
        $data['in_prog_count']   = $this->Admin_model->count_cab_enquiries('', 'Contacted') + $this->Admin_model->count_cab_enquiries('', 'Assigned');
        $data['completed_count'] = $this->Admin_model->count_cab_enquiries('', 'Completed');

        $data['paging']          = $paging;
        $data['search']          = $search;
        $data['status_filter']   = $status;
        $data['active_menu']     = 'cabs';

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar', $data);
        $this->load->view('admin/manage_cabs', $data);
        $this->load->view('admin/layout/footer', $data);
    }

    public function update_cab_status($id)
    {
        $this->_check_login();
        $new_status = $this->input->post('status') ?: $this->input->get('status');
        if ($new_status) {
            $this->Admin_model->update_cab_status($id, $new_status);
            if ($this->input->is_ajax_request()) {
                echo json_encode(['success' => true, 'message' => 'Status updated to ' . $new_status]);
                return;
            }
            $this->session->set_flashdata('success', 'Cab enquiry status updated to ' . $new_status . '!');
        }
        redirect('admin/cabs');
    }

    public function delete_cab($id)
    {
        $this->_check_login();
        $this->Admin_model->delete_cab_enquiry($id);
        $this->session->set_flashdata('success', 'Cab enquiry deleted successfully!');
        redirect('admin/cabs');
    }

    /* ==========================================================================
       3. MANAGE HOLIDAY ENQUIRIES
       ========================================================================== */
    public function manage_holidays()
    {
        $this->_check_login();
        $search = trim($this->input->get('search') ?: '');
        $status = trim($this->input->get('status') ?: '');

        $total_filtered = $this->Admin_model->count_holiday_enquiries($search, $status);
        $paging = $this->_get_pagination_params($total_filtered, 10);

        $data['enquiries']       = $this->Admin_model->get_holiday_enquiries($paging['limit'], $paging['offset'], $search, $status);
        $data['total_count']     = $this->Admin_model->count_holiday_enquiries();
        $data['new_count']       = $this->Admin_model->count_holiday_enquiries('', 'New');
        $data['in_prog_count']   = $this->Admin_model->count_holiday_enquiries('', 'Quote Sent') + $this->Admin_model->count_holiday_enquiries('', 'Follow-up');
        $data['completed_count'] = $this->Admin_model->count_holiday_enquiries('', 'Booked');

        $data['paging']          = $paging;
        $data['search']          = $search;
        $data['status_filter']   = $status;
        $data['active_menu']     = 'holidays';

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar', $data);
        $this->load->view('admin/manage_holidays', $data);
        $this->load->view('admin/layout/footer', $data);
    }

    public function update_holiday_status($id)
    {
        $this->_check_login();
        $new_status = $this->input->post('status') ?: $this->input->get('status');
        if ($new_status) {
            $this->Admin_model->update_holiday_status($id, $new_status);
            if ($this->input->is_ajax_request()) {
                echo json_encode(['success' => true, 'message' => 'Status updated to ' . $new_status]);
                return;
            }
            $this->session->set_flashdata('success', 'Holiday enquiry status updated to ' . $new_status . '!');
        }
        redirect('admin/holidays');
    }

    public function delete_holiday($id)
    {
        $this->_check_login();
        $this->Admin_model->delete_holiday_enquiry($id);
        $this->session->set_flashdata('success', 'Holiday enquiry deleted successfully!');
        redirect('admin/holidays');
    }

    /* ==========================================================================
       4. MANAGE FOREX ENQUIRIES
       ========================================================================== */
    public function manage_forex()
    {
        $this->_check_login();
        $search = trim($this->input->get('search') ?: '');
        $status = trim($this->input->get('status') ?: '');

        $total_filtered = $this->Admin_model->count_forex_enquiries($search, $status);
        $paging = $this->_get_pagination_params($total_filtered, 10);

        $data['enquiries']       = $this->Admin_model->get_forex_enquiries($paging['limit'], $paging['offset'], $search, $status);
        $data['total_count']     = $this->Admin_model->count_forex_enquiries();
        $data['new_count']       = $this->Admin_model->count_forex_enquiries('', 'New');
        $data['in_prog_count']   = $this->Admin_model->count_forex_enquiries('', 'Rate Confirmed') + $this->Admin_model->count_forex_enquiries('', 'Payment Pending');
        $data['completed_count'] = $this->Admin_model->count_forex_enquiries('', 'Delivered');

        $data['paging']          = $paging;
        $data['search']          = $search;
        $data['status_filter']   = $status;
        $data['active_menu']     = 'forex';

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar', $data);
        $this->load->view('admin/manage_forex', $data);
        $this->load->view('admin/layout/footer', $data);
    }

    public function update_forex_status($id)
    {
        $this->_check_login();
        $new_status = $this->input->post('status') ?: $this->input->get('status');
        if ($new_status) {
            $this->Admin_model->update_forex_status($id, $new_status);
            if ($this->input->is_ajax_request()) {
                echo json_encode(['success' => true, 'message' => 'Status updated to ' . $new_status]);
                return;
            }
            $this->session->set_flashdata('success', 'Forex enquiry status updated to ' . $new_status . '!');
        }
        redirect('admin/forex');
    }

    public function delete_forex($id)
    {
        $this->_check_login();
        $this->Admin_model->delete_forex_enquiry($id);
        $this->session->set_flashdata('success', 'Forex enquiry deleted successfully!');
        redirect('admin/forex');
    }

    /* ==========================================================================
       5. MANAGE CRUISE ENQUIRIES
       ========================================================================== */
    public function manage_cruises()
    {
        $this->_check_login();
        $search = trim($this->input->get('search') ?: '');
        $status = trim($this->input->get('status') ?: '');

        $total_filtered = $this->Admin_model->count_cruise_enquiries($search, $status);
        $paging = $this->_get_pagination_params($total_filtered, 10);

        $data['enquiries']       = $this->Admin_model->get_cruise_enquiries($paging['limit'], $paging['offset'], $search, $status);
        $data['total_count']     = $this->Admin_model->count_cruise_enquiries();
        $data['new_count']       = $this->Admin_model->count_cruise_enquiries('', 'New');
        $data['in_prog_count']   = $this->Admin_model->count_cruise_enquiries('', 'Cabin Held');
        $data['completed_count'] = $this->Admin_model->count_cruise_enquiries('', 'Booked') + $this->Admin_model->count_cruise_enquiries('', 'Closed');

        $data['paging']          = $paging;
        $data['search']          = $search;
        $data['status_filter']   = $status;
        $data['active_menu']     = 'cruises';

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar', $data);
        $this->load->view('admin/manage_cruises', $data);
        $this->load->view('admin/layout/footer', $data);
    }

    public function update_cruise_status($id)
    {
        $this->_check_login();
        $new_status = $this->input->post('status') ?: $this->input->get('status');
        if ($new_status) {
            $this->Admin_model->update_cruise_status($id, $new_status);
            if ($this->input->is_ajax_request()) {
                echo json_encode(['success' => true, 'message' => 'Status updated to ' . $new_status]);
                return;
            }
            $this->session->set_flashdata('success', 'Cruise enquiry status updated to ' . $new_status . '!');
        }
        redirect('admin/cruises');
    }

    public function delete_cruise($id)
    {
        $this->_check_login();
        $this->Admin_model->delete_cruise_enquiry($id);
        $this->session->set_flashdata('success', 'Cruise enquiry deleted successfully!');
        redirect('admin/cruises');
    }

    /* ==========================================================================
       EXCLUSIVE DEALS MANAGEMENT (Akbar-Style Deals)
       ========================================================================== */
    public function manage_deals()
    {
        $this->_check_login();
        $search   = trim($this->input->get('search') ?: '');
        $category = trim($this->input->get('category') ?: '');
        $status   = trim($this->input->get('status') ?: '');

        $total_filtered = $this->Admin_model->count_deals($category, $status, $search);
        $paging = $this->_get_pagination_params($total_filtered, 15);

        $data['deals']           = $this->Admin_model->get_deals($paging['limit'], $paging['offset'], $category, $status, $search);
        $data['total_count']     = $this->Admin_model->count_deals();
        $data['hot_deals_count'] = $this->Admin_model->count_deals('HOT DEALS');
        $data['flight_count']    = $this->Admin_model->count_deals('FLIGHT');
        $data['hotel_count']     = $this->Admin_model->count_deals('HOTEL');
        $data['holidays_count']  = $this->Admin_model->count_deals('HOLIDAYS');
        $data['visa_count']      = $this->Admin_model->count_deals('VISA');

        $data['paging']          = $paging;
        $data['search']          = $search;
        $data['category_filter'] = $category;
        $data['status_filter']   = $status;
        $data['active_menu']     = 'deals';

        $this->load->view('admin/layout/header', $data);
        $this->load->view('admin/layout/sidebar', $data);
        $this->load->view('admin/manage_deals', $data);
        $this->load->view('admin/layout/footer', $data);
    }

    public function save_deal()
    {
        $this->_check_login();
        $id = $this->input->post('id');

        $image_url = trim($this->input->post('image_url') ?: '');

        // Handle file upload if present
        if (!empty($_FILES['image_file']['name'])) {
            $upload_path = FCPATH . 'uploads/deals/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0755, true);
            }
            $config['upload_path']   = $upload_path;
            $config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
            $config['max_size']      = 5120; // 5MB
            $config['file_name']     = 'deal_' . time() . '_' . rand(100, 999);

            $this->load->library('upload', $config);
            if ($this->upload->do_upload('image_file')) {
                $upload_data = $this->upload->data();
                $image_url = base_url('uploads/deals/' . $upload_data['file_name']);
            }
        }

        if (empty($image_url)) {
            $image_url = 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=800&q=80';
        }

        $deal_data = array(
            'category'      => $this->input->post('category') ?: 'HOT DEALS',
            'title'         => trim($this->input->post('title')),
            'subtitle'      => trim($this->input->post('subtitle')),
            'promo_code'    => strtoupper(trim($this->input->post('promo_code'))),
            'discount_text' => trim($this->input->post('discount_text')),
            'image_url'     => $image_url,
            'link_url'      => trim($this->input->post('link_url') ?: '#'),
            'sort_order'    => (int)$this->input->post('sort_order'),
            'status'        => $this->input->post('status') ?: 'active'
        );

        if (!empty($id)) {
            $this->Admin_model->update_deal($id, $deal_data);
            $this->session->set_flashdata('success', 'Exclusive Deal updated successfully!');
        } else {
            $this->Admin_model->add_deal($deal_data);
            $this->session->set_flashdata('success', 'New Exclusive Deal published successfully!');
        }

        redirect('admin/deals');
    }

    public function toggle_deal_status($id)
    {
        $this->_check_login();
        $new_status = $this->Admin_model->toggle_deal_status($id);
        if ($this->input->is_ajax_request()) {
            echo json_encode(['success' => true, 'status' => $new_status]);
            return;
        }
        $this->session->set_flashdata('success', 'Deal status updated to ' . ucfirst($new_status));
        redirect('admin/deals');
    }

    public function delete_deal($id)
    {
        $this->_check_login();
        $this->Admin_model->delete_deal($id);
        $this->session->set_flashdata('success', 'Deal deleted successfully!');
        redirect('admin/deals');
    }
}
