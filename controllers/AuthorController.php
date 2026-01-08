<?php
/**
 * Author Registration Controller
 * Handles author paper submission registration
 */

class AuthorController
{

    /**
     * Show author registration form
     */
    public function showForm()
    {
        // Get any flash messages
        $success = $_SESSION['author_success'] ?? null;
        $error = $_SESSION['author_error'] ?? null;
        $formData = $_SESSION['author_form_data'] ?? null;

        // Clear flash messages
        unset($_SESSION['author_success'], $_SESSION['author_error'], $_SESSION['author_form_data']);

        // Include the view
        include 'views/author.php';
    }

    /**
     * Process author registration
     */
    public function processRegistration()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('index.php?page=author');
            return;
        }

        // Collect form data
        $formData = [
            'paperTitle' => sanitize($_POST['paperTitle'] ?? ''),
            'abstract' => sanitize($_POST['abstract'] ?? ''),
            'keywords' => sanitize($_POST['keywords'] ?? ''),
            'topic' => sanitize($_POST['topic'] ?? ''),

            // Corresponding Author
            'authorName' => sanitize($_POST['authorName'] ?? ''),
            'authorEmail' => sanitize($_POST['authorEmail'] ?? ''),
            'authorPhone' => sanitize($_POST['authorPhone'] ?? ''),
            'authorAffiliation' => sanitize($_POST['authorAffiliation'] ?? ''),
            'authorCountry' => sanitize($_POST['authorCountry'] ?? ''),

            // Registration Type
            'registrationType' => sanitize($_POST['registrationType'] ?? ''),
            'memberType' => sanitize($_POST['memberType'] ?? ''),
            'memberId' => sanitize($_POST['memberId'] ?? ''),
        ];

        // Validate
        $errors = $this->validateRegistration($formData);

        if (!empty($errors)) {
            $_SESSION['author_error'] = implode('<br>', $errors);
            $_SESSION['author_form_data'] = $formData;
            redirect('index.php?page=author');
            return;
        }

        // Store success data in session
        $_SESSION['author_success'] = true;
        $_SESSION['author_data'] = $formData;

        // Redirect to author success page
        redirect('index.php?page=author-success');
    }

    /**
     * Validate author registration data
     */
    private function validateRegistration($data)
    {
        $errors = [];

        // Required fields
        if (empty($data['paperTitle']))
            $errors[] = 'กรุณากรอก Paper Title';
        if (empty($data['abstract']))
            $errors[] = 'กรุณากรอก Abstract';
        if (empty($data['topic']))
            $errors[] = 'กรุณาเลือก Topic';
        if (empty($data['authorName']))
            $errors[] = 'กรุณากรอกชื่อผู้แต่ง';
        if (empty($data['authorEmail']))
            $errors[] = 'กรุณากรอก Email';
        if (empty($data['authorAffiliation']))
            $errors[] = 'กรุณากรอก Affiliation';
        if (empty($data['authorCountry']))
            $errors[] = 'กรุณาเลือก Country';
        if (empty($data['registrationType']))
            $errors[] = 'กรุณาเลือกประเภทการลงทะเบียน';

        // Email validation
        if (!empty($data['authorEmail']) && !filter_var($data['authorEmail'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'รูปแบบ Email ไม่ถูกต้อง';
        }

        // Phone validation
        if (!empty($data['authorPhone'])) {
            $cleanPhone = preg_replace('/[-\s]/', '', $data['authorPhone']);
            if (!preg_match('/^\+?[0-9]{9,15}$/', $cleanPhone)) {
                $errors[] = 'รูปแบบเบอร์โทรไม่ถูกต้อง';
            }
        }

        return $errors;
    }
}
