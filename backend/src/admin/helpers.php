<?php

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function ensureDir($path) {
    if (!is_dir($path)) {
        mkdir($path, 0775, true);
    }
}

function cloudinaryConfig() {
    return [
        "cloud_name" => trim(getenv("CLOUDINARY_CLOUD_NAME") ?: ""),
        "api_key" => trim(getenv("CLOUDINARY_API_KEY") ?: ""),
        "api_secret" => trim(getenv("CLOUDINARY_API_SECRET") ?: ""),
    ];
}

function cloudinaryEnabled() {
    $config = cloudinaryConfig();

    return $config["cloud_name"] !== "" && $config["api_key"] !== "" && $config["api_secret"] !== "";
}

function cloudinarySignature(array $params, $apiSecret) {
    ksort($params);
    $parts = [];

    foreach ($params as $key => $value) {
        if ($value === "" || $value === null) {
            continue;
        }

        $parts[] = $key . "=" . $value;
    }

    return sha1(implode("&", $parts) . $apiSecret);
}

function cloudinaryUploadFolder($folder) {
    $folder = preg_replace('/[^a-zA-Z0-9_-]+/', "-", (string)$folder);
    $folder = trim($folder, "-");

    return "shoponline/" . ($folder !== "" ? $folder : "uploads");
}

function uploadImageToCloudinary($field, $folder) {
    $tmpName = $_FILES[$field]["tmp_name"];
    $originalName = basename($_FILES[$field]["name"]);
    $mimeType = function_exists("mime_content_type") ? (mime_content_type($tmpName) ?: "application/octet-stream") : "application/octet-stream";

    return uploadFileToCloudinary($tmpName, $originalName, $mimeType, $folder);
}

function uploadFileToCloudinary($filePath, $originalName, $mimeType, $folder) {
    $config = cloudinaryConfig();
    $timestamp = time();

    $params = [
        "folder" => cloudinaryUploadFolder($folder),
        "timestamp" => $timestamp,
    ];
    $params["signature"] = cloudinarySignature($params, $config["api_secret"]);
    $params["api_key"] = $config["api_key"];

    $url = "https://api.cloudinary.com/v1_1/" . rawurlencode($config["cloud_name"]) . "/image/upload";

    if (function_exists("curl_init")) {
        $params["file"] = new CURLFile($filePath, $mimeType, $originalName);
        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $params,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 60,
        ]);
        $response = curl_exec($curl);
        $status = (int)curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $error = curl_error($curl);
        curl_close($curl);
    } else {
        [$body, $contentType] = multipartBody($params, $filePath, $originalName, $mimeType);
        $context = stream_context_create([
            "http" => [
                "method" => "POST",
                "header" => "Content-Type: " . $contentType,
                "content" => $body,
                "ignore_errors" => true,
                "timeout" => 60,
            ],
        ]);
        $response = file_get_contents($url, false, $context);
        $status = httpResponseStatus($http_response_header ?? []);
        $error = "";
    }

    $data = json_decode((string)$response, true);

    if ($status < 200 || $status >= 300 || !is_array($data) || empty($data["secure_url"])) {
        $message = $data["error"]["message"] ?? $error ?: "Cloudinary upload failed.";
        throw new RuntimeException($message);
    }

    return $data["secure_url"];
}

function multipartBody(array $params, $filePath, $originalName, $mimeType) {
    $boundary = "----ShopOnline" . bin2hex(random_bytes(12));
    $body = "";

    foreach ($params as $name => $value) {
        $body .= "--" . $boundary . "\r\n";
        $body .= 'Content-Disposition: form-data; name="' . addslashes($name) . '"' . "\r\n\r\n";
        $body .= $value . "\r\n";
    }

    $body .= "--" . $boundary . "\r\n";
    $body .= 'Content-Disposition: form-data; name="file"; filename="' . addslashes($originalName) . '"' . "\r\n";
    $body .= "Content-Type: " . $mimeType . "\r\n\r\n";
    $body .= file_get_contents($filePath) . "\r\n";
    $body .= "--" . $boundary . "--\r\n";

    return [$body, "multipart/form-data; boundary=" . $boundary];
}

function httpResponseStatus(array $headers) {
    foreach ($headers as $header) {
        if (preg_match('#^HTTP/\S+\s+(\d{3})#', $header, $matches)) {
            return (int)$matches[1];
        }
    }

    return 0;
}

function uploadImage($field, $folder, $uploadRoot, $uploadUrl) {
    if (!isset($_FILES[$field]) || $_FILES[$field]["error"] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($_FILES[$field]["error"] !== UPLOAD_ERR_OK) {
        if ($_FILES[$field]["error"] === UPLOAD_ERR_INI_SIZE || $_FILES[$field]["error"] === UPLOAD_ERR_FORM_SIZE) {
            throw new RuntimeException("The image is too large. Please upload an image up to 32MB.");
        }

        throw new RuntimeException("Image upload failed.");
    }

    $allowed = ["jpg", "jpeg", "png", "gif", "webp"];
    $extension = strtolower(pathinfo($_FILES[$field]["name"], PATHINFO_EXTENSION));

    if (!in_array($extension, $allowed, true)) {
        throw new RuntimeException("Please upload JPG, PNG, GIF, or WEBP images only.");
    }

    if (cloudinaryEnabled()) {
        return uploadImageToCloudinary($field, $folder);
    }

    $targetDir = $uploadRoot . "/" . $folder;
    ensureDir($targetDir);

    $filename = uniqid($folder . "_", true) . "." . $extension;
    $target = $targetDir . "/" . $filename;

    if (!move_uploaded_file($_FILES[$field]["tmp_name"], $target)) {
        throw new RuntimeException("Could not save uploaded image.");
    }

    return $uploadUrl . "/" . $folder . "/" . $filename;
}

function storedImageFromPost($field) {
    $image = trim($_POST[$field] ?? "");

    if ($image === "") {
        return null;
    }

    if (!isValidStoredImage($image)) {
        throw new RuntimeException("Selected image is not valid.");
    }

    return $image;
}

function cloudinaryImageFromPost($field, $folder, $uploadRoot, $uploadUrl) {
    $image = storedImageFromPost($field);

    if (!$image || !cloudinaryEnabled() || preg_match('/^https?:\/\//', $image)) {
        return $image;
    }

    $uploadUrl = "/" . trim($uploadUrl, "/");
    if (!str_starts_with($image, $uploadUrl . "/")) {
        return $image;
    }

    $relativePath = ltrim(substr($image, strlen($uploadUrl)), "/");
    $filePath = rtrim($uploadRoot, "/\\") . "/" . str_replace(["/", "\\"], DIRECTORY_SEPARATOR, $relativePath);

    if (!is_file($filePath)) {
        return $image;
    }

    $mimeType = function_exists("mime_content_type") ? (mime_content_type($filePath) ?: "application/octet-stream") : "application/octet-stream";

    return uploadFileToCloudinary($filePath, basename($filePath), $mimeType, $folder);
}

function isValidStoredImage($image) {
    if (preg_match('#^/uploads/[a-zA-Z0-9._/-]+\.(jpe?g|png|gif|webp)$#i', $image)) {
        return true;
    }

    $config = cloudinaryConfig();
    if ($config["cloud_name"] === "") {
        return false;
    }

    $cloudName = preg_quote($config["cloud_name"], "#");

    return (bool)preg_match('#^https://res\.cloudinary\.com/' . $cloudName . '/image/upload/[a-zA-Z0-9._~:/?&=%-]+\.(jpe?g|png|gif|webp)(\?[a-zA-Z0-9._~:/?&=%-]*)?$#i', $image);
}

function getStoredImages($uploadRoot, $uploadUrl) {
    if (!is_dir($uploadRoot)) {
        return [];
    }

    $images = [];
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($uploadRoot, FilesystemIterator::SKIP_DOTS)
    );

    foreach ($iterator as $file) {
        if (!$file->isFile()) {
            continue;
        }

        $extension = strtolower($file->getExtension());
        if (!in_array($extension, ["jpg", "jpeg", "png", "gif", "webp"], true)) {
            continue;
        }

        $relativePath = str_replace("\\", "/", substr($file->getPathname(), strlen($uploadRoot)));
        $images[] = [
            "name" => $file->getFilename(),
            "url" => $uploadUrl . $relativePath,
            "size" => $file->getSize(),
            "mtime" => $file->getMTime(),
        ];
    }

    usort($images, static fn($a, $b) => $b["mtime"] <=> $a["mtime"]);

    return $images;
}

function formatBytes($bytes) {
    if ($bytes >= 1048576) {
        return round($bytes / 1048576, 1) . " MB";
    }

    return max(1, round($bytes / 1024)) . " KB";
}

function slugify($value) {
    $slug = strtolower(trim((string)$value));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');

    return $slug !== "" ? $slug : "category";
}

function readableTextColor($hexColor) {
    $hex = ltrim((string)$hexColor, "#");

    if (strlen($hex) === 3) {
        $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }

    if (!preg_match('/^[0-9a-fA-F]{6}$/', $hex)) {
        return "#ffffff";
    }

    $red = hexdec(substr($hex, 0, 2));
    $green = hexdec(substr($hex, 2, 2));
    $blue = hexdec(substr($hex, 4, 2));
    $brightness = (($red * 299) + ($green * 587) + ($blue * 114)) / 1000;

    return $brightness > 150 ? "#101828" : "#ffffff";
}

function setting($pdo, $key, $default = "") {
    $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = :setting_key LIMIT 1");
    $stmt->execute([":setting_key" => $key]);
    $value = $stmt->fetchColumn();

    return $value === false ? $default : $value;
}

function saveSetting($pdo, $key, $value) {
    $stmt = $pdo->prepare("
        INSERT INTO site_settings (setting_key, setting_value)
        VALUES (:setting_key, :setting_value)
        ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
    ");
    $stmt->execute([":setting_key" => $key, ":setting_value" => $value]);
}
