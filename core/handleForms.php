<?php
class HandleForms {
    protected $pdo;

    public function __construct() {
        $host = "localhost";
        $db   = "attendance_system";
        $user = "root";            
        $pass = "";                  

        try {
            $this->pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    public function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function sanitize($input) {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }

    // Login
    public function login($username, $password, $role) {
        if ($role === "admin") {
            $stmt = $this->query("SELECT * FROM admins WHERE username = ?", [$username]);
        } else {
            $stmt = $this->query("SELECT * FROM students WHERE name = ?", [$username]);
        }

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $role;

            // ✅ Save username for dashboard
            if ($role === "admin") {
                $_SESSION['username'] = $user['username'];
            } else {
                $_SESSION['username'] = $user['name'];
            }

            return true;
        }
        return false;
    }

    // Redirect after login
    public function redirectAfterLogin() {
        if (!isset($_SESSION['role'])) {
            header("Location: index.php");
            exit;
        }

        if ($_SESSION['role'] === "admin") {
            header("Location: public/admin_dashboard.php");
        } else {
            header("Location: public/student_dashboard.php");
        }
        exit;
    }

    public function insert($table, $data) {
        $columns = implode(",", array_keys($data));
        $placeholders = implode(",", array_fill(0, count($data), "?"));
        $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        $this->query($sql, array_values($data));
    }

    public function fetchAll($table) {
        return $this->query("SELECT * FROM $table")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function fetchById($table, $id) {
        return $this->query("SELECT * FROM $table WHERE id = ?", [$id])->fetch(PDO::FETCH_ASSOC);
    }

    // Delete
    public function delete($table, $where, $params = []) {
        $sql = "DELETE FROM {$table} WHERE {$where}";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($params);
    }

    // Update
    public function update($table, $data, $where, $params = []) {
        $set = [];
        foreach ($data as $column => $value) {
            $set[] = "{$column} = ?";
        }
        $setClause = implode(", ", $set);

        $sql = "UPDATE {$table} SET {$setClause} WHERE {$where}";
        $stmt = $this->pdo->prepare($sql);

        $values = array_values($data);
        $values = array_merge($values, $params);

        return $stmt->execute($values);
    }

    // Register
    public function register($username, $password, $role, $course_id = null, $year_level = null) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        if ($role === "student") {
            $course_id = $course_id ?? 1;
            $year_level = $year_level ?? 1;

            $stmt = $this->pdo->prepare("SELECT id FROM students WHERE name = ?");
            $stmt->execute([$username]);
            if ($stmt->fetch()) {
                return false; // student already exists
            }

            // Insert student with course + year level
            $stmt = $this->pdo->prepare("INSERT INTO students (name, password, course_id, year_level) VALUES (?, ?, ?, ?)");
            return $stmt->execute([$username, $hashedPassword, $course_id, $year_level]);

        } elseif ($role === "admin") {
            $stmt = $this->pdo->prepare("SELECT id FROM admins WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->fetch()) {
                return false; // admin already exists
            }

            $stmt = $this->pdo->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
            return $stmt->execute([$username, $hashedPassword]);
        }

        return false;
    }
}
?>
