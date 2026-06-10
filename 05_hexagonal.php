<?php
interface NotificationPort {
    public function send(string $to, string $message);
}

class EmailNotification implements NotificationPort {
    public function send(string $to, string $message) {
        echo "Email enviado a $to";
    }
}

class SendWelcomeUseCase {
    public function __construct(private NotificationPort $notification) {}

    public function execute($email) {
        $this->notification->send($email, "Bienvenido al sistema");
    }
}
?>