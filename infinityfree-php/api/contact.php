<?php
/**
 * Public Contact Form Endpoint (POST /contact-us)
 */

declare(strict_types=1);

require_csrf();

$input = json_body();
$name = trim((string) ($input['yourname'] ?? ''));
$firm = trim((string) ($input['firmname'] ?? ''));
$email = trim((string) ($input['emailadd'] ?? ''));
$phone = trim((string) ($input['phone'] ?? ''));
$city = trim((string) ($input['cityname'] ?? ''));
$message = trim((string) ($input['message'] ?? ''));

$errors = [];
if ($name === '') {
    $errors['yourname'][] = 'Your name is required.';
}
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['emailadd'][] = 'Please enter a valid email address.';
}
if ($phone === '' || mb_strlen($phone) > 50) {
    $errors['phone'][] = 'Please enter your phone number.';
}
if ($message === '' || mb_strlen($message) > 2000) {
    $errors['message'][] = 'Please enter your message.';
}

if (!empty($errors)) {
    if (wants_json()) {
        json_response([
            'success' => false,
            'errors'  => $errors,
            'message' => 'One or more fields have an error. Please check and try again.',
        ], 422);
    }
    set_old_input($input);
    flash_set('error', reset($errors)[0] ?? 'Please check your form details.');
    redirect('/contact-us');
}

$now = db_now();
db_insert(
    'INSERT INTO enquiries (source, full_name, firm_name, email, phone, city, message, status, is_read, is_connected, is_replied, created_at, updated_at)
     VALUES ("contact", ?, ?, ?, ?, ?, ?, "new", 0, 0, 0, ?, ?)',
    [
        $name,
        $firm !== '' ? $firm : null,
        $email,
        $phone,
        $city !== '' ? $city : null,
        $message,
        $now,
        $now,
    ]
);

send_smtp_mail(
    'New Contact Message from ' . $name . ' - Jisa Decor',
    '<h3>New Contact Form Submission</h3>'
    . '<p><strong>Name:</strong> ' . e($name) . '<br>'
    . '<strong>Phone:</strong> ' . e($phone) . '<br>'
    . '<strong>Email:</strong> ' . e($email) . '<br>'
    . '<strong>City:</strong> ' . e($city) . '<br>'
    . '<strong>Message:</strong><br>' . nl2br(e($message)) . '</p>'
);

if (wants_json()) {
    json_response([
        'success' => true,
        'message' => 'Thank you for contacting Jisa Decor! We will respond shortly.',
    ]);
}

clear_old_input();
flash_set('contact_success', 'Thank you for contacting Jisa Decor! We will respond shortly.');
redirect('/contact-us');
