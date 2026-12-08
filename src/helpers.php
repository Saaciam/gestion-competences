<?php
declare(strict_types=1);

/** Échappe une valeur pour l'affichage HTML. */
function e(mixed $v): string
{
    return htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/** Message flash affiché une seule fois. */
function flash(?string $message = null, string $type = 'success'): ?array
{
    if ($message !== null) {
        $_SESSION['flash'] = ['message' => $message, 'type' => $type];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

/* ---------- CSRF ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $t = $_POST['_csrf'] ?? '';
    if (!is_string($t) || !hash_equals(csrf_token(), $t)) {
        http_response_code(419);
        exit('Session expirée, rechargez la page et recommencez.');
    }
}

/* ---------- Saisie ---------- */

function post(string $key, string $default = ''): string
{
    $v = $_POST[$key] ?? $default;
    if (!is_string($v)) {
        return $default;
    }
    if (!mb_check_encoding($v, 'UTF-8')) {
        $v = mb_convert_encoding($v, 'UTF-8', 'Windows-1252');
    }
    return trim($v);
}

/** Tableau d'entiers envoyé par un formulaire (cases à cocher, listes multiples). */
function post_ints(string $key): array
{
    $v = $_POST[$key] ?? [];
    return is_array($v) ? array_values(array_unique(array_filter(array_map('intval', $v)))) : [];
}

function valid_date(string $d): ?string
{
    $dt = DateTime::createFromFormat('Y-m-d', $d);
    return ($dt && $dt->format('Y-m-d') === $d) ? $d : null;
}

function is_post(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/* ---------- Affichage ---------- */

function date_fr(?string $d, bool $heure = false): string
{
    if (!$d) {
        return '—';
    }
    $ts = strtotime($d);
    return $ts ? date($heure ? 'd/m/Y à H:i' : 'd/m/Y', $ts) : '—';
}

function age(?string $d): ?int
{
    return $d ? (new DateTime($d))->diff(new DateTime())->y : null;
}

function fcfa(?int $n): string
{
    return $n === null ? '—' : number_format($n, 0, ',', ' ') . ' FCFA';
}

/** Durée relative : « il y a 3 jours ». */
function il_y_a(string $d): string
{
    $s = time() - strtotime($d);
    return match (true) {
        $s < 60     => "à l'instant",
        $s < 3600   => 'il y a ' . intdiv($s, 60) . ' min',
        $s < 86400  => 'il y a ' . intdiv($s, 3600) . ' h',
        $s < 172800 => 'hier',
        default     => 'il y a ' . intdiv($s, 86400) . ' jours',
    };
}

function options(array $items, mixed $selected, ?string $vide = null): string
{
    $html = $vide !== null ? '<option value="">' . e($vide) . '</option>' : '';
    $sel  = is_array($selected) ? array_map('strval', $selected) : [(string) $selected];
    foreach ($items as $id => $label) {
        $html .= '<option value="' . e($id) . '"' . (in_array((string) $id, $sel, true) ? ' selected' : '') . '>' . e($label) . '</option>';
    }
    return $html;
}

/** Couleur Bootstrap d'un pourcentage. */
function couleur_score(?int $p): string
{
    return match (true) {
        $p === null => 'secondary',
        $p >= 75    => 'success',
        $p >= 50    => 'warning',
        default     => 'danger',
    };
}

/** Initiales pour les avatars sans photo. */
function initiales(string $nom): string
{
    $mots = preg_split('/\s+/', trim($nom)) ?: [];
    return mb_strtoupper(implode('', array_map(fn($m) => mb_substr($m, 0, 1), array_slice($mots, 0, 2))));
}

/* ---------- Envoi de fichiers ---------- */

/** Enregistre une image envoyée ; null si aucun fichier ; exception si refusée. */
function upload_image(string $field): ?string
{
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("Échec de l'envoi de l'image.");
    }
    if ($f['size'] > $GLOBALS['config']['app']['upload_max']) {
        throw new RuntimeException('Image trop lourde (2 Mo maximum).');
    }
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime  = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if (!isset($types[$mime])) {
        throw new RuntimeException('Format refusé : JPG, PNG ou WEBP uniquement.');
    }
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0775, true);
    }
    $nom = bin2hex(random_bytes(8)) . '.' . $types[$mime];
    if (!move_uploaded_file($f['tmp_name'], UPLOAD_DIR . '/' . $nom)) {
        throw new RuntimeException("Impossible d'enregistrer l'image.");
    }
    return 'uploads/' . $nom;
}

function delete_upload(?string $path): void
{
    if ($path && str_starts_with($path, 'uploads/')) {
        $full = UPLOAD_DIR . '/' . basename($path);
        if (is_file($full)) {
            unlink($full);
        }
    }
}
