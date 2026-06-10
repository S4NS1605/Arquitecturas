<?php
class EventBus {
    private array $listeners = [];

    public function subscribe($event, $handler) {
        $this->listeners[$event][] = $handler;
    }

    public function publish($event, $payload) {
        foreach($this->listeners[$event] ?? [] as $handler) {
            $handler($payload);
        }
    }
}
?>