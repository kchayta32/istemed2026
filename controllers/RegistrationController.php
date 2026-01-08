<?php
/**
 * Registration Controller
 * Handles all registration-related logic
 */

class RegistrationController
{

    /**
     * Show registration form
     */
    public function showForm()
    {
        // Check if Phase 1 is open
        $isOpen = isPhase1Open();

        // Get any flash messages
        $success = $_SESSION['registration_success'] ?? null;
        $error = $_SESSION['registration_error'] ?? null;
        $formData = $_SESSION['form_data'] ?? null;

        // Clear flash messages
        unset($_SESSION['registration_success'], $_SESSION['registration_error'], $_SESSION['form_data']);

        // Include the view
        include 'views/register.php';
    }

    /**
     * Process registration form submission
     */
    public function processRegistration()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=register');
            return;
        }

        // Check if Phase 1 is still open
        if (!isPhase1Open()) {
            $_SESSION['registration_error'] = 'ขออภัย การลงทะเบียนปิดรับแล้ว';
            redirect('index.php?page=register');
            return;
        }

        // Collect form data
        $formData = [
            'teamName' => sanitize($_POST['teamName'] ?? ''),
            'memberCount' => sanitize($_POST['memberCount'] ?? ''),
            'school' => sanitize($_POST['school'] ?? ''),
            'grade' => sanitize($_POST['grade'] ?? ''),

            // Member 1
            'member1Name' => sanitize($_POST['member1Name'] ?? ''),
            'member1Phone' => sanitize($_POST['member1Phone'] ?? ''),
            'member1Email' => sanitize($_POST['member1Email'] ?? ''),
            'member1Line' => sanitize($_POST['member1Line'] ?? ''),

            // Member 2
            'member2Name' => sanitize($_POST['member2Name'] ?? ''),
            'member2Phone' => sanitize($_POST['member2Phone'] ?? ''),
            'member2Email' => sanitize($_POST['member2Email'] ?? ''),
            'member2Line' => sanitize($_POST['member2Line'] ?? ''),

            // Member 3 (optional)
            'member3Name' => sanitize($_POST['member3Name'] ?? ''),
            'member3Phone' => sanitize($_POST['member3Phone'] ?? ''),
            'member3Email' => sanitize($_POST['member3Email'] ?? ''),
            'member3Line' => sanitize($_POST['member3Line'] ?? ''),

            // Advisor
            'advisorName' => sanitize($_POST['advisorName'] ?? ''),
            'advisorPhone' => sanitize($_POST['advisorPhone'] ?? ''),
            'advisorEmail' => sanitize($_POST['advisorEmail'] ?? ''),
            'advisorLine' => sanitize($_POST['advisorLine'] ?? ''),
        ];

        // Validate
        $errors = $this->validateRegistration($formData);

        if (!empty($errors)) {
            $_SESSION['registration_error'] = implode('<br>', $errors);
            $_SESSION['form_data'] = $formData;
            redirect('index.php?page=register');
            return;
        }

        // Send to Google Apps Script
        $result = $this->sendToGoogleSheets($formData);

        // Store success data in session
        $_SESSION['registration_success'] = true;
        $_SESSION['registered_team'] = $formData;

        // Redirect to success page
        redirect('index.php?page=success');
    }

    /**
     * Validate registration data
     */
    private function validateRegistration($data)
    {
        $errors = [];

        // Required fields for team
        if (empty($data['teamName']))
            $errors[] = 'กรุณากรอกชื่อทีม';
        if (empty($data['memberCount']))
            $errors[] = 'กรุณาเลือกจำนวนสมาชิก';
        if (empty($data['school']))
            $errors[] = 'กรุณากรอกชื่อโรงเรียน';
        if (empty($data['grade']))
            $errors[] = 'กรุณาเลือกระดับชั้น';

        // Member 1 validation
        if (empty($data['member1Name']))
            $errors[] = 'กรุณากรอกชื่อสมาชิกคนที่ 1';
        if (empty($data['member1Phone']))
            $errors[] = 'กรุณากรอกเบอร์โทรสมาชิกคนที่ 1';
        if (empty($data['member1Email']))
            $errors[] = 'กรุณากรอกอีเมลสมาชิกคนที่ 1';
        if (!empty($data['member1Email']) && !filter_var($data['member1Email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'รูปแบบอีเมลสมาชิกคนที่ 1 ไม่ถูกต้อง';
        }
        if (empty($data['member1Line']))
            $errors[] = 'กรุณากรอก LINE ID สมาชิกคนที่ 1';

        // Member 2 validation
        if (empty($data['member2Name']))
            $errors[] = 'กรุณากรอกชื่อสมาชิกคนที่ 2';
        if (empty($data['member2Phone']))
            $errors[] = 'กรุณากรอกเบอร์โทรสมาชิกคนที่ 2';
        if (empty($data['member2Email']))
            $errors[] = 'กรุณากรอกอีเมลสมาชิกคนที่ 2';
        if (!empty($data['member2Email']) && !filter_var($data['member2Email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'รูปแบบอีเมลสมาชิกคนที่ 2 ไม่ถูกต้อง';
        }
        if (empty($data['member2Line']))
            $errors[] = 'กรุณากรอก LINE ID สมาชิกคนที่ 2';

        // Member 3 validation (if 3 members selected)
        if ($data['memberCount'] === '3') {
            if (empty($data['member3Name']))
                $errors[] = 'กรุณากรอกชื่อสมาชิกคนที่ 3';
            if (empty($data['member3Phone']))
                $errors[] = 'กรุณากรอกเบอร์โทรสมาชิกคนที่ 3';
            if (empty($data['member3Email']))
                $errors[] = 'กรุณากรอกอีเมลสมาชิกคนที่ 3';
            if (!empty($data['member3Email']) && !filter_var($data['member3Email'], FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'รูปแบบอีเมลสมาชิกคนที่ 3 ไม่ถูกต้อง';
            }
            if (empty($data['member3Line']))
                $errors[] = 'กรุณากรอก LINE ID สมาชิกคนที่ 3';
        }

        // Advisor validation
        if (empty($data['advisorName']))
            $errors[] = 'กรุณากรอกชื่อครูที่ปรึกษา';
        if (empty($data['advisorPhone']))
            $errors[] = 'กรุณากรอกเบอร์โทรครูที่ปรึกษา';
        if (empty($data['advisorEmail']))
            $errors[] = 'กรุณากรอกอีเมลครูที่ปรึกษา';
        if (!empty($data['advisorEmail']) && !filter_var($data['advisorEmail'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'รูปแบบอีเมลครูที่ปรึกษาไม่ถูกต้อง';
        }

        // Phone format validation
        $phoneFields = ['member1Phone', 'member2Phone', 'advisorPhone'];
        if ($data['memberCount'] === '3')
            $phoneFields[] = 'member3Phone';

        foreach ($phoneFields as $field) {
            if (!empty($data[$field])) {
                $cleanPhone = preg_replace('/[-\s]/', '', $data[$field]);
                if (!preg_match('/^0[0-9]{8,9}$/', $cleanPhone)) {
                    $fieldName = str_replace(
                        ['member1', 'member2', 'member3', 'advisor', 'Phone'],
                        ['สมาชิกคนที่ 1', 'สมาชิกคนที่ 2', 'สมาชิกคนที่ 3', 'ครูที่ปรึกษา', ''],
                        $field
                    );
                    $errors[] = "รูปแบบเบอร์โทร{$fieldName}ไม่ถูกต้อง";
                }
            }
        }

        return $errors;
    }

    /**
     * Send data to Google Sheets via Apps Script
     */
    private function sendToGoogleSheets($data)
    {
        $url = APPS_SCRIPT_URL;

        $options = [
            'http' => [
                'header' => "Content-type: application/json\r\n",
                'method' => 'POST',
                'content' => json_encode($data),
                'timeout' => 30
            ]
        ];

        $context = stream_context_create($options);

        try {
            $result = @file_get_contents($url, false, $context);
            return $result !== false;
        } catch (Exception $e) {
            error_log("Error sending to Google Sheets: " . $e->getMessage());
            return false;
        }
    }
}
