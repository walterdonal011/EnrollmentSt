<?php
require_once __DIR__ . '/../db/connection.php';

try {
    // Define instructor assignments based on subject codes
    $instructor_assignments = [
        // General Education subjects
        'GE003C' => 'CLAVERIA, JEREMY',           // Mathematics
        'GE005' => 'COMP. STUD. INSTRUCTOR 013',  // Science, Technology & Society
        'GE007' => 'LINTAG, ISABELLA',            // Contemporary World
        'GELECT 004IT' => 'ANDAL, MARK LORENS',   // Living in the IT Era
        'GE004' => 'LOPEZ, ROBERTO',              // Purposive Communication
        'GE006' => 'TORRES, ELENA',               // Art Appreciation
        'GE008' => 'RAMIREZ, DIEGO',              // Ethics
        
        // IT subjects
        'IT101' => 'EDPSYCOM 009',                // Introduction to Computing
        'IT102' => 'NADALA, JOHN ROBERT',         // Computer Programming 1
        'IT103' => 'NADALA, JOHN ROBERT',         // Computer Programming 2
        'IT104' => 'GARCIA, CARLOS',              // Computer Hardware Fundamentals
        'IT105' => 'GARCIA, CARLOS',              // Computer Networking 1
        'IT201' => 'MARTINEZ, ANA LUCIA',         // Database Management Systems
        'IT202' => 'GARCIA, CARLOS',              // Systems Analysis and Design
        'IT203' => 'REYES, PATRICIA',             // Web Development
        'IT204' => 'GARCIA, CARLOS',              // Computer Networking 2
        'IT205' => 'MARTINEZ, ANA LUCIA',         // Information Management
        'IT206' => 'CRUZ, ANTONIO',               // IT Elective 1
        'IT207' => 'REYES, PATRICIA',             // IT Elective 2
        'IT208' => 'GARCIA, CARLOS',              // IT Elective 3
        'IT209' => 'MARTINEZ, ANA LUCIA',         // IT Elective 4
        'IT210' => 'CRUZ, ANTONIO',               // IT Elective 5
        'IT211' => 'REYES, PATRICIA',             // IT Elective 6
        'IT212' => 'GARCIA, CARLOS',              // IT Elective 7
        'IT213' => 'MARTINEZ, ANA LUCIA',         // IT Elective 8
        'IT214' => 'CRUZ, ANTONIO',               // IT Elective 9
        'IT215' => 'REYES, PATRICIA',             // IT Elective 10
        'IT216' => 'GARCIA, CARLOS',              // IT Elective 11
        'IT217' => 'MARTINEZ, ANA LUCIA',         // IT Elective 12
        'IT218' => 'CRUZ, ANTONIO',               // IT Elective 13
        'IT219' => 'REYES, PATRICIA',             // IT Elective 14
        'IT220' => 'GARCIA, CARLOS',              // IT Elective 15
        'IT301' => 'MARTINEZ, ANA LUCIA',         // Software Engineering
        'IT302' => 'GARCIA, CARLOS',              // Network Administration
        'IT303' => 'REYES, PATRICIA',             // Mobile App Development
        'IT304' => 'LOPEZ, ROBERTO',              // Quantitative Method
        'IT305' => 'TORRES, ELENA',               // Social Issues and Professional Practices
        'IT306' => 'RAMIREZ, DIEGO',              // Integrative Programming Technologies 2
        'IT401' => 'CRUZ, ANTONIO',               // Capstone Project 1
        'IT402' => 'REYES, PATRICIA',             // Capstone Project 2
        'IT403' => 'GARCIA, CARLOS',              // IT Elective 16
        'IT404' => 'MARTINEZ, ANA LUCIA',         // IT Elective 17
        'IT405' => 'CRUZ, ANTONIO',               // IT Elective 18
        'IT406' => 'REYES, PATRICIA',             // IT Elective 19
        'IT407' => 'GARCIA, CARLOS',              // IT Elective 20
        
        // Special subjects
        'NCST 001' => 'SANTOS, MARIA CLARA',      // Nation Builders (NCST Culture 1)
        'NCST 002' => 'SANTOS, MARIA CLARA',      // Nation Builders (NCST Culture 2)
        'NSTP 001' => 'GRANADA, JANE HANNAH M.',  // National Service Training Program
        'PATHFIT 1' => 'CRUZ, ANTONIO',           // Physical Activities Towards Health & Fitness 1
        'PATHFIT 2' => 'CRUZ, ANTONIO'            // Physical Activities Towards Health & Fitness 2
    ];
    
    $total_updated_enrollment = 0;
    $total_updated_certificate = 0;
    $update_details = [];
    
    // Update enrollment_subjects table
    foreach ($instructor_assignments as $subject_code => $instructor_name) {
        $update_query = "UPDATE enrollment_subjects 
                         SET instructor = ? 
                         WHERE subject_code = ? AND (instructor = 'N/A' OR instructor = 'TBA')";
        
        $stmt = $pdo->prepare($update_query);
        $stmt->execute([$instructor_name, $subject_code]);
        $rows_updated = $stmt->rowCount();
        
        if ($rows_updated > 0) {
            $total_updated_enrollment += $rows_updated;
        }
    }
    
    // Update enrollment_certificate_subjects table
    foreach ($instructor_assignments as $subject_code => $instructor_name) {
        $update_query = "UPDATE enrollment_certificate_subjects 
                         SET instructor = ? 
                         WHERE subject_code = ? AND (instructor = 'N/A' OR instructor = 'TBA')";
        
        $stmt = $pdo->prepare($update_query);
        $stmt->execute([$instructor_name, $subject_code]);
        $rows_updated = $stmt->rowCount();
        
        if ($rows_updated > 0) {
            $total_updated_certificate += $rows_updated;
            $update_details[] = [
                'subject_code' => $subject_code,
                'instructor' => $instructor_name,
                'rows_updated' => $rows_updated
            ];
        }
    }
    
    // Count remaining N/A and TBA values in both tables
    $count_enrollment = "SELECT 
                           SUM(CASE WHEN instructor = 'N/A' THEN 1 ELSE 0 END) as na_count,
                           SUM(CASE WHEN instructor = 'TBA' THEN 1 ELSE 0 END) as tba_count
                        FROM enrollment_subjects";
    $stmt = $pdo->prepare($count_enrollment);
    $stmt->execute();
    $enrollment_counts = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $count_certificate = "SELECT 
                            SUM(CASE WHEN instructor = 'N/A' THEN 1 ELSE 0 END) as na_count,
                            SUM(CASE WHEN instructor = 'TBA' THEN 1 ELSE 0 END) as tba_count
                         FROM enrollment_certificate_subjects";
    $stmt = $pdo->prepare($count_certificate);
    $stmt->execute();
    $certificate_counts = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $response = [
        'success' => true,
        'message' => "Successfully updated instructor data in all tables",
        'enrollment_subjects_updated' => $total_updated_enrollment,
        'certificate_subjects_updated' => $total_updated_certificate,
        'update_details' => $update_details,
        'enrollment_subjects_remaining' => [
            'na' => $enrollment_counts['na_count'],
            'tba' => $enrollment_counts['tba_count']
        ],
        'certificate_subjects_remaining' => [
            'na' => $certificate_counts['na_count'],
            'tba' => $certificate_counts['tba_count']
        ]
    ];
    
    echo json_encode($response);
    
} catch (PDOException $e) {
    $response = [
        'success' => false,
        'message' => "Database error: " . $e->getMessage()
    ];
    echo json_encode($response);
}
?>
