<?php
/**
 * Admin Media Library JSON API (/admin/api/cms/media and /admin/api/cms/media/{id})
 */

declare(strict_types=1);

$action = $action ?? 'api_index';
$mediaId = (int) ($mediaId ?? 0);

$serialize = static fn (array $a): array => [
    'id'            => (int) $a['id'],
    'filename'      => $a['filename'],
    'original_name' => $a['original_name'],
    'path'          => $a['path'],
    'url'           => asset_url($a['path']),
    'mime_type'     => $a['mime_type'],
    'media_type'    => $a['media_type'],
    'size_bytes'    => (int) $a['size_bytes'],
    'human_size'    => format_bytes((int) $a['size_bytes']),
    'width'         => $a['width'] !== null ? (int) $a['width'] : null,
    'height'        => $a['height'] !== null ? (int) $a['height'] : null,
    'alt_text'      => $a['alt_text'],
    'title'         => $a['title'],
    'folder'        => $a['folder'],
];

if ($action === 'api_index') {
    $search = trim((string) ($_GET['search'] ?? ''));
    $type = trim((string) ($_GET['type'] ?? ''));
    $where = [];
    $params = [];
    if ($search !== '') {
        $like = '%' . $search . '%';
        $where[] = '(filename LIKE ? OR original_name LIKE ? OR title LIKE ? OR alt_text LIKE ?)';
        array_push($params, $like, $like, $like, $like);
    }
    if (in_array($type, ['image', 'video'], true)) {
        $where[] = 'media_type = ?';
        $params[] = $type;
    }
    $sql = 'SELECT * FROM media_assets' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY created_at DESC, id DESC LIMIT 60';
    $rows = db_all($sql, $params);
    json_response(['success' => true, 'assets' => array_map($serialize, $rows)]);
}

require_csrf();

if ($action === 'store') {
    $files = normalize_files_array($_FILES['files'] ?? null);
    if (empty($files)) {
        json_response(['success' => false, 'message' => 'Please choose at least one file.'], 422);
    }
    $folder = trim((string) ($_POST['folder'] ?? 'library')) ?: 'library';
    $alt = trim((string) ($_POST['alt_text'] ?? '')) ?: null;
    $created = [];
    foreach ($files as $f) {
        try {
            $created[] = $serialize(media_store_uploaded($f, $folder, $alt));
        } catch (Throwable $e) {
            json_response(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
    json_response(['success' => true, 'message' => count($created) . ' media file(s) uploaded.', 'assets' => $created], 201);
}

if ($action === 'update') {
    $asset = db_one('SELECT * FROM media_assets WHERE id = ? LIMIT 1', [$mediaId]);
    if (!$asset) {
        json_response(['success' => false, 'message' => 'Media asset not found.'], 404);
    }
    $title = trim((string) ($_POST['title'] ?? $asset['title']));
    $altText = trim((string) ($_POST['alt_text'] ?? $asset['alt_text']));
    db_exec('UPDATE media_assets SET title = ?, alt_text = ?, updated_at = ? WHERE id = ?', [$title, $altText, db_now(), $mediaId]);
    $fresh = db_one('SELECT * FROM media_assets WHERE id = ?', [$mediaId]);
    json_response(['success' => true, 'asset' => $serialize($fresh)]);
}

if ($action === 'destroy') {
    $asset = db_one('SELECT * FROM media_assets WHERE id = ? LIMIT 1', [$mediaId]);
    if (!$asset) {
        json_response(['success' => false, 'message' => 'Media asset not found.'], 404);
    }
    $full = JISA_ROOT . '/' . ltrim((string) $asset['path'], '/');
    if (str_starts_with((string) $asset['path'], 'assets/uploads/') && is_file($full)) {
        @unlink($full);
    }
    db_exec('DELETE FROM media_assets WHERE id = ?', [$mediaId]);
    json_response(['success' => true]);
}
