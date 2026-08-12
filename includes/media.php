<?php
defined('BNS_INIT') or die('Direct access not allowed.');

/** Absolute path of the upload directory. */
function media_dir(): string {
    return dirname(__DIR__) . '/uploads';
}

const MEDIA_MAX_BYTES = 5242880; // 5 MB
const MEDIA_ALLOWED   = [
    IMAGETYPE_JPEG => 'jpg',
    IMAGETYPE_PNG  => 'png',
    IMAGETYPE_GIF  => 'gif',
    IMAGETYPE_WEBP => 'webp',
];

/**
 * Create uploads/ and lock it down.
 *
 * The .htaccess matters: without it an attacker who ever finds a way to write
 * a .php file here gets remote code execution. Belt and braces — the upload
 * handler also refuses anything that is not a real image.
 */
function media_ensure_dir(): bool {
    $dir = media_dir();
    if (!is_dir($dir) && !@mkdir($dir, 0755, true)) return false;

    $ht = $dir . '/.htaccess';
    if (!file_exists($ht)) {
        @file_put_contents($ht, <<<'HTACCESS'
# Never execute anything in this directory — it holds user uploads.
php_flag engine off
AddType text/plain .php .php3 .php4 .php5 .php7 .phtml .phps .pl .py .cgi .sh
<FilesMatch "\.(php|php3|php4|php5|php7|phtml|phps|pl|py|cgi|sh|htaccess)$">
    Require all denied
</FilesMatch>
HTACCESS);
    }
    return true;
}

/**
 * Validate and store one uploaded file.
 * Returns ['ok'=>true,'path'=>'/uploads/…'] or ['ok'=>false,'error'=>'…'].
 */
function media_store(array $file, ?int $admin_id = null): array {
    $name = $file['name'] ?? 'image';

    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $why = match ($file['error']) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'is larger than the server allows',
            UPLOAD_ERR_PARTIAL                        => 'was only partially uploaded',
            UPLOAD_ERR_NO_FILE                        => 'was empty',
            default                                   => 'could not be uploaded',
        };
        return ['ok' => false, 'error' => "\"$name\" $why."];
    }
    if (!is_uploaded_file($file['tmp_name'])) {
        return ['ok' => false, 'error' => "\"$name\" was rejected."];
    }
    if (($file['size'] ?? 0) > MEDIA_MAX_BYTES) {
        return ['ok' => false, 'error' => "\"$name\" is over the 5 MB limit."];
    }

    // Trust getimagesize, not the client-supplied name or MIME type.
    $info = @getimagesize($file['tmp_name']);
    if ($info === false || !isset(MEDIA_ALLOWED[$info[2]])) {
        return ['ok' => false, 'error' => "\"$name\" is not a JPG, PNG, GIF or WebP image."];
    }
    $ext = MEDIA_ALLOWED[$info[2]];

    if (!media_ensure_dir()) {
        return ['ok' => false, 'error' => 'The uploads folder is not writable.'];
    }

    $base = pathinfo($name, PATHINFO_FILENAME);
    $base = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $base));
    $base = trim($base, '-');
    if ($base === '') $base = 'image';
    $base = substr($base, 0, 60);

    $filename = $base . '-' . date('Ymd') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
    $dest     = media_dir() . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return ['ok' => false, 'error' => "\"$name\" could not be saved."];
    }
    @chmod($dest, 0644);

    $path = '/uploads/' . $filename;
    try {
        get_db()->prepare(
            "INSERT INTO media (filename, path, original_name, mime, size_bytes, width, height, uploaded_by)
             VALUES (?,?,?,?,?,?,?,?)"
        )->execute([
            $filename, $path, substr($name, 0, 255), $info['mime'] ?? null,
            $file['size'] ?? null, $info[0] ?? null, $info[1] ?? null, $admin_id,
        ]);
    } catch (Exception $e) {
        @unlink($dest);
        return ['ok' => false, 'error' => "\"$name\" could not be recorded."];
    }

    return ['ok' => true, 'path' => $path, 'filename' => $filename];
}

/** Most recent uploads, newest first. */
function media_list(int $limit = 200): array {
    try {
        $stmt = get_db()->prepare(
            "SELECT id, filename, path, original_name, width, height, size_bytes, created_at
             FROM media ORDER BY id DESC LIMIT ?"
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

/** Delete a media row and its file. */
function media_delete(int $id): bool {
    try {
        $db   = get_db();
        $stmt = $db->prepare("SELECT filename FROM media WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        if (!$row) return false;

        // Rebuild the path from the stored basename so a poisoned DB row
        // cannot walk out of the uploads directory.
        $file = media_dir() . '/' . basename($row['filename']);
        if (is_file($file)) @unlink($file);

        $db->prepare("DELETE FROM media WHERE id = ?")->execute([$id]);
        return true;
    } catch (Exception $e) {
        return false;
    }
}
