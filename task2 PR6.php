<?php
trait Formatter {
    public static $uppercase = false;
    public function format($text) {
        if (self::$uppercase) {
            $text = mb_strtoupper($text, 'UTF-8');
        }
        return "[" . date("d.m.Y H:i:s") . "] " . $text;
    }
}

interface Notifiable {
    public function send($message);
    public function getChannel();
}

abstract class Notification implements Notifiable {
    use Formatter;
    protected $recipient;
    public function __construct($recipient) {
        $this->recipient = $recipient;
    }
    public function log($message) {
        echo $this->format("Канал: " . $this->getChannel() . " | Получатель: " . $this->recipient . " | Текст: " . $message) . "<br>";
    }
    abstract public function send($message);
}

class EmailNotification extends Notification {
    public function getChannel() { return "Email"; }
    public function send($message) { echo "📧 Email отправлен на " . $this->recipient . "<br>"; }
}

class SmsNotification extends Notification {
    public function getChannel() { return "SMS"; }
    public function send($message) { echo "📱 SMS отправлено на " . $this->recipient . "<br>"; }
}

class PushNotification extends Notification {
    public function getChannel() { return "Push"; }
    public function send($message) { echo "🔔 Push отправлен пользователю " . $this->recipient . "<br>"; }
}

function notifyAll(array $channels, $message) {
    foreach ($channels as $ch) {
        $ch->send($message);
        $ch->log($message);
        echo "<br>";
    }
}

echo "<h3>Задание 2: Система уведомлений</h3>";
Formatter::$uppercase = true;

$channels = [
    new EmailNotification("student@university.ru"),
    new SmsNotification("+79991234567"),
    new PushNotification("User_42")
];

$msg = "Завтра переносится пара";
echo "<strong>Рассылка:</strong> \"{$msg}\"<br><br>";
notifyAll($channels, $msg);
?>