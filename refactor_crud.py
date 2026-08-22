#!/usr/bin/env python3
"""Refactor legacy CRUD PHP handlers to prepared statements."""
import re, os, glob

BASE = r"c:\xampp\htdocs\PreludeModule4\PreludeModule4"

# Handlers to refactor (view files excluded)
targets = []
for d in [BASE, os.path.join(BASE, "system")]:
    for f in glob.glob(os.path.join(d, "*.php")):
        name = os.path.basename(f)
        if name in {"add-user.php", "index.php", "conn.php"}:
            continue
        if os.path.dirname(f) == BASE and name not in {"delete-user.php"}:
            continue
        if name in {"tcpdf_include.php", "pod_download.php", "add-user2.php"}:
            continue
        targets.append(f)

def extract_vars(text):
    """Return ordered list of (varname, superglobal, key) assignments."""
    vars = []
    seen = set()
    for line in text.splitlines():
        m = re.search(r"\$(\w+)\s*=\s*\$(_(?:POST|GET))\s*\[\s*['\"](\w+)['\"]\s*\]", line)
        if m:
            vn, sg, key = m.groups()
            if vn not in seen:
                seen.add(vn)
                vars.append((vn, sg, key))
    return vars

def extract_sql(text):
    """Extract the SQL string."""
    # exec style: $row = ("SQL"); ... $dbconnect->exec($row);
    m = re.search(r'\$\w+\s*=\s*\(\s*"((?:INSERT|UPDATE|DELETE)\s+.*?)"\s*\)\s*;', text, re.I | re.S)
    if m:
        return m.group(1)
    # query style: $row = $dbconnect->query("SQL");
    m = re.search(r'\$dbconnect->query\s*\(\s*"((?:INSERT|UPDATE|DELETE)\s+.*?)"\s*\)\s*;', text, re.I | re.S)
    if m:
        return m.group(1)
    return None

def extract_redirect(text):
    m = re.search(r'header\s*\(\s*["\']location:\s*([^"\']+)["\']\s*\)\s*;', text, re.I)
    return m.group(1).strip() if m else None

def prepare_sql(sql):
    # fix common syntax typo: comma before WHERE
    sql = re.sub(r',\s*WHERE\b', ' WHERE', sql, flags=re.I)
    # ordered variable names from the SQL string
    vars_order = re.findall(r'\$(\w+)', sql)
    # replace variables with ? placeholders
    prepared = re.sub(r'\$(\w+)', '?', sql)
    # remove single quotes around ? placeholders, e.g. '?' -> ?
    prepared = re.sub(r"'\?'", '?', prepared)
    return prepared, vars_order

def refactor(path):
    with open(path, 'r', encoding='utf-8', errors='ignore') as f:
        text = f.read()

    # already refactored?
    if 'prepare(' in text or 'execute(' in text:
        return None

    vars = extract_vars(text)
    sql = extract_sql(text)
    redirect = extract_redirect(text)
    if not sql or not redirect or not vars:
        return None

    has_session = bool(re.search(r'session_start\s*\(\s*\)', text, re.I))
    prepared, real_vars = prepare_sql(sql)

    # Reorder variable assignments to match SQL binding order
    var_map = {vn: (sg, key) for vn, sg, key in vars}
    assignments = []
    for vn in real_vars:
        if vn in var_map:
            sg, key = var_map[vn]
            assignments.append(f"${vn} = ${sg}['{key}'] ?? '';")
        else:
            assignments.append(f"${vn} = $_POST['{vn}'] ?? '';")

    include_line = 'include "../config/conn.php";'
    session_line = "session_start();\n" if has_session else ""
    exec_list = ', '.join(f"${v}" for v in real_vars)

    new = f"""<?php
{session_line}{include_line}

{'\n'.join(assignments)}

try {{
    $dbconnect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $dbconnect->prepare("{prepared}");
    $stmt->execute([{exec_list}]);
    header("location:{redirect}");
    exit;
}} catch (PDOException $e) {{
    echo "Error: " . $e->getMessage();
}}

$dbconnect = null;
?>"""
    return new

for path in targets:
    new = refactor(path)
    if new is None:
        print(f"SKIP {path}")
        continue
    with open(path, 'w', encoding='utf-8') as f:
        f.write(new)
    print(f"REFACTORED {path}")
