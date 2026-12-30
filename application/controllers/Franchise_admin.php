<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Franchise_admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('url', 'form'));
        $this->load->library(array('session', 'form_validation'));
        $this->load->model('Franchise_model');
    }

    private function _check_auth() {
        if (!$this->session->userdata('franchise_admin_logged_in')) {
            redirect('franchise-admin/login');
            exit;
        }
    }

    // =========================================================================
    // 1. AUTHENTICATION
    // =========================================================================
    public function login() {
        if ($this->session->userdata('franchise_admin_logged_in')) {
            redirect('franchise-admin');
            return;
        }

        $data['error'] = '';
        if ($this->input->method() === 'post') {
            $username = trim($this->input->post('username'));
            $password = trim($this->input->post('password'));

            $admin = $this->Franchise_model->admin_login($username, $password);
            if ($admin) {
                $this->session->set_userdata(array(
                    'franchise_admin_logged_in' => true,
                    'franchise_admin_id'        => $admin['id'],
                    'franchise_admin_username'  => $admin['username'],
                    'franchise_admin_name'      => $admin['name']
                ));
                redirect('franchise-admin');
                return;
            } else {
                $data['error'] = 'Invalid username or password.';
            }
        }

        $this->load->view('franchise_admin/login', $data);
    }

    public function logout() {
        $this->session->unset_userdata(array(
            'franchise_admin_logged_in',
            'franchise_admin_id',
            'franchise_admin_username',
            'franchise_admin_name'
        ));
        $this->session->set_flashdata('success', 'Logged out successfully.');
        redirect('franchise-admin/login');
    }

    // =========================================================================
    // 2. DASHBOARD
    // =========================================================================
    public function index() {
        $this->_check_auth();

        $data['title']            = 'Franchise Admin Dashboard';
        $data['active_menu']      = 'dashboard';
        $data['stats']            = $this->Franchise_model->get_admin_dashboard_stats();
        $data['recent_stores']    = $this->Franchise_model->get_all_stores();
        $data['recent_tx']        = $this->Franchise_model->get_wallet_ledger(null, 10);
        $data['recent_enquiries'] = $this->Franchise_model->get_franchise_enquiries(array(), 6);
        $data['new_enquiries_count'] = $data['stats']['new_enquiries'] ?? 0;
        $data['admin_name']       = $this->session->userdata('franchise_admin_name');

        $this->load->view('franchise_admin/layout/header', $data);
        $this->load->view('franchise_admin/dashboard', $data);
        $this->load->view('franchise_admin/layout/footer');
    }

    // =========================================================================
    // 3. STORE OWNERS MANAGEMENT
    // =========================================================================
    public function stores() {
        $this->_check_auth();

        $search = $this->input->get('q');
        $data['title']       = 'Manage Franchise Stores';
        $data['active_menu'] = 'stores';
        $data['stores']      = $this->Franchise_model->get_all_stores($search);
        $data['search']      = $search;

        $this->load->view('franchise_admin/layout/header', $data);
        $this->load->view('franchise_admin/stores', $data);
        $this->load->view('franchise_admin/layout/footer');
    }

    public function store_create() {
        $this->_check_auth();

        if ($this->input->method() !== 'post') {
            redirect('franchise-admin/stores');
            return;
        }

        $agent_code = trim($this->input->post('agent_code'));
        $username   = trim($this->input->post('username'));
        $password   = trim($this->input->post('password'));
        $store_name = trim($this->input->post('store_name'));
        $phone      = trim($this->input->post('phone'));
        $email      = trim($this->input->post('email'));
        $address    = trim($this->input->post('address'));
        $gst_number = trim($this->input->post('gst_number'));
        $init_wallet= (float)$this->input->post('initial_wallet');

        if (empty($agent_code) || empty($username) || empty($password) || empty($store_name) || empty($phone) || empty($email)) {
            $this->session->set_flashdata('error', 'Please fill all required fields.');
            redirect('franchise-admin/stores');
            return;
        }

        if ($this->Franchise_model->check_agent_code_exists($agent_code)) {
            $this->session->set_flashdata('error', 'Agent Code already exists. Please choose a unique code.');
            redirect('franchise-admin/stores');
            return;
        }

        if ($this->Franchise_model->check_username_exists($username)) {
            $this->session->set_flashdata('error', 'Username already taken. Please choose another username.');
            redirect('franchise-admin/stores');
            return;
        }

        $store_id = $this->Franchise_model->create_store(array(
            'agent_code'     => $agent_code,
            'username'       => $username,
            'password'       => password_hash($password, PASSWORD_DEFAULT),
            'store_name'     => $store_name,
            'phone'          => $phone,
            'email'          => $email,
            'address'        => $address,
            'gst_number'     => $gst_number,
            'wallet_balance' => 0.00,
            'status'         => 'active'
        ));

        if ($store_id && $init_wallet > 0) {
            $this->Franchise_model->update_wallet_balance(
                $store_id,
                'credit',
                $init_wallet,
                'admin_initial_setup',
                null,
                'Initial Wallet Top-up on Store Creation',
                $this->session->userdata('franchise_admin_username')
            );
        }

        $this->session->set_flashdata('success', 'Franchise Store Owner "' . htmlspecialchars($store_name) . '" created successfully!');
        redirect('franchise-admin/stores');
    }

    public function store_edit($id) {
        $this->_check_auth();

        $store = $this->Franchise_model->get_store_by_id($id);
        if (!$store) {
            $this->session->set_flashdata('error', 'Store not found.');
            redirect('franchise-admin/stores');
            return;
        }

        if ($this->input->method() === 'post') {
            $store_name = trim($this->input->post('store_name'));
            $phone      = trim($this->input->post('phone'));
            $email      = trim($this->input->post('email'));
            $address    = trim($this->input->post('address'));
            $gst_number = trim($this->input->post('gst_number'));
            $new_pass   = trim($this->input->post('password'));

            $update_data = array(
                'store_name' => $store_name,
                'phone'      => $phone,
                'email'      => $email,
                'address'    => $address,
                'gst_number' => $gst_number
            );

            if (!empty($new_pass)) {
                $update_data['password'] = password_hash($new_pass, PASSWORD_DEFAULT);
            }

            $this->Franchise_model->update_store($id, $update_data);
            $this->session->set_flashdata('success', 'Store details updated successfully!');
            redirect('franchise-admin/stores');
            return;
        }

        redirect('franchise-admin/stores');
    }

    public function store_toggle($id) {
        $this->_check_auth();
        $new_status = $this->Franchise_model->toggle_store_status($id);

        if ($new_status) {
            $this->session->set_flashdata('success', 'Store status updated to ' . strtoupper($new_status) . ' successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to update store status.');
        }
        redirect('franchise-admin/stores');
    }

    public function store_toggle_net_fare($id) {
        $this->_check_auth();
        $new_val = $this->Franchise_model->toggle_net_fare($id);

        if ($this->input->is_ajax_request()) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array(
                    'success'       => ($new_val !== false),
                    'show_net_fare' => ($new_val !== false) ? (int)$new_val : null
                )));
            return;
        }

        if ($new_val !== false) {
            $this->session->set_flashdata('success', 'Net Fare Price visibility turned ' . ($new_val ? 'ON' : 'OFF') . '.');
        } else {
            $this->session->set_flashdata('error', 'Failed to update Net Fare Price visibility.');
        }
        redirect('franchise-admin/stores');
    }

    // =========================================================================
    // 4. WALLET MANAGEMENT & MANUAL TOP-UP
    // =========================================================================
    public function wallets() {
        $this->_check_auth();

        $data['title']       = 'Wallet Management';
        $data['active_menu'] = 'wallets';
        $data['stores']      = $this->Franchise_model->get_all_stores();
        $data['ledger']      = $this->Franchise_model->get_wallet_ledger(null, 100);

        $this->load->view('franchise_admin/layout/header', $data);
        $this->load->view('franchise_admin/wallets', $data);
        $this->load->view('franchise_admin/layout/footer');
    }

    public function wallet_update() {
        $this->_check_auth();

        if ($this->input->method() !== 'post') {
            redirect('franchise-admin/wallets');
            return;
        }

        $store_id = (int)$this->input->post('store_id');
        $type     = trim($this->input->post('transaction_type')); // 'credit' or 'debit'
        $amount   = (float)$this->input->post('amount');
        $remarks  = trim($this->input->post('remarks'));

        if ($amount <= 0) {
            $this->session->set_flashdata('error', 'Amount must be greater than zero.');
            redirect('franchise-admin/wallets');
            return;
        }

        $res = $this->Franchise_model->update_wallet_balance(
            $store_id,
            $type,
            $amount,
            'admin_manual',
            null,
            $remarks ?: ('Manual ' . ucfirst($type) . ' by Admin'),
            $this->session->userdata('franchise_admin_username')
        );

        if ($res['status']) {
            $this->session->set_flashdata('success', 'Wallet ' . ucfirst($type) . ' of ₹ ' . number_format($amount, 2) . ' applied successfully! New Balance: ₹ ' . number_format($res['new_balance'], 2));
        } else {
            $this->session->set_flashdata('error', 'Transaction Failed: ' . ($res['error'] ?? 'Unknown error'));
        }

        redirect('franchise-admin/wallets');
    }

    // =========================================================================
    // 5. MASTER BOOKINGS HISTORY
    // =========================================================================
    public function bookings() {
        $this->_check_auth();

        $data['title']           = 'Master Booking History';
        $data['active_menu']     = 'bookings';
        $data['flight_bookings'] = $this->Franchise_model->get_all_flight_bookings(100);
        $data['hotel_bookings']  = $this->Franchise_model->get_all_hotel_bookings(100);

        $this->load->view('franchise_admin/layout/header', $data);
        $this->load->view('franchise_admin/bookings', $data);
        $this->load->view('franchise_admin/layout/footer');
    }

    // =========================================================================
    // 6. GROUP TOUR FOLLOW UP
    // =========================================================================
    public function group_tour_follow_up() {
        $this->_check_auth();

        $month = $this->input->get('month') ?: 'all';
        $search = $this->input->get('search');

        $data['title']        = 'Group Tour Follow Up';
        $data['active_menu']  = 'group_tours';
        $data['selected_month'] = $month;
        $data['search_query'] = $search;
        $data['tours']        = $this->Franchise_model->get_group_tours($month, $search);
        $data['months']       = $this->Franchise_model->get_group_tour_months();
        $data['stats']        = $this->Franchise_model->get_group_tours_stats();

        $this->load->view('franchise_admin/layout/header', $data);
        $this->load->view('franchise_admin/group_tours', $data);
        $this->load->view('franchise_admin/layout/footer');
    }

    public function group_tour_import() {
        $this->_check_auth();

        // 1. Check if JSON data posted via SheetJS client importer
        $raw_json = $this->input->raw_input_stream;
        $payload = json_decode($raw_json, true);

        if (!$payload && $this->input->post('rows_json')) {
            $payload = array(
                'rows'    => json_decode($this->input->post('rows_json'), true),
                'replace' => $this->input->post('replace') === '1'
            );
        }

        if (!empty($payload['rows']) && is_array($payload['rows'])) {
            $replace = !empty($payload['replace']);
            $count = $this->Franchise_model->insert_group_tours_batch($payload['rows'], $replace);

            header('Content-Type: application/json');
            echo json_encode(array(
                'status'  => true,
                'count'   => $count,
                'message' => "Successfully imported {$count} group tour records into database!"
            ));
            return;
        }

        // 2. Fallback: Standard CSV file upload
        if (!empty($_FILES['excel_file']['tmp_name'])) {
            $replace = $this->input->post('replace') === '1';
            $file = $_FILES['excel_file']['tmp_name'];
            $handle = fopen($file, 'r');
            $rows = array();
            $headers = array();
            $active_month = 'SEPTEMBER:2026';

            if ($handle !== FALSE) {
                while (($data = fgetcsv($handle, 2000, ",")) !== FALSE) {
                    if (empty($headers)) {
                        // Check if first row is headers
                        if (stripos(implode(' ', $data), 'TOUR') !== false || stripos(implode(' ', $data), 'DATE') !== false) {
                            $headers = array_map('trim', $data);
                            continue;
                        }
                    }

                    // Check for month section header row
                    $first_cell = trim($data[0] ?? '');
                    if (preg_match('/(JANUARY|FEBRUARY|MARCH|APRIL|MAY|JUNE|JULY|AUGUST|SEPTEMBER|OCTOBER|NOVEMBER|DECEMBER)\s*:\s*\d{4}/i', $first_cell, $matches)) {
                        $active_month = strtoupper($matches[0]);
                        continue;
                    }

                    if (!empty($data[1]) || !empty($data[2]) || !empty($data[3])) {
                        $rows[] = array(
                            's_no'            => $data[0] ?? '',
                            'tour_date'       => $data[1] ?? '',
                            'tour_code'       => $data[2] ?? '',
                            'country_name'    => $data[3] ?? '',
                            'tour_amount'     => $data[4] ?? '',
                            'confirmed'       => $data[5] ?? '',
                            'grp_tkn'         => $data[6] ?? '',
                            'need'            => $data[7] ?? '',
                            'final_date'      => $data[8] ?? '',
                            'reminder_45'     => $data[8] ?? '',
                            'reminder_30'     => $data[9] ?? '',
                            'ticket_status'   => $data[9] ?? ($data[10] ?? ''),
                            'visa_status'     => $data[11] ?? '',
                            'handling_person' => $data[12] ?? '',
                            'travel_bag'      => $data[13] ?? '',
                            'tour_manager'    => $data[14] ?? '',
                            'pdf_url'         => trim((string)($data[10] ?? '')),
                            'month_group'     => $active_month
                        );
                    }
                }
                fclose($handle);

                $count = $this->Franchise_model->insert_group_tours_batch($rows, $replace);
                $this->session->set_flashdata('success', "Imported {$count} records successfully!");
                redirect('franchise-admin/group-tour-follow-up');
                return;
            }
        }

        if ($this->input->is_ajax_request()) {
            header('Content-Type: application/json');
            echo json_encode(array('status' => false, 'error' => 'No valid tour rows found in import file.'));
            return;
        }

        $this->session->set_flashdata('error', 'Please select a valid Excel or CSV file to import.');
        redirect('franchise-admin/group-tour-follow-up');
    }

    public function group_tour_save_row() {
        $this->_check_auth();

        $id = $this->input->post('id') ? (int)$this->input->post('id') : null;
        $data = array(
            's_no'            => trim($this->input->post('s_no')),
            'tour_date'       => trim($this->input->post('tour_date')),
            'tour_code'       => trim($this->input->post('tour_code')),
            'country_name'    => trim($this->input->post('country_name')),
            'tour_amount'     => trim($this->input->post('tour_amount')),
            'confirmed'       => trim($this->input->post('confirmed')),
            'grp_tkn'         => trim($this->input->post('grp_tkn')),
            'need'            => trim($this->input->post('need')),
            'final_date'      => trim($this->input->post('final_date')) ?: trim($this->input->post('reminder_45')),
            'reminder_45'     => trim($this->input->post('reminder_45')),
            'reminder_30'     => trim($this->input->post('reminder_30')),
            'ticket_status'   => trim($this->input->post('ticket_status')),
            'visa_status'     => trim($this->input->post('visa_status')),
            'handling_person' => trim($this->input->post('handling_person')),
            'travel_bag'      => trim($this->input->post('travel_bag')),
            'tour_manager'    => trim($this->input->post('tour_manager')),
            'month_group'     => trim($this->input->post('month_group')) ?: 'OCTOBER:2026',
            'notes'           => trim($this->input->post('notes')),
            'pdf_url'         => trim((string)$this->input->post('pdf_url'))
        );

        $saved_id = $this->Franchise_model->save_group_tour($data, $id);

        if ($this->input->is_ajax_request()) {
            header('Content-Type: application/json');
            echo json_encode(array('status' => true, 'id' => $saved_id, 'message' => 'Tour row saved successfully!'));
            return;
        }

        $this->session->set_flashdata('success', 'Tour record saved successfully.');
        redirect('franchise-admin/group-tour-follow-up');
    }

    public function group_tour_delete_row($id) {
        $this->_check_auth();
        $this->Franchise_model->delete_group_tour($id);

        if ($this->input->is_ajax_request() || $this->input->get('ajax') == 1) {
            header('Content-Type: application/json');
            echo json_encode(array(
                'status'  => true,
                'message' => 'Row deleted successfully.',
                'stats'   => $this->Franchise_model->get_group_tours_stats()
            ));
            return;
        }

        $ref = $this->input->server('HTTP_REFERER');
        $this->session->set_flashdata('success', 'Tour record deleted.');
        redirect($ref ? $ref : 'franchise-admin/group-tour-follow-up');
    }

    public function group_tour_clear_all() {
        $this->_check_auth();
        $this->Franchise_model->clear_all_group_tours();
        $this->session->set_flashdata('success', 'All group tour records have been permanently cleared. You can upload a new Excel file anytime.');
        redirect('franchise-admin/group-tour-follow-up');
    }

    public function group_tour_seed_sample() {
        $this->_check_auth();
        $count = $this->Franchise_model->seed_default_group_tours();
        $this->session->set_flashdata('success', "Loaded {$count} sample tour records from workbook1.pdf.");
        redirect('franchise-admin/group-tour-follow-up');
    }

    public function group_tour_export_template() {
        $this->_check_auth();

        $filename = 'Group_Tour_Follow_Up_Template.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $filename);

        $output = fopen('php://output', 'w');
        // Exact 10 headers matching Group Tours table
        fputcsv($output, array(
            'S. NO',
            'DATE',
            'TOUR CODE',
            'COUNTRY NAME',
            'TOUR AMOUNT',
            'CONFIRMED',
            'GRP. SIZE',
            'NEED',
            'FINAL DATE TO CLOSE THE GROUP',
            'TICKET STATUS',
            'MONTH'
        ));

        // Sample rows matching user's sheet
        fputcsv($output, array('1', '22.10.2026', 'KIX221026', 'JAPAN (7N/8D)', '259,000', '15+1', '16', '-', '25.08.2026', 'GROUP TAKEN', 'OCTOBER:2026'));
        fputcsv($output, array('2', '24.10.2026', 'CAI241026', 'EGYPT (8N/9D)', '189,000', '12+1', '13', '-', '25.08.2026', 'GROUP TAKEN', 'OCTOBER:2026'));
        fclose($output);
        exit;
    }

    // =========================================================================
    // 7. MANAGE FRANCHISE ENQUIRIES
    // =========================================================================
    public function enquiries() {
        $this->_check_auth();

        $search = trim($this->input->get('q') ?: '');
        $status = trim($this->input->get('status') ?: '');

        $filters = array();
        if (!empty($search)) {
            $filters['search'] = $search;
        }
        if (!empty($status) && $status !== 'all') {
            $filters['status'] = $status;
        }

        $data['title']               = 'Manage FRANCHISE ENQUIRY';
        $data['active_menu']         = 'enquiries';
        $data['enquiries']           = $this->Franchise_model->get_franchise_enquiries($filters, 100);
        $data['stats']               = $this->Franchise_model->get_enquiries_stats();
        $data['new_enquiries_count'] = $data['stats']['new'] ?? 0;
        $data['search']              = $search;
        $data['selected_status']     = $status;

        $this->load->view('franchise_admin/layout/header', $data);
        $this->load->view('franchise_admin/enquiries', $data);
        $this->load->view('franchise_admin/layout/footer');
    }

    public function enquiry_update_status($id) {
        $this->_check_auth();

        $status = trim((string)$this->input->post('status'));
        $admin_notes = trim((string)$this->input->post('admin_notes'));

        $update_data = array();
        if (!empty($status)) {
            $update_data['status'] = $status;
        }
        if ($this->input->post('admin_notes') !== null) {
            $update_data['admin_notes'] = $admin_notes;
        }

        if (!empty($update_data)) {
            $this->Franchise_model->update_franchise_enquiry($id, $update_data);
        }

        if ($this->input->is_ajax_request()) {
            echo json_encode(array('status' => 'success', 'message' => 'Enquiry status updated successfully.'));
            return;
        }

        $this->session->set_flashdata('success', 'Franchise Enquiry #' . $id . ' updated successfully.');
        redirect('franchise-admin/enquiries');
    }

    public function enquiry_delete($id) {
        $this->_check_auth();

        $this->Franchise_model->delete_franchise_enquiry($id);

        if ($this->input->is_ajax_request()) {
            echo json_encode(array('status' => 'success', 'message' => 'Enquiry deleted successfully.'));
            return;
        }

        $this->session->set_flashdata('success', 'Franchise Enquiry #' . $id . ' deleted successfully.');
        redirect('franchise-admin/enquiries');
    }

    public function enquiry_export() {
        $this->_check_auth();

        $search = trim($this->input->get('q') ?: '');
        $status = trim($this->input->get('status') ?: '');

        $filters = array();
        if (!empty($search)) $filters['search'] = $search;
        if (!empty($status) && $status !== 'all') $filters['status'] = $status;

        $enquiries = $this->Franchise_model->get_franchise_enquiries($filters, 0);

        $filename = 'Franchise_Enquiries_' . date('Y-m-d_His') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $filename);

        $output = fopen('php://output', 'w');
        // CSV Headers
        fputcsv($output, array(
            'Enquiry ID',
            'Full Name',
            'Mobile Number',
            'Email',
            'City',
            'State',
            'Preferred Location',
            'Owns Business',
            'Current Profession',
            'Start Timeline',
            'Previous Franchise',
            'Association Member',
            'Associations',
            'Hear About Us',
            'Message / Requirements',
            'Status',
            'Admin Notes',
            'Created At'
        ));

        foreach ($enquiries as $row) {
            fputcsv($output, array(
                '#FE-' . str_pad($row['id'], 4, '0', STR_PAD_LEFT),
                $row['client_name'],
                $row['mobile_number'],
                $row['email'],
                $row['city'],
                $row['state'],
                $row['preferred_location'],
                $row['own_business'],
                $row['current_profession'],
                $row['start_timeline'],
                $row['previous_franchise'],
                $row['association_member'],
                $row['associations'],
                $row['hear_about_us'],
                $row['message'],
                $row['status'],
                $row['admin_notes'],
                $row['created_at']
            ));
        }

        fclose($output);
        exit;
    }

    // =========================================================================
    // HOLIDAY PACKAGES MANAGEMENT (DYNAMIC CARDS & DETAIL PAGES)
    // =========================================================================

    public function holiday_packages() {
        $this->load->model('Holiday_package_model');
        $data['title'] = 'Holiday Packages Management';
        $data['active_menu'] = 'holiday_packages';
        $data['packages'] = $this->Holiday_package_model->get_all_packages();

        $this->load->view('franchise_admin/layout/header', $data);
        $this->load->view('franchise_admin/holiday_packages', $data);
        $this->load->view('franchise_admin/layout/footer');
    }

    public function holiday_package_save() {
        if ($this->input->method() !== 'post') {
            redirect('franchise-admin/holiday-packages');
        }
        $this->load->model('Holiday_package_model');

        $id = (int)$this->input->post('id');
        $title = trim((string)$this->input->post('title'));
        $duration = trim((string)$this->input->post('duration'));
        $route = trim((string)$this->input->post('route'));
        $price = trim((string)$this->input->post('price'));
        $category = trim((string)$this->input->post('category')) ?: 'International';
        $overview = trim((string)$this->input->post('overview'));
        $highlights = trim((string)$this->input->post('highlights'));
        $inclusions = trim((string)$this->input->post('inclusions'));
        $exclusions = trim((string)$this->input->post('exclusions'));
        $sort_order = (int)$this->input->post('sort_order');
        $status = $this->input->post('status') !== null ? (int)$this->input->post('status') : 1;
        $departure_date = trim((string)$this->input->post('departure_date')) ?: '15 May 2026';
        $departure_date_2 = trim((string)$this->input->post('departure_date_2'));
        $departure_date_3 = trim((string)$this->input->post('departure_date_3'));
        $tax_note = trim((string)$this->input->post('tax_note')) ?: 'Includes GST 5% & TCS 2%';
        $payment_policy = trim((string)$this->input->post('payment_policy'));
        $cancellation_policy = trim((string)$this->input->post('cancellation_policy'));
        $faqs_raw = trim((string)$this->input->post('faqs_text'));
        $faqs_arr = [];
        if ($faqs_raw !== '') {
            foreach (explode("\n", $faqs_raw) as $line) {
                $line = trim($line);
                if ($line === '') continue;
                $parts = explode('|', $line, 2);
                $faqs_arr[] = [
                    'q' => trim($parts[0]),
                    'a' => isset($parts[1]) ? trim($parts[1]) : '',
                ];
            }
        }

        $image_path = trim((string)$this->input->post('existing_image'));
        $image_url_input = trim((string)$this->input->post('image_url'));
        if ($image_url_input !== '') {
            $image_path = $image_url_input;
        }

        if (!empty($_FILES['image_file']['name'])) {
            $upload_dir = FCPATH . 'assets/images/packages/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            $config['upload_path'] = $upload_dir;
            $config['allowed_types'] = 'jpg|jpeg|png|webp|gif';
            $config['max_size'] = 5120;
            $config['encrypt_name'] = true;

            $this->load->library('upload', $config);
            if ($this->upload->do_upload('image_file')) {
                $up = $this->upload->data();
                $image_path = 'assets/images/packages/' . $up['file_name'];
            } else {
                $this->session->set_flashdata('error', 'Image upload failed: ' . strip_tags($this->upload->display_errors()));
                redirect('franchise-admin/holiday-packages');
                return;
            }
        }

        if ($image_path === '') {
            $image_path = 'assets/images/voyogo bali.png';
        }

        $day_labels = $this->input->post('day_label');
        $day_titles = $this->input->post('day_title');
        $day_meals = $this->input->post('day_meal');
        $day_descs = $this->input->post('day_desc');
        $itinerary = [];
        if (is_array($day_titles)) {
            foreach ($day_titles as $idx => $dt) {
                $dt = trim((string)$dt);
                $dd = isset($day_descs[$idx]) ? trim((string)$day_descs[$idx]) : '';
                $dm = isset($day_meals[$idx]) ? trim((string)$day_meals[$idx]) : 'Breakfast & Sightseeing';
                $dl = isset($day_labels[$idx]) && trim((string)$day_labels[$idx]) !== ''
                    ? trim((string)$day_labels[$idx])
                    : ('Day ' . ($idx + 1));
                if ($dt !== '' || $dd !== '') {
                    $itinerary[] = [
                        'day' => $dl,
                        'title' => $dt,
                        'meal' => $dm,
                        'description' => $dd,
                    ];
                }
            }
        }

        $slug = $this->Holiday_package_model->generate_unique_slug($title, $id ?: null);

        $payload = [
            'title' => $title,
            'slug' => $slug,
            'duration' => $duration,
            'route' => $route,
            'price' => $price,
            'image' => $image_path,
            'category' => $category,
            'overview' => $overview,
            'highlights' => $highlights,
            'itinerary' => json_encode($itinerary),
            'inclusions' => $inclusions,
            'exclusions' => $exclusions,
            'sort_order' => $sort_order,
            'status' => $status,
            'departure_date' => $departure_date,
            'departure_date_2' => $departure_date_2 !== '' ? $departure_date_2 : null,
            'departure_date_3' => $departure_date_3 !== '' ? $departure_date_3 : null,
            'tax_note' => $tax_note,
            'payment_policy' => $payment_policy,
            'cancellation_policy' => $cancellation_policy,
            'faqs' => json_encode($faqs_arr),
        ];

        if ($id > 0) {
            $this->Holiday_package_model->update($id, $payload);
            $this->session->set_flashdata('success', 'Holiday package updated successfully.');
        } else {
            $this->Holiday_package_model->create($payload);
            $this->session->set_flashdata('success', 'Holiday package created successfully.');
        }

        redirect('franchise-admin/holiday-packages');
    }

    public function holiday_package_toggle($id) {
        $this->load->model('Holiday_package_model');
        $pkg = $this->Holiday_package_model->get_by_id($id);
        if ($pkg) {
            $new_status = $pkg->status ? 0 : 1;
            $this->Holiday_package_model->update($id, ['status' => $new_status]);
            $this->session->set_flashdata('success', 'Package status updated.');
        }
        redirect('franchise-admin/holiday-packages');
    }

    public function holiday_package_delete($id) {
        $this->load->model('Holiday_package_model');
        $this->Holiday_package_model->delete($id);
        $this->session->set_flashdata('success', 'Holiday package deleted.');
        redirect('franchise-admin/holiday-packages');
    }
}
