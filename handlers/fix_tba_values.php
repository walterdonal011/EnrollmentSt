<?php
ini_set('display_errors', 0);
require_once 'db/connection.php';

try {
    // Get all enrollment subjects with TBA values
    $query = "SELECT id, subject_code, room, instructor FROM enrollment_subjects WHERE room = 'TBA' OR instructor = 'TBA'";
    $result = $conn->query($query);
    
    if (!$result) {
        throw new Exception("Error querying enrollment subjects: " . $conn->error);
    }
    
    $updated = 0;
    $errors = [];
    
    while ($row = $result->fetch_assoc()) {
        $subject_id = $row['id'];
        $subject_code = $row['subject_code'];
        $current_room = $row['room'];
        $current_instructor = $row['instructor'];
        
        // Determine appropriate room and instructor based on subject code
        $room_code = '2301'; // Default classroom
        $instructor_name = 'INSTRUCTOR 1'; // Default instructor
        
        // Assign specific rooms and instructors based on subject codes
        switch ($subject_code) {
            case 'IT301': // Software Engineering
                $room_code = '2302';
                $instructor_name = 'MARTINEZ, ANA LUCIA';
                break;
            case 'IT302': // Network Administration
                $room_code = '2305';
                $instructor_name = 'GARCIA, CARLOS';
                break;
            case 'IT303': // Mobile App Development
                $room_code = '2303';
                $instructor_name = 'MARTINEZ, ANA LUCIA';
                break;
            case 'IT304': // Quantitative Method
                $room_code = '2304';
                $instructor_name = 'LOPEZ, ROBERTO';
                break;
            case 'IT305': // Social Issues and Professional Practices
                $room_code = '2306';
                $instructor_name = 'TORRES, ELENA';
                break;
            case 'IT306': // Integrative Programming Technologies 2
                $room_code = '2307';
                $instructor_name = 'RAMIREZ, DIEGO';
                break;
            case 'IT401': // Capstone Project 1
                $room_code = '4201';
                $instructor_name = 'CRUZ, ANTONIO';
                break;
            case 'IT402': // Capstone Project 2
                $room_code = '4202';
                $instructor_name = 'CRUZ, ANTONIO';
                break;
            case 'IT403': // IT Elective 16
                $room_code = '4203';
                $instructor_name = 'REYES, PATRICIA';
                break;
            case 'IT404': // IT Elective 17
                $room_code = '4204';
                $instructor_name = 'REYES, PATRICIA';
                break;
            case 'IT405': // IT Elective 18
                $room_code = '4206';
                $instructor_name = 'GARCIA, CARLOS';
                break;
            case 'IT406': // IT Elective 19
                $room_code = '4207';
                $instructor_name = 'MARTINEZ, ANA LUCIA';
                break;
            case 'IT407': // IT Elective 20
                $room_code = '4208';
                $instructor_name = 'RAMIREZ, DIEGO';
                break;
            case 'IT201': // Database Management Systems
                $room_code = '2308';
                $instructor_name = 'CRUZ, ANTONIO';
                break;
            case 'IT202': // Systems Analysis and Design
                $room_code = '2309';
                $instructor_name = 'CRUZ, ANTONIO';
                break;
            case 'IT203': // Web Development
                $room_code = '1108';
                $instructor_name = 'REYES, PATRICIA';
                break;
            case 'IT204': // Computer Networking 2
                $room_code = '2301';
                $instructor_name = 'GARCIA, CARLOS';
                break;
            case 'IT205': // Information Management
                $room_code = '2302';
                $instructor_name = 'CRUZ, ANTONIO';
                break;
            case 'IT206': // IT Elective 1
                $room_code = '2303';
                $instructor_name = 'REYES, PATRICIA';
                break;
            case 'IT207': // IT Elective 2
                $room_code = '2304';
                $instructor_name = 'GARCIA, CARLOS';
                break;
            case 'IT208': // IT Elective 3
                $room_code = '2305';
                $instructor_name = 'MARTINEZ, ANA LUCIA';
                break;
            case 'IT209': // IT Elective 4
                $room_code = '2306';
                $instructor_name = 'RAMIREZ, DIEGO';
                break;
            case 'IT210': // IT Elective 5
                $room_code = '2307';
                $instructor_name = 'TORRES, ELENA';
                break;
            case 'IT211': // IT Elective 6
                $room_code = '2308';
                $instructor_name = 'REYES, PATRICIA';
                break;
            case 'IT212': // IT Elective 7
                $room_code = '2309';
                $instructor_name = 'GARCIA, CARLOS';
                break;
            case 'IT213': // IT Elective 8
                $room_code = '4201';
                $instructor_name = 'MARTINEZ, ANA LUCIA';
                break;
            case 'IT214': // IT Elective 9
                $room_code = '4202';
                $instructor_name = 'RAMIREZ, DIEGO';
                break;
            case 'IT215': // IT Elective 10
                $room_code = '4203';
                $instructor_name = 'TORRES, ELENA';
                break;
            case 'IT216': // IT Elective 11
                $room_code = '4204';
                $instructor_name = 'CRUZ, ANTONIO';
                break;
            case 'IT217': // IT Elective 12
                $room_code = '4205';
                $instructor_name = 'REYES, PATRICIA';
                break;
            case 'IT218': // IT Elective 13
                $room_code = '4206';
                $instructor_name = 'GARCIA, CARLOS';
                break;
            case 'IT219': // IT Elective 14
                $room_code = '4207';
                $instructor_name = 'MARTINEZ, ANA LUCIA';
                break;
            case 'IT220': // IT Elective 15
                $room_code = '4208';
                $instructor_name = 'RAMIREZ, DIEGO';
                break;
            default:
                // For other subjects, use default values
                break;
        }
        
        // Update the enrollment subject
        $update_query = "UPDATE enrollment_subjects SET room = ?, instructor = ? WHERE id = ?";
        $stmt = $conn->prepare($update_query);
        
        if (!$stmt) {
            $errors[] = "Error preparing update for subject ID $subject_id: " . $conn->error;
            continue;
        }
        
        $stmt->bind_param("ssi", $room_code, $instructor_name, $subject_id);
        
        if ($stmt->execute()) {
            $updated++;
        } else {
            $errors[] = "Error updating subject ID $subject_id: " . $stmt->error;
        }
        
        $stmt->close();
    }
    
    // Return success response
    $response = [
        'success' => true,
        'message' => "Successfully updated $updated enrollment subjects",
        'updated_count' => $updated,
        'errors' => $errors
    ];
    
    echo json_encode($response);
    
} catch (Exception $e) {
    $response = [
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ];
    
    echo json_encode($response);
}

$conn->close();
?>
