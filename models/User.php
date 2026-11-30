<?php

class User
{
    public $id;
    public $nombre;
    public $email;
    public $password;
    public $telefono;
    public $direccion;
    public $fecha_nacimiento;
    public $rol;
    public $fecha_registro;

    public function getId(): int { return (int) $this->id; }

    public function getName(): string { return (string) $this->nombre; }

    public function getEmail(): string { return (string) $this->email; }

    public function getPassword(): string { return (string) $this->password; }

    public function getPhone(): string { return (string) ($this->telefono ?? ''); }

    public function getAddress(): string { return (string) ($this->direccion ?? ''); }

    public function getBirthDate(): string { return (string) ($this->fecha_nacimiento ?? ''); }

    public function getRole(): string { return (string) $this->rol; }

    public function getRegisterDate(): string { return (string) $this->fecha_registro; }
}
