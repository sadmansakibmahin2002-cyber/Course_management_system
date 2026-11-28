<?php
declare(strict_types=1);
$config = require __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
session_set_cookie_params(['httponly' => true, 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'samesite' => 'Lax']);
session_start();
function reply(array $data, int $status = 200): never  {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
function db(): PDO  {
    static $connection = null;
    global $config;
    if ($connection instanceof PDO) return $connection;
    $dsn = 'mysql:host=' . $config['host'] . ';dbname=' . $config['name'] . ';charset=utf8mb4';
    $connection = new PDO($dsn, $config['user'], $config['pass'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $connection;
}
function input(): array  {
    $data = json_decode(file_get_contents('php://input') ?: '{}', true);
    if (!is_array($data)) reply(['error' => 'Request body must be valid JSON.'], 400);
    return $data;
}
function fail(string $message, int $status = 400): never  {
     reply(['error' => $message], $status);
}
function user(): ?array  {
     return $_SESSION['user'] ?? null;
}
function signed_in(): array  {
    $current = user();
    if (!$current) fail('Please sign in to continue.', 401);
    return $current;
}
function require_role(string $role): array  {
    $current = signed_in();
    if ($current['role'] !== $role) fail('You do not have access to this action.', 403);
    return $current;
}
function check_csrf(): void  {
    $provided = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    $expected = $_SESSION['csrf_token'] ?? '';
    if (!$expected || !$provided || !hash_equals($expected, $provided)) fail('Your session token expired. Refresh and try again.', 419);
}
function minute_of_day(string $time): int  {
    if (!preg_match('/^([01]\d|2[0-3]):([0-5]\d)$/', $time, $parts)) fail('Enter a valid start and end time.');
    return (int) $parts[1] * 60 + (int) $parts[2];
}
function days_overlap(string $left, string $right): bool  {
    return count(array_intersect(explode(',', $left), explode(',', $right))) > 0;
}
function times_overlap(string $aStart, string $aEnd, string $bStart, string $bEnd): bool  {
    return $aStart < $bEnd && $bStart < $aEnd;
}
function current_user_from_db(int $id): array  {
    $statement = db()->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
    $statement->execute([$id]);
    $record = $statement->fetch();
    if (!$record) fail('Account was not found.', 404);
    return $record;
}
function start_session_for(array $account): void  {
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => (int) $account['id'], 'name' => $account['name'], 'email' => $account['email'], 'role' => $account['role']];
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
function bootstrap_data(): never  {
    $pdo = db();
    $current = user();

    if ($current) {
        $accountQuery = $pdo->prepare(
            'SELECT id, name, email, role FROM users WHERE id = ?'
        );
        $accountQuery->execute([(int) $current['id']]);
        $account = $accountQuery->fetch();

        if ($account) {
            $current = [
                'id' => (int) $account['id'],
                'name' => $account['name'],
                'email' => $account['email'],
                'role' => $account['role'],
            ];
            $_SESSION['user'] = $current;
        } else {
            unset($_SESSION['user']);
            session_regenerate_id(true);
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $current = null;
        }
    }

    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    $courses = $pdo->query('SELECT id, code, title, description, credits FROM courses ORDER BY title')->fetchAll();
    $sql = 'SELECT s.id, s.course_id, s.teacher_id, s.term, s.meeting_days, '
    . 'TIME_FORMAT(s.start_time, "%H:%i") AS start_time, TIME_FORMAT(s.end_time, "%H:%i") AS end_time, '
    . 's.room, s.capacity, s.status, c.code, c.title, c.description, c.credits, u.name AS teacher_name, '
    . '(SELECT COUNT(*) FROM enrollments e WHERE e.section_id = s.id) AS enrolled_count ';
    if ($current && $current['role'] === 'student') {
        $sql .= ', EXISTS(SELECT 1 FROM enrollments mine WHERE mine.section_id = s.id AND mine.student_id = ' . (int) $current['id'] . ') AS is_enrolled ';
    }
     else  {
        $sql .= ', 0 AS is_enrolled ';
    }
    $sql .= 'FROM course_sections s JOIN courses c ON c.id = s.course_id JOIN users u ON u.id = s.teacher_id ORDER BY s.term DESC, c.title, s.start_time';
    $sections = $pdo->query($sql)->fetchAll();
    foreach ($sections as &$section) {
        foreach (['id','course_id','teacher_id','capacity','enrolled_count','credits'] as $key) $section[$key] = (int) $section[$key];
        $section['is_enrolled'] = (bool) $section['is_enrolled'];
        $section['is_mine'] = $current && $current['role'] === 'teacher' ? ((int) $current['id'] === $section['teacher_id']) : false;
        $section['days'] = $section['meeting_days'] === '' ? [] : explode(',', $section['meeting_days']);
        unset($section['meeting_days']);
    }
    unset($section);
    $enrollments = [];
    if ($current && $current['role'] === 'student') $enrollments = array_values(array_filter($sections, static fn(array $s): bool => $s['is_enrolled']));
    $adminUsers = [];
    $adminEnrollments = [];
    if ($current && $current['role'] === 'admin') {
        $adminUsers = db()->query('SELECT id, name, email, role, created_at FROM users ORDER BY role, name')->fetchAll();
        foreach ($adminUsers as &$adminUser) $adminUser['id'] = (int) $adminUser['id'];
        unset($adminUser);
        $adminEnrollments = db()->query(
        'SELECT e.id, e.student_id, e.section_id, e.enrolled_at, s.term, s.meeting_days, '
        . 'TIME_FORMAT(s.start_time, "%H:%i") AS start_time, TIME_FORMAT(s.end_time, "%H:%i") AS end_time, '
        . 'c.code, c.title, student.name AS student_name, student.email AS student_email, teacher.name AS teacher_name '
        . 'FROM enrollments e JOIN users student ON student.id = e.student_id '
        . 'JOIN course_sections s ON s.id = e.section_id JOIN courses c ON c.id = s.course_id '
        . 'JOIN users teacher ON teacher.id = s.teacher_id ORDER BY s.term DESC, c.title, student.name'
        )->fetchAll();
        foreach ($adminEnrollments as &$row) {
            foreach (['id','student_id','section_id'] as $key) $row[$key] = (int) $row[$key];
            $row['days'] = $row['meeting_days'] === '' ? [] : explode(',', $row['meeting_days']);
            unset($row['meeting_days']);
        }
        unset($row);
    }
    reply([
    'me' => $current,
    'csrf' => $_SESSION['csrf_token'],
    'courses' => $courses,
    'sections' => $sections,
    'enrollments' => $enrollments,
    'users' => $adminUsers,
    'admin_enrollments' => $adminEnrollments,
    ]);
}
try  {
    $action = $_GET['action'] ?? '';
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($method === 'GET' && $action === 'bootstrap') bootstrap_data();
    if ($method !== 'POST') fail('Unsupported request.', 405);
    $data = input();
    if (in_array($action, ['login', 'register'], true)) {
        if ($action === 'register') {
            $name = trim((string) ($data['name'] ?? ''));
            $email = strtolower(trim((string) ($data['email'] ?? '')));
            $password = (string) ($data['password'] ?? '');
            $role = (string) ($data['role'] ?? 'student');
            if (mb_strlen($name) < 2 || mb_strlen($name) > 120) fail('Enter your name (2 to 120 characters).');
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) fail('Enter a valid email address.');
            if (strlen($password) < 8) fail('Use a password with at least 8 characters.');
            if (!in_array($role, ['student','teacher'], true)) fail('Choose Student or Teacher for your account.');
            try  {
                $statement = db()->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
                $statement->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
            }
             catch (PDOException $exception) {
                if ($exception->getCode() === '23000') fail('An account already uses that email address.', 409);
                throw $exception;
            }
            start_session_for(current_user_from_db((int) db()->lastInsertId()));
            reply(['ok' => true]);
        }
        $email = strtolower(trim((string) ($data['email'] ?? '')));
        $statement = db()->prepare('SELECT id, name, email, role, password_hash FROM users WHERE email = ?');
        $statement->execute([$email]);
        $account = $statement->fetch();
        if (!$account || !password_verify((string) ($data['password'] ?? ''), $account['password_hash'])) {
            fail('Email or password is incorrect.', 401);
        }
        start_session_for($account);
        reply(['ok' => true]);
    }
    check_csrf();
    if ($action === 'logout') {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        reply(['ok' => true]);
    }
    if ($action === 'admin_user_save') {
        $actor = require_role('admin');
        $userId = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT) ?: 0;
        $name = trim((string) ($data['name'] ?? ''));
        $email = strtolower(trim((string) ($data['email'] ?? '')));
        $role = (string) ($data['role'] ?? '');
        $password = (string) ($data['password'] ?? '');
        if (mb_strlen($name) < 2 || mb_strlen($name) > 120) fail('Name must be 2 to 120 characters.');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) fail('Enter a valid email address.');
        if (!in_array($role, ['student','teacher','admin'], true)) fail('Choose a valid account role.');
        if ($userId && $userId === (int) $actor['id'] && $role !== 'admin') fail('You cannot remove your own admin access.');
        if ($password !== '' && strlen($password) < 8) fail('A new password must have at least 8 characters.');
        try  {
            if ($userId) {
                $find = db()->prepare('SELECT role FROM users WHERE id = ?');
                $find->execute([$userId]);
                $oldRole = $find->fetchColumn();
                if ($oldRole === 'teacher' && $role !== 'teacher'
                && (int) db()->query('SELECT COUNT(*) FROM course_sections WHERE teacher_id = ' . (int) $userId)->fetchColumn() > 0) {
                    fail('Reassign or delete this teacher sections before changing the account role.');
                }
                if (!$oldRole) fail('Account not found.', 404);
                if ($oldRole === 'admin' && $role !== 'admin'
                && (int) db()->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn() <= 1) {
                    fail('Keep at least one administrator account.');
                }
                if ($password !== '') {
                    $save = db()->prepare('UPDATE users SET name = ?, email = ?, role = ?, password_hash = ? WHERE id = ?');
                    $save->execute([$name, $email, $role, password_hash($password, PASSWORD_DEFAULT), $userId]);
                }
                 else  {
                    $save = db()->prepare('UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?');
                    $save->execute([$name, $email, $role, $userId]);
                }
            }
             else  {
                if (strlen($password) < 8) fail('A new account needs a password with at least 8 characters.');
                $save = db()->prepare('INSERT INTO users (name, email, role, password_hash) VALUES (?, ?, ?, ?)');
                $save->execute([$name, $email, $role, password_hash($password, PASSWORD_DEFAULT)]);
            }
        }
         catch (PDOException $exception) {
            if ($exception->getCode() === '23000') fail('That email address is already in use.', 409);
            throw $exception;
        }
        reply(['ok' => true]);
    }
    if ($action === 'admin_user_delete') {
        $actor = require_role('admin');
        $userId = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$userId) fail('Choose an account to remove.');
        if ((int) $userId === (int) $actor['id']) fail('You cannot delete your own admin account.');
        $find = db()->prepare('SELECT role FROM users WHERE id = ?');
        $find->execute([$userId]);
        $role = $find->fetchColumn();
        if (!$role) fail('Account not found.', 404);
        if ($role === 'admin' && (int) db()->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn() <= 1) {
            fail('Keep at least one administrator account.');
        }
        $delete = db()->prepare('DELETE FROM users WHERE id = ?');
        $delete->execute([$userId]);
        reply(['ok' => true]);
    }
    if ($action === 'admin_course_save') {
        $actor = require_role('admin');
        $courseId = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT) ?: 0;
        $code = strtoupper(trim((string) ($data['code'] ?? '')));
        $title = trim((string) ($data['title'] ?? ''));
        $description = trim((string) ($data['description'] ?? ''));
        $credits = filter_var($data['credits'] ?? null, FILTER_VALIDATE_INT);
        if (!preg_match('/^[A-Z0-9-]{2,16}$/', $code)) fail('Use 2 to 16 letters, numbers, or hyphens for the course code.');
        if (mb_strlen($title) < 3 || mb_strlen($title) > 140) fail('Enter a course title (3 to 140 characters).');
        if (mb_strlen($description) > 500) fail('Keep the description under 500 characters.');
        if ($credits === false || $credits < 1 || $credits > 12) fail('Course credits must be between 1 and 12.');
        try  {
            if ($courseId) {
                $save = db()->prepare('UPDATE courses SET code = ?, title = ?, description = ?, credits = ? WHERE id = ?');
                $save->execute([$code, $title, $description, $credits, $courseId]);
                if ($save->rowCount() === 0 && !db()->query('SELECT id FROM courses WHERE id = ' . (int) $courseId)->fetch()) fail('Course not found.', 404);
            }
             else  {
                $save = db()->prepare('INSERT INTO courses (code, title, description, credits, created_by) VALUES (?, ?, ?, ?, ?)');
                $save->execute([$code, $title, $description, $credits, $actor['id']]);
            }
        }
         catch (PDOException $exception) {
            if ($exception->getCode() === '23000') fail('That course code is already in the catalog.', 409);
            throw $exception;
        }
        reply(['ok' => true]);
    }
    if ($action === 'admin_course_delete') {
        require_role('admin');
        $courseId = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$courseId) fail('Choose a course to delete.');
        $delete = db()->prepare('DELETE FROM courses WHERE id = ?');
        $delete->execute([$courseId]);
        if ($delete->rowCount() === 0) fail('Course not found.', 404);
        reply(['ok' => true]);
    }
    if ($action === 'admin_section_save') {
        require_role('admin');
        $sectionId = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT) ?: 0;
        $courseId = filter_var($data['course_id'] ?? null, FILTER_VALIDATE_INT);
        $teacherId = filter_var($data['teacher_id'] ?? null, FILTER_VALIDATE_INT);
        $term = trim((string) ($data['term'] ?? ''));
        $days = $data['days'] ?? [];
        $startTime = (string) ($data['start_time'] ?? '');
        $endTime = (string) ($data['end_time'] ?? '');
        $room = trim((string) ($data['room'] ?? ''));
        $capacity = filter_var($data['capacity'] ?? null, FILTER_VALIDATE_INT);
        $status = (string) ($data['status'] ?? 'open');
        $allowedDays = ['Mon','Tue','Wed','Thu','Fri','Sat'];
        if (!$courseId || !$teacherId || !is_array($days) || count($days) < 1) fail('Choose a course, teacher, and at least one meeting day.');
        $days = array_values(array_unique(array_map('strval', $days)));
        if (count(array_diff($days, $allowedDays)) > 0) fail('Choose valid meeting days.');
        if (mb_strlen($term) < 2 || mb_strlen($term) > 40 || mb_strlen($room) > 80) fail('Check the term and room fields.');
        if ($capacity === false || $capacity < 1 || $capacity > 300) fail('Seat capacity must be between 1 and 300.');
        if (!in_array($status, ['open','closed'], true)) fail('Choose Open or Closed.');
        minute_of_day($startTime);
        minute_of_day($endTime);
        if ($endTime <= $startTime) fail('The end time must be after the start time.');
        $pdo = db();
        $course = $pdo->prepare('SELECT id FROM courses WHERE id = ?');
        $course->execute([$courseId]);
        if (!$course->fetch()) fail('Course not found.', 404);
        $teacher = $pdo->prepare("SELECT id FROM users WHERE id = ? AND role = 'teacher'");
        $teacher->execute([$teacherId]);
        if (!$teacher->fetch()) fail('Choose a teacher account.', 400);
        $enrolled = 0;
        if ($sectionId) {
            $count = $pdo->prepare('SELECT COUNT(*) FROM enrollments WHERE section_id = ?');
            $count->execute([$sectionId]);
            $enrolled = (int) $count->fetchColumn();
            if (!$pdo->query('SELECT id FROM course_sections WHERE id = ' . (int) $sectionId)->fetch()) fail('Section not found.', 404);
            if ($capacity < $enrolled) fail('Capacity cannot be lower than the current enrollment count.');
        }
        $meetingDays = implode(',', array_values(array_intersect($allowedDays, $days)));
        $teacherSections = $pdo->prepare(
        'SELECT meeting_days, TIME_FORMAT(start_time, "%H:%i") AS start_time, TIME_FORMAT(end_time, "%H:%i") AS end_time '
        . 'FROM course_sections WHERE teacher_id = ? AND term = ? AND id <> ?'
        );
        $teacherSections->execute([$teacherId, $term, $sectionId]);
        foreach ($teacherSections->fetchAll() as $other) {
            if (days_overlap($meetingDays, $other['meeting_days'])
            && times_overlap($startTime, $endTime, $other['start_time'], $other['end_time'])) {
                fail('This teacher already has a class at that time in this term.', 409);
            }
        }
        if ($sectionId) {
            $studentSections = $pdo->prepare(
            'SELECT x.meeting_days, TIME_FORMAT(x.start_time, "%H:%i") AS start_time, '
            . 'TIME_FORMAT(x.end_time, "%H:%i") AS end_time FROM enrollments current_e '
            . 'JOIN enrollments other_e ON other_e.student_id = current_e.student_id '
            . 'JOIN course_sections x ON x.id = other_e.section_id '
            . 'WHERE current_e.section_id = ? AND x.id <> ? AND x.term = ?'
            );
            $studentSections->execute([$sectionId, $sectionId, $term]);
            foreach ($studentSections->fetchAll() as $other) {
                if (days_overlap($meetingDays, $other['meeting_days'])
                && times_overlap($startTime, $endTime, $other['start_time'], $other['end_time'])) {
                    fail('The new time conflicts with a class taken by an enrolled student.', 409);
                }
            }
            $duplicates = $pdo->prepare(
            'SELECT 1 FROM enrollments current_e JOIN enrollments other_e ON other_e.student_id = current_e.student_id '
            . 'JOIN course_sections x ON x.id = other_e.section_id '
            . 'WHERE current_e.section_id = ? AND x.id <> ? AND x.course_id = ? AND x.term = ? LIMIT 1'
            );
            $duplicates->execute([$sectionId, $sectionId, $courseId, $term]);
            if ($duplicates->fetch()) fail('An enrolled student already has another section of this course in this term.', 409);
        }
        if ($sectionId) {
            $save = $pdo->prepare(
            'UPDATE course_sections SET course_id = ?, teacher_id = ?, term = ?, meeting_days = ?, start_time = ?, '
            . 'end_time = ?, room = ?, capacity = ?, status = ? WHERE id = ?'
            );
            $save->execute([$courseId, $teacherId, $term, $meetingDays, $startTime, $endTime, $room, $capacity, $status, $sectionId]);
        }
         else  {
            $save = $pdo->prepare(
            'INSERT INTO course_sections (course_id, teacher_id, term, meeting_days, start_time, end_time, room, capacity, status) '
            . 'VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $save->execute([$courseId, $teacherId, $term, $meetingDays, $startTime, $endTime, $room, $capacity, $status]);
        }
        reply(['ok' => true]);
    }
    if ($action === 'admin_section_delete') {
        require_role('admin');
        $sectionId = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$sectionId) fail('Choose a section to delete.');
        $delete = db()->prepare('DELETE FROM course_sections WHERE id = ?');
        $delete->execute([$sectionId]);
        if ($delete->rowCount() === 0) fail('Section not found.', 404);
        reply(['ok' => true]);
    }
    if ($action === 'admin_enroll') {
        require_role('admin');
        $studentId = filter_var($data['student_id'] ?? null, FILTER_VALIDATE_INT);
        $sectionId = filter_var($data['section_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$studentId || !$sectionId) fail('Choose a student and a section.');
        $pdo = db();
        $pdo->beginTransaction();
        try  {
            $lockStudent = $pdo->prepare("SELECT role FROM users WHERE id = ? FOR UPDATE");
            $lockStudent->execute([$studentId]);
            if ($lockStudent->fetchColumn() !== 'student') {
                $pdo->rollBack();
                fail('Choose a student account.', 400);
            }
            $getSection = $pdo->prepare(
            'SELECT s.id, s.course_id, s.term, s.meeting_days, TIME_FORMAT(s.start_time, "%H:%i") AS start_time, '
            . 'TIME_FORMAT(s.end_time, "%H:%i") AS end_time, s.capacity, s.status, c.title '
            . 'FROM course_sections s JOIN courses c ON c.id = s.course_id WHERE s.id = ? FOR UPDATE'
            );
            $getSection->execute([$sectionId]);
            $section = $getSection->fetch();
            if (!$section || $section['status'] !== 'open') {
                $pdo->rollBack();
                fail('Choose an open section.', 409);
            }
            $duplicate = $pdo->prepare(
            'SELECT 1 FROM enrollments e JOIN course_sections x ON x.id = e.section_id '
            . 'WHERE e.student_id = ? AND x.course_id = ? AND x.term = ? LIMIT 1'
            );
            $duplicate->execute([$studentId, $section['course_id'], $section['term']]);
            if ($duplicate->fetch()) {
                $pdo->rollBack();
                fail('This student already has the course in this term.', 409);
            }
            $count = $pdo->prepare('SELECT COUNT(*) FROM enrollments WHERE section_id = ?');
            $count->execute([$sectionId]);
            if ((int) $count->fetchColumn() >= (int) $section['capacity']) {
                $pdo->rollBack();
                fail('This section has reached its seat limit.', 409);
            }
            $schedule = $pdo->prepare(
            'SELECT x.meeting_days, TIME_FORMAT(x.start_time, "%H:%i") AS start_time, '
            . 'TIME_FORMAT(x.end_time, "%H:%i") AS end_time, c.title FROM enrollments e '
            . 'JOIN course_sections x ON x.id = e.section_id JOIN courses c ON c.id = x.course_id '
            . 'WHERE e.student_id = ? AND x.term = ?'
            );
            $schedule->execute([$studentId, $section['term']]);
            foreach ($schedule->fetchAll() as $other) {
                if (days_overlap($section['meeting_days'], $other['meeting_days'])
                && times_overlap($section['start_time'], $section['end_time'], $other['start_time'], $other['end_time'])) {
                    $pdo->rollBack();
                    fail('The section overlaps with ' . $other['title'] . ' on this student schedule.', 409);
                }
            }
            $insert = $pdo->prepare('INSERT INTO enrollments (student_id, section_id) VALUES (?, ?)');
            $insert->execute([$studentId, $sectionId]);
            $pdo->commit();
        }
         catch (Throwable $exception) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $exception;
        }
        reply(['ok' => true]);
    }
    if ($action === 'admin_enrollment_delete') {
        require_role('admin');
        $enrollmentId = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$enrollmentId) fail('Choose an enrollment to remove.');
        $delete = db()->prepare('DELETE FROM enrollments WHERE id = ?');
        $delete->execute([$enrollmentId]);
        if ($delete->rowCount() === 0) fail('Enrollment not found.', 404);
        reply(['ok' => true]);
    }
    if ($action === 'create_course') {
        $teacher = require_role('teacher');
        $code = strtoupper(trim((string) ($data['code'] ?? '')));
        $title = trim((string) ($data['title'] ?? ''));
        $description = trim((string) ($data['description'] ?? ''));
        $credits = filter_var($data['credits'] ?? null, FILTER_VALIDATE_INT);
        if (!preg_match('/^[A-Z0-9-]{2,16}$/', $code)) fail('Use 2 to 16 letters, numbers, or hyphens for the course code.');
        if (mb_strlen($title) < 3 || mb_strlen($title) > 140) fail('Enter a course title (3 to 140 characters).');
        if (mb_strlen($description) > 500) fail('Keep the description under 500 characters.');
        if ($credits === false || $credits < 1 || $credits > 12) fail('Course credits must be between 1 and 12.');
        try  {
            $statement = db()->prepare('INSERT INTO courses (code, title, description, credits, created_by) VALUES (?, ?, ?, ?, ?)');
            $statement->execute([$code, $title, $description, $credits, $teacher['id']]);
        }
         catch (PDOException $exception) {
            if ($exception->getCode() === '23000') fail('That course code is already in the catalog.', 409);
            throw $exception;
        }
        reply(['ok' => true]);
    }
    if ($action === 'create_section') {
        $teacher = require_role('teacher');
        $courseId = filter_var($data['course_id'] ?? null, FILTER_VALIDATE_INT);
        $term = trim((string) ($data['term'] ?? ''));
        $days = $data['days'] ?? [];
        $startTime = (string) ($data['start_time'] ?? '');
        $endTime = (string) ($data['end_time'] ?? '');
        $room = trim((string) ($data['room'] ?? ''));
        $capacity = filter_var($data['capacity'] ?? null, FILTER_VALIDATE_INT);
        $allowedDays = ['Mon','Tue','Wed','Thu','Fri','Sat'];
        if (!$courseId || !is_array($days) || count($days) < 1) fail('Choose a course and at least one meeting day.');
        $days = array_values(array_unique(array_map('strval', $days)));
        if (count(array_diff($days, $allowedDays)) > 0) fail('Choose valid meeting days.');
        if (mb_strlen($term) < 2 || mb_strlen($term) > 40) fail('Enter a term, such as Spring 2027.');
        if (mb_strlen($room) > 80) fail('Keep the room name under 80 characters.');
        if ($capacity === false || $capacity < 1 || $capacity > 300) fail('Class capacity must be between 1 and 300.');
        minute_of_day($startTime);
        minute_of_day($endTime);
        if ($endTime <= $startTime) fail('The end time must be after the start time.');
        $pdo = db();
        $course = $pdo->prepare('SELECT id FROM courses WHERE id = ?');
        $course->execute([$courseId]);
        if (!$course->fetch()) fail('That course is no longer available.', 404);
        $existing = $pdo->prepare(
        'SELECT meeting_days, TIME_FORMAT(start_time, "%H:%i") AS start_time, '
        . 'TIME_FORMAT(end_time, "%H:%i") AS end_time FROM course_sections WHERE teacher_id = ? AND term = ?'
        );
        $existing->execute([$teacher['id'], $term]);
        foreach ($existing->fetchAll() as $section) {
            if (days_overlap(implode(',', $days), $section['meeting_days'])
            && times_overlap($startTime, $endTime, $section['start_time'], $section['end_time'])) {
                fail('This class overlaps with another section you teach in that term.', 409);
            }
        }
        $orderedDays = implode(',', array_values(array_intersect($allowedDays, $days)));
        $statement = $pdo->prepare(
        'INSERT INTO course_sections (course_id, teacher_id, term, meeting_days, start_time, end_time, room, capacity) '
        . 'VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $statement->execute([$courseId, $teacher['id'], $term, $orderedDays, $startTime, $endTime, $room, $capacity]);
        reply(['ok' => true]);
    }
    if ($action === 'enroll') {
        $student = require_role('student');
        $sectionId = filter_var($data['section_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$sectionId) fail('Choose a class section.');
        $pdo = db();
        $pdo->beginTransaction();
        try  {
            // Lock the student row so simultaneous selections cannot bypass schedule checks.
            $lock = $pdo->prepare('SELECT id FROM users WHERE id = ? FOR UPDATE');
            $lock->execute([$student['id']]);
            $statement = $pdo->prepare(
            'SELECT s.id, s.course_id, s.term, s.meeting_days, TIME_FORMAT(s.start_time, "%H:%i") AS start_time, '
            . 'TIME_FORMAT(s.end_time, "%H:%i") AS end_time, s.capacity, s.status, c.title '
            . 'FROM course_sections s JOIN courses c ON c.id = s.course_id WHERE s.id = ? FOR UPDATE'
            );
            $statement->execute([$sectionId]);
            $section = $statement->fetch();
            if (!$section || $section['status'] !== 'open') {
                $pdo->rollBack();
                fail('This class is not open for enrollment.', 409);
            }
            $already = $pdo->prepare(
            'SELECT 1 FROM enrollments e JOIN course_sections s ON s.id = e.section_id '
            . 'WHERE e.student_id = ? AND s.course_id = ? AND s.term = ? LIMIT 1'
            );
            $already->execute([$student['id'], $section['course_id'], $section['term']]);
            if ($already->fetch()) {
                $pdo->rollBack();
                fail('You are already enrolled in this course.', 409);
            }
            $count = $pdo->prepare('SELECT COUNT(*) FROM enrollments WHERE section_id = ?');
            $count->execute([$sectionId]);
            if ((int) $count->fetchColumn() >= (int) $section['capacity']) {
                $pdo->rollBack();
                fail('This class has reached its seat limit.', 409);
            }
            $schedule = $pdo->prepare(
            'SELECT s.term, s.meeting_days, TIME_FORMAT(s.start_time, "%H:%i") AS start_time, '
            . 'TIME_FORMAT(s.end_time, "%H:%i") AS end_time, c.title FROM enrollments e '
            . 'JOIN course_sections s ON s.id = e.section_id JOIN courses c ON c.id = s.course_id '
            . 'WHERE e.student_id = ?'
            );
            $schedule->execute([$student['id']]);
            foreach ($schedule->fetchAll() as $other) {
                if ($section['term'] === $other['term'] && days_overlap($section['meeting_days'], $other['meeting_days'])
                && times_overlap($section['start_time'], $section['end_time'], $other['start_time'], $other['end_time'])) {
                    $pdo->rollBack();
                    fail('This class overlaps with ' . $other['title'] . ' on your schedule.', 409);
                }
            }
            $insert = $pdo->prepare('INSERT INTO enrollments (student_id, section_id) VALUES (?, ?)');
            $insert->execute([$student['id'], $sectionId]);
            $pdo->commit();
        }
         catch (Throwable $exception) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $exception;
        }
        reply(['ok' => true]);
    }
    if ($action === 'cancel') {
        $student = require_role('student');
        $sectionId = filter_var($data['section_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$sectionId) fail('Choose a class to drop.');
        $statement = db()->prepare('DELETE FROM enrollments WHERE student_id = ? AND section_id = ?');
        $statement->execute([$student['id'], $sectionId]);
        if ($statement->rowCount() === 0) fail('That enrollment was not found.', 404);
        reply(['ok' => true]);
    }
    fail('Unknown action.', 404);
}
catch (Throwable $exception) {
    error_log('[Course Management System] ' . $exception->getMessage());
    reply(['error' => 'Something went wrong. Check the database connection and try again.'], 500);
}
