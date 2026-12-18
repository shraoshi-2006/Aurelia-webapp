<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/config/db.php';

/**
 * Format Indian rupee numbers concisely with grouping (e.g. 1,40,000).
 */
function aurelia_format_inr(float $amount, int $decimals = 0): string
{
    $negative = $amount < 0;
    $abs = abs($amount);
    $fixed = number_format($abs, $decimals, '.', '');
    [$intPart, $decPart] = array_pad(explode('.', $fixed), 2, '');

    $len = strlen($intPart);
    if ($len > 3) {
        $last3 = substr($intPart, -3);
        $rest = substr($intPart, 0, $len - 3);
        $restFormatted = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
        $grouped = $restFormatted . ',' . $last3;
    } else {
        $grouped = $intPart;
    }

    $result = ($negative ? '-₹' : '₹') . $grouped;
    if ($decimals > 0 && $decPart !== '') {
        $result .= '.' . $decPart;
    }
    return $result;
}

/**
 * Convert whole rupees to Indian English legal wording.
 */
function aurelia_inr_words(float $amount): string
{
    $num = (int) round(max(0, $amount));
    if ($num === 0) {
        return 'Rupees Zero Only';
    }

    $ones = [
        '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
        'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen',
        'Seventeen', 'Eighteen', 'Nineteen',
    ];
    $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

    $twoDigits = static function (int $n) use ($ones, $tens): string {
        if ($n < 20) {
            return $ones[$n];
        }
        $t = intdiv($n, 10);
        $o = $n % 10;
        return $tens[$t] . ($o > 0 ? '-' . $ones[$o] : '');
    };

    $parts = [];
    $crore = intdiv($num, 10000000);
    $num %= 10000000;
    $lakh = intdiv($num, 100000);
    $num %= 100000;
    $thousand = intdiv($num, 1000);
    $num %= 1000;
    $hundred = intdiv($num, 100);
    $rest = $num % 100;

    if ($crore > 0) {
        $parts[] = ($crore >= 100 ? aurelia_inr_words_chunk($crore, $twoDigits) : $twoDigits($crore)) . ' Crore';
    }
    if ($lakh > 0) {
        $parts[] = $twoDigits($lakh) . ' Lakh';
    }
    if ($thousand > 0) {
        $parts[] = $twoDigits($thousand) . ' Thousand';
    }
    if ($hundred > 0) {
        $parts[] = $ones[$hundred] . ' Hundred';
    }
    if ($rest > 0) {
        $parts[] = $twoDigits($rest);
    }

    return 'Rupees ' . implode(' ', $parts) . ' Only';
}

function aurelia_inr_words_chunk(int $n, callable $twoDigits): string
{
    $h = intdiv($n, 100);
    $r = $n % 100;
    $out = $h > 0 ? $twoDigits($h) . ' Hundred' : '';
    if ($r > 0) {
        $out .= ($out !== '' ? ' ' : '') . $twoDigits($r);
    }
    return $out;
}

/**
 * Normalize department string to Manage Salary filter keys.
 */
function aurelia_payroll_dept_key(string $department): string
{
    $lower = strtolower(trim($department));
    if (strpos($lower, 'exec') !== false || strpos($lower, 'manage') !== false) {
        return 'exec';
    }
    if (strpos($lower, 'culinary') !== false || strpos($lower, 'kitchen') !== false) {
        return 'culinary';
    }
    if (strpos($lower, 'f&b') !== false || strpos($lower, 'food') !== false || strpos($lower, 'dining') !== false) {
        return 'fnb';
    }
    if (strpos($lower, 'housekeep') !== false) {
        return 'hk';
    }
    return 'front';
}

function aurelia_payroll_default_avatar(string $empName, string $empCode = ''): string
{
    $lower = strtolower(trim($empName));
    if (strpos($lower, 'shraoshi') !== false || strpos($lower, 'priya') !== false || strpos($lower, 'tanvi') !== false || strpos($lower, 'ananya') !== false) {
        return '../assets/img/avatar-female.png';
    }
    if (strtoupper($empCode) === 'EMP-2026-01') {
        return '../assets/img/avatar-female.png';
    }
    return '../assets/img/avatar-male.png';
}

function aurelia_read_payroll_payload(): array
{
    $payload = $_POST;
    if ($payload === []) {
        $rawBody = file_get_contents('php://input');
        if (is_string($rawBody) && trim($rawBody) !== '') {
            $decoded = json_decode($rawBody, true);
            if (is_array($decoded)) {
                $payload = $decoded;
            }
        }
    }
    return $payload;
}

function aurelia_normalize_grade_bucket(string $gradeCode): string
{
    $upper = strtoupper(trim($gradeCode));
    if ($upper === 'GRD-MGT-C') {
        return 'GRD-SUP-C';
    }
    return $upper;
}

function aurelia_payroll_table_columns(PDO $pdo, string $table): array
{
    $stmt = $pdo->query("SHOW COLUMNS FROM `{$table}`");
    $cols = [];
    foreach ($stmt->fetchAll() as $col) {
        $field = strtolower(trim((string) ($col['Field'] ?? '')));
        if ($field !== '') {
            $cols[$field] = true;
        }
    }
    return $cols;
}

function aurelia_default_grade_meta(string $code): ?array
{
    $map = [
        'GRD-EXEC-A' => ['Grade A - Executive Leadership', 'General Manager, Operations Director', 95000.0, 140000.0, 40.0, 25000.0],
        'GRD-MGT-B'  => ['Grade B - Department Heads', 'Executive Chef, Front Desk Mgr, F&B Mgr', 65000.0, 85000.0, 40.0, 18000.0],
        'GRD-SUP-C'  => ['Grade C - Supervisors & Duty Managers', 'Sous Chefs, Floor Captains, Duty In-charge', 45000.0, 60000.0, 35.0, 12000.0],
        'GRD-OPS-D'  => ['Grade D - Senior Operations', 'Head Sommeliers, Line Chefs, Senior Reception', 32000.0, 42000.0, 35.0, 9500.0],
        'GRD-SVC-E'  => ['Grade E - Guest Service Associates', 'Front Desk Associates, Waiters & Stewards', 24000.0, 30000.0, 30.0, 6000.0],
        'GRD-ENT-F'  => ['Grade F - Entry & Apprentices', 'Kitchen Helpers, Housekeeping Attendants', 18000.0, 22000.0, 30.0, 4500.0],
    ];
    return $map[strtoupper(trim($code))] ?? null;
}

function aurelia_format_grade_row(array $row, int $staffCount = 0): array
{
    $id = (int) ($row['id'] ?? 0);
    if (array_key_exists('grade_code', $row)) {
        $gradeCode = (string) ($row['grade_code'] ?? '');
        $title = (string) ($row['title'] ?? '');
        $scope = (string) ($row['scope'] ?? '');
        $minBasic = round((float) ($row['min_basic'] ?? 0), 2);
        $maxBasic = round((float) ($row['max_basic'] ?? 0), 2);
        $hraPct = round((float) ($row['hra_pct'] ?? 30), 2);
        $special = round((float) ($row['special_allowance'] ?? 0), 2);
    } else {
        $rawGradeName = trim((string) ($row['grade_name'] ?? ''));
        if (strpos($rawGradeName, '|') !== false) {
            [$codePart, $titlePart] = explode('|', $rawGradeName, 2);
            $gradeCode = strtoupper(trim($codePart));
            $title = trim($titlePart);
        } else {
            $gradeCode = 'GRD-' . str_pad((string) max(1, $id), 2, '0', STR_PAD_LEFT);
            $title = $rawGradeName;
        }
        $meta = aurelia_default_grade_meta($gradeCode);
        if ($title === '' && $meta !== null) {
            $title = $meta[0];
        }
        $scope = $meta !== null ? $meta[1] : 'Hospitality Operations';
        $minBasic = round((float) ($row['base_salary'] ?? ($meta[2] ?? 0)), 2);
        $dedVal = round((float) ($row['deductions'] ?? 0), 2);
        $maxBasic = ($dedVal >= $minBasic && $dedVal > 0)
            ? $dedVal
            : round((float) ($meta[3] ?? round($minBasic * 1.35, 2)), 2);
        $hraPct = $meta !== null ? (float) $meta[4] : 30.0;
        $special = round((float) ($row['allowances'] ?? ($meta[5] ?? 0)), 2);
    }

    $hraAmt = round($minBasic * ($hraPct / 100), 2);
    $grossMin = $minBasic + $hraAmt + $special;
    $grossMax = $maxBasic + $hraAmt + $special;

    return [
        'id' => $id,
        'grade_code' => $gradeCode,
        'title' => $title,
        'scope' => $scope,
        'min_basic' => $minBasic,
        'max_basic' => $maxBasic,
        'hra_pct' => $hraPct,
        'hra_amt' => $hraAmt,
        'special_allowance' => $special,
        'gross_min' => $grossMin,
        'gross_max' => $grossMax,
        'staff_count' => $staffCount,
    ];
}

function aurelia_format_salary_row(array $row): array
{
    $basic = round((float) ($row['basic_pay'] ?? 0), 2);
    $hra = round((float) ($row['hra_allowance'] ?? 0), 2);
    $special = round((float) ($row['special_allowance'] ?? 0), 2);
    $allowances = round($hra + $special, 2);
    $deductions = round((float) ($row['deductions'] ?? 0), 2);
    $gross = round($basic + $allowances, 2);
    $net = round(max(0.0, $gross - $deductions), 2);
    $bankName = trim((string) ($row['bank_name'] ?? 'HDFC Bank')) ?: 'HDFC Bank';
    $acctMask = trim((string) ($row['account_mask'] ?? '••••0000')) ?: '••••0000';
    $shortBank = preg_replace('/\s+Bank$/i', '', $bankName) . ' ' . $acctMask;

    return [
        'id' => (int) ($row['id'] ?? 0),
        'emp_code' => (string) ($row['emp_code'] ?? ''),
        'emp_name' => (string) ($row['emp_name'] ?? ''),
        'role' => (string) ($row['role'] ?? ''),
        'department' => (string) ($row['department'] ?? 'Front Office'),
        'dept_key' => (string) ($row['dept_key'] ?? aurelia_payroll_dept_key((string) ($row['department'] ?? ''))),
        'avatar' => (string) ($row['avatar'] ?? aurelia_payroll_default_avatar((string) ($row['emp_name'] ?? ''), (string) ($row['emp_code'] ?? ''))),
        'grade_code' => (string) ($row['grade_code'] ?? 'GRD-SUP-C'),
        'basic_pay' => $basic,
        'hra_allowance' => $hra,
        'special_allowance' => $special,
        'allowances' => $allowances,
        'deductions' => $deductions,
        'gross_pay' => $gross,
        'net_pay' => $net,
        'amount_words' => aurelia_inr_words($net),
        'bank_name' => $bankName,
        'account_mask' => $acctMask,
        'bank_display' => $bankName . ' ' . $acctMask,
        'bank_short' => $shortBank,
        'ifsc_code' => (string) ($row['ifsc_code'] ?? 'HDFC0000240'),
        'uan_no' => (string) ($row['uan_no'] ?? ''),
        'cycle_month' => (string) ($row['cycle_month'] ?? 'October 2026'),
        'batch_ref' => (string) ($row['batch_ref'] ?? ''),
        'disburse_status' => strtolower(trim((string) ($row['disburse_status'] ?? 'pending'))),
        'transfer_date' => (string) ($row['transfer_date'] ?? 'Queued'),
        'days_worked' => (int) ($row['days_worked'] ?? 31),
        'total_days' => (int) ($row['total_days'] ?? 31),
        'updated_at' => (string) ($row['updated_at'] ?? ''),
    ];
}

/**
 * Ensure salary_grades and employee_salaries tables exist with baseline seed data on first creation.
 */
function aurelia_ensure_payroll_schema(PDO $pdo): void
{
    $gradesExists = (bool) $pdo->query("SHOW TABLES LIKE 'salary_grades'")->fetchColumn();
    if (!$gradesExists) {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS salary_grades (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                grade_code VARCHAR(32) NOT NULL,
                title VARCHAR(150) NOT NULL,
                scope VARCHAR(255) NULL DEFAULT '',
                min_basic DECIMAL(12,2) NOT NULL DEFAULT 0.00,
                max_basic DECIMAL(12,2) NOT NULL DEFAULT 0.00,
                hra_pct DECIMAL(5,2) NOT NULL DEFAULT 30.00,
                special_allowance DECIMAL(12,2) NOT NULL DEFAULT 0.00,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                UNIQUE KEY uq_grade_code (grade_code)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }

    $gradesCount = (int) $pdo->query('SELECT COUNT(*) FROM salary_grades')->fetchColumn();
    if ($gradesCount === 0) {
        $gradeCols = aurelia_payroll_table_columns($pdo, 'salary_grades');
        $defaultGrades = [
            ['GRD-EXEC-A', 'Grade A - Executive Leadership', 'General Manager, Operations Director', 95000, 140000, 40, 25000],
            ['GRD-MGT-B', 'Grade B - Department Heads', 'Executive Chef, Front Desk Mgr, F&B Mgr', 65000, 85000, 40, 18000],
            ['GRD-SUP-C', 'Grade C - Supervisors & Duty Managers', 'Sous Chefs, Floor Captains, Duty In-charge', 45000, 60000, 35, 12000],
            ['GRD-OPS-D', 'Grade D - Senior Operations', 'Head Sommeliers, Line Chefs, Senior Reception', 32000, 42000, 35, 9500],
            ['GRD-SVC-E', 'Grade E - Guest Service Associates', 'Front Desk Associates, Waiters & Stewards', 24000, 30000, 30, 6000],
            ['GRD-ENT-F', 'Grade F - Entry & Apprentices', 'Kitchen Helpers, Housekeeping Attendants', 18000, 22000, 30, 4500],
        ];
        if (isset($gradeCols['grade_code'], $gradeCols['title'], $gradeCols['min_basic'])) {
            $gStmt = $pdo->prepare('
                INSERT IGNORE INTO salary_grades (grade_code, title, scope, min_basic, max_basic, hra_pct, special_allowance)
                VALUES (:code, :title, :scope, :min_basic, :max_basic, :hra_pct, :special)
            ');
            foreach ($defaultGrades as [$code, $title, $scope, $minB, $maxB, $hraP, $spec]) {
                $gStmt->execute([
                    ':code' => $code,
                    ':title' => $title,
                    ':scope' => $scope,
                    ':min_basic' => $minB,
                    ':max_basic' => $maxB,
                    ':hra_pct' => $hraP,
                    ':special' => $spec,
                ]);
            }
        } else {
            $gStmt = $pdo->prepare('
                INSERT IGNORE INTO salary_grades (grade_name, base_salary, allowances, deductions)
                VALUES (:grade_name, :base_salary, :allowances, :deductions)
            ');
            foreach ($defaultGrades as [$code, $title, , $minB, $maxB, , $spec]) {
                $gStmt->execute([
                    ':grade_name' => substr($code . ' | ' . $title, 0, 100),
                    ':base_salary' => $minB,
                    ':allowances' => $spec,
                    ':deductions' => $maxB,
                ]);
            }
        }
    }

    $salExists = (bool) $pdo->query("SHOW TABLES LIKE 'employee_salaries'")->fetchColumn();
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS employee_salaries (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            emp_code VARCHAR(32) NOT NULL,
            emp_name VARCHAR(150) NOT NULL,
            role VARCHAR(120) NULL DEFAULT '',
            department VARCHAR(120) NULL DEFAULT 'Front Office',
            dept_key VARCHAR(32) NOT NULL DEFAULT 'front',
            avatar VARCHAR(150) NULL DEFAULT '../assets/img/avatar-male.png',
            grade_code VARCHAR(32) NOT NULL DEFAULT 'GRD-SUP-C',
            basic_pay DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            hra_allowance DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            special_allowance DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            deductions DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            gross_pay DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            net_pay DECIMAL(12,2) NOT NULL DEFAULT 0.00,
            bank_name VARCHAR(80) NULL DEFAULT 'HDFC Bank',
            account_mask VARCHAR(32) NULL DEFAULT '••••0000',
            ifsc_code VARCHAR(32) NULL DEFAULT 'HDFC0000240',
            uan_no VARCHAR(32) NULL DEFAULT '100900000000',
            cycle_month VARCHAR(40) NOT NULL DEFAULT 'October 2026',
            batch_ref VARCHAR(32) NOT NULL DEFAULT '',
            disburse_status VARCHAR(30) NOT NULL DEFAULT 'pending',
            transfer_date VARCHAR(40) NULL DEFAULT 'Queued',
            days_worked INT UNSIGNED NOT NULL DEFAULT 31,
            total_days INT UNSIGNED NOT NULL DEFAULT 31,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uq_salary_emp_code (emp_code)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    if (!$salExists) {
        $defaultSalaries = [
            ['EMP-2026-01', 'Ananya Sen', 'Front Desk Supervisor', 'Front Office', 'front', '../assets/img/avatar-female.png', 'GRD-MGT-C', 48000, 0, 1000, 5760, 49000, 43240, 'HDFC Bank', '••••8814', 'HDFC0000240', '100928419283', 'October 2026', 'PAY-2610-01', 'disbursed', '01 Nov 2026', 31, 31],
            ['EMP-2026-02', 'Rohan Mehta', 'Senior Concierge', 'Front Office', 'front', '../assets/img/avatar-male.png', 'GRD-OPS-D', 38000, 0, 1500, 4560, 39500, 34940, 'HDFC Bank', '••••4812', 'HDFC0000240', '100912487192', 'October 2026', 'PAY-2610-02', 'pending', 'Queued', 31, 31],
        ];
        $sStmt = $pdo->prepare('
            INSERT IGNORE INTO employee_salaries (
                emp_code, emp_name, role, department, dept_key, avatar, grade_code,
                basic_pay, hra_allowance, special_allowance, deductions, gross_pay, net_pay,
                bank_name, account_mask, ifsc_code, uan_no, cycle_month, batch_ref,
                disburse_status, transfer_date, days_worked, total_days
            ) VALUES (
                :emp_code, :emp_name, :role, :department, :dept_key, :avatar, :grade_code,
                :basic_pay, :hra_allowance, :special_allowance, :deductions, :gross_pay, :net_pay,
                :bank_name, :account_mask, :ifsc_code, :uan_no, :cycle_month, :batch_ref,
                :disburse_status, :transfer_date, :days_worked, :total_days
            )
        ');
        foreach ($defaultSalaries as $row) {
            $sStmt->execute([
                ':emp_code' => $row[0],
                ':emp_name' => $row[1],
                ':role' => $row[2],
                ':department' => $row[3],
                ':dept_key' => $row[4],
                ':avatar' => $row[5],
                ':grade_code' => $row[6],
                ':basic_pay' => $row[7],
                ':hra_allowance' => $row[8],
                ':special_allowance' => $row[9],
                ':deductions' => $row[10],
                ':gross_pay' => $row[11],
                ':net_pay' => $row[12],
                ':bank_name' => $row[13],
                ':account_mask' => $row[14],
                ':ifsc_code' => $row[15],
                ':uan_no' => $row[16],
                ':cycle_month' => $row[17],
                ':batch_ref' => $row[18],
                ':disburse_status' => $row[19],
                ':transfer_date' => $row[20],
                ':days_worked' => $row[21],
                ':total_days' => $row[22],
            ]);
        }
    }

    // One-time safe sync: replace Shraoshi Basak / Piyush Barua in employee_salaries
    try {
        $pdo->exec("UPDATE employee_salaries SET emp_name = 'Ananya Sen' WHERE UPPER(emp_code) = 'EMP-2026-01' AND LOWER(TRIM(emp_name)) = 'shraoshi basak'");
        $pdo->exec("UPDATE employee_salaries SET emp_name = 'Rohan Mehta' WHERE UPPER(emp_code) = 'EMP-2026-02' AND LOWER(TRIM(emp_name)) = 'piyush barua'");
    } catch (Throwable $e) {
        // Non-fatal
    }
}

/**
 * Sync staff rows from hr.php into employee_salaries when missing.
 */
function aurelia_sync_staff_into_payroll(PDO $pdo): void
{
    if (!(bool) $pdo->query("SHOW TABLES LIKE 'staff'")->fetchColumn()) {
        return;
    }

    $staffRows = $pdo->query('SELECT id, emp_code, name, role, department FROM staff ORDER BY id ASC')->fetchAll();
    if ($staffRows === []) {
        return;
    }

    $existingCount = (int) $pdo->query('SELECT COUNT(*) FROM employee_salaries')->fetchColumn();
    $seq = $existingCount;

    $ins = $pdo->prepare('
        INSERT IGNORE INTO employee_salaries (
            emp_code, emp_name, role, department, dept_key, avatar, grade_code,
            basic_pay, hra_allowance, special_allowance, deductions, gross_pay, net_pay,
            bank_name, account_mask, ifsc_code, uan_no, cycle_month, batch_ref,
            disburse_status, transfer_date, days_worked, total_days
        ) VALUES (
            :emp_code, :emp_name, :role, :department, :dept_key, :avatar, :grade_code,
            25000, 7500, 2500, 3000, 35000, 32000,
            "HDFC Bank", :mask, "HDFC0000240", :uan, "October 2026", :batch_ref,
            "pending", "Queued", 31, 31
        )
    ');

    foreach ($staffRows as $sr) {
        $code = strtoupper(trim((string) ($sr['emp_code'] ?? '')));
        $name = trim((string) ($sr['name'] ?? ''));
        $dept = trim((string) ($sr['department'] ?? 'Front Office')) ?: 'Front Office';
        if ($code === '' || $name === '') {
            continue;
        }
        $seq++;
        $batchNum = str_pad((string) $seq, 2, '0', STR_PAD_LEFT);
        $last4 = str_pad((string) ((1000 + ($seq * 137)) % 9000 + 1000), 4, '0', STR_PAD_LEFT);

        $ins->execute([
            ':emp_code' => $code,
            ':emp_name' => $name,
            ':role' => trim((string) ($sr['role'] ?? 'Hotel Staff')),
            ':department' => $dept,
            ':dept_key' => aurelia_payroll_dept_key($dept),
            ':avatar' => aurelia_payroll_default_avatar($name, $code),
            ':grade_code' => 'GRD-SVC-E',
            ':mask' => '••••' . $last4,
            ':uan' => '1009' . str_pad((string) (20000000 + $seq * 913), 8, '0', STR_PAD_LEFT),
            ':batch_ref' => 'PAY-2610-' . $batchNum,
        ]);
    }
}

function aurelia_fetch_all_salaries(PDO $pdo): array
{
    $stmt = $pdo->query('SELECT * FROM employee_salaries ORDER BY id ASC');
    return array_map('aurelia_format_salary_row', $stmt->fetchAll());
}

function aurelia_fetch_all_grades(PDO $pdo, array $salaries): array
{
    $headcounts = [];
    foreach ($salaries as $sal) {
        $bucket = aurelia_normalize_grade_bucket((string) ($sal['grade_code'] ?? ''));
        if ($bucket !== '') {
            $headcounts[$bucket] = ($headcounts[$bucket] ?? 0) + 1;
        }
    }

    $stmt = $pdo->query('SELECT * FROM salary_grades ORDER BY id ASC');
    $rows = $stmt->fetchAll();

    return array_map(static function (array $row) use ($headcounts): array {
        $formatted = aurelia_format_grade_row($row, 0);
        $code = strtoupper(trim((string) ($formatted['grade_code'] ?? '')));
        $formatted['staff_count'] = (int) ($headcounts[$code] ?? 0);
        return $formatted;
    }, $rows);
}

function aurelia_build_payroll_bundle(PDO $pdo, string $mode = 'all'): array
{
    $salaries = aurelia_fetch_all_salaries($pdo);
    $grades = aurelia_fetch_all_grades($pdo, $salaries);

    // 1. Grade summary
    $highestMax = 0.0;
    $highestTitle = 'Executive Leadership';
    $entryGross = 0.0;
    foreach ($grades as $idx => $g) {
        if ((float) $g['max_basic'] >= $highestMax) {
            $highestMax = (float) $g['max_basic'];
            $highestTitle = preg_replace('/^Grade\s+[A-Z0-9]+\s*-\s*/i', '', (string) $g['title']) ?: (string) $g['title'];
        }
        if ($idx === count($grades) - 1 || strpos(strtoupper($g['grade_code']), 'ENT') !== false) {
            $entryGross = (float) $g['min_basic'] + (float) $g['special_allowance'];
            if ($entryGross <= 0) {
                $entryGross = (float) $g['min_basic'];
            }
        }
    }
    if ($grades !== []) {
        $lastGrade = $grades[count($grades) - 1];
        if ((float) $lastGrade['min_basic'] > 0) {
            $entryGross = (float) $lastGrade['gross_min'];
        }
    }

    $totalStaff = count($salaries);
    $assignedCount = 0;
    $totalGross = 0.0;
    $totalDeductions = 0.0;
    $totalNet = 0.0;
    $deptCounts = ['all' => $totalStaff, 'exec' => 0, 'culinary' => 0, 'front' => 0, 'fnb' => 0, 'hk' => 0];

    $disbursedTotal = 0.0;
    $disbursedCount = 0;
    $pendingTotal = 0.0;
    $pendingCount = 0;

    foreach ($salaries as $sal) {
        if ($sal['grade_code'] !== '') {
            $assignedCount++;
        }
        $totalGross += (float) $sal['gross_pay'];
        $totalDeductions += (float) $sal['deductions'];
        $totalNet += (float) $sal['net_pay'];

        $dk = $sal['dept_key'] ?? 'front';
        if (isset($deptCounts[$dk])) {
            $deptCounts[$dk]++;
        }

        if ($sal['disburse_status'] === 'disbursed') {
            $disbursedTotal += (float) $sal['net_pay'];
            $disbursedCount++;
        } else {
            $pendingTotal += (float) $sal['net_pay'];
            $pendingCount++;
        }
    }

    $gradeSummary = [
        'total_grades' => count($grades),
        'highest_max_basic' => round($highestMax, 2),
        'highest_label' => $highestTitle,
        'entry_gross' => round($entryGross, 2),
        'assigned_count' => $assignedCount,
        'total_staff' => $totalStaff,
        'assigned_pct' => $totalStaff > 0 ? round(($assignedCount / $totalStaff) * 100) : 0,
    ];

    $manageSummary = [
        'total_gross' => round($totalGross, 2),
        'staff_count' => $totalStaff,
        'total_deductions' => round($totalDeductions, 2),
        'total_net' => round($totalNet, 2),
        'dept_counts' => $deptCounts,
    ];

    $disburseSummary = [
        'cycle_month' => 'October 2026',
        'batch_ref' => '#DISB-2610',
        'total_net' => round($totalNet, 2),
        'disbursed_total' => round($disbursedTotal, 2),
        'disbursed_count' => $disbursedCount,
        'pending_total' => round($pendingTotal, 2),
        'pending_count' => $pendingCount,
        'staff_count' => $totalStaff,
    ];

    $payslipSummary = [
        'slips_generated' => $totalStaff,
        'total_staff' => $totalStaff,
        'dispatched_count' => $disbursedCount,
        'cycle_month' => 'October 2026',
    ];

    $primaryData = $salaries;
    if ($mode === 'grade') {
        $primaryData = $grades;
    }

    return [
        'success' => true,
        'mode' => $mode,
        'data' => $primaryData,
        'grades' => $grades,
        'grade_summary' => $gradeSummary,
        'salaries' => $salaries,
        'manage_summary' => $manageSummary,
        'disburse_summary' => $disburseSummary,
        'payslip_summary' => $payslipSummary,
    ];
}

try {
    $pdo = aurelia_get_db();
    aurelia_require_auth($pdo);
    aurelia_ensure_payroll_schema($pdo);
    aurelia_sync_staff_into_payroll($pdo);

    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

    if ($method === 'GET') {
        $mode = strtolower(trim((string) ($_GET['mode'] ?? 'all')));
        aurelia_json_response(200, aurelia_build_payroll_bundle($pdo, $mode));
    }

    if ($method !== 'POST') {
        aurelia_json_response(405, [
            'success' => false,
            'message' => 'Method not allowed.',
        ]);
    }

    $input = aurelia_read_payroll_payload();
    $action = strtolower(trim((string) ($input['action'] ?? '')));

    // 1. SALARY GRADE: Create or Edit Compensation Band
    if (in_array($action, ['add_grade', 'create_grade', 'edit_grade', 'update_grade'], true)) {
        $dbId = (int) ($input['id'] ?? 0);
        $code = strtoupper(trim((string) ($input['grade_code'] ?? ($input['code'] ?? ''))));
        $title = trim((string) ($input['title'] ?? ''));
        $scope = trim((string) ($input['scope'] ?? 'Hospitality Operations'));
        $minBasic = max(0.0, round((float) ($input['min_basic'] ?? ($input['minBasic'] ?? 0)), 2));
        $maxBasic = max($minBasic, round((float) ($input['max_basic'] ?? ($input['maxBasic'] ?? $minBasic)), 2));
        $hraPct = max(0.0, min(100.0, round((float) ($input['hra_pct'] ?? 35), 2)));
        $special = max(0.0, round((float) ($input['special_allowance'] ?? 10000), 2));

        if ($code === '' || $title === '' || $maxBasic <= 0) {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'Grade code, band title, and positive basic salary range are required.',
            ]);
        }

        $gradeCols = aurelia_payroll_table_columns($pdo, 'salary_grades');
        $hasFullCols = isset($gradeCols['grade_code'], $gradeCols['title'], $gradeCols['min_basic']);
        $packedGradeName = substr($code . ' | ' . $title, 0, 100);

        if ($dbId > 0 || in_array($action, ['edit_grade', 'update_grade'], true)) {
            if ($dbId > 0) {
                $findStmt = $pdo->prepare('SELECT id FROM salary_grades WHERE id = :id LIMIT 1');
                $findStmt->execute([':id' => $dbId]);
            } elseif ($hasFullCols) {
                $findStmt = $pdo->prepare('SELECT id FROM salary_grades WHERE grade_code = :code LIMIT 1');
                $findStmt->execute([':code' => $code]);
            } else {
                $findStmt = $pdo->prepare("SELECT id FROM salary_grades WHERE UPPER(grade_name) = UPPER(:gn) OR UPPER(grade_name) LIKE CONCAT(UPPER(:code), ' | %') LIMIT 1");
                $findStmt->execute([':gn' => $packedGradeName, ':code' => $code]);
            }
            $existingId = (int) $findStmt->fetchColumn();
            if ($existingId <= 0) {
                aurelia_json_response(404, ['success' => false, 'message' => 'Salary grade not found.']);
            }

            if ($hasFullCols) {
                $updStmt = $pdo->prepare('
                    UPDATE salary_grades
                    SET grade_code = :code,
                        title = :title,
                        scope = :scope,
                        min_basic = :min_basic,
                        max_basic = :max_basic,
                        hra_pct = :hra_pct,
                        special_allowance = :special
                    WHERE id = :id
                ');
                $updStmt->execute([
                    ':code' => $code,
                    ':title' => $title,
                    ':scope' => $scope,
                    ':min_basic' => $minBasic,
                    ':max_basic' => $maxBasic,
                    ':hra_pct' => $hraPct,
                    ':special' => $special,
                    ':id' => $existingId,
                ]);
            } else {
                $updStmt = $pdo->prepare('
                    UPDATE salary_grades
                    SET grade_name = :grade_name,
                        base_salary = :base_salary,
                        allowances = :allowances,
                        deductions = :deductions
                    WHERE id = :id
                ');
                $updStmt->execute([
                    ':grade_name' => $packedGradeName,
                    ':base_salary' => $minBasic,
                    ':allowances' => $special,
                    ':deductions' => $maxBasic,
                    ':id' => $existingId,
                ]);
            }

            $bundle = aurelia_build_payroll_bundle($pdo, 'grade');
            $bundle['message'] = "Salary grade {$code} updated in MySQL.";
            aurelia_json_response(200, $bundle);
        }

        if ($hasFullCols) {
            $dupStmt = $pdo->prepare('SELECT id FROM salary_grades WHERE UPPER(grade_code) = UPPER(:code) LIMIT 1');
            $dupStmt->execute([':code' => $code]);
        } else {
            $dupStmt = $pdo->prepare("SELECT id FROM salary_grades WHERE UPPER(grade_name) = UPPER(:gn) OR UPPER(grade_name) LIKE CONCAT(UPPER(:code), ' | %') LIMIT 1");
            $dupStmt->execute([':gn' => $packedGradeName, ':code' => $code]);
        }
        if ((int) $dupStmt->fetchColumn() > 0) {
            aurelia_json_response(409, [
                'success' => false,
                'message' => 'A salary grade with that code already exists.',
            ]);
        }

        if ($hasFullCols) {
            $insStmt = $pdo->prepare('
                INSERT INTO salary_grades (grade_code, title, scope, min_basic, max_basic, hra_pct, special_allowance)
                VALUES (:code, :title, :scope, :min_basic, :max_basic, :hra_pct, :special)
            ');
            $insStmt->execute([
                ':code' => $code,
                ':title' => $title,
                ':scope' => $scope,
                ':min_basic' => $minBasic,
                ':max_basic' => $maxBasic,
                ':hra_pct' => $hraPct,
                ':special' => $special,
            ]);
        } else {
            $insStmt = $pdo->prepare('
                INSERT INTO salary_grades (grade_name, base_salary, allowances, deductions)
                VALUES (:grade_name, :base_salary, :allowances, :deductions)
            ');
            $insStmt->execute([
                ':grade_name' => $packedGradeName,
                ':base_salary' => $minBasic,
                ':allowances' => $special,
                ':deductions' => $maxBasic,
            ]);
        }

        $bundle = aurelia_build_payroll_bundle($pdo, 'grade');
        $bundle['message'] = "Salary grade {$code} created in MySQL.";
        aurelia_json_response(201, $bundle);
    }

    // 2. MANAGE SALARY: Configure Employee Salary Structure
    if (in_array($action, ['configure_salary', 'update_salary'], true)) {
        $empCode = strtoupper(trim((string) ($input['emp_code'] ?? ($input['empCode'] ?? ''))));
        $basic = max(0.0, round((float) ($input['basic_pay'] ?? ($input['basicPay'] ?? 0)), 2));
        $hra = max(0.0, round((float) ($input['hra_allowance'] ?? ($input['hraAllowance'] ?? 0)), 2));
        $special = max(0.0, round((float) ($input['special_allowance'] ?? ($input['specialAllowance'] ?? 0)), 2));
        $deductions = max(0.0, round((float) ($input['deductions'] ?? 0), 2));
        $gradeCode = strtoupper(trim((string) ($input['grade_code'] ?? ($input['gradeCode'] ?? ''))));

        if ($empCode === '') {
            aurelia_json_response(422, [
                'success' => false,
                'message' => 'Employee code is required to configure salary.',
            ]);
        }

        $gross = round($basic + $hra + $special, 2);
        $net = round(max(0.0, $gross - $deductions), 2);

        $findStmt = $pdo->prepare('SELECT * FROM employee_salaries WHERE emp_code = :code LIMIT 1');
        $findStmt->execute([':code' => $empCode]);
        $existing = $findStmt->fetch();

        if (!$existing) {
            aurelia_json_response(404, [
                'success' => false,
                'message' => 'Employee payroll record not found.',
            ]);
        }

        if ($gradeCode === '') {
            $gradeCode = (string) $existing['grade_code'];
        }

        $updStmt = $pdo->prepare('
            UPDATE employee_salaries
            SET grade_code = :grade_code,
                basic_pay = :basic_pay,
                hra_allowance = :hra_allowance,
                special_allowance = :special_allowance,
                deductions = :deductions,
                gross_pay = :gross_pay,
                net_pay = :net_pay
            WHERE id = :id
        ');
        $updStmt->execute([
            ':grade_code' => $gradeCode,
            ':basic_pay' => $basic,
            ':hra_allowance' => $hra,
            ':special_allowance' => $special,
            ':deductions' => $deductions,
            ':gross_pay' => $gross,
            ':net_pay' => $net,
            ':id' => (int) $existing['id'],
        ]);

        $bundle = aurelia_build_payroll_bundle($pdo, 'manage');
        $bundle['message'] = "Salary configuration saved in MySQL for {$existing['emp_name']}.";
        aurelia_json_response(200, $bundle);
    }

    // 3. DISBURSE SALARY UPDATE: Authorize Batch or Single Employee Payout
    if (in_array($action, ['disburse_batch', 'authorize_single', 'mark_paid'], true)) {
        $todayStr = date('d M Y');
        $empCode = strtoupper(trim((string) ($input['emp_code'] ?? ($input['empCode'] ?? ''))));
        $dbId = (int) ($input['id'] ?? 0);

        if ($action === 'authorize_single' && ($empCode !== '' || $dbId > 0)) {
            if ($dbId > 0) {
                $stmt = $pdo->prepare('UPDATE employee_salaries SET disburse_status = "disbursed", transfer_date = :tdate WHERE id = :id');
                $stmt->execute([':tdate' => $todayStr, ':id' => $dbId]);
            } else {
                $stmt = $pdo->prepare('UPDATE employee_salaries SET disburse_status = "disbursed", transfer_date = :tdate WHERE emp_code = :code');
                $stmt->execute([':tdate' => $todayStr, ':code' => $empCode]);
            }
            if ($stmt->rowCount() === 0) {
                aurelia_json_response(404, ['success' => false, 'message' => 'Payroll disbursement record not found.']);
            }
            $msg = 'Employee salary disbursement authorized in MySQL!';
        } else {
            $stmt = $pdo->prepare('UPDATE employee_salaries SET disburse_status = "disbursed", transfer_date = :tdate WHERE LOWER(disburse_status) <> "disbursed"');
            $stmt->execute([':tdate' => $todayStr]);
            $msg = 'Batch payout authorized! All pending NEFT salaries saved as Disbursed in MySQL.';
        }

        $bundle = aurelia_build_payroll_bundle($pdo, 'disburse');
        $bundle['message'] = $msg;
        aurelia_json_response(200, $bundle);
    }

    if ($action === 'delete_grade') {
        $idList = aurelia_parse_int_id_list($input['db_ids'] ?? ($input['ids'] ?? ''), (int) ($input['id'] ?? 0));
        if (empty($idList)) {
            aurelia_json_response(422, ['success' => false, 'message' => 'Valid salary grade ID required.']);
        }
        $deleted = aurelia_delete_by_int_ids($pdo, 'salary_grades', $idList);
        if ($deleted === 0) {
            aurelia_json_response(404, ['success' => false, 'message' => 'Salary grade not found.']);
        }
        $bundle = aurelia_build_payroll_bundle($pdo, 'grade');
        $bundle['message'] = 'Salary grade deleted.';
        $bundle['deleted'] = $deleted;
        aurelia_json_response(200, $bundle);
    }

    aurelia_json_response(400, [
        'success' => false,
        'message' => 'Unsupported action.',
    ]);
} catch (PDOException $e) {
    if ((string) $e->getCode() === '23000') {
        aurelia_json_response(409, [
            'success' => false,
            'message' => 'Duplicate salary grade or employee record already exists.',
        ]);
    }
    aurelia_json_response(500, [
        'success' => false,
        'message' => 'Database error while processing payroll request.',
    ]);
} catch (Throwable $e) {
    aurelia_json_response(500, [
        'success' => false,
        'message' => 'Unexpected server error while processing payroll request.',
    ]);
}
