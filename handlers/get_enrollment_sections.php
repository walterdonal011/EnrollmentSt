<?php
session_start();
require_once '../db/connection.php';

// Enable error reporting but do not display to client (to keep JSON clean)
error_reporting(E_ALL);
ini_set('display_errors', 0);

header('Content-Type: application/json');

// Debug: Log session data
error_log("Session data: " . print_r($_SESSION, true));

// Check if user is logged in and is a student
if (!isset($_SESSION['admission_logged_in']) || !isset($_SESSION['is_student']) || $_SESSION['is_student'] !== true) {
    http_response_code(401);
    echo json_encode([
        'status' => 'error', 
        'message' => 'Unauthorized access',
        'debug' => [
            'admission_logged_in' => isset($_SESSION['admission_logged_in']) ? $_SESSION['admission_logged_in'] : 'not set',
            'is_student' => isset($_SESSION['is_student']) ? $_SESSION['is_student'] : 'not set',
            'admission_user_id' => isset($_SESSION['admission_user_id']) ? $_SESSION['admission_user_id'] : 'not set'
        ]
    ]);
    exit;
}

/**
 * Returns the curriculum table name for a given course, year level and semester.
 * Only whitelisted names are returned to avoid SQL injection via table names.
 */
function resolveCurriculumTableName(string $course, $yearLevel, $semester): ?string {
    $course = strtoupper(trim($course));
    $yearLevel = (string) intval($yearLevel);
    $semester = (string) intval($semester);

    // Currently only BSIT curriculum tables are provided in the database dump
    $validTables = [
        'BSIT' => [
            '1' => [ '1' => 'bsit_1y_1s_subjects', '2' => 'bsit_1y_2s_subjects' ],
            '2' => [ '1' => 'bsit_2y_1s_subjects', '2' => 'bsit_2y_2s_subjects' ],
            '3' => [ '1' => 'bsit_3y_1s_subjects', '2' => 'bsit_3y_2s_subjects' ],
            '4' => [ '1' => 'bsit_4y_1s_subjects', '2' => 'bsit_4y_2s_subjects' ],
        ],
        // Placeholder for BSCS (tables referenced elsewhere; add when present)
        'BSCS' => [
            '1' => [ '1' => 'bscs_1y_1s_subjects', '2' => 'bscs_1y_2s_subjects' ],
            '2' => [ '1' => 'bscs_2y_1s_subjects', '2' => 'bscs_2y_2s_subjects' ],
            '3' => [ '1' => 'bscs_3y_1s_subjects', '2' => 'bscs_3y_2s_subjects' ],
            '4' => [ '1' => 'bscs_4y_1s_subjects', '2' => 'bscs_4y_2s_subjects' ],
        ],
    ];

    return $validTables[$course][$yearLevel][$semester] ?? null;
}

/**
 * Fetches curriculum subjects from the appropriate curriculum table.
 */
function fetchCurriculumSubjects(mysqli $conn, string $tableName): array {
    $subjects = [];
    // Column names are consistent across curriculum tables
    $sql = "SELECT subject_code, subject_description, units FROM `{$tableName}`";
    if ($result = $conn->query($sql)) {
        while ($row = $result->fetch_assoc()) {
            $subjects[] = [
                'subject_code' => $row['subject_code'],
                'subject_description' => $row['subject_description'],
                'units' => (float) $row['units'],
            ];
        }
        $result->free();
    }
    return $subjects;
}

/**
 * Ensures that all curriculum subjects are present in enrollment_subjects for a section.
 * Inserts missing subjects with placeholder schedule values and appends them to $targetSubjects.
 */
function ensureSectionSubjectsFromCurriculum(
    mysqli $conn,
    int $sectionId,
    string $course,
    $yearLevel,
    $semester,
    string $scheduleType,
    array &$targetSubjects,
    array &$seenSubjectKeys
): void {
    $tableName = resolveCurriculumTableName($course, $yearLevel, $semester);
    if ($tableName === null) {
        return; // No mapped curriculum table; nothing to backfill
    }

    $curriculumSubjects = fetchCurriculumSubjects($conn, $tableName);
    if (empty($curriculumSubjects)) {
        return; // No curriculum entries found
    }

    // Build a fast lookup of existing subject codes in the section
    $existingCodes = [];
    foreach ($targetSubjects as $subjectRow) {
        if (isset($subjectRow['subject_code'])) {
            $existingCodes[strtoupper($subjectRow['subject_code'])] = true;
        }
    }

    // Convert time helpers
    $toMinutes = function (string $t): int {
        // Expect formats like 7:00AM, 12:30PM
        $matches = [];
        if (!preg_match('/^(\d{1,2}):(\d{2})(AM|PM)$/i', trim($t), $matches)) {
            return 0;
        }
        $h = (int) $matches[1];
        $m = (int) $matches[2];
        $ampm = strtoupper($matches[3]);
        if ($h === 12) { $h = 0; }
        $total = $h * 60 + $m;
        if ($ampm === 'PM') { $total += 12 * 60; }
        return $total;
    };
    $toString = function (int $minutes): string {
        $minutes = ($minutes % (24*60) + (24*60)) % (24*60);
        $ampm = $minutes >= 12*60 ? 'PM' : 'AM';
        $h24 = intdiv($minutes, 60);
        $m = $minutes % 60;
        $h = $h24 % 12;
        if ($h === 0) { $h = 12; }
        return sprintf('%d:%02d%s', $h, $m, $ampm);
    };

    // Determine schedule windows by schedule type
    $scheduleType = ucfirst(strtolower($scheduleType));
    $windows = [
        'Morning' => [ 'start' => $toMinutes('7:00AM'),  'end' => $toMinutes('12:00PM') ],
        'Afternoon' => [ 'start' => $toMinutes('1:00PM'), 'end' => $toMinutes('6:30PM') ],
        'Evening' => [ 'start' => $toMinutes('6:00PM'),  'end' => $toMinutes('10:00PM') ],
    ];
    $window = $windows[$scheduleType] ?? $windows['Morning'];

    // Build existing occupied intervals per day group and track which need rescheduling
    $occupied = [ 'MWF' => [], 'TTh' => [], 'S' => [] ];
    $needsReschedule = [];
    foreach ($targetSubjects as $idx => $s) {
        $daysVal = isset($s['days']) ? trim((string) $s['days']) : '';
        $startVal = isset($s['start_time']) ? trim((string) $s['start_time']) : '';
        $endVal = isset($s['end_time']) ? trim((string) $s['end_time']) : '';
        $dg = in_array($daysVal, ['MWF','TTh','S']) ? $daysVal : null;
        $startOk = $startVal !== '' && strcasecmp($startVal, 'TBA') !== 0;
        $endOk = $endVal !== '' && strcasecmp($endVal, 'TBA') !== 0;
        if ($dg && $startOk && $endOk) {
            $st = $toMinutes($startVal);
            $et = $toMinutes($endVal);
            // If outside the window, mark for reschedule
            if ($st < $window['start'] || $et > $window['end']) {
                $needsReschedule[] = [ 'index' => $idx, 'code' => $s['subject_code'] ?? '', 'units' => (float) ($s['units'] ?? 3.0) ];
            } else {
                $occupied[$dg][] = [ $st, $et ];
            }
        } else {
            // Missing or TBA values
            $needsReschedule[] = [ 'index' => $idx, 'code' => $s['subject_code'] ?? '', 'units' => (float) ($s['units'] ?? 3.0) ];
        }
    }
    $fits = function(array $intervals, int $start, int $end) use ($window): bool {
        if ($start < $window['start'] || $end > $window['end']) { return false; }
        foreach ($intervals as $iv) {
            if ($start < $iv[1] && $end > $iv[0]) { return false; }
        }
        return true;
    };
    $placeSlot = function(string $dg, int $duration) use (&$occupied, $window, $fits): ?array {
        // Try every 30 minutes
        for ($t = $window['start']; $t + $duration <= $window['end']; $t += 30) {
            $end = $t + $duration;
            if ($fits($occupied[$dg], $t, $end)) {
                $occupied[$dg][] = [ $t, $end ];
                return [$t, $end];
            }
        }
        return null;
    };

    // Prepare one insert statement and reuse it
    $insertSql = "INSERT INTO enrollment_subjects (section_id, subject_code, subject_description, units, type, days, start_time, end_time, room, instructor, is_enrollable) VALUES (?, ?, ?, ?, 'Lec', ?, ?, ?, 'TBA', 'TBA', 1)";
    $insertStmt = $conn->prepare($insertSql);
    if ($insertStmt === false) {
        // If prepare fails, do not block response; just log
        error_log('Failed to prepare insert for missing subjects: ' . $conn->error);
        return;
    }
    // Prepare update for existing subjects with TBA/out-of-window
    $updateSql = "UPDATE enrollment_subjects SET days = ?, start_time = ?, end_time = ? WHERE section_id = ? AND subject_code = ?";
    $updateStmt = $conn->prepare($updateSql);
    if ($updateStmt === false) {
        error_log('Failed to prepare update for rescheduling: ' . $conn->error);
    }

    // Alternate across MWF, TTh, and Saturday (S)
    $dayGroups = ['MWF','TTh','S'];
    $nextGroupIdx = 0;
    foreach ($curriculumSubjects as $curriculum) {
        $codeUpper = strtoupper($curriculum['subject_code']);
        if (!isset($existingCodes[$codeUpper])) {
            // Determine slot: prefer alternating day groups
            $unitsFloat = (float) $curriculum['units'];
            $duration = 60; // use 60-minute blocks for compact scheduling

            $assigned = null;
            for ($attempt = 0; $attempt < 3 && $assigned === null; $attempt++) {
                $dg = $dayGroups[($nextGroupIdx + $attempt) % count($dayGroups)];
                $dur = ($dg === 'TTh' || $dg === 'S') ? 90 : 60;
                $slot = $placeSlot($dg, $dur);
                if ($slot !== null) {
                    [$startMin, $endMin] = $slot;
                    $assigned = [ $dg, $startMin, $endMin ];
                    $nextGroupIdx = ($nextGroupIdx + 1) % count($dayGroups); // alternate next
                }
            }

            // If we still cannot assign, fall back to MWF sequentially
            if ($assigned === null) {
                $slot = $placeSlot('MWF', 60);
                if ($slot !== null) {
                    [$startMin, $endMin] = $slot;
                    $assigned = [ 'MWF', $startMin, $endMin ];
                }
            }

            // Final: ensure we always set concrete values
            $days = 'MWF';
            $startStr = 'TBA';
            $endStr = 'TBA';
            if ($assigned === null) {
                // Sequential from window start for MWF then TTh
                foreach (['MWF','TTh','S'] as $dg) {
                    $startMin = $window['start'];
                    $dur = ($dg === 'TTh' || $dg === 'S') ? 90 : 60;
                    while ($startMin + $dur <= $window['end']) {
                        if ($fits($occupied[$dg], $startMin, $startMin + $dur)) {
                            $occupied[$dg][] = [$startMin, $startMin + $dur];
                            $assigned = [ $dg, $startMin, $startMin + $dur ];
                            break;
                        }
                        $startMin += 30;
                    }
                    if ($assigned !== null) { break; }
                }
            }
            if ($assigned !== null) {
                $days = $assigned[0];
                $startStr = $toString($assigned[1]);
                $endStr = $toString($assigned[2]);
            } else {
                // keep TBA if no feasible slot within window
                $days = 'MWF';
                $startStr = 'TBA';
                $endStr = 'TBA';
            }

            // Insert into database
            $insertStmt->bind_param(
                'issdsss',
                $sectionId,
                $curriculum['subject_code'],
                $curriculum['subject_description'],
                $unitsFloat,
                $days,
                $startStr,
                $endStr
            );
            if (!$insertStmt->execute()) {
                error_log('Insert missing subject failed: ' . $insertStmt->error);
            } else {
                // Reflect in the outgoing payload
                $subjectKey = $curriculum['subject_code'] . '_' . $days . '_' . $startStr . '_' . $endStr;
                $seenSubjectKeys[] = $subjectKey;
                $targetSubjects[] = [
                    'subject_code' => $curriculum['subject_code'],
                    'subject_name' => $curriculum['subject_description'],
                    'units' => $unitsFloat,
                    'type' => 'Lec',
                    'days' => $days,
                    'start_time' => $startStr,
                    'end_time' => $endStr,
                    'room' => 'TBA',
                    'instructor' => 'TBA',
                ];
            }
        }
    }

    // Reschedule existing subjects that were TBA or outside window
    foreach ($needsReschedule as $item) {
        $idx = $item['index'];
        $code = (string) $item['code'];
        $unitsFloat = (float) $item['units'];

        $assigned = null;
        for ($attempt = 0; $attempt < 3 && $assigned === null; $attempt++) {
            $dg = $dayGroups[($nextGroupIdx + $attempt) % count($dayGroups)];
            $dur = ($dg === 'TTh' || $dg === 'S') ? 90 : 60;
            $slot = $placeSlot($dg, $dur);
            if ($slot !== null) {
                [$startMin, $endMin] = $slot;
                $assigned = [ $dg, $startMin, $endMin ];
                $nextGroupIdx = ($nextGroupIdx + 1) % count($dayGroups);
            }
        }
        if ($assigned === null) {
            $slot = $placeSlot('MWF', 60);
            if ($slot !== null) {
                [$startMin, $endMin] = $slot;
                $assigned = [ 'MWF', $startMin, $endMin ];
            }
        }

        // Final: ensure we always set concrete values
        if ($assigned === null) {
            foreach (['MWF','TTh','S'] as $dg) {
                $startMin = $window['start'];
                $dur = ($dg === 'TTh' || $dg === 'S') ? 90 : 60;
                while ($startMin + $dur <= $window['end']) {
                    if ($fits($occupied[$dg], $startMin, $startMin + $dur)) {
                        $occupied[$dg][] = [$startMin, $startMin + $dur];
                        $assigned = [ $dg, $startMin, $startMin + $dur ];
                        break;
                    }
                    $startMin += 30;
                }
                if ($assigned !== null) { break; }
            }
        }
        if ($assigned !== null) {
            $days = $assigned[0];
            $startStr = $toString($assigned[1]);
            $endStr = $toString($assigned[2]);
        } else {
            $days = 'MWF';
            $startStr = 'TBA';
            $endStr = 'TBA';
        }

        if ($updateStmt) {
            $updateStmt->bind_param('sssis', $days, $startStr, $endStr, $sectionId, $code);
            if (!$updateStmt->execute()) {
                error_log('Update schedule failed: ' . $updateStmt->error);
            }
        }

        // Update the in-memory subject entry
        if (isset($targetSubjects[$idx])) {
            $targetSubjects[$idx]['days'] = $days;
            $targetSubjects[$idx]['start_time'] = $startStr;
            $targetSubjects[$idx]['end_time'] = $endStr;
        }
    }

    // Final pass: de-conflict any remaining overlaps among existing subjects
    // This handles cases where two pre-existing subjects were both inside the
    // window but overlapped each other. We push the later one forward to the
    // next available 30-min slot that fits within the window.
    $groupedByDay = [ 'MWF' => [], 'TTh' => [], 'S' => [] ];
    foreach ($targetSubjects as $idx => $s) {
        $dg = isset($s['days']) ? trim((string) $s['days']) : '';
        if (!isset($groupedByDay[$dg])) { continue; }
        $startVal = isset($s['start_time']) ? trim((string) $s['start_time']) : '';
        $endVal = isset($s['end_time']) ? trim((string) $s['end_time']) : '';
        $startOk = $startVal !== '' && strcasecmp($startVal, 'TBA') !== 0;
        $endOk = $endVal !== '' && strcasecmp($endVal, 'TBA') !== 0;
        $startMin = $startOk ? $toMinutes($startVal) : null;
        $endMin = $endOk ? $toMinutes($endVal) : null;
        $duration = null;
        if ($startMin !== null && $endMin !== null && $endMin > $startMin) {
            $duration = $endMin - $startMin;
        } else {
            // Default durations per pattern
            $duration = ($dg === 'TTh' || $dg === 'S') ? 90 : 60;
        }
        $groupedByDay[$dg][] = [
            'index' => $idx,
            'code' => (string) ($s['subject_code'] ?? ''),
            'duration' => $duration,
            'start' => $startMin,
            'end' => $endMin,
        ];
    }

    foreach ($groupedByDay as $dg => &$entries) {
        if (empty($entries)) { continue; }
        // Sort by start time, TBA/null last
        usort($entries, function($a, $b) {
            $av = $a['start'] ?? PHP_INT_MAX; $bv = $b['start'] ?? PHP_INT_MAX;
            return $av <=> $bv;
        });
        $occupiedLocal = [];
        foreach ($entries as $e) {
            $dur = max(30, (int) $e['duration']);
            // Choose initial start: keep original if valid; otherwise window start
            $start = $e['start'];
            if ($start === null || $start < $window['start']) { $start = $window['start']; }
            $end = $start + $dur;
            // Find a fit that avoids both global occupied for that day and local resolved ones
            $try = max($window['start'], $start);
            while (true) {
                $candidateEnd = $try + $dur;
                if ($candidateEnd > $window['end']) { break; }
                $okGlobal = $fits($occupied[$dg], $try, $candidateEnd);
                $okLocal = $fits($occupiedLocal, $try, $candidateEnd);
                if ($okGlobal && $okLocal) { $start = $try; $end = $candidateEnd; break; }
                $try += 30; // push forward by 30 minutes
            }
            // Record interval
            $occupied[$dg][] = [$start, $end];
            $occupiedLocal[] = [$start, $end];
            $startStr = $toString($start);
            $endStr = $toString($end);
            $idx = $e['index'];
            // Update memory list
            $targetSubjects[$idx]['start_time'] = $startStr;
            $targetSubjects[$idx]['end_time'] = $endStr;
            // Persist to DB when we have a subject code
            if ($updateStmt && !empty($targetSubjects[$idx]['subject_code'])) {
                $code = (string) $targetSubjects[$idx]['subject_code'];
                $updateStmt->bind_param('sssis', $dg, $startStr, $endStr, $sectionId, $code);
                if (!$updateStmt->execute()) {
                    error_log('Update schedule (de-conflict) failed: ' . $updateStmt->error);
                }
            }
        }
    }
    unset($entries);

    $insertStmt->close();
    if ($updateStmt) { $updateStmt->close(); }
}

try {
    $student_id = $_SESSION['admission_user_id'];
    
    // Debug: Log student ID
    error_log("Student ID: " . $student_id);
    
    // Get student type from approved_students table
    $stmt = $conn->prepare("SELECT student_type FROM approved_students WHERE admission_user_id = ?");
    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode([
            'status' => 'error', 
            'message' => 'Student not found',
            'debug' => ['student_id' => $student_id]
        ]);
        exit;
    }
    
    $student = $result->fetch_assoc();
    $student_type = $student['student_type'];
    
    // Debug: Log student type
    error_log("Student type: " . $student_type);
    
    // Check if specific section is requested
    if (isset($_GET['section_code'])) {
        $section_code = $_GET['section_code'];
        
        // Get specific section with its subjects (using DISTINCT to avoid duplicates)
        $query = "
            SELECT DISTINCT
                es.id,
                es.section_code,
                es.section_name,
                es.course,
                es.year_level,
                es.semester,
                es.schedule_type,
                es.schedule_number,
                ens.subject_code,
                ens.subject_description,
                ens.units,
                ens.type,
                ens.days,
                ens.start_time,
                ens.end_time,
                ens.room,
                ens.instructor
            FROM enrollment_sections es
            LEFT JOIN enrollment_subjects ens ON es.id = ens.section_id
            WHERE es.section_code = ? AND es.is_active = 1
            ORDER BY ens.subject_code
        ";
        
        $stmt = $conn->prepare($query);
        if (!$stmt) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        
        $stmt->bind_param("s", $section_code);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $section_data = null;
        $subjects = [];
        $seen_subjects = []; // Track seen subjects to avoid duplicates
        
        while ($row = $result->fetch_assoc()) {
            if ($section_data === null) {
                // Format year level to show as "1st Year", "2nd Year", etc.
                $yearLevel = $row['year_level'];
                if ($yearLevel == 1) {
                    $formattedYearLevel = '1st Year';
                } elseif ($yearLevel == 2) {
                    $formattedYearLevel = '2nd Year';
                } elseif ($yearLevel == 3) {
                    $formattedYearLevel = '3rd Year';
                } elseif ($yearLevel == 4) {
                    $formattedYearLevel = '4th Year';
                } else {
                    $formattedYearLevel = $yearLevel . 'th Year';
                }
                
                $section_data = [
                    'section_id' => (int) $row['id'],
                    'section_code' => $row['section_code'],
                    'section_name' => $row['section_name'],
                    'course' => $row['course'],
                    'year_level' => (int) $row['year_level'], // Keep as numeric for grouping
                    'year_level_text' => $formattedYearLevel, // Add formatted text
                    'semester' => $row['semester'],
                    'schedule_type' => $row['schedule_type'],
                    'schedule_number' => $row['schedule_number']
                ];
            }
            
            if ($row['subject_code']) {
                // Create a unique key for this subject to avoid duplicates
                $subject_key = $row['subject_code'] . '_' . $row['days'] . '_' . $row['start_time'] . '_' . $row['end_time'];
                
                if (!in_array($subject_key, $seen_subjects)) {
                    $seen_subjects[] = $subject_key;
                    $subjects[] = [
                        'subject_code' => $row['subject_code'],
                        'subject_name' => $row['subject_description'],
                        'units' => $row['units'],
                        'type' => $row['type'],
                        'days' => $row['days'],
                        'start_time' => $row['start_time'],
                        'end_time' => $row['end_time'],
                        'room' => $row['room'],
                        'instructor' => $row['instructor']
                    ];
                }
            }
        }
        
        if ($section_data) {
            // Backfill missing subjects from curriculum if needed
            ensureSectionSubjectsFromCurriculum(
                $conn,
                (int) $section_data['section_id'],
                (string) $section_data['course'],
                $section_data['year_level'],
                $section_data['semester'],
                (string) $section_data['schedule_type'],
                $subjects,
                $seen_subjects
            );

            $section_data['subjects'] = $subjects;
            echo json_encode([
                'status' => 'success',
                'student_type' => $student_type,
                'section' => $section_data
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Section not found']);
        }
        
    } else {
        // Get all available sections with their subjects (using DISTINCT to avoid duplicates)
        $query = "
            SELECT DISTINCT
                es.id,
                es.section_code,
                es.section_name,
                es.course,
                es.year_level,
                es.semester,
                es.schedule_type,
                es.schedule_number,
                ens.subject_code,
                ens.subject_description,
                ens.units,
                ens.type,
                ens.days,
                ens.start_time,
                ens.end_time,
                ens.room,
                ens.instructor
            FROM enrollment_sections es
            LEFT JOIN enrollment_subjects ens ON es.id = ens.section_id
            WHERE es.is_active = 1
        ";
        
        // Filter for freshman students (only 1st year)
        if ($student_type === 'freshman') {
            $query .= " AND es.year_level = 1";
        }
        
        $query .= " ORDER BY es.year_level, es.section_name, ens.subject_code";
        
        // Debug: Log the query
        error_log("Query: " . $query);
        error_log("Student type: " . $student_type);
        
        $result = $conn->query($query);
        if (!$result) {
            throw new Exception("Query failed: " . $conn->error);
        }
        
        error_log("Query result rows: " . $result->num_rows);
        
        $sections = [];
        $current_section = null;
        $seen_subjects = []; // Track seen subjects per section to avoid duplicates
        
        while ($row = $result->fetch_assoc()) {
            $section_code = $row['section_code'];
            
            // If this is a new section
            if ($current_section === null || $current_section['section_code'] !== $section_code) {
                // Before switching, ensure the previous section is complete
                if ($current_section !== null) {
                    ensureSectionSubjectsFromCurriculum(
                        $conn,
                        (int) $current_section['section_id'],
                        (string) $current_section['course'],
                        $current_section['year_level'],
                        $current_section['semester'],
                        (string) $current_section['schedule_type'],
                        $current_section['subjects'],
                        $seen_subjects
                    );
                    
                    // Calculate total units from subjects
                    $total_units = 0;
                    foreach ($current_section['subjects'] as $subject) {
                        $total_units += (float) ($subject['units'] ?? 0);
                    }
                    $current_section['total_units'] = $total_units;
                    
                    $sections[] = $current_section;
                }
                
                // Start new section
                // Format year level to show as "1st Year", "2nd Year", etc.
                $yearLevel = $row['year_level'];
                if ($yearLevel == 1) {
                    $formattedYearLevel = '1st Year';
                } elseif ($yearLevel == 2) {
                    $formattedYearLevel = '2nd Year';
                } elseif ($yearLevel == 3) {
                    $formattedYearLevel = '3rd Year';
                } elseif ($yearLevel == 4) {
                    $formattedYearLevel = '4th Year';
                } else {
                    $formattedYearLevel = $yearLevel . 'th Year';
                }
                
                $current_section = [
                    'id' => (int) $row['id'],
                    'section_id' => (int) $row['id'],
                    'section_code' => $row['section_code'],
                    'section_name' => $row['section_name'],
                    'course' => $row['course'],
                    'year_level' => (int) $row['year_level'], // Keep as numeric for grouping
                    'year_level_text' => $formattedYearLevel, // Add formatted text
                    'semester' => $row['semester'],
                    'schedule_type' => $row['schedule_type'],
                    'schedule_number' => $row['schedule_number'],
                    'available_slots' => 50, // Default available slots
                    'total_units' => 0, // Will be calculated from subjects
                    'schedule' => $row['schedule_type'] . ' Schedule', // Default schedule text
                    'subjects' => []
                ];
                $seen_subjects = []; // Reset seen subjects for new section
            }
            
            // Add subject to current section (avoid duplicates)
            if ($row['subject_code']) {
                // Create a unique key for this subject to avoid duplicates
                $subject_key = $row['subject_code'] . '_' . $row['days'] . '_' . $row['start_time'] . '_' . $row['end_time'];
                
                if (!in_array($subject_key, $seen_subjects)) {
                    $seen_subjects[] = $subject_key;
                    $current_section['subjects'][] = [
                        'subject_code' => $row['subject_code'],
                        'subject_name' => $row['subject_description'],
                        'units' => $row['units'],
                        'type' => $row['type'],
                        'days' => $row['days'],
                        'start_time' => $row['start_time'],
                        'end_time' => $row['end_time'],
                        'room' => $row['room'],
                        'instructor' => $row['instructor']
                    ];
                }
            }
        }
        
        // Add the last section (after backfilling)
        if ($current_section !== null) {
            ensureSectionSubjectsFromCurriculum(
                $conn,
                (int) $current_section['section_id'],
                (string) $current_section['course'],
                $current_section['year_level'],
                $current_section['semester'],
                (string) $current_section['schedule_type'],
                $current_section['subjects'],
                $seen_subjects
            );
            
            // Calculate total units from subjects
            $total_units = 0;
            foreach ($current_section['subjects'] as $subject) {
                $total_units += (float) ($subject['units'] ?? 0);
            }
            $current_section['total_units'] = $total_units;
            
            $sections[] = $current_section;
        }
        
        // Debug: Log sections count
        error_log("Sections found: " . count($sections));
        
        // Debug: Log first section structure if exists
        if (count($sections) > 0) {
            error_log("First section structure: " . json_encode($sections[0]));
        }
        
        echo json_encode([
            'status' => 'success',
            'student_type' => $student_type,
            'sections' => $sections,
            'debug' => [
                'sections_count' => count($sections),
                'student_type' => $student_type,
                'query_executed' => $query,
                'first_section_subjects_count' => count($sections) > 0 ? count($sections[0]['subjects']) : 0
            ]
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error', 
        'message' => 'Database error: ' . $e->getMessage(),
        'debug' => [
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]
    ]);
}

$conn->close();
?>
