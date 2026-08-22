#!/usr/bin/env python3
"""Replace raw id-based SELECT queries in update views with prepared statements."""
import re, glob, os

BASE = r"c:\xampp\htdocs\PreludeModule4\PreludeModule4"

files = []
for root, _, _ in os.walk(os.path.join(BASE, "views")):
    files.extend(glob.glob(os.path.join(root, "update_*.php")))
# also include non-prefixed user update views
files.extend([os.path.join(BASE, "update-user.php"), os.path.join(BASE, "views", "admin", "update-user.php")])

pattern = re.compile(
    r"(\$(\w+)\s*=\s*\$_GET\['id'\]\s*;\s*)"
    r"\$(\w+)\s*=\s*\$dbconnect->query\s*\(\s*\"SELECT \* FROM (\w+) WHERE (\w+)='([^']+)'\"\s*\)\s*;\s*"
    r"\$data\s*=\s*\$\w+->fetch\(\)\s*;",
    re.I | re.S
)

def repl(m):
    id_var = m.group(2)
    table = m.group(4)
    col = m.group(5)
    return f"""${id_var} = $_GET['id'] ?? '';
  $stmt = $dbconnect->prepare('SELECT * FROM {table} WHERE {col} = ?');
  $stmt->execute([${id_var}]);
  $data = $stmt->fetch();"""

for path in files:
    with open(path, 'r', encoding='utf-8', errors='ignore') as f:
        text = f.read()
    new, count = pattern.subn(repl, text)
    if count:
        with open(path, 'w', encoding='utf-8') as f:
            f.write(new)
        print(f"fixed {path}")
