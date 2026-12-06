<?php 
    require_once __DIR__ . '/User.php';
    require_once __DIR__ . '/../config/Database.php';

        class UserDAO {
            private PDO $database;
            public function __construct(){
                $this->database = getDatabaseConnection();
            }


            public function getByEmail(string $email): ?User
            {
                $sql = "SELECT id, nombre, email, password, telefono, direccion, fecha_nacimiento, rol, fecha_registro
                        FROM usuarios
                        WHERE email = :mail
                        LIMIT 1";
                $statement = $this->database->prepare($sql);
                $statement->bindValue(':mail', $email, PDO::PARAM_STR);
                $statement->execute();
                $user = $statement->fetchObject(User::class);

                return $user ?: null;
            }
            public function getByName(string $name): ?User
            {
                $sql = "SELECT id, nombre, email, password, telefono, direccion, fecha_nacimiento, rol, fecha_registro
                        FROM usuarios
                        WHERE nombre = :name
                        LIMIT 1";
                $statement = $this->database->prepare($sql);
                $statement->bindValue(':name', $name, PDO::PARAM_STR);
                $statement->execute();
                $user = $statement->fetchObject(User::class);

                return $user ?: null;
            }
            public function getById(int $id): ?User
            {
                $sql = "SELECT id, nombre, email, password, telefono, direccion, fecha_nacimiento, rol, fecha_registro
                        FROM usuarios
                        WHERE id = :idv";
                $statement = $this->database->prepare($sql);
                $statement->bindValue(':idv', $id, PDO::PARAM_INT);
                $statement->execute();
                $user = $statement->fetchObject(User::class);

                return $user ?: null;
            }

            public function getAllForAdmin(): array
            {
                $sql = "SELECT id, nombre, email, telefono, direccion, fecha_nacimiento, rol, fecha_registro
                        FROM usuarios ORDER BY id";
                $statement = $this->database->query($sql);
                $users = [];
                while ($user = $statement->fetch(PDO::FETCH_ASSOC)) {
                    $users[] = $user;
                }
                return $users;
            }

            public function updateAdminUser(int $id, string $name, string $email, ?string $phone, ?string $address, string $role): void
            {
                $sql = "UPDATE usuarios
                        SET nombre = :name, email = :email, telefono = :phone,
                            direccion = :address, rol = :role
                        WHERE id = :id";
                $statement = $this->database->prepare($sql);
                $statement->bindValue(':name', $name, PDO::PARAM_STR);
                $statement->bindValue(':email', $email, PDO::PARAM_STR);
                $statement->bindValue(':phone', $phone, $phone === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
                $statement->bindValue(':address', $address, $address === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
                $statement->bindValue(':role', $role, PDO::PARAM_STR);
                $statement->bindValue(':id', $id, PDO::PARAM_INT);
                $statement->execute();
            }

            public function updateProfile(int $id, string $name, string $email, ?string $phone, ?string $address, ?string $birthDate): void
            {
                $sql = "UPDATE usuarios
                        SET nombre = :name, email = :email, telefono = :phone,
                            direccion = :address, fecha_nacimiento = :birth_date
                        WHERE id = :id";
                $statement = $this->database->prepare($sql);
                $statement->bindValue(':name', $name, PDO::PARAM_STR);
                $statement->bindValue(':email', $email, PDO::PARAM_STR);
                $statement->bindValue(':phone', $phone, $phone === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
                $statement->bindValue(':address', $address, $address === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
                $statement->bindValue(':birth_date', $birthDate, $birthDate === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
                $statement->bindValue(':id', $id, PDO::PARAM_INT);
                $statement->execute();
            }

            public function deleteById(int $id): void
            {
                $statement = $this->database->prepare("DELETE FROM usuarios WHERE id = :id");
                $statement->bindValue(':id', $id, PDO::PARAM_INT);
                $statement->execute();
            }
            public function create(string $nombre, string $email, string $password, ?string $telefono, ?string $direccion, ?string $fechaNacimiento): int 
            {
                $sql = "INSERT INTO usuarios (nombre, email, password, telefono, direccion, fecha_nacimiento)
                        VALUES(:nombre, :email, :password, :telefono, :direccion, :fecha_nacimiento)";

                $statement = $this->database->prepare($sql);

                $statement->bindValue(':nombre', $nombre, PDO::PARAM_STR);
                $statement->bindValue(':email', $email, PDO::PARAM_STR);
                $statement->bindValue(':password', $password, PDO::PARAM_STR);
                $statement->bindValue(':telefono', $telefono, $telefono === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
                $statement->bindValue(':direccion', $direccion, $direccion === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
                $statement->bindValue(':fecha_nacimiento', $fechaNacimiento, $fechaNacimiento === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
                $statement->execute();
                return (int) $this->database->lastInsertId();
            }
            private function update(string $nombre, ?string $telefono, ?string $direccion, ?string $fechha_nacimiento): void
            {
                $sql = "UPDATE usuarios
                        WHERE nombre = :nomrbe
                        SET nomnre = :nombre,
                            telefono = :telefono,
                            direccion = :direccion,
                            fecha_nacimiento = :fecha_nacimiento";
                $statement = $this->database->prepare($sql);

                $statement->bindValue(':nombre', $nombre, PDO::PARAM_STR);
                $statement->bindValue(':telefono', $telefono, $telefono === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
                $statement->bindValue(':direccion', $direccion, $direccion === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
                $statement->bindValue(':fecha_nacimiento', $fechha_nacimiento, $fechha_nacimiento === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
                $statement->execute();
            }

            private function getAll(): array
            {
                $sql = "SELECT id, nombre, email, password, telefono, direccion, fecha_nacimiento, rol, fecha_registro
                        FROM usuarios
                        ORDER BY id";
                $statement = $this->database->prepare($sql);
                $statement->execute();

                return $this->fetchUsers($statement);
            }

            public function deleteByEmail(string $email): void
            {
                $sql = "DELETE FROM usuarios WHERE email = :email";
                $statement = $this->database->prepare($sql);
                $statement->bindValue(':email', $email, PDO::PARAM_STR);
                $statement->execute();
            }

            public function updatePassword(string $email, string $password): void
            {
                $sql = "UPDATE usuarios 
                        WHERE email = :email
                        SET password =:password";
                $statement = $this->database->prepare($sql);
                $statement->bindValue(':email', $email, PDO::PARAM_STR);
                $statement->bindValue(':password', $password, PDO::PARAM_STR);
                $statement->execute();
            }
            private function fetchUsers(PDOStatement $statement): array 
            {
                $users = [];
                while ($user = $statement->fetchObject(User::class)) {
                    $users[] = $user;
                }
                return $users;
            }
        }
