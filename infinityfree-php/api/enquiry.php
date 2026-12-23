<?php
/**
 * Public Enquiry Form Endpoint (POST /enquiry)
 * Supports source = popup | product | page
 */

declare(strict_types=1);

require_csrf();

$input = json_body();
$source = (string) ($input['source'] ?? 'popup');
if (!in_array($source, ['popup', 'product', 'page'], true)) {
    $source = 'popup';
}

$isPage = $source === 'page';
$isProductModal = $source === 'product';

$fullname = trim((string) ($input['fullname'] ?? ''));
$firmname = trim((string) ($input['firmname'] ?? ''));
$emailadd = trim((string) ($input['emailadd'] ?? ''));
$phone = trim((string) ($input['phonenumber'] ?? ''));
$city = trim((string) ($input['city'] ?? ''));
$product = trim((string) ($input['product'] ?? ''));
$productId = isset($input['product_id']) && is_numeric($input['product_id']) ? (int) $input['product_id'] : null;
$productName = trim((string) ($input['product_name'] ?? ''));
$requirement = trim((string) ($input['requirement'] ?? ''));

$errors = [];

if ($fullname === '' || mb_strlen($fullname) > 255) {
    $errors['fullname'][] = 'Full Name is required.';
}
if ($requirement === '' || mb_strlen($requirement) > 2000) {
    $errors['requirement'][] = 'Your Requirements are required.';
}

$validIndianMobile = static function (string $val): bool {
    $norm = preg_replace('/[\s\-()]/', '', $val);
    return (bool) preg_match('/^(?:\+?91|0)?[6-9]\d{9}$/', (string) $norm);
};

if ($isPage) {
    if ($phone === '' || !preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
        $errors['phonenumber'][] = 'Please enter a valid mobile number.';
    }
    if ($emailadd !== '' && !filter_var($emailadd, FILTER_VALIDATE_EMAIL)) {
        $errors['emailadd'][] = 'Please enter a valid email address.';
    }
    if ($product === '') {
        $errors['product'][] = 'Please select a series or product.';
    }
} elseif ($isProductModal) {
    if ($emailadd === '') {
        $errors['emailadd'][] = 'Email Address is required.';
    } elseif (!filter_var($emailadd, FILTER_VALIDATE_EMAIL)) {
        $errors['emailadd'][] = 'Please enter a valid email address.';
    }
    if ($phone === '') {
        $errors['phonenumber'][] = 'Phone Number is required.';
    } elseif (!$validIndianMobile($phone)) {
        $errors['phonenumber'][] = 'Please enter a valid 10-digit Indian mobile number.';
    }
    if ($city === '') {
        $errors['city'][] = 'City is required.';
    }
} else {
    // popup
    if ($firmname === '') {
        $errors['firmname'][] = 'Firm Name is required.';
    }
    if ($emailadd === '') {
        $errors['emailadd'][] = 'Email Address is required.';
    } elseif (!filter_var($emailadd, FILTER_VALIDATE_EMAIL)) {
        $errors['emailadd'][] = 'Please enter a valid email address.';
    }
    if ($phone === '') {
        $errors['phonenumber'][] = 'Phone Number is required.';
    }
    if ($city === '') {
        $errors['city'][] = 'City is required.';
    }
}

if (!empty($errors)) {
    if (wants_json()) {
        json_response([
            'success' => false,
            'errors'  => $errors,
            'message' => 'One or more fields have an error. Please check and try again.',
        ], 422);
    }
    $firstErr = reset($errors)[0] ?? 'Please check the form fields.';
    set_old_input($input);
    flash_set('error', $firstErr);
    redirect($_SERVER['HTTP_REFERER'] ?? '/enquiry');
}

if ($isPage && str_starts_with($product, 'product:')) {
    $selId = (int) substr($product, 8);
    $matched = db_one(
        'SELECT p.id, p.name, c.name AS cat_name FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE p.id = ? LIMIT 1',
        [$selId]
    );
    if ($matched) {
        $productId = (int) $matched['id'];
        $productName = (string) $matched['name'];
        $product = (string) ($matched['cat_name'] ?: $product);
    }
}

$now = db_now();
db_insert(
    'INSERT INTO enquiries (source, product_id, product_name, full_name, firm_name, email, phone, city, product_category, message, status, is_read, is_connected, is_replied, created_at, updated_at)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, 0, 0, ?, ?)',
    [
        $source,
        $productId ?: null,
        $productName !== '' ? $productName : null,
        $fullname,
        $firmname !== '' ? $firmname : null,
        $emailadd !== '' ? $emailadd : null,
        $phone,
        $city !== '' ? $city : null,
        $product !== '' ? $product : null,
        $requirement,
        $isProductModal ? 'pending' : 'new',
        $now,
        $now,
    ]
);

send_smtp_mail(
    'New Enquiry from ' . $fullname . ' - Jisa Decor',
    '<h3>New Website Enquiry (' . e($source) . ')</h3>'
    . '<p><strong>Name:</strong> ' . e($fullname) . '<br>'
    . '<strong>Phone:</strong> ' . e($phone) . '<br>'
    . '<strong>Email:</strong> ' . e($emailadd) . '<br>'
    . '<strong>City:</strong> ' . e($city) . '<br>'
    . '<strong>Product/Category:</strong> ' . e($productName ?: $product) . '<br>'
    . '<strong>Message:</strong><br>' . nl2br(e($requirement)) . '</p>'
);

if (wants_json()) {
    json_response([
        'success' => true,
        'message' => 'Thank you for your enquiry. We will get back to you soon.',
    ]);
}

clear_old_input();
flash_set('enquiry_success', 'Thank you for your enquiry. We will get back to you soon.');
redirect('/enquiry');
