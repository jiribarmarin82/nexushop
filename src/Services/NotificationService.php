<?php
namespace App\Services;

use PDO;

class NotificationService {
    private $pdo;
    private $telegramToken;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
        // Pon aquí el token que te dio @BotFather
        $this->telegramToken = 'TU_TOKEN_DE_TELEGRAM_AQUI'; 
    }

    // 1. ENVIAR A TELEGRAM
    public function sendTelegram($chatId, $mensaje) {
        if (empty($chatId) || empty($this->telegramToken)) return false;

        $url = "https://api.telegram.org/bot{$this->telegramToken}/sendMessage";
        $data = [
            'chat_id' => $chatId,
            'text' => $mensaje,
            'parse_mode' => 'HTML'
        ];

        // Enviar petición en segundo plano (básico)
        $options = [
            'http' => [
                'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                'method'  => 'POST',
                'content' => http_build_query($data),
                'ignore_errors' => true
            ]
        ];
        $context  = stream_context_create($options);
        @file_get_contents($url, false, $context);
    }

    // 2. GUARDAR EN BASE DE DATOS (Campanita)
    public function saveInternal($usuarioId, $titulo, $mensaje, $link = '#') {
        $stmt = $this->pdo->prepare("
            INSERT INTO notificaciones (usuario_id, titulo, mensaje, link) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$usuarioId, $titulo, $mensaje, $link]);
    }

    // 3. GENERAR LINK DE WHATSAPP (Para botones)
    public function getWhatsAppLink($numero, $mensaje) {
        // Limpiar número (quitar espacios, +, etc)
        $numero = preg_replace('/[^0-9]/', '', $numero);
        // Asegurar código de país (53 para Cuba si no lo tiene)
        if (strlen($numero) == 8) $numero = '53' . $numero;
        
        $texto = urlencode($mensaje);
        return "https://wa.me/{$numero}?text={$texto}";
    }

    // 4. NOTIFICAR TODO (Wrapper)
    // Esta función intenta enviar por todos los canales posibles
    public function notifyUser($usuarioId, $titulo, $mensaje, $linkInterno) {
        // A. Guardar interna
        $this->saveInternal($usuarioId, $titulo, $mensaje, $linkInterno);

        // B. Buscar si tiene Telegram configurado
        $stmt = $this->pdo->prepare("SELECT telegram_chat_id FROM usuarios WHERE id = ?");
        $stmt->execute([$usuarioId]);
        $user = $stmt->fetch();

        if ($user && !empty($user['telegram_chat_id'])) {
            // Añadir el link al mensaje de Telegram
            $msgTelegram = "<b>$titulo</b>\n\n$mensaje\n\n<a href='http://ventamixta.local.com$linkInterno'>Ver en la App</a>";
            $this->sendTelegram($user['telegram_chat_id'], $msgTelegram);
        }
    }
}