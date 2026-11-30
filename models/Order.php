<?php 
    
    class Order {
        public $id;
        public $fecha;
        public $total;
        public $estado;
        public $usuario_id;
        public $quantity;

        public function getId(): int { return (int) $this->id; }
        public function getDate(): string { return (string) $this->fecha; }
        public function getTotal(): float { return (float) $this->total; }
        public function getStatus(): string { return (string) $this->estado; }
        public function getUserId(): int { return (int) $this->usuario_id; }
        public function getQuantity(): int { return (int) $this->quantity; }
        }