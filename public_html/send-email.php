<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $to = "contact@khowatirlogistics.com";

    // ── Detect language from the referring URL ──────────────────────────────
    // Expected folder / file patterns:
    //   Arabic  : …/ar/contact.html  or  …contact_ar.html
    //   French  : …/fr/contact.html  or  …contact_fr.html
    //   Spanish : …/es/contact.html  or  …contact_es.html
    //   Chinese : …/zh/contact.html  or  …contact_zh.html
    //   English : everything else (default)

    $referrer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';

    if (preg_match('#/(ar/|_ar\.)#', $referrer)) {
        $lang = 'ar';
    } elseif (preg_match('#/(fr/|_fr\.)#', $referrer)) {
        $lang = 'fr';
    } elseif (preg_match('#/(es/|_es\.)#', $referrer)) {
        $lang = 'es';
    } elseif (preg_match('#/(zh/|_zh\.)#', $referrer)) {
        $lang = 'zh';
    } else {
        $lang = 'en';
    }

    // ── Per-language UI messages & redirect paths ───────────────────────────
    $messages = [
        'ar' => [
            'success'  => 'شكراً لك! تم إرسال استفسارك بنجاح.',
            'error'    => 'خطأ: تعذر إرسال الرسالة. يرجى المحاولة مرة أخرى.',
            'redirect' => 'ar/contact.html',
        ],
        'fr' => [
            'success'  => 'Merci ! Votre demande a été envoyée avec succès.',
            'error'    => 'Erreur : Le message n\'a pas pu être envoyé. Veuillez réessayer.',
            'redirect' => 'fr/contact.html',
        ],
        'es' => [
            'success'  => '¡Gracias! Su consulta ha sido enviada con éxito.',
            'error'    => 'Error: No se pudo enviar el mensaje. Por favor, inténtelo de nuevo.',
            'redirect' => 'es/contact.html',
        ],
        'zh' => [
            'success'  => '谢谢！您的询价已成功发送。',
            'error'    => '错误：消息发送失败，请重试。',
            'redirect' => 'zh/contact.html',
        ],
        'en' => [
            'success'  => 'Thank you! Your inquiry has been sent successfully.',
            'error'    => 'Error: Message could not be sent. Please try again later.',
            'redirect' => 'contact.html',
        ],
    ];

    $msg          = $messages[$lang];
    $success_msg  = $msg['success'];
    $error_msg    = $msg['error'];
    $redirect_page = $msg['redirect'];

    // ── Sanitize inputs ─────────────────────────────────────────────────────
    $name    = strip_tags(trim($_POST["name"]    ?? ''));
    $email   = filter_var(trim($_POST["email"]   ?? ''), FILTER_SANITIZE_EMAIL);
    $company = strip_tags(trim($_POST["company"] ?? ''));
    $phone   = strip_tags(trim($_POST["phone"]   ?? ''));
    $service = strip_tags(trim($_POST["service"] ?? ''));
    $origin  = strip_tags(trim($_POST["origin"]  ?? ''));
    $message = strip_tags(trim($_POST["message"] ?? ''));

    // ── Build email ─────────────────────────────────────────────────────────
    $email_subject = "New Website Inquiry from $name [$lang]";
    $email_body    = "You have received a new message from your website.\n\n"
                   . "Language : $lang\n"
                   . "Name     : $name\n"
                   . "Email    : $email\n"
                   . ($company ? "Company  : $company\n" : '')
                   . ($phone   ? "Phone    : $phone\n"   : '')
                   . "Service  : $service\n"
                   . "Route    : $origin\n\n"
                   . "Message:\n$message";

    $headers  = "From: webmaster@khowatirlogistics.com\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // ── Send & redirect ─────────────────────────────────────────────────────
    if (mail($to, $email_subject, $email_body, $headers)) {
        echo "<script>alert('$success_msg'); window.location.href='$redirect_page';</script>";
    } else {
        echo "<script>alert('$error_msg'); window.history.back();</script>";
    }

} else {
    header("Location: contact.html");
}
?>
