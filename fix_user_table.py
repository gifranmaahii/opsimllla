#!/usr/bin/env python3
"""Rename the legacy MySQL `user` table references to PostgreSQL `users`, and fix user-related SELECTs."""
import re

BASE = r"c:\xampp\htdocs\PreludeModule4\PreludeModule4"

def replace_table_name(text):
    # table name in FROM / INTO / UPDATE / JOIN / TABLE
    text = re.sub(r'\b(FROM|INTO|UPDATE|JOIN|TABLE)\s+\buser\b', r'\1 users', text, flags=re.I)
    # qualified column prefix user.
    text = re.sub(r'\buser\.(division_id|user_id|username)\b', r'users.\1', text, flags=re.I)
    return text

# 1. Simple renames in handlers and views
simple_files = [
    BASE + r"\system\add-user.php",
    BASE + r"\add-user.php",
    BASE + r"\system\update-user.php",
    BASE + r"\system\delete-user.php",
    BASE + r"\delete-user.php",
    BASE + r"\views\admin\user.php",
    BASE + r"\views\admin\update-user.php",
    BASE + r"\update-user.php",
]

for path in simple_files:
    with open(path, 'r', encoding='utf-8', errors='ignore') as f:
        text = f.read()
    new = replace_table_name(text)
    with open(path, 'w', encoding='utf-8') as f:
        f.write(new)
    print(f"renamed user -> users in {path}")

# 2. Refactor auth/login.php
login_path = BASE + r"\auth\login.php"
with open(login_path, 'r', encoding='utf-8', errors='ignore') as f:
    text = f.read()

new_login = '''<?php
// activate session php
session_start();

include '../config/conn.php';

// get form data
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$username_admin = 'admin_wms';
$password_admin = '123456';

if (($username == $username_admin) && ($password == $password_admin)) {
    $_SESSION['status'] = "login";
    $_SESSION['role'] = 'Admin';
    $_SESSION['username'] = 'admin-wms';
    header("location:../views/admin/home.php?page=home");
    exit;
} else {
    try {
        $dbconnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stmt = $dbconnect->prepare(
            "SELECT * FROM users INNER JOIN division ON users.division_id = division.division_id WHERE username = ? AND password = ?"
        );
        $stmt->execute([$username, $password]);
        $data = $stmt->fetch();

        if ($data) {
            $_SESSION['username'] = $data['username'];
            $_SESSION['division'] = strtolower(trim($data['division_name']));
            $_SESSION['status'] = "login";
            header("location:../views/user/".$_SESSION['division']."/home.php?page=home");
            exit;
        } else {
            header("location:../views/login.php?message=failed");
            exit;
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>'''

with open(login_path, 'w', encoding='utf-8') as f:
    f.write(new_login)
print(f"refactored {login_path}")

# 3. Refactor views/admin/update-user.php SELECT
view_update_path = BASE + r"\views\admin\update-user.php"
with open(view_update_path, 'r', encoding='utf-8', errors='ignore') as f:
    text = f.read()

text = replace_table_name(text)
# replace the unsafe SELECT line with a prepared statement
new_text = re.sub(
    r"\$user_id\s*=\s*\$_GET\['id'\];\s*\$row\s*=\s*\$dbconnect->query\(\"SELECT \* FROM users WHERE user_id = '[^']+'\"\);\s*\$data\s*=\s*\$row->fetch\(\);",
    r"$user_id = $_GET['id'] ?? '';\n  $stmt = $dbconnect->prepare(\"SELECT * FROM users WHERE user_id = ?\");\n  $stmt->execute([$user_id]);\n  $data = $stmt->fetch();",
    text
)
with open(view_update_path, 'w', encoding='utf-8') as f:
    f.write(new_text)
print(f"refactored SELECT in {view_update_path}")

# 4. Refactor root update-user.php SELECT
root_update_path = BASE + r"\update-user.php"
with open(root_update_path, 'r', encoding='utf-8', errors='ignore') as f:
    text = f.read()

text = replace_table_name(text)
new_text = re.sub(
    r"\$user_id\s*=\s*\$_GET\['id'\];\s*\$row\s*=\s*\$dbconnect->query\(\"SELECT \* FROM users WHERE user_id = '[^']+'\"\);\s*\$data\s*=\s*\$row->fetch\(\);",
    r"$user_id = $_GET['id'] ?? '';\n\t$stmt = $dbconnect->prepare(\"SELECT * FROM users WHERE user_id = ?\");\n\t$stmt->execute([$user_id]);\n\t$data = $stmt->fetch();",
    text
)
with open(root_update_path, 'w', encoding='utf-8') as f:
    f.write(new_text)
print(f"refactored SELECT in {root_update_path}")
